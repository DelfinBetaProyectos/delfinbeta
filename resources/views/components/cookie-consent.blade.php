{{--
    Cookie banner, shown until the visitor accepts or rejects Google Analytics (the only optional
    cookie). Both choices get a button of the same size. The footer link "Cookies" opens it again.
    The buttons are handled in resources/js/app.js.
--}}
@php($cookieConsent = app(App\Services\CookieConsent::class))
@if ($cookieConsent->isAnalyticsAvailable())
    <section data-cookie-consent aria-labelledby="cookie-consent-title" {{ $attributes->merge(['hidden' => $cookieConsent->hasAnswered()])->class('fixed inset-x-0 bottom-0 z-50 px-4 pb-4 sm:px-6') }}>
        <div class="mx-auto flex max-w-site flex-wrap items-center gap-x-8 gap-y-4 rounded-card border border-line-dark bg-deep p-5 shadow-2xl sm:p-6">
            <div class="flex min-w-0 flex-[1_1_28rem] flex-col gap-1">
                <h2 id="cookie-consent-title" class="font-display text-lg font-medium text-white">{{ __('cookies.title') }}</h2>
                <p class="text-[15px] text-mist">
                    {{ __('cookies.body') }}
                    <a href="{{ route('privacy') }}" class="text-ice underline underline-offset-4 hover:text-white">{{ __('cookies.policy') }}</a>
                </p>
            </div>
            <div class="flex flex-[1_1_16rem] flex-wrap gap-3">
                <x-button variant="secondary" class="flex-1 focus-visible:ring-offset-deep" data-cookie-consent-choice="{{ App\Services\CookieConsent::REJECTED }}">{{ __('cookies.reject') }}</x-button>
                <x-button class="flex-1 focus-visible:ring-offset-deep" data-cookie-consent-choice="{{ App\Services\CookieConsent::ACCEPTED }}">{{ __('cookies.accept') }}</x-button>
            </div>
        </div>
    </section>
@endif
