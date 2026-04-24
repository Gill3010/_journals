{**
 * plugins/themes/bootstrap3/templates/frontend/components/crossref.tpl
 *
 * Componente que comunica la membresía a Crossref.
 *}

<div class="editors-section" style="margin-top: 30px;" data-aos="fade-up">
    <header class="editors-header">
        <h2>Presencia Global</h2>
        <p class="lead">Nuestras publicaciones forman parte de una red internacional de investigación conectada.</p>
    </header>

    <div class="instructivos-container">
        <!-- Sección Crossref -->
        <div class="instructivo-pdf" style="flex-direction: column; text-align: center; gap: 20px;" data-aos="fade-up" data-aos-delay="100">
            <div class="instructivo-pdf__icon" style="width: 100%; max-width: 200px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                <img src="{$baseUrl}/public/crossref/crossref.png" alt="Logo de Crossref" style="max-width: 100%; height: auto;">
            </div>
            <div class="instructivo-pdf__content" style="width: 100%; display: flex; flex-direction: column; align-items: center;">
                <h3 class="instructivo-pdf__title" style="margin-bottom: 15px;">Miembros de Crossref</h3>
                <div class="instructivo-pdf__actions" style="justify-content: center; width: 100%;">
                    <a href="https://www.crossref.org/" 
                       target="_blank" 
                       rel="noopener"
                       class="btn btn-primary instructivo-pdf__btn-view"
                       aria-label="Visitar el sitio web de Crossref">
                        <span class="glyphicon glyphicon-globe" aria-hidden="true"></span>
                        Conocer más
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
