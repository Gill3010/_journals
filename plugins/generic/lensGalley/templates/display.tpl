{**
 * plugins/generic/lensGalley/display.tpl
 *
 * Copyright (c) 2014-2021 Simon Fraser University
 * Copyright (c) 2003-2021 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * Embedded viewing of a JATS XML galley.
 *}
<script src="{$jQueryUrl}"></script>
<script src="{$pluginLensPath}/lens.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.5/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
<script type="text/javascript">{literal}

	var linkElement = document.createElement("link");
	linkElement.rel = "stylesheet";
	linkElement.href = "{/literal}{$pluginLensPath|escape:"javascript"}{literal}/lens.css";

	document.head.appendChild(linkElement);

	$(document).ready(function(){
		var app = new Lens({
			document_url: "{/literal}{$xmlUrl|escape:'javascript'}{literal}"
		});
		app.start();
		window.app = app;

		// Botón Regresar (fixed, top-left, overlay)
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.textContent = 'Regresar';
		btn.title = 'Regresar';
		btn.style.cssText = 'position:fixed;top:12px;left:24px;z-index:999999;padding:6px 14px;border:1px solid #2c6fad;border-radius:4px;background:#2c6fad;color:#fff;cursor:pointer;font-size:14px;font-family:inherit;box-shadow:0 1px 3px rgba(0,0,0,0.2);margin:0;box-sizing:border-box;';
		btn.addEventListener('click', function() { window.history.back(); });
		document.body.appendChild(btn);

		// Bilingual + contributors data from PHP
		var __b = {/literal}{if $bilingualJson}{$bilingualJson nofilter}{else}null{/if}{literal};

		if (__b) {
			(function() {
				var b = __b;

				function esc(s) {
					return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
				}

				// --- 1. ORCID injection into contributor cards (Info tab) ---
				// Matches by index: contributors in the DOM appear in the same order as in the XML.
				function injectOrcids() {
					var contributors = document.querySelectorAll('.content-node.contributor');
					if (!contributors.length) return false;
					if (!b.contributors || !b.contributors.length) return true;
					for (var i = 0; i < contributors.length; i++) {
						var node = contributors[i];
						if (node.querySelector('.orcid-injected')) continue;
						var c = b.contributors[i];
						if (!c || !c.orcid) continue;
						var content = node.querySelector('.content');
						if (!content) continue;
						var div = document.createElement('div');
						div.className = 'label orcid-injected';
						div.style.cssText = 'margin-top:8px;font-size:13px;color:#999;';
						div.innerHTML = 'ORCID: <a href="https://orcid.org/' + esc(c.orcid) + '" target="_blank" rel="noopener noreferrer" style="color:#a6ce39;word-break:break-all;">' + esc(c.orcid) + '</a>';
						content.appendChild(div);
					}
					return true;
				}

				// --- 2. Bilingual panel injected into the Lens article body (after cover) ---
				function injectBilingualBody() {
					if (!b.title_es && !b.abstract_es) return true;
					var nodesEl = document.querySelector('.lens-article .content .nodes') ||
					              document.querySelector('.surface.content .nodes') ||
					              document.querySelector('.surface .nodes');
					if (!nodesEl) return false;
					if (nodesEl.querySelector('.lens-bilingual-panel')) return true;
					var cover = nodesEl.querySelector('.content-node.cover');
					if (!cover) return false;

					function buildContent(lang) {
						var title    = lang === 'es' ? b.title_es    : b.title_en;
						var abstract = lang === 'es' ? b.abstract_es : b.abstract_en;
						var kws      = lang === 'es' ? b.keywords_es : b.keywords_en;
						var kwLabel  = lang === 'es' ? 'Palabras clave' : 'Keywords';
						var html = '';
						if (title)    html += '<p style="font-size:1em;font-weight:700;line-height:1.4;margin:0 0 8px;color:#1a1a1a;">' + esc(title) + '</p>';
						if (abstract) html += '<p style="font-size:0.9em;line-height:1.6;color:#444;margin:0 0 8px;">' + esc(abstract.replace(/\n+/g,' ').trim()) + '</p>';
						if (kws && kws.length) html += '<p style="font-size:0.85em;color:#666;margin:0;"><strong>' + kwLabel + ':</strong> ' + kws.map(esc).join(', ') + '</p>';
						return html;
					}

					var panel = document.createElement('div');
					panel.className = 'content-node text plain lens-bilingual-panel';
					panel.style.cssText = 'padding:20px 30px;border-bottom:1px solid #e6e6e6;background:#fafafa;font-family:inherit;';

					var tabs = document.createElement('div');
					tabs.style.cssText = 'display:flex;gap:6px;margin-bottom:12px;';
					var tabEs = document.createElement('button');
					tabEs.type = 'button'; tabEs.textContent = 'Español';
					tabEs.style.cssText = 'padding:3px 14px;border:1px solid #2c6fad;border-radius:3px;cursor:pointer;font-size:12px;background:#2c6fad;color:#fff;';
					var tabEn = document.createElement('button');
					tabEn.type = 'button'; tabEn.textContent = 'English';
					tabEn.style.cssText = 'padding:3px 14px;border:1px solid #ccc;border-radius:3px;cursor:pointer;font-size:12px;background:#fff;color:#333;' + (b.hasTranslation ? '' : 'display:none;');
					tabs.appendChild(tabEs);
					tabs.appendChild(tabEn);
					panel.appendChild(tabs);

					var body = document.createElement('div');
					body.innerHTML = buildContent('es');
					panel.appendChild(body);

					tabEs.addEventListener('click', function() {
						body.innerHTML = buildContent('es');
						tabEs.style.background = '#2c6fad'; tabEs.style.color = '#fff'; tabEs.style.borderColor = '#2c6fad';
						tabEn.style.background = '#fff'; tabEn.style.color = '#333'; tabEn.style.borderColor = '#ccc';
					});
					tabEn.addEventListener('click', function() {
						body.innerHTML = buildContent('en');
						tabEn.style.background = '#2c6fad'; tabEn.style.color = '#fff'; tabEn.style.borderColor = '#2c6fad';
						tabEs.style.background = '#fff'; tabEs.style.color = '#333'; tabEs.style.borderColor = '#ccc';
					});

					cover.parentNode.insertBefore(panel, cover.nextSibling);
					return true;
				}

				var attempts = 0, orcidDone = false, bodyDone = false;
				var poll = setInterval(function() {
					attempts++;
					if (!orcidDone) orcidDone = injectOrcids();
					if (!bodyDone)  bodyDone  = injectBilingualBody();
					if ((orcidDone && bodyDone) || attempts > 40) clearInterval(poll);
				}, 500);

			})();
		}
	});
{/literal}</script>
