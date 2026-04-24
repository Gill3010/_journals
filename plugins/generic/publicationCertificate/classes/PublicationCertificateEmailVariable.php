<?php

/**
 * @file classes/PublicationCertificateEmailVariable.php
 *
 * Copyright (c) 2024
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class PublicationCertificateEmailVariable
 *
 * @ingroup mail_variables
 *
 * @brief Email template variables for publication certificate
 */

namespace APP\plugins\generic\publicationCertificate\classes;

use APP\facades\Repo;
use APP\issue\Issue;
use APP\publication\Publication;
use APP\submission\Submission;
use PKP\context\Context;
use PKP\core\PKPString;
use PKP\mail\Mailable;
use PKP\mail\variables\Variable;

class PublicationCertificateEmailVariable extends Variable
{
    // Variables personalizadas
    public const CURRENT_DATE = 'currentDate';
    public const JOURNAL_ISSN = 'journalIssn';
    public const ISSUE_VOLUME = 'issueVolume';
    public const ISSUE_NUMBER = 'issueNumber';
    public const ISSUE_YEAR = 'issueYear';
    public const PUBLICATION_DATE = 'publicationDate';
    public const AUTHORS_WITH_ORCID = 'authorsWithOrcid';
    public const ARTICLE_DOI = 'articleDoi';
    public const STARTING_PAGE = 'startingPage';
    public const ENDING_PAGE = 'endingPage';
    public const EDITOR_ROLE = 'editorRole';

    protected Publication $publication;
    protected Submission $submission;
    protected Context $context;
    protected ?Issue $issue = null;

    public function __construct(Publication $publication, Submission $submission, Context $context, Mailable $mailable)
    {
        parent::__construct($mailable);
        
        $this->publication = $publication;
        $this->submission = $submission;
        $this->context = $context;
        
        // Obtener el issue si está disponible
        if ($publication->getData('issueId')) {
            $this->issue = Repo::issue()->get($publication->getData('issueId'));
        }
    }

    /**
     * @copydoc Variable::descriptions()
     */
    public static function descriptions(): array
    {
        return [
            self::CURRENT_DATE => __('plugins.generic.publicationCertificate.variable.currentDate'),
            self::JOURNAL_ISSN => __('plugins.generic.publicationCertificate.variable.journalIssn'),
            self::ISSUE_VOLUME => __('plugins.generic.publicationCertificate.variable.issueVolume'),
            self::ISSUE_NUMBER => __('plugins.generic.publicationCertificate.variable.issueNumber'),
            self::ISSUE_YEAR => __('plugins.generic.publicationCertificate.variable.issueYear'),
            self::PUBLICATION_DATE => __('plugins.generic.publicationCertificate.variable.publicationDate'),
            self::AUTHORS_WITH_ORCID => __('plugins.generic.publicationCertificate.variable.authorsWithOrcid'),
            self::ARTICLE_DOI => __('plugins.generic.publicationCertificate.variable.articleDoi'),
            self::STARTING_PAGE => __('plugins.generic.publicationCertificate.variable.startingPage'),
            self::ENDING_PAGE => __('plugins.generic.publicationCertificate.variable.endingPage'),
            self::EDITOR_ROLE => __('plugins.generic.publicationCertificate.variable.editorRole'),
        ];
    }

    /**
     * @copydoc Variable::values()
     */
    public function values(string $locale): array
    {
        return [
            self::CURRENT_DATE => $this->getCurrentDate($locale),
            self::JOURNAL_ISSN => htmlspecialchars($this->getJournalIssn()),
            self::ISSUE_VOLUME => htmlspecialchars($this->getIssueVolume()),
            self::ISSUE_NUMBER => htmlspecialchars($this->getIssueNumber()),
            self::ISSUE_YEAR => htmlspecialchars($this->getIssueYear()),
            self::PUBLICATION_DATE => htmlspecialchars($this->getPublicationDate($locale)),
            self::AUTHORS_WITH_ORCID => $this->getAuthorsWithOrcid($locale),
            self::ARTICLE_DOI => htmlspecialchars($this->getArticleDoi()),
            self::STARTING_PAGE => htmlspecialchars($this->getStartingPage()),
            self::ENDING_PAGE => htmlspecialchars($this->getEndingPage()),
            self::EDITOR_ROLE => htmlspecialchars($this->getEditorRole($locale)),
        ];
    }

