{**
 * plugins/generic/competingInterests/templates/submissionReviewCompetingInterests.tpl
 *
 * Copyright (c) 2014-2022 Simon Fraser University
 * Copyright (c) 2003-2022 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * The template to review the competing interests data in the submission wizard
 * before completing the submission
 *}

<input type="hidden" class="primary_locale" value="{$primaryLocale}">
<input type="hidden" class="none_provided" value="{$noneProvided}">
{foreach $competingInterestsLocales as $localeName => $localeCode}
    <div class="submissionWizard__reviewPanel">
        <input type="hidden" class="error_message" value="{$errorMessage}">
        <input type="hidden" class="competing_interests_not_required" value="{$competingInterestsNotRequired}">
        <input type="hidden" class="competing_interests_locale" value="{$competingInterestsLocale}">
        <input type="hidden" class="competing_interests_key" value="{$localeCode}">

        <div class="submissionWizard__reviewPanel__header">
            <h3 id="review-competing_interests">
                {translate key="manager.submissions.competingInterests.title"} ({$localeName})
            </h3>
            <pkp-button
                    aria-describedby="review-competing_interests"
                    class="submissionWizard__reviewPanel__edit"
                    @click="openStep('details')"
            >
                {translate key="common.edit"}
            </pkp-button>
        </div>
        <div class="submissionWizard__reviewPanel__body submissionWizard__reviewPanel__body--editors competingInterests-{$localeCode}">
            {if $showErrorMessage && $primaryLocale === $localeCode}
                <div class="submissionWizard__reviewPanel__item__value">
                    <div class="pkpNotification submissionWizard__reviewEmptyWarning pkpNotification--warning"><span aria-hidden="true" class="fa fa-exclamation-triangle pkpIcon--inline"></span>
                        {$errorMessage}
                    </div>
                </div>
            {elseif !empty($competingInterests[$localeCode])}
                <div class="submissionWizard__reviewPanel__item">
                    <div class="submissionWizard__reviewPanel__item__value">
                        {$competingInterests[$localeCode]}
                    </div>
                </div>
            {else}
                <div class="submissionWizard__reviewPanel__item">
                    <div class="submissionWizard__reviewPanel__item__value">
                        {translate key="common.noneProvided"}
                    </div>
                </div>
            {/if}
        </div>
    </div>
{/foreach}


