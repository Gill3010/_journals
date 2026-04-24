{**
 * templates/frontend/components/footer.tpl
 *
 * Copyright (c) 2014-2024 Simon Fraser University
 * Copyright (c) 2003-2024 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Common site frontend footer.
 *
 * @uses $isFullWidth bool Should this page be displayed without sidebars? This
 *       represents a page-level override, and doesn't indicate whether or not
 *       sidebars have been configured for thesite.
 *}

	</main>

	{* Sidebars *}
	{if empty($isFullWidth)}
		{capture assign="sidebarCode"}{call_hook name="Templates::Common::Sidebar"}{/capture}
		{if $sidebarCode}
			<aside id="sidebar" class="pkp_structure_sidebar left col-xs-12 col-sm-8 col-md-4" role="complementary" aria-label="{translate|escape key="common.navigation.sidebar"}">
				{$sidebarCode}
			</aside><!-- pkp_sidebar.left -->
		{/if}
	{/if}
	</div><!-- pkp_structure_content -->

	<footer class="footer" role="contentinfo" style="background-color: #2c3e50; color: #ffffff; padding: 40px 0 20px 0; margin-top: 40px;">
		<style>
			.footer-portal a {
				transition: color 0.3s ease;
			}
			.footer-portal a:hover {
				color: #FFD700 !important;
			}
			.footer-portal a svg {
				transition: fill 0.3s ease;
			}
			.footer-portal a:hover svg {
				fill: #FFD700 !important;
			}
			.footer-portal .social-icons a {
				transition: transform 0.3s ease, opacity 0.3s ease;
			}
			.footer-portal .social-icons a:hover {
				transform: translateY(-3px);
				opacity: 0.9;
			}
			.footer-portal .innova-link {
				color: #FFD700 !important;
			}
			.footer-portal .innova-link:hover {
				color: #FFD700 !important;
				text-shadow: 0 0 10px rgba(255, 215, 0, 0.8);
				transform: scale(1.05);
			}
			/* Animación sutil para los títulos de sección */
			.footer-portal h4 {
				position: relative;
				transition: all 0.3s ease;
			}
			.footer-portal h4::after {
				content: '';
				position: absolute;
				bottom: 0;
				left: 50%;
				width: 0;
				height: 2px;
				background-color: #FFD700;
				transition: all 0.4s ease;
				transform: translateX(-50%);
			}
			.footer-portal h4:hover::after {
				width: 100%;
			}
			.footer-portal h4:hover {
				transform: translateY(-2px);
			}
		</style>
		<div class="container">
			{* Footer del portal con 4 columnas - Solo se muestra cuando no hay contexto (portal) *}
			{if !$currentContext}
			<div class="footer-portal">
			<div class="row" style="margin-bottom: 30px;">
				{* Columna 1: RELATIC PANAMÁ *}
				<div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
					<h4 style="color: #3498db; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; padding-bottom: 8px; display: inline-block;">RELATIC PANAMÁ</h4>
					<p style="color: #ecf0f1; line-height: 1.6; font-size: 14px;">
						Relatic Panamá es una plataforma dedicada a la investigación y difusión del conocimiento científico y académico, conectando instituciones y profesionales del ámbito educativo.
					</p>
				</div>
				
				{* Columna 2: Navegación *}
				<div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
					<h4 style="color: #3498db; font-weight: bold; margin-bottom: 15px; padding-bottom: 8px; display: inline-block;">Navegación</h4>
					<ul style="list-style: none; padding: 0; margin: 0;">
						<li style="margin-bottom: 10px;">
							<a href="https://www.relaticpanama.org/" target="_blank" rel="noopener noreferrer" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px; transition: fill 0.3s ease;" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
								</svg>
								Ir a RELATIC
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_journals/index.php/index/index" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
								</svg>
								Revistas
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_journals/index.php/index/about" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
								</svg>
								Acerca de RELATIC
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_journals/index.php/index/manuales" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M21 5c-1.11-.35-2.33-.5-3.5-.5-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-.6-.45-1.25-.75-2-1zm0 13.5c-1.1-.35-2.3-.5-3.5-.5-1.7 0-4.15.65-5.5 1.5V8c1.35-.85 3.8-1.5 5.5-1.5 1.2 0 2.4.15 3.5.5v11.5z"/>
								</svg>
								Manuales
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_journals/index.php/index/estadisticas" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
								</svg>
								Estadísticas
							</a>
						</li>
					</ul>
				</div>
				
				{* Columna 3: Servicios *}
				<div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
					<h4 style="color: #3498db; font-weight: bold; margin-bottom: 15px; padding-bottom: 8px; display: inline-block;">Servicios</h4>
					<ul style="list-style: none; padding: 0; margin: 0;">
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_journals/" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
								</svg>
								Revistas Indexadas
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_posters/" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M21 3H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H3V5h18v14zm-9-1l2.5-3.21L17.34 18H6.66l3-3.86L12 18z"/>
								</svg>
								Carteles Digitales
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_books/index.php/edrp/catalog" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>
								</svg>
								Libros Digitales
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_classroom/" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
								</svg>
								Aprendizaje Continuo
							</a>
						</li>
						<li style="margin-bottom: 10px;">
							<a href="https://relaticpanama.org/_protect/" style="color: #ecf0f1; text-decoration: none; display: flex; align-items: center;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px;" xmlns="http://www.w3.org/2000/svg">
									<path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
								</svg>
								Propiedad Intelectual
							</a>
						</li>
					</ul>
				</div>
				
				{* Columna 4: Contáctanos *}
				<div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
					<h4 style="color: #3498db; font-weight: bold; margin-bottom: 15px; padding-bottom: 8px; display: inline-block;">Contáctanos</h4>
					<ul style="list-style: none; padding: 0; margin: 0;">
						<li style="margin-bottom: 12px; color: #ecf0f1; font-size: 14px; display: flex; align-items: flex-start;">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px; margin-top: 2px; flex-shrink: 0;" xmlns="http://www.w3.org/2000/svg">
								<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
							</svg>
							<a href="mailto:gerencia@relaticpanama.org" style="color: #ecf0f1; text-decoration: none;">gerencia@relaticpanama.org</a>
						</li>
						<li style="margin-bottom: 12px; color: #ecf0f1; font-size: 14px; display: flex; align-items: flex-start;">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px; margin-top: 2px; flex-shrink: 0;" xmlns="http://www.w3.org/2000/svg">
								<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
							</svg>
							<span>+507 6645-7685 | +507 208-4689</span>
						</li>
						<li style="margin-bottom: 15px; color: #ecf0f1; font-size: 14px; display: flex; align-items: flex-start;">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="#ecf0f1" style="margin-right: 8px; margin-top: 2px; flex-shrink: 0;" xmlns="http://www.w3.org/2000/svg">
								<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
							</svg>
							<span>Ciudad de Panamá, Panamá</span>
						</li>
					</ul>
					
					{* Íconos de redes sociales *}
					<div class="social-icons" style="margin-top: 15px; display: flex; align-items: center; gap: 10px;">
						<a href="https://www.linkedin.com/in/relatic-panam%C3%A1-a80b93356/" target="_blank" rel="noopener noreferrer" style="display: inline-block; text-decoration: none; width: 28px; height: 28px; vertical-align: middle;" title="LinkedIn">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="#0077b5" xmlns="http://www.w3.org/2000/svg" style="display: block;">
								<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
							</svg>
						</a>
						<a href="https://www.instagram.com/relatic.panama/" target="_blank" rel="noopener noreferrer" style="display: inline-block; text-decoration: none; width: 28px; height: 28px; vertical-align: middle;" title="Instagram">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="url(#instagram-gradient-portal)" xmlns="http://www.w3.org/2000/svg" style="display: block;">
								<defs>
									<linearGradient id="instagram-gradient-portal" x1="0%" y1="0%" x2="100%" y2="100%">
										<stop offset="0%" style="stop-color:#833AB4;stop-opacity:1" />
										<stop offset="50%" style="stop-color:#E1306C;stop-opacity:1" />
										<stop offset="100%" style="stop-color:#FCAF45;stop-opacity:1" />
									</linearGradient>
								</defs>
								<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
							</svg>
						</a>
						<a href="https://x.com/RelaticPanama" target="_blank" rel="noopener noreferrer" style="display: inline-block; text-decoration: none; background-color: #000; border-radius: 4px; padding: 2px; width: 28px; height: 28px; box-sizing: border-box; vertical-align: middle;" title="X (Twitter)">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="#ffffff" xmlns="http://www.w3.org/2000/svg" style="display: block;">
								<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
							</svg>
						</a>
						<a href="https://www.facebook.com/profile.php?id=61573905375213" target="_blank" rel="noopener noreferrer" style="display: inline-block; text-decoration: none; width: 28px; height: 28px; vertical-align: middle;" title="Facebook">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="#1877F2" xmlns="http://www.w3.org/2000/svg" style="display: block;">
								<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
							</svg>
						</a>
						<a href="https://www.youtube.com/@RelaticPanama" target="_blank" rel="noopener noreferrer" style="display: inline-block; text-decoration: none; width: 28px; height: 28px; vertical-align: middle;" title="YouTube">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="#FF0000" xmlns="http://www.w3.org/2000/svg" style="display: block;">
								<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
							</svg>
						</a>
						<a href="https://wa.me/50766751782" target="_blank" rel="noopener noreferrer" style="display: inline-block; text-decoration: none; width: 28px; height: 28px; vertical-align: middle;" title="WhatsApp">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="#25D366" xmlns="http://www.w3.org/2000/svg" style="display: block;">
								<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
							</svg>
						</a>
					</div>
				</div>
			</div>
			
			{* Línea separadora *}
			<div style="border-top: 1px solid #34495e; margin: 20px 0; padding-top: 20px;">
				<div class="row">
					<div class="col-md-12 text-center" style="color: #ecf0f1; font-size: 14px;">
						<p style="margin: 5px 0;">© 2026 Relatic Panamá. Todos los derechos reservados.</p>
						<p style="margin: 5px 0;">Ciencia, Tecnología e Innovación.</p>
						<p style="margin: 5px 0;">
							Powered by <strong><a href="https://innova-proyectos.web.app/" target="_blank" rel="noopener noreferrer" style="color: #FFD700 !important; text-decoration: none; font-weight: bold; transition: all 0.3s ease; display: inline-block;" class="innova-link">Innova Proyectos</a></strong>
						</p>
					</div>
				</div>
			</div>
			</div>
			{else}
			{* Footer para revistas - Mantiene el diseño original *}
			<div class="row">
				{if $pageFooter}
				<div class="col-md-10">
					{$pageFooter}
				</div>
				{/if}

				<div class="col-md-2" role="complementary">
					<a href="{url page="about" op="aboutThisPublishingSystem"}">
                                                <img class="img-responsive" alt="{translate key="about.aboutThisPublishingSystem"}" src="{$baseUrl}/{$brandImage}">
                                        </a>
				</div>
			</div> <!-- .row -->
			{/if}
		</div><!-- .container -->
	</footer>
</div><!-- pkp_structure_page -->

{if !$currentContext}
	<script src="{$baseUrl}/plugins/themes/bootstrap3/js/customanimations.js"></script>
{/if}

{load_script context="frontend" scripts=$scripts}

{call_hook name="Templates::Common::Footer::PageFooter"}
</body>
</html>