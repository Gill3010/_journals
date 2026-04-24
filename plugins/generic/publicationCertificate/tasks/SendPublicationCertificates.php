<?php

/**
 * @file tasks/SendPublicationCertificates.php
 *
 * Copyright (c) 2024
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class SendPublicationCertificates
 *
 * @brief Scheduled task to send publication certificates for recently published articles
 */

namespace APP\plugins\generic\publicationCertificate\tasks;

use APP\core\Application;
use APP\facades\Repo;
use APP\plugins\generic\publicationCertificate\classes\PublicationCertificateMailable;
use APP\plugins\generic\publicationCertificate\jobs\SendPublicationCertificate;
use APP\submission\Submission;
use Illuminate\Support\Facades\DB;
use PKP\scheduledTask\ScheduledTask;

class SendPublicationCertificates extends ScheduledTask
{
    /**
     * @copydoc ScheduledTask::getName()
     */
    public function getName()
    {
        return __('plugins.generic.publicationCertificate.task.name');
    }

    /**
     * @copydoc ScheduledTask::executeActions()
     */
    public function executeActions()
    {
        // Obtener todos los contextos habilitados
        $contextIds = \APP\core\Services::get('context')->getIds([
            'isEnabled' => true,
        ]);

        $totalProcessed = 0;
        $totalSent = 0;

        // Obtener artículos pendientes de la tabla
        $pendingPublications = DB::table('publication_certificates_pending')
            ->orderBy('created_at', 'asc')
            ->limit(50) // Procesar máximo 50 por ejecución
            ->get();

        foreach ($pendingPublications as $pending) {
            $publicationId = $pending->publication_id;
            $contextId = $pending->context_id;

            // Verificar si el plugin está habilitado para este contexto
            // Cargar plugins primero para asegurar que estén disponibles
            \PKP\plugins\PluginRegistry::loadAllPlugins();
            $plugin = \PKP\plugins\PluginRegistry::getPlugin('generic', 'publicationcertificateplugin');
            if (!$plugin || !$plugin->getEnabled($contextId)) {
                // Eliminar de pendientes si el plugin está deshabilitado
                DB::table('publication_certificates_pending')->where('publication_id', $publicationId)->delete();
                continue;
            }

            // Verificar si ya se envió recientemente (últimas 24 horas)
            // Esto permite reenvío si se despublica y vuelve a publicar
            $certificateSentRecently = DB::table('publication_certificates_sent')
                ->where('publication_id', $publicationId)
                ->where('date_sent', '>=', date('Y-m-d H:i:s', strtotime('-24 hours')))
                ->exists();

            if ($certificateSentRecently) {
                // Eliminar de pendientes si ya se envió recientemente
                DB::table('publication_certificates_pending')->where('publication_id', $publicationId)->delete();
                continue;
            }
            
            // Si existe registro antiguo (>24 horas), eliminarlo para permitir reenvío
            DB::table('publication_certificates_sent')
                ->where('publication_id', $publicationId)
                ->where('date_sent', '<', date('Y-m-d H:i:s', strtotime('-24 hours')))
                ->delete();

            // Obtener la publicación
            $publication = Repo::publication()->get($publicationId);
            if (!$publication) {
                DB::table('publication_certificates_pending')->where('publication_id', $publicationId)->delete();
                continue;
            }

            // Verificar que esté publicada
            if ($publication->getData('status') !== Submission::STATUS_PUBLISHED) {
                DB::table('publication_certificates_pending')->where('publication_id', $publicationId)->delete();
                continue;
            }

            $submission = Repo::submission()->get($publication->getData('submissionId'));
            if (!$submission) {
                continue;
            }

            // Obtener la plantilla
            $template = Repo::emailTemplate()->getByKey($contextId, 'PUBLICATION_CERTIFICATE');
            if (!$template) {
                continue;
            }

            // Obtener autores
            $authors = $publication->getData('authors');
            if (!$authors || $authors->count() === 0) {
                continue;
            }

            $emailsQueued = 0;

            // Enviar certificado a cada autor
            foreach ($authors as $author) {
                $authorEmail = $author->getEmail();
                if (empty($authorEmail)) {
                    continue;
                }

                // Obtener el usuario del autor
                $authorUser = Repo::user()->getByEmail($authorEmail);
                if (!$authorUser) {
                    $authorUserId = $author->getData('userId');
                    if ($authorUserId) {
                        $authorUser = Repo::user()->get($authorUserId);
                    }
                }

                if (!$authorUser) {
                    continue; // Saltar autores sin usuario registrado
                }

                // Encolar job para enviar el correo
                try {
                    $job = new SendPublicationCertificate(
                        $contextId,
                        $publication->getId(),
                        $submission->getId(),
                        $authorUser->getId()
                    );
                    dispatch($job)->onConnection('database');
                    $emailsQueued++;
                } catch (\Exception $e) {
                    error_log('PublicationCertificatePlugin: Error queueing job: ' . $e->getMessage());
                }
            }

            // Marcar como procesado si se encolaron correos
            if ($emailsQueued > 0) {
                try {
                    DB::table('publication_certificates_sent')->insert([
                        'publication_id' => $publicationId,
                        'context_id' => $contextId,
                        'date_sent' => date('Y-m-d H:i:s'),
                        'emails_queued' => $emailsQueued,
                    ]);
                    // Eliminar de pendientes
                    DB::table('publication_certificates_pending')->where('publication_id', $publicationId)->delete();
                    $totalSent++;
                } catch (\Exception $e) {
                    // Ignorar si ya existe
                }
            }

            $totalProcessed++;
        }

        return true;
    }
}

