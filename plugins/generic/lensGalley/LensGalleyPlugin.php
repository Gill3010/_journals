<?php

/**
 * @file plugins/generic/lensGalley/LensGalleyPlugin.php
 *
 * Copyright (c) 2014-2021 Simon Fraser University
 * Copyright (c) 2003-2021 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @class LensGalleyPlugin
 *
 * @ingroup plugins_generic_lensGalley
 *
 * @brief Class for LensGalley plugin
 */

namespace APP\plugins\generic\lensGalley;

use APP\core\Application;
use APP\core\Request;
use APP\core\Services;
use APP\facades\Repo;
use APP\file\PublicFileManager;
use APP\observers\events\UsageEvent;
use APP\template\TemplateManager;
use PKP\config\Config;
use PKP\core\PKPRequest;
use PKP\galley\Galley;
use PKP\plugins\Hook;
use PKP\submissionFile\SubmissionFile;

class LensGalleyPlugin extends \PKP\plugins\GenericPlugin
{
    /**
     * @copydoc LazyLoadPlugin::register()
     *
     * @param null|mixed $mainContextId
     */
    public function register($category, $path, $mainContextId = null)
    {
        if (parent::register($category, $path, $mainContextId)) {
            if ($this->getEnabled()) {
                Hook::add('ArticleHandler::view::galley', [$this, 'articleCallback']);
                Hook::add('IssueHandler::view::galley', [$this, 'issueCallback']);
                Hook::add('ArticleHandler::download', [$this, 'articleDownloadCallback'], Hook::SEQUENCE_LATE);
            }
            return true;
        }
        return false;
    }

    /**
     * Install default settings on journal creation.
     *
     * @return string
     */
    public function getContextSpecificPluginSettingsFile()
    {
        return $this->getPluginPath() . '/settings.xml';
    }

    /**
     * Get the display name of this plugin.
     *
     * @return string
     */
    public function getDisplayName()
    {
        return __('plugins.generic.lensGalley.displayName');
    }

    /**
     * Get a description of the plugin.
     */
    public function getDescription()
    {
        return __('plugins.generic.lensGalley.description');
    }

    /**
     * Callback that renders the article galley.
     *
     * @param string $hookName
     * @param array $args
     *
     * @return bool
     */
    public function articleCallback($hookName, $args)
    {
        $request = & $args[0];
        $issue = & $args[1];
        $galley = & $args[2];
        $submission = & $args[3];

        $templateMgr = TemplateManager::getManager($request);
        $fileType = $galley ? $galley->getFileType() : null;
        $isXmlGalley = $fileType && (
            $fileType === 'application/xml' || $fileType === 'text/xml' ||
            strpos((string) $fileType, 'application/xml') === 0 || strpos((string) $fileType, 'text/xml') === 0
        );
        if ($galley && $isXmlGalley) {
            $galleyPublication = null;
            foreach ($submission->getData('publications') as $publication) {
                if ($publication->getId() === $galley->getData('publicationId')) {
                    $galleyPublication = $publication;
                    break;
                }
            }
            try {
                $bilingualMetadata = $this->_extractBilingualMetadata($galley);
                error_log('[LensGalley] bilingualMetadata extracted: hasTranslation=' . ($bilingualMetadata['hasTranslation'] ? 'true' : 'false') . ' title_es=' . substr($bilingualMetadata['title_es'], 0, 40));
            } catch (\Throwable $e) {
                error_log('[LensGalley] _extractBilingualMetadata exception: ' . $e->getMessage());
                $bilingualMetadata = [
                    'title_es' => '', 'title_en' => '', 'abstract_es' => '', 'abstract_en' => '',
                    'keywords_es' => [], 'keywords_en' => [], 'hasTranslation' => false,
                ];
            }

            try {
                $contributorsWithOrcid = $this->_extractContributorsWithOrcid($galley);
            } catch (\Throwable $e) {
                error_log('[LensGalley] _extractContributorsWithOrcid exception: ' . $e->getMessage());
                $contributorsWithOrcid = [];
            }

            // Font Awesome for Lens tab icons (Contents, Figures, References, Info)
            $templateMgr->addStyleSheet(
                'lensGalleyFontAwesome',
                $request->getBaseUrl() . '/lib/pkp/styles/fontawesome/fontawesome.css',
                ['contexts' => 'frontend', 'priority' => \PKP\template\PKPTemplateManager::STYLE_SEQUENCE_NORMAL]
            );

            $templateMgr->assign([
                'pluginLensPath' => $this->getLensPath($request),
                'displayTemplatePath' => $this->getTemplateResource('display.tpl'),
                'pluginUrl' => $request->getBaseUrl() . '/' . $this->getPluginPath(),
                'galleyFile' => $galley->getFile(),
                'issue' => $issue,
                'article' => $submission,
                'bestId' => $submission->getBestId(),
                'isLatestPublication' => $submission->getData('currentPublicationId') === $galley->getData('publicationId'),
                'galleyPublication' => $galleyPublication,
                'galley' => $galley,
                'jQueryUrl' => $this->_getJQueryUrl($request),
                'bilingualMetadata' => $bilingualMetadata,
                'bilingualJson' => json_encode(array_merge($bilingualMetadata, ['contributors' => $contributorsWithOrcid]), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE),
                'contributorsWithOrcid' => $contributorsWithOrcid,
            ]);
            $templateMgr->display($this->getTemplateResource('articleGalley.tpl'));
            return true;
        }

        return false;
    }

