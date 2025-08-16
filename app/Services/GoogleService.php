<?php
namespace App\Services;

use Google_Client;
use Google_Service_Calendar;
use Google_Service_Gmail;
use Google_Service_Tasks;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GoogleService
{
    public static function client(): Google_Client
    {
        $user = Auth::user();

        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setAccessType('offline');

        // Set scopes in case we need to refresh
        $client->setScopes([
            'openid','profile','email',
            Google_Service_Calendar::CALENDAR_EVENTS_READONLY,
            Google_Service_Gmail::GMAIL_READONLY,
            Google_Service_Tasks::TASKS_READONLY,
        ]);

        // Load access token
        $tokenPayload = $user->google_token ? json_decode($user->google_token, true) : [];
        if (!isset($tokenPayload['access_token']) && isset($tokenPayload['id_token'])) {
            // Some Socialite versions put only id_token; fall back to stored fields
            $tokenPayload['access_token'] = $tokenPayload['access_token'] ?? null;
        }
        if (!isset($tokenPayload['access_token'])) {
            // Try to reconstruct minimal token
            $tokenPayload['access_token'] = $tokenPayload['access_token'] ?? null;
        }

        if ($user->google_refresh_token) {
            $tokenPayload['refresh_token'] = $user->google_refresh_token;
        }

        $client->setAccessToken($tokenPayload);

        // Refresh if expired and we have a refresh_token
        if ($client->isAccessTokenExpired() && $user->google_refresh_token) {
            $client->fetchAccessTokenWithRefreshToken($user->google_refresh_token);
            $newToken = $client->getAccessToken();

            $user->google_token = json_encode($newToken);
            $user->google_token_expires_at = isset($newToken['expires_in'])
                ? now()->addSeconds($newToken['expires_in'])
                : null;
            $user->save();
        }

        return $client;
    }
}