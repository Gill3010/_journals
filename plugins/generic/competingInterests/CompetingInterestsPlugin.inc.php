<?php

/**
 * @file plugins/generic/competingInterests/CompetingInterestsPlugin.inc.php
 *
 * Copyright (c) 2014-2019 Simon Fraser University
 * Copyright (c) 2003-2019 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @class CompetingInterestsPlugin
 * @ingroup plugins_generic_CompetingInterestsPlugin
 *
 * @brief CompetingInterests plugin class
 */

import('lib.pkp.classes.plugins.GenericPlugin');

use APP\facades\Repo;
use \PKP\components\forms\FieldRichTextarea;
use PKP\form\validation\FormValidatorLocale;
use APP\pages\submission\SubmissionHandler;
use Illuminate\Support\Facades\DB;
use PKP\plugins\Hook;
use PKP\facades\Locale;

class CompetingInterestsPlugin extends GenericPlugin {
    /**
     * @copydoc Plugin::register()
     */
    function register($category, $path, $mainContextId = null) {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && $this->getEnabled($mainContextId)) {
            $this->import('CompetingInterestsDAO');
            $competingInterestsDao = new CompetingInterestsDAO();
            // Hooks for section options
            DAORegistry::registerDAO('CompetingInterestsDAO', $competingInterestsDao);
            Hook::add('TemplateResource::getFilename', [$this, '_overridePluginTemplates']);
            Hook::add('sectiondao::getAdditionalFieldNames', [$this, 'addSectionDAOFieldNames']);
            Hook::add('sectionform::initdata', [$this, 'initDataSectionFormFields']);
            Hook::add('sectionform::readuservars', [$this, 'readSectionFormFields']);
            Hook::add('sectionform::execute', [$this, 'executeSectionFormFields']);

            // Hooks to extend quick submit plugin form
            Hook::add('quicksubmitform::display', [$this, 'metadataInitData']);
            Hook::add('quicksubmitform::readuservars', [$this, 'metadataReadUserVars']);
            Hook::add('quicksubmitform::execute', [$this, 'quickSubmitExecute']);

            // Use a hook to extend the publication entity's schema
            Hook::add('Schema::get::publication', [$this, 'addToSchema']);
            Hook::add('Form::config::before', [$this, 'addToForm']);

            // Use a hook to extend the journal entity's schema
            Hook::add('Schema::get::context', [$this, 'addToContextSchema']);
            Hook::add('Form::config::before', [$this, 'addToAuthorGuidelinesForm']);

            //3.4 Submission journey
            Hook::add('Template::SubmissionWizard::Section::Review', [$this, 'addToSubmissionWizardReviewTemplate']);
            Hook::add('Template::SubmissionWizard::Section', [$this, 'addToSubmissionWizardTemplate']);
            Hook::add('TemplateManager::display', [$this, 'addToSubmissionWizardSteps']);
            Hook::add('Submission::validateSubmit', [$this, 'validateSubmit']);
        }
        return $success;
    }

    /****************/
    /**** Plugin ****/
    /****************/
    function _overridePluginTemplates($hookName, $args) {
        Parent::_overridePluginTemplates($hookName, $args);

        $filePath  =& $args[0];
        $quickSubmitCheckPath = 'plugins/importexport/quickSubmit/templates/index.tpl';
        $overriddenFilePath = 'templates/plugins/importexport/quicksubmit/templates/index.tpl';
        $fullPath = sprintf('%s/%s', $this->getPluginPath(), $overriddenFilePath);

        if (($filePath == $quickSubmitCheckPath) && file_exists($fullPath)) {
            $filePath = $fullPath;
            $templateMgr = TemplateManager::getManager();
            $templateMgr->assign([
                'pageTitle' => __('plugins.importexport.quickSubmit.displayName'),
            ]);
        }

        return false;
    }

    /**
    * @copydoc Plugin::isSitePlugin()
    */
    function isSitePlugin() {
        // This is a site-wide plugin.
        return true;
    }

    /**
     * @copydoc Plugin::getDisplayName()
     * Get the plugin name
     */
    function getDisplayName() {
        return __('plugins.generic.competingInterests.displayName');
    }

    /**
     * @copydoc Plugin::getDescription()
     * Get the description
     */
    function getDescription() {
        return __('plugins.generic.competingInterests.description');
    }

    /**
     * @copydoc Plugin::getInstallSitePluginSettingsFile()
     * get the plugin settings
     */
    function getInstallSitePluginSettingsFile() {
        return $this->getPluginPath() . '/settings.xml';
    }


    /**
     * Return the location of the plugin's CSS file
     *
     * @return string
     */
    function getStyleSheet() {
        return $this->getPluginPath() . '/css/competingInterests.css';
    }

    /******************************/
    /**** Publication Metadata ****/
    /******************************/

    /**
    * Extend the Publication entity's schema with an competingInterests property
    */
    public function addToSchema($hookName, $args) {

        $schema = $args[0];
        $schema->properties->competingInterests = (object)[
            'type' => 'string',
            'multilingual' => true,
            'validation' => ['nullable'],
        ];
    }

    /**
    * Extend the Publication form to add an competingInterests input field
    */
    public function addtoForm($hookName, $form) {

        // Only modify the metadata form
        if (!defined('FORM_METADATA') || $form->id !== FORM_METADATA) {
            return;
        }
        // get the Publication Id
        $actionArr = explode('/',$form->action);
        $publicationId = end($actionArr);

        // get the section settings
        $sectionDao = DAORegistry::getDAO('CompetingInterestsDAO');
        $section    = $sectionDao->getByPublicationId($publicationId);
        $competingInterestsNotRequired = $section->setting_value;
        $publication = Repo::publication()->get($publicationId);

        // Add a field to the form
        $form->addField(new FieldRichTextarea('competingInterests', [
            'label' => __('manager.submissions.competingInterests.title'),
            'isMultilingual' => true,
            'isRequired' => !$competingInterestsNotRequired,
            'value' => $publication->getData('competingInterests'),
        ]),[FIELD_POSITION_BEFORE,'keywords']);
        $form->fields[1]->init['convert_urls'] = false;
    }

    /***********************************/
    /**** Workflow author guidelines ****/
    /***********************************/

    /**
    * Extend journal entity's schema with an competingInterests property
    */
    public function addToContextSchema($hookName, $args) {

        $schema = $args[0];
        $schema->properties->competingInterestsPolicy = (object)[
            'type' => 'string',
            'multilingual' => true,
            'validation' => ['nullable'],
            'defaultLocaleKey' => "plugins.generic.competingInterestsPolicy.default",
        ];
    }

    /**
    * Extend author guidelines form to add competing interests policy
    */
    public function addToAuthorGuidelinesForm($hookName, $form) {

        if ($form->id !== 'submissionGuidanceSettings') {
            return;
        }

        $request = Application::get()->getRequest();
        $context = $request->getContext();
        if (!$context) {
            return;
        }

        $dispatcher = $request->getDispatcher();
        $imageUploadUrl = $dispatcher->url($request, ROUTE_API, $context->getPath(), '_uploadPublicFile');
        $locale = Locale::getLocale();
        $competingInterestsPolicy = $context->getData('competingInterestsPolicy');
        if (!$competingInterestsPolicy) {
            $value = [$locale => __('plugins.generic.competingInterests.default')];
            $context->updateSetting('competingInterestsPolicy', $value);
            $competingInterestsPolicy = $value;
        }

        // Add competing interests policy field
        $form->addField(new FieldRichTextarea('competingInterestsPolicy', [
                        'label' => __('manager.setup.competingInterestsPolicy'),
                        'isMultilingual' => true,
                        'groupId' => 'keyInfo',
                        'toolbar' => 'bold italic superscript subscript | link | blockquote bullist numlist | image | code',
                        'plugins' => 'paste,link,lists,image,code',
                        'uploadUrl' => $imageUploadUrl,
                        'value' => $competingInterestsPolicy,
        ]));
        $form->fields[2]->init['convert_urls'] = false;
    }


    /************************/
    /**** Section option ****/
    /************************/

    /**
     * Add section settings to SectionDAO
     *
     * @param $hookName string
     * @param $args array
     *
     */
    public function addSectionDAOFieldNames($hookName, $args) {
        //add the new field name to the form
        $fields   =& $args[1];
        $fields[] = 'competingInterestsNotRequired';
    }

    /**
     * Initialize data when form is first loaded
     *
     * @param $hookName string
     * @param $args array [
     *      @option SectionForm
     * ]
     */
    public function initDataSectionFormFields($hookName, $args) {
        // initiating the new section option value
        // get the current form values
        $form = $args[0];

        // get the context id
        $request   = PKPApplication::get()->getRequest();
        $sectionId = $form->getSectionId();

        if ($sectionId) {
            // get the current section option value from db
            $section = Repo::section()->get($sectionId);
            if($section) {
                $competingInterestsNotRequired = DB::table('section_settings')->select('setting_value')->where([
                    'section_id' => $section->getId(),
                    'setting_name' => 'competingInterestsNotRequired'
                ])->first()?->setting_value;

                $form->setData('competingInterestsNotRequired', $competingInterestsNotRequired);
            }
        }

        $templateMgr = TemplateManager::getManager($request);

        $templateMgr->assign('competingInterestsPluginEnabled',true);
    }

    /**
     * Read user input from additional fields in the section editing form
     *
     * @param $hookName string `sectionform::readUserVars`
     * @param $args array [
     *      @option SectionForm
     * ]
     */
    public function readSectionFormFields($hookName, $args) {
        // add the new section option value to the current form
        $sectionForm =& $args[0];
        $request = PKPApplication::get()->getRequest();
        $competingInterestsNotRequired = $request->getUserVar('competingInterestsNotRequired');
        $sectionForm->setData('competingInterestsNotRequired', $competingInterestsNotRequired);
    }

    /**
     * Save additional fields in the section editing form
     *
     * @param $hookName string
     * @param $args array
     *
     */
    public function executeSectionFormFields($hookName, $args) {
        // submitting the form
        // get the current form values
        $sectionForm = $args[0];

        // get the new section option value
        $competingInterestsNotRequired = $sectionForm->getData('competingInterestsNotRequired') ? $sectionForm->getData('competingInterestsNotRequired') :0;

        // get the section option value from db
        $section = Repo::section()->get($sectionForm->getSectionId());
        // add the new value to section option value
        $section->setData('competingInterestsNotRequired', $competingInterestsNotRequired);

        Repo::section()->dao->update($section);

        DB::table('section_settings')->updateOrInsert(
            ['section_id' => $section->getId(), 'setting_name' => 'competingInterestsNotRequired'],
            ['setting_value' => $section->getData('competingInterestsNotRequired')]
        );
    }

    /*******************************/
    /***** Submission Metadata *****/
    /*******************************/

    /**
     * Init Competing Interests value
     *
     * @param $hookName string
     * @param $params array
     *
     */
    function metadataInitData($hookName, $params) {
        // initiating Competing Interests value
        // get the current form values
        $form =& $params[0];
        $request = PKPApplication::get()->getRequest();
        // get the template
        $templateMgr = TemplateManager::getManager($request);

        if ($hookName == 'quicksubmitform::display') {
            $sectionDao = Repo::section()->dao;
            $competingInterestsRequired = false;
            $competingInterests = null;

            if ($sectionId = $form->getData('sectionId')) {
                $section = $sectionDao->get($sectionId);
                $competingInterestsNotRequired = (bool) DB::table('section_settings')->select('setting_value')->where([
                    'section_id' => $section->getId(),
                    'setting_name' => 'competingInterestsNotRequired'
                ])->first()?->setting_value;

                $competingInterestsRequired = !$competingInterestsNotRequired;
                $data = $form->_data;
                $data['competingInterests'][Locale::getLocale()] = $request->getUserVar('competingInterests') ?: '';
                $competingInterests = $data['competingInterests'];
                $form->_data = $data;

                if ($competingInterestsRequired) {
                    $form->addCheck(new FormValidatorLocale($form,'competingInterests','required','manager.submissions.competingInterests.error'));
                }
            }

            $context = $request->getContext();
            $competingInterestsPolicy = $context->getLocalizedData('competingInterestsPolicy');

            $templateVars = [
                'competingInterests' => $competingInterests[Locale::getLocale()] ?: '',
                'competingInterestsRequired' => $competingInterestsRequired,
                'competingInterestsTitle' => __('manager.submissions.competingInterests.title'),
                'competingInterestsHelp' => __('manager.submissions.competingInterests.description'),
                'competingInterestsPolicy' => $competingInterestsPolicy ?: __('plugins.generic.competingInterests.default'),
                'competingInterestsPolicyTitle' => __('manager.setup.competingInterestsPolicy'),
                'ok' => __('common.ok')
            ];

            $templateVarsJson = json_encode($templateVars);

            echo "<script>let competingInterestsData = {$templateVarsJson};</script>";

            $templateMgr->addJavaScript(
                'competing-interests-quicksubmit',
                $request->getBaseUrl() . '/' . $this->getPluginPath() . '/js/CompetingInterestsQuicksubmit.js',
                [
                    'contexts' => 'backend',
                    'priority' => TemplateManager::STYLE_SEQUENCE_LATE,
                ]
            );

            $templateMgr->addStyleSheet(
                'competingInterests',
                $request->getBaseUrl() . '/' . $this->getStyleSheet(),
                [
                    'contexts' => ['backend']
                ]
            );
        }

        return false;
    }

    /**
     * Get Competing Interests field value from the form
     *
     * @param $hookName string
     * @param $params array
     *
     */
    function metadataReadUserVars($hookName, $params) {
        // get the template
        $request = PKPApplication::get()->getRequest();
        $templateMgr = TemplateManager::getManager($request);
        $context = $request->getContext();
        // get the form values
        $form = $params[0];
        // add the new field values to the user variables
        $userVars =& $params[1];

        $requestVars = $request->getUserVars();
        $sectionId = $requestVars['sectionId'];

        $section = Repo::section()->get($sectionId);

        $competingInterestsNotRequired = false;
        if ($section) {
            $competingInterestsNotRequired = DB::table('section_settings')->select('setting_value')->where([
                'section_id' => $section->getId(),
                'setting_name' => 'competingInterestsNotRequired'
            ])->first()?->setting_value;
        }
        $templateMgr->assign('competingInterestsRequired', !$competingInterestsNotRequired);

        if ($competingInterestsNotRequired) {
            $competingInterestsRequired = 'optional';
        } else {
            $competingInterestsRequired = 'required';
            $data = $form->_data;
            $data['competingInterests'][Locale::getLocale()] = $request->getUserVar('competingInterests');
            $form->_data = $data;
        }

        $form->addCheck(new FormValidatorLocale($form,'competingInterests', $competingInterestsRequired,'manager.submissions.competingInterests.error'));

        return false;
    }

    /*******************************/
    /***** quickSubmit Plugin ******/
    /*******************************/

    /**
     * Set competingInterests value via quickSubmit plugin
     *
     * @param $hookName string
     * @param $params array
     *
     */
    function quickSubmitExecute($hookName, $params) {
        // submitting the form with the new Competing Interests value
        // via quickSubmit plugin
        $request = PKPApplication::get()->getRequest();
        $form = $params[1];
        $pubId = $form->getData('currentPublicationId');
        $competingInterestsDao = DAORegistry::getDAO('CompetingInterestsDAO');
        $competingInterestsDao->replaceCompetingInterests($pubId, Locale::getLocale(), $request->getUserVar('competingInterests'));

        return false;
    }

    /**
     * Add competing interests section to the details step of the submission wizard
     */
    function addToSubmissionWizardSteps($hookName, $params) {
        $request = Application::get()->getRequest();

        if ($request->getRequestedPage() !== 'submission') {
            return;
        }

        if ($request->getRequestedOp() === 'saved') {
            return;
        }

        $submission = $request
            ->getRouter()
            ->getHandler()
            ->getAuthorizedContextObject(Application::ASSOC_TYPE_SUBMISSION);

        if (!$submission || !$submission->getData('submissionProgress')) {
            return;
        }

        /** @var TemplateManager $templateMgr */
        $templateMgr = $params[0];

        $publication = $submission->getCurrentPublication();
        $sectionId = $publication->getData('sectionId');

        $competingInterestsNotRequired = (bool) DB::table('section_settings')->select('setting_value')->where([
            'section_id' => $sectionId,
            'setting_name' => 'competingInterestsNotRequired'
        ])->first()?->setting_value;

        $competingInterests = $publication->getData('competingInterests');

        $competingInterestsRequired = !$competingInterestsNotRequired;
        $action = $request->getIndexUrl() . '/' . $request->getContext()->getPath() . '/api/v1/submissions/' . $submission->getId() . '/publications/' . $publication->getId();
        $steps = $templateMgr->getState('steps');
        $steps = array_map(function($step) use ($competingInterestsRequired, $action, $competingInterests) {
            if ($step['id'] === 'details') {
                $locales = Locale::getSupportedFormLocales();
                $primaryLocale = Locale::getLocale();
                $localesFormatted[] = [
                    'key' => $primaryLocale,
                    'label' => $locales[$primaryLocale],
                ];
                $otherLocaleKeys = [];
                foreach($locales as $key => $locale) {
                    if($key !== $primaryLocale) {
                        $localesFormatted[] = [
                            'key' => $key,
                            'label'=> $locale,
                        ];
                        $otherLocaleKeys[$key] = '';
                    }
                }

                $competingInterestsInit = [
                    $primaryLocale => '',
                    $otherLocaleKeys,
                ];

                $competingInterests = $competingInterests ?: $competingInterestsInit;

                $step['sections'][] = [
                    'id' => 'competingInterests',
                    'name' => __('manager.submissions.competingInterests.title'),
                    'description' => __('manager.submissions.competingInterests.description'),
                    'type' => SubmissionHandler::SECTION_TYPE_FORM,
                    'form' => [
                        'id' => 'competingInterests',
                        'method' => 'PUT',
                        'action' => $action,
                        'fields' => [
                            [
                                'name' => 'competingInterests',
                                'component' => 'field-textarea',
                                'label' => __('manager.submissions.competingInterests.title'),
                                'groupId' => 'default',
                                'isRequired' => $competingInterestsRequired,
                                'isMultilingual' => true,
                                'value' => $competingInterests,
                                'i18nFormattingLabel' => "Formatting",
                                'toolbar' => 'formatgroup',
                                'plugins' => 'paste',
                                'size' => 'oneline',
                            ],
                        ],
                        'groups' => [
                            ['id' => 'default', 'pageId' => 'default'],
                        ],
                        'hiddenFields' => [],
                        'pages' => [
                            ['id' => 'default'],
                        ],
                        'primaryLocale' => $primaryLocale,
                        'visibleLocales' => [$primaryLocale],
                        'supportedFormLocales' => $localesFormatted,
                        'errors' => [],
                    ],
                ];
            }
            return $step;
        }, $steps);

        $templateMgr->setState([
            'steps' => $steps,
        ]);

        $templateMgr->addJavaScript(
            'competing-interests',
            $request->getBaseUrl() . '/' . $this->getPluginPath() . '/js/CompetingInterests.js',
            [
                'contexts' => 'backend',
                'priority' => TemplateManager::STYLE_SEQUENCE_LATE,
            ]
        );

        $templateMgr->addStyleSheet(
            'competingInterests',
            $request->getBaseUrl() . '/' . $this->getStyleSheet(),
            [
                'contexts' => 'backend'
            ]
        );

        return false;
    }

    /**
     * Insert competing interests policy to the submission steps
     */
    function addToSubmissionWizardTemplate($hookName, $params) {
        $smarty = $params[1];
        $output =& $params[2];
        $request = PKPApplication::get()->getRequest();
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('competingInterestsPolicy', __('plugins.generic.competingInterestsPolicy.default'));

        $output .= sprintf(
            '<template v-else-if="section.id === \'competingInterests\'">%s</template>',
            $smarty->fetch($this->getTemplateResource('competingInterests.tpl'))
        );

        return false;
    }

    /**
     * Insert template to review the competing interests data in the submission wizard
     * before completing the submission
     */
    function addToSubmissionWizardReviewTemplate($hookName, $params) {
        $submission = $params[0]['submission']; /** @var Submission $submission */
        $publication = $submission->getCurrentPublication();
        $competingInterests = $publication->getData('competingInterests');

        $step = $params[0]['step']; /** @var string $step */
        $templateMgr = $params[1]; /** @var TemplateManager $templateMgr */

        $competingInterestsNotRequired = (bool) DB::table('section_settings')->select('setting_value')->where([
            'section_id' => $publication->getData('sectionId'),
            'setting_name' => 'competingInterestsNotRequired'
        ])->first()?->setting_value;

        $showErrorMessage = false;
        if (!$competingInterests && !$competingInterestsNotRequired) {
            $showErrorMessage = true;
        }

        $localesFormatted = [];
        foreach(Locale::getSupportedFormLocales() as $key => $locale) {
            $localesFormatted[$locale] = $key;
        }

        $templateMgr->assign([
            'competingInterests' => $competingInterests,
            'showErrorMessage' => $showErrorMessage,
            'errorMessage' => __('plugins.generic.competingInterests.errorMessage'),
            'competingInterestsNotRequired' => $competingInterestsNotRequired,
            'competingInterestsLocales' => $localesFormatted,
            'primaryLocale' => Locale::getLocale(),
            'noneProvided' => __('common.noneProvided'),
        ]);

        $output =& $params[2];

        if ($step === 'editors') {
            $output .= $templateMgr->fetch($this->getTemplateResource('submissionReviewCompetingInterests.tpl'));
        }

        return false;
    }

    function validateSubmit($hookName, $params) {
        $locale = Locale::getLocale();
        $publication = $params[1]->_data['publications']->first();
        $competingInterests = $publication->getData('competingInterests', $locale);
        $errors =& $params[0];
        $competingInterestsNotRequired = DB::table('section_settings')->select('setting_value')->where([
            'section_id' => $publication->getData('sectionId'),
            'setting_name' => 'competingInterestsNotRequired'
        ])->first()?->setting_value;

        if (!$competingInterests && !$competingInterestsNotRequired) {
            $errors['competingInterests'] = [$locale => [__('plugins.generic.competingInterests.required')]];
        }

        return false;
    }
}