    /**
     * Callback that renders the issue galley.
     *
     * @param string $hookName
     * @param array $args
     *
     * @return bool
     */
    public function issueCallback($hookName, $args)
    {
        $request = & $args[0];
        $issue = & $args[1];
        $galley = & $args[2];

        $templateMgr = TemplateManager::getManager($request);
        if ($galley && in_array($galley->getFileType(), ['application/xml', 'text/xml'])) {
            $templateMgr->addStyleSheet(
                'lensGalleyFontAwesome',
                $request->getBaseUrl() . '/lib/pkp/styles/fontawesome/fontawesome.css',
                ['contexts' => 'frontend', 'priority' => \PKP\template\PKPTemplateManager::STYLE_SEQUENCE_NORMAL]
            );
            $templateMgr->assign([
                'pluginLensPath' => $this->getLensPath($request),
                'displayTemplatePath' => $this->getTemplateResource('display.tpl'),
                'pluginUrl' => $request->getBaseUrl() . '/' . $this->getPluginPath(),
                'galleyFile' => $galley->getFile(),
                'issue' => $issue,
                'galley' => $galley,
                'jQueryUrl' => $this->_getJQueryUrl($request),
            ]);
            $templateMgr->display($this->getTemplateResource('issueGalley.tpl'));
            return true;
        }

        return false;
    }

    /**
     * Get the URL for JQuery JS.
     *
     * @param PKPRequest $request
     *
     * @return string
     */
    private function _getJQueryUrl($request)
    {
        $min = Config::getVar('general', 'enable_minified') ? '.min' : '';
        return $request->getBaseUrl() . '/lib/pkp/lib/vendor/components/jquery/jquery' . $min . '.js';
    }

    /**
     * returns the base path for Lens JS included in this plugin.
     *
     * @param PKPRequest $request
     *
     * @return string
     */
    public function getLensPath($request)
    {
        return $request->getBaseUrl() . '/' . $this->getPluginPath() . '/lib/lens';
    }

    /**
     * Present rewritten XML.
     *
     * @param string $hookName
     * @param array $args
     */
    public function articleDownloadCallback($hookName, $args)
    {
        $article = & $args[0];
        $galley = & $args[1];
        $fileId = & $args[2];
        $request = Application::get()->getRequest();

        if (!$galley) {
            return false;
        }

        $submissionFile = $galley->getFile();
        if ($galley->getData('submissionFileId') == $fileId && in_array($submissionFile->getData('mimetype'), ['application/xml', 'text/xml']) && $galley->getData('submissionFileId') == $submissionFile->getId()) {
            if (!Hook::run('LensGalleyPlugin::articleDownload', [[$article,  &$galley, &$fileId]])) {
                $xmlContents = $this->_getXMLContents($request, $galley);
                header('Content-Type: application/xml');
                header('Content-Length: ' . strlen($xmlContents));
                header('Content-Disposition: inline');
                header('Cache-Control: private');
                header('Pragma: public');
                echo $xmlContents;
                $returner = true;
                Hook::run('LensGalleyPlugin::articleDownloadFinished', [[&$returner]]);

                $submissionFile = Repo::submissionFile()->get($galley->getData('submissionFileId'));
                $publication = Repo::publication()->get($galley->getData('publicationId'));
                $issue = null;
                if ($publication->getData('issueId')) {
                    $issue = Repo::issue()->get($publication->getData('issueId'));
                    $issue = $issue->getJournalId() == $article->getData('contextId') ? $issue : null;
                }
                event(new UsageEvent(Application::ASSOC_TYPE_SUBMISSION_FILE, $request->getContext(), $article, $galley, $submissionFile, $issue));
            }
            return true;
        }

        return false;
    }

