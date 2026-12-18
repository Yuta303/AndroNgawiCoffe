<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleSocialiteUser;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        abort_unless(
            config('services.google.client_id') && config('services.google.client_secret'),
            503,
            'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET.'
        );

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->query('error')) {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Login Google dibatalkan.']);
        }

        try {
            /** @var GoogleSocialiteUser $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Sesi login Google tidak valid. Silakan coba lagi.']);
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $name = $googleUser->getName();
        $emailVerified = $googleUser->getRaw()['email_verified'] ?? false;

        if (! \is_string($googleId) || $googleId === '' || ! \is_string($email)
            || ! \filter_var($email, FILTER_VALIDATE_EMAIL) || $emailVerified !== true) {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Google tidak memberikan email terverifikasi untuk akun ini.']);
        }

        $user = DB::transaction(function () use ($email, $googleId, $name): ?User {
            $user = User::query()->where('google_id', $googleId)->first()
                ?? User::query()->where('email', $email)->first();

            $linkedGoogleId = $user?->getAttribute('google_id');

            if ($user && $linkedGoogleId !== null && $linkedGoogleId !== $googleId) {
                return null;
            }

            if (! $user) {
                $user = new User([
                    'name' => $name ?: Str::before($email, '@'),
                    'email' => $email,
                    'password' => Str::random(40),
                    'google_id' => $googleId,
                ]);
            } else {
                $user->setAttribute('google_id', $googleId);
            }

            $user->email_verified_at ??= now();
            $user->save();

            return $user;
        });

        if (! $user) {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Email ini sudah terhubung ke akun Google lain.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('auth_provider', 'google');

        return redirect()
            ->route('forum.index')
            ->with('success', 'Berhasil masuk dengan Google. Sekarang kamu bisa membagikan resep.');
    }
}
