<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleSocialiteUser;

class GoogleMailOAuthController extends Controller
{
    private const GMAIL_SEND_SCOPE = 'https://www.googleapis.com/auth/gmail.send';

    public function redirect(Request $request): RedirectResponse
    {
        $this->authorizeSender($request);

        return $this->googleProvider()
            ->scopes([self::GMAIL_SEND_SCOPE])
            ->with([
                'access_type' => 'offline',
                'include_granted_scopes' => 'true',
                'prompt' => 'consent',
            ])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $senderEmail = $this->authorizeSender($request);

        if ($request->query('error')) {
            return redirect()
                ->route('dashboard')
                ->withErrors(['google_mail' => 'Izin Gmail API tidak diberikan.']);
        }

        try {
            /** @var GoogleSocialiteUser $googleUser */
            $googleUser = $this->googleProvider()->user();
        } catch (InvalidStateException) {
            return redirect()
                ->route('dashboard')
                ->withErrors(['google_mail' => 'Sesi OAuth Gmail tidak valid. Silakan mulai ulang koneksi.']);
        }

        $googleEmail = $googleUser->getEmail();
        $emailVerified = $googleUser->getRaw()['email_verified'] ?? false;

        if (! is_string($googleEmail)
            || ! filter_var($googleEmail, FILTER_VALIDATE_EMAIL)
            || $emailVerified !== true
            || ! hash_equals($senderEmail, Str::lower($googleEmail))) {
            return redirect()
                ->route('dashboard')
                ->withErrors(['google_mail' => 'Akun Google yang diizinkan harus sama dengan email pengirim.']);
        }

        if (! in_array(self::GMAIL_SEND_SCOPE, $googleUser->approvedScopes ?? [], true)) {
            return redirect()
                ->route('dashboard')
                ->withErrors(['google_mail' => 'Izin untuk mengirim email melalui Gmail tidak diberikan.']);
        }

        if (! is_string($googleUser->refreshToken) || $googleUser->refreshToken === '') {
            return redirect()
                ->route('dashboard')
                ->withErrors([
                    'google_mail' => 'Google tidak memberikan refresh token. Cabut akses aplikasi di akun Google lalu hubungkan kembali.',
                ]);
        }

        DB::table('google_mail_connections')->upsert(
            [[
                'sender_email' => $senderEmail,
                'refresh_token' => Crypt::encryptString($googleUser->refreshToken),
                'created_at' => now(),
                'updated_at' => now(),
            ]],
            ['sender_email'],
            ['refresh_token', 'updated_at']
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Akun Gmail berhasil dihubungkan untuk pengiriman email.');
    }

    private function authorizeSender(Request $request): string
    {
        $senderEmail = config('services.google_mail.sender_email');

        abort_unless(
            is_string($senderEmail) && filter_var($senderEmail, FILTER_VALIDATE_EMAIL),
            503,
            'Atur GOOGLE_MAIL_SENDER_EMAIL sebelum menghubungkan Gmail.'
        );

        $user = $request->user();

        abort_unless(
            $user instanceof User && hash_equals(Str::lower($senderEmail), Str::lower($user->email)),
            403,
            'Hanya akun aplikasi yang sama dengan email pengirim yang dapat menghubungkan Gmail.'
        );

        return Str::lower($senderEmail);
    }

    private function googleProvider(): GoogleProvider
    {
        $clientId = config('services.google_mail.client_id');
        $clientSecret = config('services.google_mail.client_secret');
        $redirect = config('services.google_mail.redirect');

        abort_unless(
            is_string($clientId) && $clientId !== ''
                && is_string($clientSecret) && $clientSecret !== ''
                && is_string($redirect) && $redirect !== '',
            503,
            'Konfigurasi OAuth Gmail belum lengkap.'
        );

        return Socialite::buildProvider(GoogleProvider::class, [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect' => $redirect,
        ]);
    }
}