    /**
     * Extract bilingual metadata (title, abstract, keywords) from JATS XML.
     * Supports article-title, trans-title-group, abstract, trans-abstract, kwd-group.
     *
     * @param Galley $galley
     *
     * @return array{title_es: string, title_en: string, abstract_es: string, abstract_en: string, keywords_es: array, keywords_en: array, hasTranslation: bool}
     */
    private function _extractBilingualMetadata($galley)
    {
        $result = [
            'title_es' => '',
            'title_en' => '',
            'abstract_es' => '',
            'abstract_en' => '',
            'keywords_es' => [],
            'keywords_en' => [],
            'hasTranslation' => false,
        ];

        $submissionFileId = $galley->getData('submissionFileId');
        if (!$submissionFileId) {
            return $result;
        }

        $submissionFile = Repo::submissionFile()->get($submissionFileId);
        if (!$submissionFile) {
            return $result;
        }

        $mimetype = $submissionFile->getData('mimetype');
        $isXml = $mimetype && (
            $mimetype === 'application/xml' || $mimetype === 'text/xml' ||
            strpos((string) $mimetype, 'application/xml') === 0 || strpos((string) $mimetype, 'text/xml') === 0
        );
        if (!$isXml) {
            return $result;
        }

        $fileService = Services::get('file');
        $contents = null;

        // Method 1: Use path from SubmissionFile (same as htmlArticleGalley)
        $path = $submissionFile->getData('path');
        if ($path) {
            try {
                $contents = $fileService->fs->read($path);
            } catch (\Throwable $e) {
                $contents = null;
            }
        }

        // Method 2: Fallback - get path from File table
        if ($contents === null || $contents === false) {
            $fileId = $submissionFile->getData('fileId');
            if ($fileId) {
                $file = $fileService->get($fileId);
                if ($file && isset($file->path)) {
                    $contents = $fileService->fs->read($file->path);
                }
            }
        }

        if (!$contents || !is_string($contents)) {
            return $result;
        }

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        if (!$dom->loadXML($contents)) {
            libxml_clear_errors();
            return $result;
        }

        $xpath = new \DOMXPath($dom);

        // article-title (primary)
        $articleTitleNodes = $xpath->query('//article-meta//article-title');
        if ($articleTitleNodes->length > 0) {
            $result['title_es'] = trim($articleTitleNodes->item(0)->textContent);
        }

        // trans-title (English)
        $transTitleNodes = $xpath->query('//trans-title-group[@xml:lang="en"]/trans-title');
        if ($transTitleNodes->length > 0) {
            $result['title_en'] = trim($transTitleNodes->item(0)->textContent);
            $result['hasTranslation'] = true;
        }

        // abstract (primary) - direct child of article-meta, no xml:lang
        $abstractNodes = $xpath->query('//article-meta/abstract[not(@xml:lang)]');
        if ($abstractNodes->length > 0) {
            $paragraphs = [];
            $pList = $xpath->query('.//p', $abstractNodes->item(0));
            foreach ($pList as $p) {
                $paragraphs[] = trim($p->textContent);
            }
            $result['abstract_es'] = implode("\n\n", $paragraphs);
        }

        // trans-abstract (English)
        $transAbstractNodes = $xpath->query('//trans-abstract[@xml:lang="en"]');
        if ($transAbstractNodes->length > 0) {
            $paragraphs = [];
            $pList = $xpath->query('.//p', $transAbstractNodes->item(0));
            foreach ($pList as $p) {
                $paragraphs[] = trim($p->textContent);
            }
            $result['abstract_en'] = implode("\n\n", $paragraphs);
            $result['hasTranslation'] = true;
        }

        // kwd-group Spanish
        $kwdGroupEs = $xpath->query('//kwd-group[@xml:lang="es"]');
        if ($kwdGroupEs->length > 0) {
            $kwList = $xpath->query('.//kwd', $kwdGroupEs->item(0));
            foreach ($kwList as $kwd) {
                $result['keywords_es'][] = trim($kwd->textContent);
            }
        }

        // Fallback: if no xml:lang="es", use first kwd-group (primary language)
        if (empty($result['keywords_es'])) {
            $firstKwdGroup = $xpath->query('//article-meta/kwd-group');
            if ($firstKwdGroup->length > 0 && $firstKwdGroup->item(0)->getAttribute('xml:lang') !== 'en') {
                $kwList = $xpath->query('.//kwd', $firstKwdGroup->item(0));
                foreach ($kwList as $kwd) {
                    $result['keywords_es'][] = trim($kwd->textContent);
                }
            }
        }

        // kwd-group English
        $kwdGroupEn = $xpath->query('//kwd-group[@xml:lang="en"]');
        if ($kwdGroupEn->length > 0) {
            $kwList = $xpath->query('.//kwd', $kwdGroupEn->item(0));
            foreach ($kwList as $kwd) {
                $result['keywords_en'][] = trim($kwd->textContent);
            }
            $result['hasTranslation'] = true;
        }

        libxml_clear_errors();
        return $result;
    }

