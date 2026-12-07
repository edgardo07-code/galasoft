const loader = document.getElementById('page-loader');
const navigationStorageKey = 'galasoft:pending-page-navigation';
let navigationSafetyTimer = null;

function hidePageLoader() {
    if (!loader) return;
    loader.hidden = true;
    document.body.removeAttribute('aria-busy');
    if (navigationSafetyTimer) {
        window.clearTimeout(navigationSafetyTimer);
        navigationSafetyTimer = null;
    }
}

function showPageLoader() {
    if (!loader) return;
    document.body.setAttribute('aria-busy', 'true');
    loader.hidden = false;
    navigationSafetyTimer = window.setTimeout(hidePageLoader, 30000);
}

function markPendingNavigation() {
    try {
        window.sessionStorage.setItem(navigationStorageKey, String(Date.now()));
    } catch (error) {
        console.warn('No fue posible recordar la navegación pendiente.', error);
    }
    showPageLoader();
}

function consumePendingNavigation() {
    try {
        const startedAt = Number(window.sessionStorage.getItem(navigationStorageKey));
        window.sessionStorage.removeItem(navigationStorageKey);

        return Number.isFinite(startedAt) && Date.now() - startedAt >= 0 && Date.now() - startedAt < 30000;
    } catch (error) {
        console.warn('No fue posible comprobar la navegación pendiente.', error);
        return false;
    }
}

if (loader) {
    if (consumePendingNavigation()) {
        showPageLoader();
        if (document.readyState === 'complete') {
            hidePageLoader();
        } else {
            window.addEventListener('load', hidePageLoader, { once: true });
        }
    }

    window.addEventListener('pageshow', hidePageLoader);

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const link = target?.closest('a[href]');
        if (
            !link ||
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            link.closest('[data-no-page-loader]')
        ) return;

        const destination = new URL(link.href, window.location.href);
        const current = new URL(window.location.href);
        if (
            destination.origin !== window.location.origin ||
            (destination.pathname === current.pathname &&
                destination.search === current.search &&
                destination.hash !== '')
        ) return;

        if (destination.href !== current.href) markPendingNavigation();
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (
            event.defaultPrevented ||
            !(form instanceof HTMLFormElement) ||
            form.target === '_blank' ||
            form.closest('[data-no-page-loader]')
        ) return;

        window.setTimeout(() => {
            if (!event.defaultPrevented) markPendingNavigation();
        }, 0);
    });
}

document.querySelectorAll('.catalog-image-shell').forEach((shell) => {
    const image = shell.querySelector('img');
    if (!image) return;

    const finishLoading = () => shell.classList.remove('is-loading');
    const failLoading = () => {
        shell.classList.remove('is-loading');
        shell.classList.add('is-error');
    };

    image.addEventListener('load', finishLoading, { once: true });
    image.addEventListener('error', failLoading, { once: true });

    shell.classList.add('is-loading');
    if (image.complete && image.naturalWidth > 0) {
        finishLoading();
    } else if (image.complete && !image.getAttribute('src')) {
        failLoading();
    } else if (image.complete && image.loading !== 'lazy' && image.currentSrc) {
        failLoading();
    } else if (image.loading === 'lazy' && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            observer.disconnect();

            window.setTimeout(() => {
                if (image.complete && image.naturalWidth === 0) failLoading();
            }, 1000);
        }, { rootMargin: '150px' });
        observer.observe(image);
    }
});

(() => {
    const consentPanel = document.getElementById('cookie-consent');
    if (!consentPanel) return;

    const cookieName = consentPanel.dataset.cookieName;
    const policyVersion = consentPanel.dataset.policyVersion;
    const analyticsEnabled = consentPanel.dataset.analyticsEnabled === 'true';
    const marketingEnabled = consentPanel.dataset.marketingEnabled === 'true';
    const summary = document.getElementById('cookie-summary');
    const preferences = document.getElementById('cookie-preferences');
    const analyticsToggle = document.getElementById('cookie-analytics');
    const marketingToggle = document.getElementById('cookie-marketing');
    let activeConsent = readConsent();
    let previousFocus = null;

    function readConsent() {
        const entry = document.cookie.split('; ').find((cookie) => cookie.startsWith(`${cookieName}=`));
        if (!entry) return null;

        try {
            const value = JSON.parse(decodeURIComponent(entry.slice(cookieName.length + 1)));
            if (
                value.version !== policyVersion ||
                typeof value.necessary !== 'boolean' ||
                typeof value.analytics !== 'boolean' ||
                typeof value.marketing !== 'boolean'
            ) return null;

            return {
                necessary: true,
                analytics: analyticsEnabled && value.analytics,
                marketing: marketingEnabled && value.marketing,
            };
        } catch {
            return null;
        }
    }

    function setCookie(consent) {
        const value = encodeURIComponent(JSON.stringify({
            version: policyVersion,
            necessary: true,
            analytics: analyticsEnabled && consent.analytics,
            marketing: marketingEnabled && consent.marketing,
        }));
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = `${cookieName}=${value}; Path=/; Max-Age=15552000; SameSite=Lax${secure}`;
    }

    function publishConsent(consent) {
        activeConsent = {
            necessary: true,
            analytics: analyticsEnabled && consent.analytics,
            marketing: marketingEnabled && consent.marketing,
        };
        setCookie(activeConsent);
        window.galasoftCookieConsent = { ...activeConsent };
        window.dispatchEvent(new CustomEvent('galasoft:cookie-consent-updated', {
            detail: { ...activeConsent },
        }));
        consentPanel.hidden = true;
        summary.hidden = false;
        preferences.hidden = true;
    }

    function openPreferences(trigger) {
        previousFocus = trigger || document.activeElement;
        analyticsToggle && (analyticsToggle.checked = activeConsent?.analytics ?? false);
        marketingToggle && (marketingToggle.checked = activeConsent?.marketing ?? false);
        summary.hidden = true;
        preferences.hidden = false;
        consentPanel.hidden = false;
        (analyticsToggle || marketingToggle || preferences.querySelector('button'))?.focus();
    }

    function openSummary() {
        summary.hidden = false;
        preferences.hidden = true;
        consentPanel.hidden = false;
        consentPanel.querySelector('[data-cookie-necessary]')?.focus();
    }

    if (activeConsent) {
        window.galasoftCookieConsent = { ...activeConsent };
        consentPanel.hidden = true;
    } else {
        window.galasoftCookieConsent = { necessary: true, analytics: false, marketing: false };
        consentPanel.hidden = false;
    }

    consentPanel.querySelector('[data-cookie-necessary]')?.addEventListener('click', () => {
        publishConsent({ analytics: false, marketing: false });
    });
    consentPanel.querySelector('[data-cookie-accept-all]')?.addEventListener('click', () => {
        publishConsent({ analytics: analyticsEnabled, marketing: marketingEnabled });
    });
    consentPanel.querySelector('[data-cookie-save]')?.addEventListener('click', () => {
        publishConsent({
            analytics: analyticsToggle?.checked ?? false,
            marketing: marketingToggle?.checked ?? false,
        });
    });
    consentPanel.querySelector('[data-cookie-preferences-open]')?.addEventListener('click', (event) => {
        openPreferences(event.currentTarget);
    });
    consentPanel.querySelector('[data-cookie-preferences-cancel]')?.addEventListener('click', () => {
        summary.hidden = false;
        preferences.hidden = true;
        if (previousFocus?.isConnected) previousFocus.focus();
    });
    document.querySelectorAll('[data-cookie-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => openPreferences(trigger));
    });
})();
