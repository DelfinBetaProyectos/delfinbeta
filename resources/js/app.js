/**
 * Close open <details> dropdowns (nav menu, Download CV) when clicking outside them or pressing Escape.
 */
const openDropdowns = () => document.querySelectorAll('details[data-dropdown][open]');

document.addEventListener('click', (event) => {
    openDropdowns().forEach((dropdown) => {
        if (!dropdown.contains(event.target)) {
            dropdown.removeAttribute('open');
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    openDropdowns().forEach((dropdown) => {
        dropdown.removeAttribute('open');
        dropdown.querySelector('summary')?.focus();
    });
});

/**
 * Count resume downloads (/cv/es, /cv/en) as a GA4 event ("resume_download"); GA4 adds the visitor's
 * country, which the dashboard groups by. GA4 is the only source of download counts.
 */
document.addEventListener('click', (event) => {
    const link = event.target.closest?.('a[href]');
    const resumeLocale = link ? new URL(link.href, window.location.href).pathname.match(/^\/cv\/(es|en)$/)?.[1] : null;

    if (!resumeLocale || typeof window.gtag !== 'function') {
        return;
    }

    window.gtag('event', 'resume_download', {
        resume_locale: resumeLocale,
        site_locale: document.documentElement.lang,
        transport_type: 'beacon',
    });
});

/**
 * Count clicks on links to AraguaneyCode as a GA4 event ("araguaneycode_click") for the dashboard.
 * gtag only exists when Google Analytics is loaded (public pages, visitors only).
 */
document.addEventListener('click', (event) => {
    const link = event.target.closest?.('a[href*="araguaneycode.com"]');

    if (!link || typeof window.gtag !== 'function') {
        return;
    }

    window.gtag('event', 'araguaneycode_click', {
        link_url: link.href,
        site_locale: document.documentElement.lang,
        transport_type: 'beacon',
    });
});

/**
 * Count clicks on the WhatsApp contact link as a GA4 event ("whatsapp_click").
 */
document.addEventListener('click', (event) => {
    const link = event.target.closest?.('a[href^="https://wa.me/"]');

    if (!link || typeof window.gtag !== 'function') {
        return;
    }

    window.gtag('event', 'whatsapp_click', {
        site_locale: document.documentElement.lang,
        transport_type: 'beacon',
    });
});

/**
 * Two-digit country calling codes; other codes start with 1 or 7 (one digit) or are three digits.
 */
const TWO_DIGIT_COUNTRY_CODES = new Set([
    '20', '27', '30', '31', '32', '33', '34', '36', '39', '40', '41', '43', '44', '45', '46', '47', '48', '49',
    '51', '52', '53', '54', '55', '56', '57', '58', '60', '61', '62', '63', '64', '65', '66',
    '81', '82', '84', '86', '90', '91', '92', '93', '94', '95', '98',
]);

/**
 * Format phone digits as "+58 424 317 2126": country code, then groups of three (a lone last digit joins the group before it).
 */
const formatPhone = (digits) => {
    if (digits === '') {
        return '';
    }

    const countryCodeLength = /^[17]/.test(digits) ? 1 : TWO_DIGIT_COUNTRY_CODES.has(digits.slice(0, 2)) ? 2 : 3;
    const countryCode = digits.slice(0, countryCodeLength);
    const number = digits.slice(countryCodeLength);
    const groups = number.match(/.{1,3}/g) ?? [];

    if (groups.length > 2 && groups.at(-1).length === 1) {
        const lastDigit = groups.pop();
        groups.push(groups.pop() + lastDigit);
    }

    return ['+' + countryCode, ...groups].filter(Boolean).join(' ');
};

/**
 * Phone inputs ([data-phone-mask]) only take digits (15 at most, the E.164 limit) and show them formatted.
 * The server strips the mask again before saving.
 */
document.addEventListener('input', (event) => {
    const input = event.target.closest?.('input[data-phone-mask]');

    if (!input) {
        return;
    }

    const digitsBeforeCaret = input.value.slice(0, input.selectionStart ?? input.value.length).replace(/\D/g, '').length;
    input.value = formatPhone(input.value.replace(/\D/g, '').slice(0, 15));

    let caret = 0;
    for (let seenDigits = 0; caret < input.value.length && seenDigits < digitsBeforeCaret; caret++) {
        if (/\d/.test(input.value[caret])) {
            seenDigits++;
        }
    }
    input.setSelectionRange(caret, caret);
});

/**
 * reCAPTCHA v3 on the contact form ([data-recaptcha-site-key]). Google's script only loads once the visitor
 * starts filling in the form, so the rest of the page doesn't pay for it. On submit, the form waits for a fresh
 * token (they expire after two minutes) and sends it in the hidden recaptcha_token field; form.submit() skips
 * this listener, so it doesn't loop. If the script can't
 * load, the form is sent anyway and the server answers with an error.
 */
const loadRecaptcha = (siteKey) => {
    window.recaptchaLoading ??= new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(siteKey)}`;
        script.async = true;
        script.onload = () => window.grecaptcha.ready(resolve);
        script.onerror = reject;
        document.head.append(script);
    });

    return window.recaptchaLoading;
};

document.addEventListener('focusin', (event) => {
    const form = event.target.closest?.('form[data-recaptcha-site-key]');

    if (form) {
        loadRecaptcha(form.dataset.recaptchaSiteKey).catch(() => {});
    }
});

document.addEventListener('submit', async (event) => {
    const form = event.target.closest?.('form[data-recaptcha-site-key]');

    if (!form) {
        return;
    }

    event.preventDefault();
    form.querySelector('[type="submit"]')?.setAttribute('disabled', '');

    try {
        await loadRecaptcha(form.dataset.recaptchaSiteKey);
        form.elements.recaptcha_token.value = await window.grecaptcha.execute(form.dataset.recaptchaSiteKey, { action: 'contact' });
    } catch {
        // Sent without a token: the server shows the error under the message.
    }

    form.submit();
});

/**
 * Cookie banner (<x-cookie-consent />): saves the visitor's choice for 180 days (App\Services\CookieConsent).
 * Accepting loads Google Analytics right away; rejecting stops it and deletes its cookies (_ga, _ga_*).
 * The footer button [data-cookie-preferences] opens the banner again to change the choice.
 */
const CONSENT_COOKIE = 'cookie_consent';
const CONSENT_LIFETIME_SECONDS = 180 * 24 * 60 * 60;

const deleteAnalyticsCookies = () => {
    const rootDomain = window.location.hostname.replace(/^www\./, '');

    document.cookie
        .split('; ')
        .map((cookie) => cookie.split('=')[0])
        .filter((name) => name === '_ga' || name.startsWith('_ga_'))
        .forEach((name) => {
            ['', `; domain=${rootDomain}`, `; domain=.${rootDomain}`].forEach((domain) => {
                document.cookie = `${name}=; max-age=0; path=/${domain}`;
            });
        });
};

document.addEventListener('click', (event) => {
    const banner = document.querySelector('[data-cookie-consent]');
    const choiceButton = event.target.closest?.('[data-cookie-consent-choice]');

    if (banner && choiceButton) {
        const choice = choiceButton.dataset.cookieConsentChoice;
        const secure = window.location.protocol === 'https:' ? '; secure' : '';
        document.cookie = `${CONSENT_COOKIE}=${choice}; max-age=${CONSENT_LIFETIME_SECONDS}; path=/; samesite=lax${secure}`;
        banner.hidden = true;

        if (choice === 'accepted') {
            window.loadGoogleAnalytics?.();
        } else {
            window.disableGoogleAnalytics?.();
            deleteAnalyticsCookies();
        }

        return;
    }

    if (banner && event.target.closest?.('[data-cookie-preferences]')) {
        banner.hidden = false;
        banner.querySelector('[data-cookie-consent-choice]')?.focus();
    }
});