    /**
     * Extract contributors (authors) with ORCID from JATS XML.
     * Parses contrib-group/contrib elements and contrib-id[@contrib-id-type="orcid"].
     *
     * @param Galley $galley
     *
     * @return array<array{name: string, orcid: string}>
     */
    private function _extractContributorsWithOrcid($galley)
    {
        $result = [];

        $submissionFileId = $galley->getData('submissionFileId');
        if (!$submissionFileId) {
            return $result;
        }

        $submissionFile = Repo::submissionFile()->get($submissionFileId);
        if (!$submissionFile) {
            return $result;
        }

        $mimetype = $submissionFile->getData('mimetype');
        $isXml = $mimetype && (
            $mimetype === 'application/xml' || $mimetype === 'text/xml' ||
            strpos((string) $mimetype, 'application/xml') === 0 || strpos((string) $mimetype, 'text/xml') === 0
        );
        if (!$isXml) {
            return $result;
        }

        $fileService = Services::get('file');
        $contents = null;

        $path = $submissionFile->getData('path');
        if ($path) {
            try {
                $contents = $fileService->fs->read($path);
            } catch (\Throwable $e) {
                $contents = null;
            }
        }

        if ($contents === null || $contents === false) {
            $fileId = $submissionFile->getData('fileId');
            if ($fileId) {
                $file = $fileService->get($fileId);
                if ($file && isset($file->path)) {
                    $contents = $fileService->fs->read($file->path);
                }
            }
        }

        if (!$contents || !is_string($contents)) {
            return $result;
        }

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        if (!$dom->loadXML($contents)) {
            libxml_clear_errors();
            return $result;
        }

        $xpath = new \DOMXPath($dom);
        $contribNodes = $xpath->query('//contrib-group/contrib[@contrib-type="author"]');
        if ($contribNodes->length === 0) {
            $contribNodes = $xpath->query('//contrib-group/contrib');
        }

        foreach ($contribNodes as $contrib) {
            $nameParts = [];
            $givenNamesNode = $xpath->query('.//name/given-names', $contrib)->item(0);
            $surnameNode = $xpath->query('.//name/surname', $contrib)->item(0);
            if ($givenNamesNode) {
                $nameParts[] = trim($givenNamesNode->textContent);
            }
            if ($surnameNode) {
                $nameParts[] = trim($surnameNode->textContent);
            }
            $name = implode(' ', $nameParts);
            if ($name === '') {
                $nameNode = $xpath->query('.//name', $contrib)->item(0);
                if ($nameNode) {
                    $name = trim($nameNode->textContent);
                }
            }

            $orcid = '';
            $orcidNode = $xpath->query(".//contrib-id[@contrib-id-type='orcid']", $contrib)->item(0);
            if ($orcidNode) {
                $orcid = trim($orcidNode->textContent);
            }

            $result[] = [
                'name' => $name,
                'orcid' => $orcid,
            ];
        }

        libxml_clear_errors();
        return $result;
    }