    /**
     * Get current date formatted
     */
    protected function getCurrentDate(string $locale): string
    {
        // Formato: DD/MM/YYYY (formato español)
        return date('d/m/Y');
    }

    /**
     * Get journal ISSN (online or print)
     */
    protected function getJournalIssn(): string
    {
        $issn = $this->context->getData('onlineIssn');
        if (empty($issn)) {
            $issn = $this->context->getData('printIssn');
        }
        return $issn ?? '';
    }

    /**
     * Get issue volume
     */
    protected function getIssueVolume(): string
    {
        if ($this->issue) {
            return (string) $this->issue->getVolume() ?? '';
        }
        return '';
    }

    /**
     * Get issue number
     */
    protected function getIssueNumber(): string
    {
        if ($this->issue) {
            return (string) $this->issue->getNumber() ?? '';
        }
        return '';
    }

    /**
     * Get issue year
     */
    protected function getIssueYear(): string
    {
        if ($this->issue) {
            return (string) $this->issue->getYear() ?? '';
        }
        return '';
    }

    /**
     * Get publication date formatted
     */
    protected function getPublicationDate(string $locale): string
    {
        $datePublished = $this->publication->getData('datePublished');
        if ($datePublished) {
            // Formato: DD/MM/YYYY
            return date('d/m/Y', strtotime($datePublished));
        }
        return '';
    }

    /**
     * Get authors with ORCID and affiliation
     */
    protected function getAuthorsWithOrcid(string $locale): string
    {
        $authors = $this->publication->getData('authors');
        if (!$authors || $authors->count() === 0) {
            return '';
        }

        $authorsList = [];
        foreach ($authors as $author) {
            $authorInfo = $author->getFullName(true, false, $locale);
            
            // Agregar ORCID si está disponible
            $orcid = $author->getData('orcid');
            if ($orcid) {
                $authorInfo .= ' (ORCID: ' . htmlspecialchars($orcid) . ')';
            }
            
            // Agregar afiliación si está disponible
            $affiliation = $author->getLocalizedData('affiliation', $locale);
            if ($affiliation) {
                $authorInfo .= ', ' . htmlspecialchars($affiliation);
            }
            
            $authorsList[] = $authorInfo;
        }
        
        return implode('; ', $authorsList);
    }

    /**
     * Get article DOI
     */
    protected function getArticleDoi(): string
    {
        $doi = $this->publication->getDoi();
        return $doi ?? '';
    }

    /**
     * Get starting page
     */
    protected function getStartingPage(): string
    {
        return $this->publication->getStartingPage() ?? '';
    }

    /**
     * Get ending page
     */
    protected function getEndingPage(): string
    {
        return $this->publication->getEndingPage() ?? '';
    }

    /**
     * Get editor role/title
     */
    protected function getEditorRole(string $locale): string
    {
        // Por defecto usar "Editor" o el cargo del contacto de la revista
        // Esto puede ser personalizado según las necesidades
        $contactEmail = $this->context->getData('contactEmail');
        if ($contactEmail) {
            $user = Repo::user()->getByEmail($contactEmail);
            if ($user) {
                // Obtener el rol más relevante del usuario en este contexto
                $userGroups = Repo::userGroup()->getCollector()
                    ->filterByContextIds([$this->context->getId()])
                    ->filterByUserIds([$user->getId()])
                    ->getMany();
                
                if ($userGroups->count() > 0) {
                    // Obtener el primer grupo de usuario (normalmente el más relevante)
                    $userGroup = $userGroups->first();
                    return $userGroup->getLocalizedName($locale);
                }
            }
        }
        
        // Valor por defecto - asegurarse de que se traduzca correctamente
        $defaultRole = __('plugins.generic.publicationCertificate.editorRole.default', [], $locale);
        // Si retorna la clave sin traducir, usar valor por defecto
        if ($defaultRole === 'plugins.generic.publicationCertificate.editorRole.default') {
            return 'Editor';
        }
        return $defaultRole;
    }
}

