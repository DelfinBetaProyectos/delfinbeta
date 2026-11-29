<?php

use App\Enums\ContactTopic;
use App\Mail\ContactConfirmation;
use App\Mail\ContactReceived;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Services\Recaptcha;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/**
 * @return array<string, string>
 */
function contactPayload(array $overrides = []): array
{
    return [
        'name' => 'Ana Pérez',
        'email' => 'ana@example.com',
        'topic' => 'talk',
        'message' => "Hola Dayan,\nme gustaría invitarte a una charla.",
        ...$overrides,
    ];
}

beforeEach(fn () => Mail::fake());

it('saves the message and queues both emails', function () {
    $this->withSession(['locale' => 'es'])
        ->from('/')
        ->post(route('contact.store'), contactPayload())
        ->assertRedirect(route('home').'#contacto')
        ->assertSessionHas('contact_sent');

    $contactMessage = ContactMessage::sole();
    expect($contactMessage)
        ->topic->toBe(ContactTopic::Talk)
        ->locale->toBe('es')
        ->page->toBe('/#contacto');

    Mail::assertQueued(ContactReceived::class, fn (ContactReceived $mail): bool => $mail->hasTo(config('site.email'))
        && $mail->hasReplyTo('ana@example.com', 'Ana Pérez')
        && ! $mail->hasCc(config('site.araguaneycode_email'))
        && $mail->locale === 'es');
    Mail::assertQueued(ContactConfirmation::class, fn (ContactConfirmation $mail): bool => $mail->hasTo('ana@example.com')
        && $mail->hasReplyTo(config('site.email')));
});

it('copies project inquiries to AraguaneyCode and mentions it in both emails', function () {
    $this->post(route('contact.store'), contactPayload(['topic' => 'project']))->assertRedirect();

    Mail::assertQueued(ContactReceived::class, function (ContactReceived $mail): bool {
        $mail->assertSeeInHtml(config('site.araguaneycode_email'));

        return $mail->hasCc(config('site.araguaneycode_email'));
    });
    Mail::assertQueued(ContactConfirmation::class, function (ContactConfirmation $mail): bool {
        $mail->assertSeeInHtml(config('site.araguaneycode_url'));

        return true;
    });
});

it('leaves the AraguaneyCode note out of other topics', function () {
    $contactMessage = ContactMessage::factory()->create();

    (new ContactReceived($contactMessage))->assertDontSeeInHtml(config('site.araguaneycode_email'));
    (new ContactConfirmation($contactMessage))->assertDontSeeInHtml('AraguaneyCode</a>', false);
});

it('confirms in the language the sender used on the site', function () {
    $this->withSession(['locale' => 'en'])->post(route('contact.store'), contactPayload())->assertRedirect(route('home').'#contact');

    Mail::assertQueued(ContactConfirmation::class, function (ContactConfirmation $mail): bool {
        $mail->assertHasSubject('Got your message, Ana')
            ->assertSeeInHtml('will reply personally within 48 hours');

        return $mail->locale === 'en';
    });
    Mail::assertQueued(ContactReceived::class, function (ContactReceived $mail): bool {
        $mail->assertHasSubject('[Charla] Nuevo mensaje de Ana · delfinbeta.tech')
            ->assertSeeInHtml('Versión en inglés');

        return $mail->locale === 'es';
    });
});

it('keeps the line breaks and escapes the message in the emails', function () {
    $contactMessage = ContactMessage::factory()->create(['message' => "Primera línea\n<script>alert(1)</script>"]);

    (new ContactConfirmation($contactMessage))
        ->assertSeeInHtml('Primera línea<br>', false)
        ->assertDontSeeInHtml('<script>alert(1)</script>', false);
});

it('silently drops submissions that fill the honeypot', function () {
    $this->withSession(['locale' => 'es'])
        ->post(route('contact.store'), contactPayload(['website' => 'https://spam.example']))
        ->assertRedirect(route('home').'#contacto')
        ->assertSessionHas('contact_sent');

    expect(ContactMessage::count())->toBe(0);
    Mail::assertNothingQueued();
});

it('validates the form and returns to the contact section', function (array $overrides, string $field) {
    $this->withSession(['locale' => 'es'])
        ->from('/')
        ->post(route('contact.store'), contactPayload($overrides))
        ->assertRedirect(route('home').'#contacto')
        ->assertSessionHasErrors($field);

    Mail::assertNothingQueued();
})->with([
    'missing name' => [['name' => ''], 'name'],
    'invalid email' => [['email' => 'no-es-correo'], 'email'],
    'unknown topic' => [['topic' => 'prices'], 'topic'],
    'short message' => [['message' => 'Hola'], 'message'],
]);

it('rate limits the form per visitor', function () {
    foreach (range(1, 3) as $attempt) {
        $this->post(route('contact.store'), contactPayload())->assertSessionHasNoErrors();
    }

    $this->withSession(['locale' => 'es'])
        ->from('/')
        ->post(route('contact.store'), contactPayload())
        ->assertRedirect(route('home').'#contacto')
        ->assertSessionHasErrors(['message' => __('home.contact.form.throttled', [], 'es')]);

    expect(ContactMessage::count())->toBe(3);
});