    /**
     * Return string containing the contents of the XML file.
     * This function performs any necessary filtering, like image URL replacement.
     *
     * @param Request $request
     * @param Galley $galley
     *
     * @return string
     */
    public function _getXMLContents($request, $galley)
    {
        $journal = $request->getJournal();
        $submissionFile = $galley->getFile();
        $fileService = Services::get('file');
        $file = $fileService->get($submissionFile->getData('fileId'));
        $contents = $fileService->fs->read($file->path);

        // Replace media file references
        $embeddableFiles = Repo::submissionFile()
            ->getCollector()
            ->filterByAssoc(
                Application::ASSOC_TYPE_SUBMISSION_FILE,
                [$submissionFile->getId()]
            )
            ->filterByFileStages([SubmissionFile::SUBMISSION_FILE_DEPENDENT])
            ->includeDependentFiles()
            ->getMany();

        // Initialize publication and article references before the loop
        // to ensure they are available even when there are no embeddable files
        $referredPublication = Repo::publication()->get($galley->getData('publicationId'));
        $referredArticle = $referredPublication ? Repo::submission()->get($referredPublication->getData('submissionId')) : null;

        foreach ($embeddableFiles as $embeddableFile) {
            // Ensure that the $referredArticle object refers to the article we want
            if (!$referredArticle || !$referredPublication || $referredPublication->getData('submissionId') != $referredArticle->getId() || $referredPublication->getId() != $galley->getData('publicationId')) {
                $referredPublication = Repo::publication()->get($galley->getData('publicationId'));
                $referredArticle = Repo::submission()->get($referredPublication->getData('submissionId'));
            }

            $params = [];

            if ($embeddableFile->getData('mimetype') == 'text/plain' || $embeddableFile->getData('mimetype') == 'text/css') {
                $params['inline'] = 'true';
            }

            $fileUrl = $request->url(null, 'article', 'download', [$referredArticle->getBestId(), 'version', $galley->getData('publicationId'), $galley->getBestGalleyId(), $embeddableFile->getId(), $embeddableFile->getLocalizedData('name')], $params);
            $pattern = preg_quote(rawurlencode($embeddableFile->getLocalizedData('name')), '/');
            $contents = preg_replace(
                $pattern = '/([Ss][Rr][Cc]|[Hh][Rr][Ee][Ff]|[Dd][Aa][Tt][Aa])\s*=\s*"([^"]*' . $pattern . ')"/',
                '\1="' . $fileUrl . '"',
                $contents
            );
            if ($contents === null) {
                error_log('PREG error in ' . __FILE__ . ' line ' . __LINE__ . ': ' . preg_last_error());
            }
        }

        // Perform replacement for ojs://... URLs
        $contents = preg_replace_callback(
            '/(<[^<>]*")[Oo][Jj][Ss]:\/\/([^"]+)("[^<>]*>)/',
            [$this, '_handleOjsUrl'],
            $contents
        );
        if ($contents === null) {
            error_log('PREG error in ' . __FILE__ . ' line ' . __LINE__ . ': ' . preg_last_error());
        }

        // Perform variable replacement for journal, issue, site info
        $issue = Repo::issue()->getBySubmissionId($referredPublication->getData('submissionId'));

        $journal = $request->getJournal();
        $site = $request->getSite();

        $paramArray = [
            'issueTitle' => $issue ? $issue->getIssueIdentification() : __('editor.article.scheduleForPublication.toBeAssigned'),
            'journalTitle' => $journal->getLocalizedName(),
            'siteTitle' => $site->getLocalizedTitle(),
            'currentUrl' => $request->getRequestUrl(),
        ];

        foreach ($paramArray as $key => $value) {
            $contents = str_replace('{$' . $key . '}', $value, $contents);
        }

        return $contents;
    }

    public function _handleOjsUrl($matchArray)
    {
        $request = Application::get()->getRequest();
        $url = $matchArray[2];
        $anchor = null;
        if (($i = strpos($url, '#')) !== false) {
            $anchor = substr($url, $i + 1);
            $url = substr($url, 0, $i);
        }
        $urlParts = explode('/', $url);
        if (isset($urlParts[0])) {
            switch (strtolower_codesafe($urlParts[0])) {
                case 'journal':
                    $url = $request->url(
                        $urlParts[1] ?? $request->getRouter()->getRequestedContextPath($request),
                        null,
                        null,
                        null,
                        null,
                        $anchor
                    );
                    break;
                case 'article':
                    if (isset($urlParts[1])) {
                        $url = $request->url(
                            null,
                            'article',
                            'view',
                            $urlParts[1],
                            null,
                            $anchor
                        );
                    }
                    break;
                case 'issue':
                    if (isset($urlParts[1])) {
                        $url = $request->url(
                            null,
                            'issue',
                            'view',
                            $urlParts[1],
                            null,
                            $anchor
                        );
                    } else {
                        $url = $request->url(
                            null,
                            'issue',
                            'current',
                            null,
                            null,
                            $anchor
                        );
                    }
                    break;
                case 'sitepublic':
                    array_shift($urlParts);
                    $publicFileManager = new PublicFileManager();
                    $url = $request->getBaseUrl() . '/' . $publicFileManager->getSiteFilesPath() . '/' . implode('/', $urlParts) . ($anchor ? '#' . $anchor : '');
                    break;
                case 'public':
                    array_shift($urlParts);
                    $journal = $request->getJournal();
                    $publicFileManager = new PublicFileManager();
                    $url = $request->getBaseUrl() . '/' . $publicFileManager->getContextFilesPath($journal->getId()) . '/' . implode('/', $urlParts) . ($anchor ? '#' . $anchor : '');
                    break;
            }
        }
        return $matchArray[1] . $url . $matchArray[3];
    }
}
