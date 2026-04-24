<?php

/**
 * @file PublicationCertificatePlugin.php
 *
 * Copyright (c) 2024
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class PublicationCertificatePlugin
 *
 * @ingroup plugins_generic_publicationCertificate
 *
 * @brief Plugin to automatically send publication certificates to authors
 */

namespace APP\plugins\generic\publicationCertificate;

use APP\core\Application;
use APP\facades\Repo;
use APP\plugins\generic\publicationCertificate\classes\PublicationCertificateMailable;
use APP\plugins\generic\publicationCertificate\jobs\SendPublicationCertificate;
use APP\publication\Publication;
use APP\submission\Submission;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Mail;
use PKP\context\Context;
use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;

class PublicationCertificatePlugin extends GenericPlugin
{
    /**
     * @copydoc Plugin::getName()
     */
    public function getName()
    {
        return 'publicationcertificateplugin';
    }

    /**
     * @copydoc Plugin::register()
     */
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        
        // Cargar traducciones siempre, no solo cuando está habilitado
        $this->addLocaleData();
        
        if (Application::isUnderMaintenance()) {
            return true;
        }
        
        if ($success && $this->getEnabled($mainContextId)) {
            // Registrar el listener del evento PublicationPublished (solo marca, no bloquea)
            Hook::add('Publication::publish', [$this, 'handlePublicationPublished']);
            
            // Registrar el Mailable para que aparezca en la interfaz
            Hook::add('Mailer::Mailables', [$this, 'registerMailable']);
        }
        
        // Registrar scheduled tasks (siempre, no solo cuando está habilitado)
        Hook::add('AcronPlugin::parseCronTab', [$this, 'registerScheduledTasks']);
        
