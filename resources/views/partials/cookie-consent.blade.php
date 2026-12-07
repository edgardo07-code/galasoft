<section
    id="cookie-consent"
    class="cookie-consent"
    role="region"
    aria-labelledby="cookie-consent-title"
    hidden
    data-cookie-name="galasoft_cookie_consent_{{ $tenantId ?? 'store' }}"
    data-policy-version="{{ $cookiePolicyVersion ?? '1' }}"
    data-analytics-enabled="{{ ($ajustesAtelier?->cookies_analitica ?? false) ? 'true' : 'false' }}"
    data-marketing-enabled="{{ ($ajustesAtelier?->cookies_marketing ?? false) ? 'true' : 'false' }}"
>
    <div class="cookie-consent-card">
        <div id="cookie-summary">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 id="cookie-consent-title" class="font-serif text-lg font-semibold text-on-surface">Tu privacidad importa</h2>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-on-surface-variant">
                        Usamos cookies necesarias para que la tienda funcione. Las categorías opcionales solo se guardan si las aceptas.
                    </p>
                    @if ($ajustesAtelier?->url_politica_privacidad)
                        <a href="{{ $ajustesAtelier->url_politica_privacidad }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex text-xs font-semibold text-primary underline underline-offset-4">
                            Política de privacidad y cookies
                        </a>
                    @endif
                </div>
                <button type="button" data-cookie-preferences-open class="cookie-link-button shrink-0">Personalizar</button>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" data-cookie-necessary class="cookie-button cookie-button-secondary">Solo necesarias</button>
                <button type="button" data-cookie-accept-all class="cookie-button cookie-button-primary">Aceptar opcionales</button>
            </div>
        </div>

        <div id="cookie-preferences" hidden>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-on-surface">Preferencias de cookies</h2>
                    <p class="mt-1 text-xs leading-5 text-on-surface-variant">Puedes cambiar esta selección cuando quieras desde el pie de página.</p>
                </div>
                <button type="button" data-cookie-preferences-cancel class="cookie-link-button" aria-label="Volver a la información de cookies">Volver</button>
            </div>
            <div class="mt-4 space-y-3">
                <label class="cookie-preference-row">
                    <span>
                        <span class="block text-sm font-semibold text-on-surface">Necesarias</span>
                        <span class="block text-xs text-on-surface-variant">Sesión y seguridad. Siempre activas.</span>
                    </span>
                    <input type="checkbox" checked disabled aria-label="Cookies necesarias siempre activas" class="h-4 w-4 accent-primary" />
                </label>
                @if ($ajustesAtelier?->cookies_analitica)
                    <label class="cookie-preference-row">
                        <span>
                            <span class="block text-sm font-semibold text-on-surface">Analítica</span>
                            <span class="block text-xs text-on-surface-variant">Ayuda a entender el uso de la tienda.</span>
                        </span>
                        <input id="cookie-analytics" type="checkbox" class="h-4 w-4 accent-primary" />
                    </label>
                @endif
                @if ($ajustesAtelier?->cookies_marketing)
                    <label class="cookie-preference-row">
                        <span>
                            <span class="block text-sm font-semibold text-on-surface">Marketing</span>
                            <span class="block text-xs text-on-surface-variant">Permite cookies publicitarias opcionales.</span>
                        </span>
                        <input id="cookie-marketing" type="checkbox" class="h-4 w-4 accent-primary" />
                    </label>
                @endif
            </div>
            <button type="button" data-cookie-save class="cookie-button cookie-button-primary mt-4 w-full">Guardar preferencias</button>
        </div>
    </div>
</section>
