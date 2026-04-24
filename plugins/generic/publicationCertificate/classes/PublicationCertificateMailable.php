<?php

/**
 * @file classes/PublicationCertificateMailable.php
 *
 * Copyright (c) 2024
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class PublicationCertificateMailable
 *
 * @ingroup mail_mailables
 *
 * @brief Email sent automatically to authors when their article is published
 */

namespace APP\plugins\generic\publicationCertificate\classes;

use APP\publication\Publication;
use APP\submission\Submission;
use PKP\context\Context;
use PKP\mail\Mailable;
use PKP\mail\traits\Configurable;
use PKP\mail\traits\Recipient;
use PKP\mail\traits\Sender;
use PKP\security\Role;

class PublicationCertificateMailable extends Mailable
{
    use Configurable;
    use Recipient;
    use Sender;

    protected static ?string $name = 'plugins.generic.publicationCertificate.email.name';
    protected static ?string $description = 'plugins.generic.publicationCertificate.email.description';
    protected static ?string $emailTemplateKey = 'PUBLICATION_CERTIFICATE';
    protected static array $groupIds = [self::GROUP_PRODUCTION];
    protected static array $fromRoleIds = [Role::ROLE_ID_SUB_EDITOR, Role::ROLE_ID_MANAGER];
    protected static array $toRoleIds = [Role::ROLE_ID_AUTHOR];

    protected Context $context;
    protected Publication $publication;
    protected Submission $submission;

    public function __construct(Context $context, Publication $publication, Submission $submission)
    {
        parent::__construct([$context, $publication, $submission]);
        
        $this->context = $context;
        $this->publication = $publication;
        $this->submission = $submission;
    }

    /**
     * Map objects to their email variable classes
     */
    protected static function templateVariablesMap(): array
    {
        $map = parent::templateVariablesMap();
        // Agregar Publication al mapa para que no lance excepción
        // Usaremos SubmissionEmailVariable para Publication también
        return $map;
    }
    
    /**
     * Setup variables manually since we need custom handling
     */
    protected function setupVariables(array $variables): void
    {
        // Buscar Publication, Submission y Context en los argumentos primero
        $publication = null;
        $submission = null;
        $context = null;
        
        foreach ($variables as $variable) {
            if ($variable instanceof Publication) {
                $publication = $variable;
            } elseif ($variable instanceof Submission) {
                $submission = $variable;
            } elseif ($variable instanceof Context) {
                $context = $variable;
            }
        }
        
        // Si tenemos Publication pero no Submission, usar Publication como Submission
        // (Publication extiende de Submission en algunos contextos)
        if ($publication && !$submission) {
            $submission = $publication->getData('submissionId') 
                ? Repo::submission()->get($publication->getData('submissionId'))
                : null;
        }
        
        // Filtrar variables para pasar solo las que el padre puede manejar
        $filteredVariables = array_filter($variables, function($var) {
            return $var instanceof Context || $var instanceof Submission;
        });
        
        // Llamar al método padre para variables estándar
        parent::setupVariables($filteredVariables);
        
        // Agregar nuestra variable personalizada si tenemos todos los objetos necesarios
        if ($publication && $submission && $context) {
            $this->variables[] = new PublicationCertificateEmailVariable(
                $publication,
                $submission,
                $context,
                $this
            );
        }
    }
}

