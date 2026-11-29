<?php

use App\Models\User;
use App\Services\CookieConsent;
use App\Services\GoogleAnalytics;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('asks for a token with a signed service account assertion and reuses it', function () {
    fakeGoogleAnalytics(fn (array $report): array => [[['20261101'], [3]]]);
    $analytics = new GoogleAnalytics;

    $rows = $analytics->runReport(['dimensions' => [['name' => 'date']], 'metrics' => [['name' => 'sessions']]]);
    $analytics->runReport(['metrics' => [['name' => 'eventCount']]]);

    expect($rows)->toBe([['dimensions' => ['20261101'], 'metrics' => [3.0]]]);

    Http::assertSentCount(3);
    Http::assertSent(function (Request $request): bool {
        if (! str_contains($request->url(), 'oauth2.googleapis.com')) {
            return false;
        }

        [, $claims] = explode('.', $request['assertion']);
        $claims = json_decode(base64_decode(strtr($claims, '-_', '+/')), true);

        return $request['grant_type'] === 'urn:ietf:params:oauth:grant-type:jwt-bearer'
            && $claims['iss'] === 'reader@delfinbeta.iam.gserviceaccount.com'
            && $claims['scope'] === 'https://www.googleapis.com/auth/analytics.readonly';
    });
});

it('is not configured without a property or a readable key', function () {
    config(['services.google_analytics.property_id' => '123', 'services.google_analytics.credentials' => '/missing/key.json']);

    expect((new GoogleAnalytics)->isConfigured())->toBeFalse();

    config(['services.google_analytics.property_id' => null, 'services.google_analytics.credentials' => __FILE__]);

    expect((new GoogleAnalytics)->isConfigured())->toBeFalse();
});

it('asks for consent before loading Google Analytics', function () {
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);

    $this->withSession(['locale' => 'es'])
        ->get('/')
        ->assertOk()
        ->assertSee('data-cookie-consent aria-labelledby="cookie-consent-title"', false)
        ->assertDontSee('hidden="hidden"', false)
        ->assertSeeText('Rechazar')
        ->assertSee('data-cookie-preferences', false)
        ->assertDontSee('window.loadGoogleAnalytics();', false);
});

it('loads Google Analytics with the site language once the visitor accepts', function () {
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);

    $this->withSession(['locale' => 'es'])
        ->withUnencryptedCookie(CookieConsent::COOKIE, CookieConsent::ACCEPTED)
        ->get('/')
        ->assertSee('googletagmanager.com', false)
        ->assertSee("gtag('config', 'G-TEST123'", false)
        ->assertSee("site_locale: 'es'", false)
        ->assertSee('window.loadGoogleAnalytics();', false)
        ->assertSee('hidden="hidden"', false);
});

it('keeps Google Analytics off when the visitor rejects', function () {
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);

    $this->withUnencryptedCookie(CookieConsent::COOKIE, CookieConsent::REJECTED)
        ->get('/')
        ->assertDontSee('window.loadGoogleAnalytics();', false)
        ->assertSee('hidden="hidden"', false);
});

it('leaves Google Analytics and the cookie banner out for the signed-in owner', function () {
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);

    $this->actingAs(User::factory()->create())
        ->withUnencryptedCookie(CookieConsent::COOKIE, CookieConsent::ACCEPTED)
        ->get('/')
        ->assertDontSee('googletagmanager.com', false)
        ->assertDontSee('data-cookie-consent', false);
});

it('does not load Google Analytics nor ask for consent without a measurement ID', function () {
    config(['services.google_analytics.measurement_id' => null]);

    $this->get('/')
        ->assertDontSee('googletagmanager.com', false)
        ->assertDontSee('data-cookie-consent', false)
        ->assertDontSee('data-cookie-preferences', false);
});
