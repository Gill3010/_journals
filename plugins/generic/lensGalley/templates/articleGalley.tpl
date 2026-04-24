{**
 * plugins/generic/lensGalley/articleGalley.tpl
 *
 * Copyright (c) 2014-2021 Simon Fraser University
 * Copyright (c) 2003-2021 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * Embedded viewing of a JATS XML galley.
 * Bilingual metadata (ES/EN) when trans-title, trans-abstract, kwd-group present.
 *}
{include file="frontend/components/header.tpl" pageTitleTranslated=$article->getLocalizedTitle()|escape}

<div class="page">
	{if $bilingualJson}
		<script>window.__lensBilingual = {$bilingualJson nofilter};</script>
	{/if}

	{capture assign="xmlUrl"}{strip}
		{if $isLatestPublication}
			{url op="download" path=$bestId|to_array:$galley->getBestGalleyId($currentJournal):$galleyFile->getId() escape=false}
		{else}
			{url op="download" path=$bestId|to_array:'version':$galleyPublication->getId():$galley->getBestGalleyId($currentJournal):$galleyFile->getId() escape=false}
		{/if}
	{/strip}{/capture}
	{include file=$displayTemplatePath xmlUrl=$xmlUrl bilingualJson=$bilingualJson}
</div>

{include file="frontend/components/footer.tpl"}
