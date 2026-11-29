{{--
    Google Analytics 4 on the public site, only when a measurement ID is configured, the visitor is
    not the signed-in owner and they accepted analytics cookies (<x-cookie-consent />). Accepting on
    the banner loads it right away without a reload; rejecting stops it and deletes its cookies.
    Every hit carries the site language (`site_locale`, registered in GA4 as an event-scoped custom
    dimension) so the dashboard can filter by language.
--}}
@php($cookieConsent = app(App\Services\CookieConsent::class))
@if ($cookieConsent->isAnalyticsAvailable())
    @php($measurementId = config('services.google_analytics.measurement_id'))
    <script>
        window.loadGoogleAnalytics = () => {
            window[@js('ga-disable-'.$measurementId)] = false;

            if (window.gtag) {
                return;
            }

            const script = document.createElement('script');
            script.async = true;
            script.src = @js('https://www.googletagmanager.com/gtag/js?id='.$measurementId);
            document.head.append(script);

            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { dataLayer.push(arguments); };
            gtag('js', new Date());
            gtag('config', @js($measurementId), { site_locale: @js(app()->getLocale()) });
        };

        window.disableGoogleAnalytics = () => {
            window[@js('ga-disable-'.$measurementId)] = true;
        };

        @if ($cookieConsent->acceptsAnalytics())
            window.loadGoogleAnalytics();
        @endif
    </script>
@endif
