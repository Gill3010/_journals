{if $currentContext}
    <!-- Specific banner for each journal-->
    <div class="revista-banner">
        <img src="{$baseUrl}/public/banners/{$currentContext->getPath()}.png" alt="Banner de la Revista" class="img-responsive">
    </div>
{/if}