        return $success;
    }

    /**
     * Register scheduled tasks file
     * 
     * @param string $hookName
     * @param array $args
     */
    public function registerScheduledTasks($hookName, $args)
    {
        $taskFilesPath = &$args[0];
        $taskFilesPath[] = $this->getPluginPath() . '/scheduledTasks.xml';
        return false;
    }

    /**
     * Handle the PublicationPublished event
     * 
     * @param string $hookName
     * @param array $args [Publication $newPublication, Publication $oldPublication, Submission $submission]
     */
    public function handlePublicationPublished($hookName, $args)
    {
        $logFile = dirname(dirname(dirname(dirname(__FILE__)))) . '/cache/publication_certificate.log';
        
        // Marcar artículo para procesamiento por el scheduled task
        // Esto es MUY rápido y NO bloquea la publicación
        try {
            $newPublication = $args[0];
            $submission = $args[2];
            
            $publicationId = $newPublication->getId();
            $status = $newPublication->getData('status');
            
            $logMsg = date('Y-m-d H:i:s') . " - Hook ejecutado para publicación ID: $publicationId (Estado: $status)\n";
            file_put_contents($logFile, $logMsg, FILE_APPEND);
            
            // Solo procesar si la publicación cambió a estado publicado
            if ($status !== Submission::STATUS_PUBLISHED) {
                $logMsg = date('Y-m-d H:i:s') . " - Hook: Publicación no está en estado publicado, saltando\n";
                file_put_contents($logFile, $logMsg, FILE_APPEND);
                return false;
            }
            
            $contextId = $submission->getData('contextId');
            
            // Verificar rápidamente si el plugin está habilitado
            if (!$this->getEnabled($contextId)) {
                $logMsg = date('Y-m-d H:i:s') . " - Hook: Plugin no está habilitado para contexto $contextId\n";
                file_put_contents($logFile, $logMsg, FILE_APPEND);
                return false;
            }
            
            // Marcar en la BD que este artículo necesita certificado
            // El job se procesará automáticamente después
            try {
                // Usar insert en lugar de insertOrIgnore para forzar la inserción
                // y verificar si realmente se insertó
                $inserted = \Illuminate\Support\Facades\DB::table('publication_certificates_pending')->insert([
                    'publication_id' => $publicationId,
                    'context_id' => $contextId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                // Verificar que realmente se insertó
                $verify = \Illuminate\Support\Facades\DB::table('publication_certificates_pending')
                    ->where('publication_id', $publicationId)
                    ->first();

                if ($verify) {
                    $logMsg = date('Y-m-d H:i:s') . " - Hook: ✓ Publicación $publicationId marcada como pendiente (verificado en BD)\n";
                    file_put_contents($logFile, $logMsg, FILE_APPEND);

                    // Procesar inmediatamente usando jobs (no bloquea la publicación)
                    $this->processPublicationCertificateAsync($newPublication, $contextId, $logFile);
                } else {
                    $logMsg = date('Y-m-d H:i:s') . " - Hook: ✗ Publicación $publicationId NO se insertó en BD (insert devolvió: " . ($inserted ? 'true' : 'false') . ")\n";
                    file_put_contents($logFile, $logMsg, FILE_APPEND);
                }
            } catch (\Illuminate\Database\QueryException $e) {
                // Si es error de duplicado, verificar si ya existe
                if ($e->getCode() == 23000) { // Duplicate entry
                    $exists = \Illuminate\Support\Facades\DB::table('publication_certificates_pending')
                        ->where('publication_id', $publicationId)
                        ->exists();
                    if ($exists) {
                        $logMsg = date('Y-m-d H:i:s') . " - Hook: ✓ Publicación $publicationId ya estaba marcada como pendiente\n";
                        file_put_contents($logFile, $logMsg, FILE_APPEND);
                    } else {
                        $logMsg = date('Y-m-d H:i:s') . " - Hook: ✗ Error de duplicado pero registro no existe: " . $e->getMessage() . "\n";
                        file_put_contents($logFile, $logMsg, FILE_APPEND);
                    }
                } else {
                    $logMsg = date('Y-m-d H:i:s') . " - Hook: ✗ Error al marcar pendiente: " . $e->getMessage() . " (Código: " . $e->getCode() . ")\n";
                    file_put_contents($logFile, $logMsg, FILE_APPEND);
                }
            }
            
        } catch (\Exception $e) {
            $logMsg = date('Y-m-d H:i:s') . " - Hook: ✗ ERROR: " . $e->getMessage() . "\n";
            file_put_contents($logFile, $logMsg, FILE_APPEND);
            // Cualquier error debe ser silencioso - NO bloquear publicación
        }
        
        // Retornar inmediatamente
        return false;
    }

    /**
     * Procesa el envío de certificado usando jobs asíncronos (no bloquea la publicación)
     */
    private function processPublicationCertificateAsync($publication, $contextId, $logFile)
    {
        // Obtener la publicación
        if (!$publication) {
            return;
        }

        // Verificar que esté publicada
        if ($publication->getData('status') !== \PKP\submission\PKPSubmission::STATUS_PUBLISHED) {
            return;
        }

        $submission = \APP\facades\Repo::submission()->get($publication->getData('submissionId'));
        if (!$submission) {
            return;
        }

        // Obtener la plantilla
        $template = \APP\facades\Repo::emailTemplate()->getByKey($contextId, 'PUBLICATION_CERTIFICATE');
        if (!$template) {
            return;
        }

        // Obtener autores
        $authors = $publication->getData('authors');
        if (!$authors || $authors->count() === 0) {
            return;
        }

        $emailsQueued = 0;

        // Enviar certificado a cada autor usando jobs
        foreach ($authors as $author) {
            $authorEmail = $author->getEmail();
            if (empty($authorEmail)) {
                continue;
            }

            // Obtener el usuario del autor
            $authorUser = \APP\facades\Repo::user()->getByEmail($authorEmail);
            if (!$authorUser) {
                $authorUserId = $author->getData('userId');
                if ($authorUserId) {
                    $authorUser = \APP\facades\Repo::user()->get($authorUserId);
                }
            }

            if (!$authorUser) {
                continue; // Saltar autores sin usuario registrado
            }

            // Encolar job para enviar el correo (asíncrono, no bloquea)
            try {
                $job = new \APP\plugins\generic\publicationCertificate\jobs\SendPublicationCertificate(
                    $contextId,
                    $publication->getId(),
                    $submission->getId(),
                    $authorUser->getId()
                );
                dispatch($job)->onConnection('database');
                $emailsQueued++;

                $logMsg = date('Y-m-d H:i:s') . " - Hook: ✓ Job encolado para enviar certificado a $authorEmail\n";
                file_put_contents($logFile, $logMsg, FILE_APPEND);

            } catch (\Exception $e) {
                $logMsg = date('Y-m-d H:i:s') . " - Hook: ✗ Error encolando job para $authorEmail: " . $e->getMessage() . "\n";
                file_put_contents($logFile, $logMsg, FILE_APPEND);
            }
        }

        if ($emailsQueued > 0) {
            $logMsg = date('Y-m-d H:i:s') . " - Hook: ✓ $emailsQueued jobs encolados para envío asíncrono\n";
            file_put_contents($logFile, $logMsg, FILE_APPEND);

            // Procesar jobs inmediatamente si es posible (sin bloquear)
            try {
                $this->processJobsImmediately($logFile);
            } catch (\Exception $e) {
                // Si falla, los jobs se procesarán después
                $logMsg = date('Y-m-d H:i:s') . " - Hook: Jobs se procesarán después automáticamente\n";
                file_put_contents($logFile, $logMsg, FILE_APPEND);
            }
        }
    }

    /**
     * Intenta procesar jobs inmediatamente sin bloquear la publicación
     */
    private function processJobsImmediately($logFile)
    {
        // Usar cURL para llamar al endpoint de jobs de forma asíncrona
        $baseUrl = \PKP\config\Config::getVar('general', 'base_url');
        $jobsUrl = $baseUrl . '/lib/pkp/tools/jobs.php/run';

        // Iniciar cURL en background
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $jobsUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'once=1');
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout corto
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, false); // No esperamos respuesta
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, true);

        // Ejecutar de forma no bloqueante
        $mh = curl_multi_init();
        curl_multi_add_handle($mh, $ch);
        curl_multi_exec($mh, $running);

        // No esperamos, solo iniciamos y continuamos
        curl_multi_remove_handle($mh, $ch);
        curl_multi_close($mh);
        curl_close($ch);

        $logMsg = date('Y-m-d H:i:s') . " - Hook: Solicitud de procesamiento de jobs enviada\n";
        file_put_contents($logFile, $logMsg, FILE_APPEND);
    }

    /**
     * Método público para procesar jobs manualmente (para casos de emergencia)
     */
    public function processPendingCertificates()
    {
        $logFile = dirname(dirname(dirname(dirname(__FILE__)))) . '/cache/publication_certificate.log';

        try {
            // Ejecutar el scheduled task manualmente
            $task = new \APP\plugins\generic\publicationCertificate\tasks\SendPublicationCertificates();
            $result = $task->executeActions();

            $logMsg = date('Y-m-d H:i:s') . " - Manual: Task ejecutado. Resultado: " . ($result ? 'true' : 'false') . "\n";
            file_put_contents($logFile, $logMsg, FILE_APPEND);

            return $result;
        } catch (\Exception $e) {
            $logMsg = date('Y-m-d H:i:s') . " - Manual: ERROR procesando certificados: " . $e->getMessage() . "\n";
            file_put_contents($logFile, $logMsg, FILE_APPEND);
            error_log('PublicationCertificatePlugin manual error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @copydoc Plugin::getDisplayName()
     */
    public function getDisplayName()
    {
        return __('plugins.generic.publicationCertificate.displayName');
    }

    /**
     * @copydoc Plugin::getDescription()
     */
    public function getDescription()
    {
        return __('plugins.generic.publicationCertificate.description');
    }

    /**
     * Get the email templates file path
     * 
     * @return string Path to emailTemplates.xml
     */
    public function getInstallEmailTemplatesFile()
    {
        return $this->getPluginPath() . '/emailTemplates.xml';
    }

    /**
     * Register the Mailable class so it appears in the email management interface
     * 
     * @param string $hookName
     * @param array $args [Collection $mailables, Context $context]
     */
    public function registerMailable($hookName, $args)
    {
        $mailables = &$args[0];
        $mailables->push(\APP\plugins\generic\publicationCertificate\classes\PublicationCertificateMailable::class);
        return false;
    }
}

