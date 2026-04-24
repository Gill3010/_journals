{**
 * templates/frontend/pages/indexSite.tpl
 *
 * Copyright (c) 2014-2024 Simon Fraser University
 * Copyright (c) 2003-2024 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * Site index.
 *
 *}
{include file="frontend/components/header.tpl"}

<div id="main-site" class="page_index_site">

	{if $about}
		<div class="about_site">
			{$about|nl2br}
		</div>
	{/if}

	<div class="journals-editors-layout">
		<div class="journals-wrapper">
		
			{* --- SECCIÓN BÚSQUEDA GLOBAL --- *}
			<div class="site-search-section" style="padding: 50px 0; text-align: center; animation: searchFadeInUp 1s ease-out;">
				<style>
					@keyframes searchFadeInUp {
						from { opacity: 0; transform: translateY(30px); }
						to { opacity: 1; transform: translateY(0); }
					}
					.site-search-section {
						animation: searchFadeInUp 1s ease-out;
					}
					.search-title {
						font-size: 28px;
						font-weight: 600;
						color: #2c3e50;
						margin-bottom: 20px;
						letter-spacing: 0.5px;
					}
					.search-subtitle {
						font-size: 15px;
						color: #7f8c8d;
						margin-bottom: 30px;
						font-weight: 400;
					}
					.global-search-form .input-group {
						background: #fff;
						box-shadow: 0 4px 20px rgba(0,0,0,0.08);
						border-radius: 30px;
						border: 1px solid rgba(0,0,0,0.08);
						padding: 0;
						margin: 0 auto;
						display: flex;
						align-items: stretch;
						overflow: hidden;
						max-width: 700px;
						transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
					}
					.global-search-form .input-group:hover,
					.global-search-form .input-group:focus-within {
						box-shadow: 0 8px 30px rgba(0,0,0,0.12);
						transform: translateY(-2px);
					}
					.global-search-form .form-control {
						border: none !important;
						box-shadow: none !important;
						background: transparent !important;
						height: 60px;
						font-size: 17px;
						padding-left: 35px;
						color: #333;
						flex-grow: 1;
						margin: 0;
					}
					.global-search-form .form-control::placeholder {
						color: #999;
					}
					.global-search-form .input-group-btn {
						padding: 0;
						margin: 0;
						width: auto;
						display: flex;
					}
					.global-search-form .input-group-btn .btn {
						border: none !important;
						border-radius: 0 !important;
						height: 100%;
						padding: 0 40px;
						margin: 0 !important;
						text-transform: uppercase;
						font-weight: 700;
						letter-spacing: 1.2px;
						font-size: 14px;
						transition: background 0.3s ease;
						display: flex;
						align-items: center;
						justify-content: center;
					}
					.global-search-form .input-group-btn .btn:hover {
						background-color: #00acc1 !important;
						color: #0a2d4d !important;
					}
					@media (max-width: 768px) {
						.site-search-section {
							padding: 30px 15px !important;
						}
						.search-title {
							font-size: 22px;
							margin-bottom: 15px;
						}
						.search-subtitle {
							font-size: 13px;
							margin-bottom: 20px;
						}
						.global-search-form .input-group {
							max-width: 100%;
						}
						.global-search-form .form-control {
							height: 50px;
							font-size: 15px;
							padding-left: 25px;
						}
						.global-search-form .input-group-btn .btn {
							padding: 0 20px !important;
							min-width: 60px;
							display: flex !important;
							align-items: center !important;
							justify-content: center !important;
						}
						/* Ocultar solo el texto del botón, no el ícono */
						.global-search-form .btn .hidden-xs {
							display: none !important;
						}
						/* Asegurar que el ícono sea visible con estilos explícitos */
						.global-search-form .btn .fa-search {
							display: inline-block !important;
							font-size: 22px !important;
							color: #fff !important;
							opacity: 1 !important;
							visibility: visible !important;
							width: auto !important;
							height: auto !important;
							line-height: 1 !important;
						}
						.global-search-form .btn i {
							margin: 0 !important;
						}
					}
				</style>
				
				<h2 class="search-title">Buscar en todas las revistas</h2>
				<p class="search-subtitle">Explora artículos, autores y publicaciones científicas</p>
				
				<form class="form-inline global-search-form" method="get" action="{url page="search"}">
					<div class="input-group">
						<input type="text" id="query" name="query" class="form-control" placeholder="Buscar artículos, autores, palabras clave..." required>
						<span class="input-group-btn">
							<button class="btn btn-primary" type="submit">
								<span class="search-icon-mobile visible-xs" style="font-size: 24px;">🔍</span>
								<i class="fa fa-search hidden-xs"></i><span class="hidden-xs"> {translate key="common.search"}</span>
							</button>
						</span>
					</div>
				</form>
			</div>
			{* --- FIN SECCIÓN BÚSQUEDA GLOBAL --- *}

			{* --- SECCIÓN REVISTAS DE IMPACTO --- *}
			{include file="frontend/components/impactJournals.tpl"}
			{* --- FIN SECCIÓN REVISTAS DE IMPACTO --- *}

			<div class="journals specialized-journals">
				<div class="page-header">
					<h2>
						{translate key="context.contexts"}
					</h2>
				</div>

				{if !count($journals)}
					<div class="no_journals">
						{translate key="site.noJournals"}
					</div>

			{else}
				<ul class="media-list">
					{foreach from=$journals item=journal}
						{* Obtener el acronym y convertir a minúsculas para comparación *}
						{assign var="journalAcronym" value=$journal->getLocalizedAcronym()|default:''}
						{assign var="acronymLower" value=$journalAcronym|lower}
						
						{* Verificar si NO es revista de convenio usando regex *}
						{assign var="hasConv" value=$acronymLower|regex_replace:"/.*conv.*/":"MATCH"}
						{assign var="hasConvenio" value=$acronymLower|regex_replace:"/.*convenio.*/":"MATCH"}
						{assign var="isConvenio" value=false}
						{if $hasConv == "MATCH" || $hasConvenio == "MATCH"}
							{assign var="isConvenio" value=true}
						{/if}
						
						{* Solo mostrar si NO es revista de convenio *}
						{if !$isConvenio}
							{capture assign="url"}{url journal=$journal->getPath()}{/capture}
							{assign var="thumb" value=$journal->getLocalizedData('journalThumbnail')}
							{assign var="description" value=$journal->getLocalizedDescription()}
							<li class="media">
								{if $thumb}
									<div class="media-left">
										<a href="{$url|escape}">
											<img class="media-object" src="{$journalFilesPath}{$journal->getId()}/{$thumb.uploadName|escape:"url"}"{if $thumb.altText} alt="{$thumb.altText|escape}"{/if}>
										</a>
									</div>
								{/if}

								<div class="media-body">
									<h3 class="media-heading">
										<a href="{$url|escape}" rel="bookmark">
											{$journal->getLocalizedName()}
										</a>
									</h3>
									{if $description}
										<div class="description">
											{$description|nl2br}
										</div>
									{/if}
									
									<div class="journal-actions-container">
										<div class="actions">
											<a href="{$url|escape}" class="btn btn-primary">
												{translate key="site.journalView"}
											</a>
											<a href="{url|escape journal=$journal->getPath() page="issue" op="current"}" class="btn btn-primary">
												{translate key="site.journalCurrent"}
											</a>
										</div>
										{* Mostrar Indexed in: para revistas 1-5 *}
										{if $journal->getId() == 1 || $journal->getId() == 2 || $journal->getId() == 3 || $journal->getId() == 4 || $journal->getId() == 5}
										<div class="indexing-logos">
											
											{* Diálogos Educativos - Journal ID 1 *}
											{if $journal->getId() == 1}
												<a href="https://portal.issn.org/resource/ISSN/3072-9815" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="https://portal.issn.org/resource/ISSN/3072-9815" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="https://livre.cnen.gov.br/Inicial.asp" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="https://latinrev.flacso.org.ar/revistas/dialogos-educativos" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
												<a href="https://dialnet.unirioja.es/servlet/revista?codigo=29756" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/dialnet.jpeg" alt="Dialnet" title="Dialnet" class="logo-lg">
												</a>
											
											{* Icuali - Journal ID 2 *}
											{elseif $journal->getId() == 2}
												<a href="https://portal.issn.org/resource/ISSN/3072-9823" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="https://portal.issn.org/resource/ISSN/3072-9823" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="https://livre.cnen.gov.br/Inicial.asp" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="https://latinrev.flacso.org.ar/revistas/icuali" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
												<a href="https://dialnet.unirioja.es/servlet/revista?codigo=29757" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/dialnet.jpeg" alt="Dialnet" title="Dialnet" class="logo-lg">
												</a>
											
											{* Mundo Sostenible - Journal ID 3 *}
											{* TODO: Agregar URLs cuando estén disponibles *}
											{elseif $journal->getId() == 3}
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
											
											{* Educaf5-Berit - Journal ID 4 *}
											{* TODO: Agregar URLs cuando estén disponibles *}
											{elseif $journal->getId() == 4}
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
											
											{* Scientia Iter - Journal ID 5 - Indexada en Latindex *}
											{* URL: reemplazar con la ficha de Latindex cuando esté disponible (ej: https://www.latindex.org/latindex/ficha/12345) *}
											{elseif $journal->getId() == 5}
												<a href="https://www.latindex.org/" target="_blank" rel="noopener noreferrer" title="Latindex">
													<img src="{$baseUrl}/public/blocks/latindex.jpg" alt="Latindex" title="Latindex" class="logo-lg">
												</a>
												<a href="https://dialnet.unirioja.es/servlet/revista?codigo=29759" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/dialnet.jpeg" alt="Dialnet" title="Dialnet" class="logo-lg">
												</a>
											
											{* Otras revistas - sin enlaces específicos *}
											{else}
												<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
											{/if}
										</div>
										{/if}{* Fin: mostrar indexaciones para revistas 1-5 *}
									</div>
								</div>
							</li>
						{/if}{* Fin del condicional que excluye revistas de convenio *}
					{/foreach}
				</ul>
			{/if}
		</div>
		
		{* --- NUEVA SECCIÓN: REVISTAS POR CONVENIO DE IMPACTO --- *}
		<div class="journals convenio-journals">
			<div class="page-header">
				<h2>Revistas por Convenio de Impacto</h2>
			</div>
			
			{assign var="hasConvenioJournals" value=false}
			{if count($journals)}
				<ul class="media-list">
					{foreach from=$journals item=journal}
						{* Obtener el acronym y convertir a minúsculas *}
						{assign var="journalAcronym" value=$journal->getLocalizedAcronym()|default:''}
						{assign var="acronymLower" value=$journalAcronym|lower}
						
						{* Verificar si ES revista de convenio usando regex *}
						{assign var="hasConv" value=$acronymLower|regex_replace:"/.*conv.*/":"MATCH"}
						{assign var="hasConvenio" value=$acronymLower|regex_replace:"/.*convenio.*/":"MATCH"}
						{assign var="isConvenio" value=false}
						{if $hasConv == "MATCH" || $hasConvenio == "MATCH"}
							{assign var="isConvenio" value=true}
						{/if}
						
						{* Solo mostrar si ES revista de convenio *}
						{if $isConvenio}
							{assign var="hasConvenioJournals" value=true}
							{capture assign="url"}{url journal=$journal->getPath()}{/capture}
							{assign var="thumb" value=$journal->getLocalizedData('journalThumbnail')}
							{assign var="description" value=$journal->getLocalizedDescription()}
							<li class="media">
								{if $thumb}
									<div class="media-left">
										<a href="{$url|escape}">
											<img class="media-object" src="{$journalFilesPath}{$journal->getId()}/{$thumb.uploadName|escape:"url"}"{if $thumb.altText} alt="{$thumb.altText|escape}"{/if}>
										</a>
									</div>
								{/if}

								<div class="media-body">
									<h3 class="media-heading">
										<a href="{$url|escape}" rel="bookmark">
											{$journal->getLocalizedName()}
										</a>
									</h3>
									{if $description}
										<div class="description">
											{$description|nl2br}
										</div>
									{/if}
									
									<div class="journal-actions-container">
										<div class="actions">
											<a href="{$url|escape}" class="btn btn-primary">
												{translate key="site.journalView"}
											</a>
											<a href="{url|escape journal=$journal->getPath() page="issue" op="current"}" class="btn btn-primary">
												{translate key="site.journalCurrent"}
											</a>
										</div>
										{* Mostrar Indexed in: para revistas 1-5 *}
										{if $journal->getId() == 1 || $journal->getId() == 2 || $journal->getId() == 3 || $journal->getId() == 4 || $journal->getId() == 5}
										<div class="indexing-logos">
											
											{* Logos de indexación según el ID de la revista *}
											{if $journal->getId() == 1}
												<a href="https://portal.issn.org/resource/ISSN/3072-9815" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="https://portal.issn.org/resource/ISSN/3072-9815" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="https://livre.cnen.gov.br/Inicial.asp" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="https://latinrev.flacso.org.ar/revistas/dialogos-educativos" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
											
											{* Icuali - Journal ID 2 *}
											{elseif $journal->getId() == 2}
												<a href="https://portal.issn.org/resource/ISSN/3072-9823" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="https://portal.issn.org/resource/ISSN/3072-9823" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="https://livre.cnen.gov.br/Inicial.asp" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="https://latinrev.flacso.org.ar/revistas/icuali" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
											
											{* Mundo Sostenible - Journal ID 3 *}
											{elseif $journal->getId() == 3}
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
											
											{* Educaf5-Berit - Journal ID 4 *}
											{elseif $journal->getId() == 4}
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												</a>
												<a href="#" target="_blank" rel="noopener noreferrer">
													<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
												</a>
											
											{* Scientia Iter - Journal ID 5 - Indexada en Latindex *}
											{* URL: reemplazar con la ficha de Latindex cuando esté disponible (ej: https://www.latindex.org/latindex/ficha/12345) *}
											{elseif $journal->getId() == 5}
												<a href="https://www.latindex.org/" target="_blank" rel="noopener noreferrer" title="Latindex">
													<img src="{$baseUrl}/public/blocks/latindex.jpg" alt="Latindex" title="Latindex" class="logo-lg">
												</a>
											
											{* Otras revistas - sin enlaces específicos *}
											{else}
												<img src="{$baseUrl}/public/blocks/road.png" alt="ROAD" title="ROAD" class="logo-lg">
												<img src="{$baseUrl}/public/blocks/ISSN.png" alt="ISSN Portal" title="ISSN Portal" class="logo-sm">
												<img src="{$baseUrl}/public/blocks/logo_livre.png" alt="Livre" title="Livre" class="logo-lg">
												<img src="{$baseUrl}/public/blocks/Latinrev.png" alt="LatinRev" title="LatinRev" class="logo-sm">
											{/if}
										</div>
										{/if}{* Fin: mostrar indexaciones para revistas 1-5 *}
									</div>
								</div>
							</li>
						{/if}
					{/foreach}
				</ul>
			{/if}
			
			{if !$hasConvenioJournals}
				<div class="no_journals">
					<p>No hay revistas por convenio registradas actualmente.</p>
				</div>
			{/if}
		</div>
		{* --- FIN SECCIÓN REVISTAS POR CONVENIO DE IMPACTO --- *}
	</div>

		<div class="editors-column">
			 {include file="frontend/components/instructivos.tpl"} 
			 {include file="frontend/components/crossref.tpl"} 

		</div>
	</div>

</div><!-- .page -->

{include file="frontend/components/footer.tpl"}
