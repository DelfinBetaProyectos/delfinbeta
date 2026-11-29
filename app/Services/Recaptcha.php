<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Google reCAPTCHA v3: the contact form gets an invisible token that Google scores from 0 (bot) to 1 (person).
 * It stays off while the keys are empty (local and tests), so the form keeps working without them.
 */
class Recaptcha
{
    /**
     * Google endpoint that checks a token.
     */
    public const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    /**
     * Action the contact form sends with its token, checked so tokens from other pages are rejected.
     */
    public const CONTACT_ACTION = 'contact';

    /**
     * Whether both keys are set.
     */
    public function isEnabled(): bool
    {
        return filled(config('services.recaptcha.site_key')) && filled(config('services.recaptcha.secret_key'));
    }

    /**
     * Whether Google scores the token as a person sending the contact form.
     *
     * If Google can't be reached the message is let through (and logged), so an outage doesn't lose real messages.
     */
    public function passes(?string $token, ?string $ip = null): bool
    {
        if (! $this->isEnabled()) {
            return true;
        }

        if (blank($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(5)->post(self::VERIFY_URL, [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $token,
                'remoteip' => $ip,
            ]);
        } catch (ConnectionException $exception) {
            Log::warning('reCAPTCHA could not be reached; contact message let through.', ['error' => $exception->getMessage()]);

            return true;
        }

        if ($response->failed()) {
            Log::warning('reCAPTCHA answered with an error; contact message let through.', ['status' => $response->status()]);

            return true;
        }

        return $response->json('success') === true
            && $response->json('action') === self::CONTACT_ACTION
            && (float) $response->json('score', 0) >= (float) config('services.recaptcha.min_score');
    }
}
