<?php

/**
 * @file jobs/SendPublicationCertificate.php
 *
 * Copyright (c) 2024
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class SendPublicationCertificate
 *
 * @brief Job para enviar certificados de publicación de forma asíncrona
 */

namespace APP\plugins\generic\publicationCertificate\jobs;

use APP\core\Application;
use APP\facades\Repo;
use APP\plugins\generic\publicationCertificate\classes\PublicationCertificateMailable;
use Illuminate\Support\Facades\Mail;
use PKP\jobs\BaseJob;
use PKP\mail\Mailable;

class SendPublicationCertificate extends BaseJob
{
    /**
     * The maximum number of SECONDS a job should get processed before consider failed
     */
    public int $timeout = 180;

    protected int $contextId;
    protected int $publicationId;
    protected int $submissionId;
    protected int $authorUserId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $contextId, int $publicationId, int $submissionId, int $authorUserId)
    {
        parent::__construct();
        
        $this->contextId = $contextId;
        $this->publicationId = $publicationId;
        $this->submissionId = $submissionId;
        $this->authorUserId = $authorUserId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $logFile = dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/cache/publication_certificate.log';
        
        try {
            // Obtener los objetos necesarios
            $context = Application::getContextDAO()->getById($this->contextId);
            $publication = Repo::publication()->get($this->publicationId);
            $submission = Repo::submission()->get($this->submissionId);
            $authorUser = Repo::user()->get($this->authorUserId);
            
            if (!$context || !$publication || !$submission || !$authorUser) {
                $errorMsg = date('Y-m-d H:i:s') . " - Job: Objetos no encontrados (Context: $this->contextId, Publication: $this->publicationId, Submission: $this->submissionId, User: $this->authorUserId)\n";
                file_put_contents($logFile, $errorMsg, FILE_APPEND);
                return;
            }
            
            // Verificar que la publicación esté publicada
            if ($publication->getData('status') !== \APP\submission\Submission::STATUS_PUBLISHED) {
                $errorMsg = date('Y-m-d H:i:s') . " - Job: La publicación no está publicada (Estado: " . $publication->getData('status') . ")\n";
                file_put_contents($logFile, $errorMsg, FILE_APPEND);
                return;
            }
            
            // Obtener la plantilla
            $template = Repo::emailTemplate()->getByKey($this->contextId, 'PUBLICATION_CERTIFICATE');
            if (!$template) {
                $errorMsg = date('Y-m-d H:i:s') . " - Job: Plantilla no encontrada\n";
                file_put_contents($logFile, $errorMsg, FILE_APPEND);
                return;
            }
            
            // Obtener remitente
            $senderEmail = $context->getData('contactEmail');
            $sender = Repo::user()->getByEmail($senderEmail);
            if (!$sender) {
                $sender = Repo::user()->get(1); // Usuario del sistema
            }
            
            if (!$sender) {
                $errorMsg = date('Y-m-d H:i:s') . " - Job: No se encontró usuario remitente\n";
                file_put_contents($logFile, $errorMsg, FILE_APPEND);
                return;
            }
            
            // Crear y enviar el correo
            $mailable = new PublicationCertificateMailable($context, $publication, $submission);
            $mailable->sender($sender);
            $mailable->recipients([$authorUser]);
            
            $locale = $authorUser->getData('locale') ?: $context->getPrimaryLocale();
            $mailable->subject($template->getLocalizedData('subject', $locale));
            $mailable->body($template->getLocalizedData('body', $locale));
            
            // Enviar el correo con logging detallado
            $logMsg = date('Y-m-d H:i:s') . " - Job: Intentando enviar correo a " . $authorUser->getEmail() . "\n";
            file_put_contents($logFile, $logMsg, FILE_APPEND);
            
            try {
                Mail::send($mailable);
                $successMsg = date('Y-m-d H:i:s') . " - Job: ✓ Correo enviado exitosamente a " . $authorUser->getEmail() . "\n";
                file_put_contents($logFile, $successMsg, FILE_APPEND);
            } catch (\Illuminate\Mail\MailException $e) {
                $errorDetails = date('Y-m-d H:i:s') . " - Job: ✗ ERROR MailException: " . $e->getMessage() . "\n";
                $errorDetails .= "  Código: " . $e->getCode() . "\n";
                if ($e->getPrevious()) {
                    $errorDetails .= "  Error anterior: " . $e->getPrevious()->getMessage() . "\n";
                }
                file_put_contents($logFile, $errorDetails, FILE_APPEND);
                throw $e;
            } catch (\Exception $e) {
                $errorDetails = date('Y-m-d H:i:s') . " - Job: ✗ ERROR General: " . $e->getMessage() . "\n";
                $errorDetails .= "  Clase: " . get_class($e) . "\n";
                $errorDetails .= "  Traza: " . $e->getTraceAsString() . "\n";
                file_put_contents($logFile, $errorDetails, FILE_APPEND);
                throw $e;
            }
            
        } catch (\Exception $e) {
            $errorMsg = date('Y-m-d H:i:s') . " - Job: ✗ ERROR al enviar correo: " . $e->getMessage() . "\n";
            file_put_contents($logFile, $errorMsg, FILE_APPEND);
            error_log('PublicationCertificatePlugin Job Error: ' . $e->getMessage());
            throw $e; // Re-lanzar para que Laravel maneje el reintento
        }
    }
}

