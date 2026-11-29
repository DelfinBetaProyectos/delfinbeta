<?php

namespace App\Services;

use Illuminate\Http\Request;

/**
 * The visitor's choice on the cookie banner. Google Analytics is the only optional cookie on the site, so the
 * banner only shows where Analytics would load, and Analytics only loads after the visitor accepts.
 *
 * The browser writes the choice (resources/js/app.js), so the cookie is left unencrypted (bootstrap/app.php).
 */
class CookieConsent
{
    /**
     * Name of the cookie that stores the choice.
     */
    public const COOKIE = 'cookie_consent';

    /**
     * Value stored when the visitor accepts analytics cookies.
     */
    public const ACCEPTED = 'accepted';

    /**
     * Value stored when the visitor rejects analytics cookies.
     */
    public const REJECTED = 'rejected';

    /**
     * Days the choice is kept before the banner asks again.
     */
    public const LIFETIME_DAYS = 180;

    public function __construct(private Request $request) {}

    /**
     * Whether this page would load Google Analytics: a measurement ID is set and the visitor is not the signed-in owner.
     */
    public function isAnalyticsAvailable(): bool
    {
        return filled(config('services.google_analytics.measurement_id')) && $this->request->user() === null;
    }

    /**
     * Whether the visitor accepted analytics cookies.
     */
    public function acceptsAnalytics(): bool
    {
        return $this->request->cookie(self::COOKIE) === self::ACCEPTED;
    }

    /**
     * Whether the visitor already accepted or rejected, so the banner stays hidden.
     */
    public function hasAnswered(): bool
    {
        return in_array($this->request->cookie(self::COOKIE), [self::ACCEPTED, self::REJECTED], true);
    }
}