it('shows the thank-you message after sending', function () {
    $this->withSession(['locale' => 'es', 'contact_sent' => true])->get('/')
        ->assertOk()
        ->assertSeeText('¡Gracias por escribirme!')
        ->assertSeeText('en menos de 48 horas');
});

it('retries the emails when a delivery attempt fails or hangs', function (string $mailable) {
    $mail = new $mailable(ContactMessage::factory()->create());

    expect($mail)
        ->tries->toBe(3)
        ->backoff->toBe([10, 60])
        ->timeout->toBeLessThan(60);
})->with([ContactReceived::class, ContactConfirmation::class]);

it('links to the blog in the confirmation only once an article is published', function () {
    $contactMessage = ContactMessage::factory()->create();
    $blogLink = 'href="'.route('blog.index').'"';

    (new ContactConfirmation($contactMessage))->assertDontSeeInHtml($blogLink, false);

    Article::factory()->create();

    (new ContactConfirmation($contactMessage))->assertSeeInHtml($blogLink, false);
});

it('signs the confirmation with the DEV profile among the social links', function () {
    (new ContactConfirmation(ContactMessage::factory()->create()))
        ->assertSeeInHtml('href="https://dev.to/delfinbeta"', false);
});

it('saves the phone with only its digits', function () {
    $this->post(route('contact.store'), contactPayload(['phone' => '+58 (424) 317-2126']))->assertRedirect();

    expect(ContactMessage::sole()->phone)->toBe('584243172126');
    Mail::assertQueued(ContactReceived::class, function (ContactReceived $mail): bool {
        $mail->assertSeeInHtml('href="https://wa.me/584243172126"', false);

        return true;
    });
});

it('accepts a message without a phone', function () {
    $this->post(route('contact.store'), contactPayload(['phone' => '']))->assertSessionHasNoErrors();

    expect(ContactMessage::sole()->phone)->toBeNull();
});

it('rejects phones with letters or the wrong length', function (string $phone) {
    $this->post(route('contact.store'), contactPayload(['phone' => $phone]))->assertSessionHasErrors('phone');

    expect(ContactMessage::count())->toBe(0);
})->with([
    'letters' => ['+58 424 ABC 2126'],
    'too short' => ['+58 424'],
    'too long' => ['+58 424 317 2126 1234'],
]);

describe('reCAPTCHA', function () {
    beforeEach(function () {
        config([
            'services.recaptcha.site_key' => 'site-key',
            'services.recaptcha.secret_key' => 'secret-key',
            'services.recaptcha.min_score' => 0.5,
        ]);
        Http::preventStrayRequests();
    });

    it('accepts messages Google scores as a person', function () {
        Http::fake([Recaptcha::VERIFY_URL => Http::response(['success' => true, 'action' => 'contact', 'score' => 0.9])]);

        $this->post(route('contact.store'), contactPayload(['recaptcha_token' => 'token-123']), ['REMOTE_ADDR' => '203.0.113.7'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('contact_sent');

        expect(ContactMessage::count())->toBe(1);
        Http::assertSent(fn (Request $request): bool => $request['secret'] === 'secret-key'
            && $request['response'] === 'token-123'
            && $request['remoteip'] === '203.0.113.7');
    });

    it('rejects messages Google does not trust and shows the error under the message', function (array $verdict, array $payload) {
        Http::fake([Recaptcha::VERIFY_URL => Http::response($verdict)]);

        $this->withSession(['locale' => 'es'])
            ->from('/')
            ->post(route('contact.store'), contactPayload($payload))
            ->assertRedirect(route('home').'#contacto')
            ->assertSessionHasErrors(['message' => __('home.contact.form.recaptcha_failed', [], 'es')]);

        expect(ContactMessage::count())->toBe(0);
        Mail::assertNothingQueued();
    })->with([
        'low score' => [['success' => true, 'action' => 'contact', 'score' => 0.1], ['recaptcha_token' => 'token-123']],
        'token from another action' => [['success' => true, 'action' => 'login', 'score' => 0.9], ['recaptcha_token' => 'token-123']],
        'invalid token' => [['success' => false, 'error-codes' => ['invalid-input-response']], ['recaptcha_token' => 'token-123']],
        'missing token' => [['success' => true, 'action' => 'contact', 'score' => 0.9], []],
    ]);

    it('lets messages through when Google cannot be reached', function () {
        Http::fake([Recaptcha::VERIFY_URL => Http::failedConnection()]);

        $this->post(route('contact.store'), contactPayload(['recaptcha_token' => 'token-123']))->assertSessionHasNoErrors();

        expect(ContactMessage::count())->toBe(1);
    });

    it('adds the site key and the Google notice to the form', function () {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-recaptcha-site-key="site-key"', false)
            ->assertSee('name="recaptcha_token"', false)
            ->assertSee('https://policies.google.com/privacy', false);
    });
});

it('leaves reCAPTCHA out of the form while its keys are empty', function () {
    config(['services.recaptcha.site_key' => null, 'services.recaptcha.secret_key' => null]);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('data-recaptcha-site-key', false)
        ->assertDontSee('https://policies.google.com/privacy', false);
});
