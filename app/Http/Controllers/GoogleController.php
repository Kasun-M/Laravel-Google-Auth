<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/calendar.events.readonly',
                'https://www.googleapis.com/auth/gmail.readonly',
                'https://www.googleapis.com/auth/tasks.readonly',
            ])
            ->with(['access_type' => 'offline', 'prompt' => 'consent'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                'google_id' => $googleUser->getId(),
                'password' => bcrypt(str()->random(16)), // fill password if required
            ]
        );

        // Save Google tokens safely
        $tokenResponse  = $googleUser->tokenResponse ?? [];
        $accessToken    = $googleUser->token;
        $refreshToken   = $googleUser->refreshToken ?? ($tokenResponse['refresh_token'] ?? null);
        $expiresIn      = $googleUser->expiresIn ?? ($tokenResponse['expires_in'] ?? null);

        $user->google_token = json_encode(['access_token' => $accessToken]);
        $user->google_refresh_token = $refreshToken;
        $user->google_token_expires_at = $expiresIn ? now()->addSeconds($expiresIn) : null;
        $user->save();

        Auth::login($user, true);

        return redirect('/dashboard'); // redirect wherever you need
    }
}
