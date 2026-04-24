{**
 * plugins/themes/bootstrap3/templates/frontend/components/instructivos.tpl
 *
 * Sección de instructivos de registro en OJS.
 * Incluye PDF y Video instructivo para que el usuario elija su formato preferido.
 * Componente responsivo que se adapta a todas las pantallas.
 *}

<div class="editors-section" data-aos="fade-up">
    <header class="editors-header">
        <h2>Regístrate en RELATIC Panamá</h2>
        <p class="lead">Te acompañamos paso a paso para que completes tu registro de forma rápida y sencilla.</p>
    </header>

    <div class="instructivos-container">
        <!-- Sección PDF -->
        <div class="instructivo-pdf" data-aos="fade-up" data-aos-delay="100">
            <div class="instructivo-pdf__icon">
                <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
            </div>
            <div class="instructivo-pdf__content">
                <h3 class="instructivo-pdf__title">Guía Visual</h3>
                <p class="instructivo-pdf__description">
                    Consulta nuestro manual ilustrado que te orientará detalladamente en cada etapa del proceso.
                </p>
                <div class="instructivo-pdf__actions">
                    <a href="{$baseUrl}/public/instructivos/instructivo.pdf" 
                       target="_blank" 
                       rel="noopener"
                       class="btn btn-primary instructivo-pdf__btn-view"
                       aria-label="Ver PDF instructivo en nueva pestaña">
                        <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>
                        Ver Guía
                    </a>
                    <a href="{$baseUrl}/public/instructivos/instructivo.pdf" 
                       download="instructivo-ojs.pdf"
                       class="btn btn-default instructivo-pdf__btn-download"
                       aria-label="Descargar PDF instructivo">
                        <span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span>
                        Guardar Guía
                    </a>
                </div>
            </div>
        </div>

        <!-- Separador visual -->
        <div class="instructivos-separator" data-aos="fade-up" data-aos-delay="150">
            <span class="instructivos-separator__text">o</span>
        </div>

        <!-- Sección Video -->
        <div class="instructivo-video" data-aos="fade-up" data-aos-delay="200">
            <div class="instructivo-video__header">
                <h3 class="instructivo-video__title">Video Tutorial</h3>
                <p class="instructivo-video__description">
                    Visualiza el proceso en tiempo real y aprende cómo crear tu cuenta en pocos minutos.
                </p>
            </div>
            <div class="video-container">
                <video 
                    class="video-instructivo" 
                    controls 
                    preload="metadata"
                    aria-label="Video instructivo para registro en el sistema OJS">
                    <source src="{$baseUrl}/public/videos/instructivo.mp4" type="video/mp4">
                    <p>
                        Tu navegador no soporta este video. Puedes 
                        <a href="{$baseUrl}/public/videos/instructivo.mp4">descargarlo aquí</a> para verlo en tu dispositivo.
                    </p>
                </video>
            </div>
        </div>
    </div>
</div>


