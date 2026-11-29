<?php

it('renders the privacy policy in the visitor language', function (string $locale, string $heading) {
    $this->withSession(['locale' => $locale])
        ->get('/privacidad')
        ->assertOk()
        ->assertSee("<html lang=\"{$locale}\"", false)
        ->assertSeeText($heading)
        ->assertSee('href="mailto:'.config('site.email').'"', false)
        ->assertSee('href="mailto:'.config('site.araguaneycode_email').'"', false);
})->with([
    'spanish' => ['es', 'Qué datos recojo'],
    'english' => ['en', 'What data I collect'],
]);

it('links the privacy policy from the footer', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('href="'.route('privacy').'"', false);
});

it('lets visitors reopen the cookie banner from the policy when analytics is on', function () {
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);

    $this->get('/privacidad')
        ->assertOk()
        ->assertSee('data-cookie-preferences class="font-medium', false);
});

it('shows the cookie choice as plain text when analytics is off', function () {
    config(['services.google_analytics.measurement_id' => null]);

    $this->withSession(['locale' => 'es'])
        ->get('/privacidad')
        ->assertOk()
        ->assertSeeText('cambiar tu elección de cookies')
        ->assertDontSee('data-cookie-preferences', false);
});
