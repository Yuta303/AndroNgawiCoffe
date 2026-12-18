<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleSocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleMailOAuthTest extends TestCase
{
    use RefreshDatabase;

    private const SENDER_EMAIL = 'sender@example.com';

    private const GMAIL_SEND_SCOPE = 'https://www.googleapis.com/auth/gmail.send';

    public function test_guest_is_redirected_to_login_before_starting_google_mail_oauth(): void
    {
        $this->get(route('google-mail.redirect'))
            ->assertRedirect(route('login'));
    }

    public function test_only_the_configured_sender_account_can_start_google_mail_oauth(): void
    {
        $this->configureGoogleMail();
        $otherUser = User::factory()->create(['email' => 'other@example.com']);

        $this->actingAs($otherUser)
            ->get(route('google-mail.redirect'))
            ->assertForbidden();
    }

    public function test_google_mail_oauth_requests_offline_gmail_send_access(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);

        $response = $this->actingAs($sender)->get(route('google-mail.redirect'));

        $response->assertRedirect();
        parse_str((string) parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertContains(self::GMAIL_SEND_SCOPE, explode(' ', $query['scope']));
        $this->assertSame('offline', $query['access_type']);
        $this->assertSame('consent', $query['prompt']);
        $this->assertSame(
            'http://localhost:8000/auth/google-mail/callback',
            $query['redirect_uri']
        );
    }

    public function test_callback_encrypts_and_persists_refresh_token_for_the_sender(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);
        $this->mockGoogleProvider($this->googleUser(
            self::SENDER_EMAIL,
            'private-refresh-token',
            [self::GMAIL_SEND_SCOPE],
        ));

        $response = $this->actingAs($sender)->get(route('google-mail.callback'));

        $response->assertRedirect(route('dashboard'))
            ->assertSessionHas('success')
            ->assertDontSee('private-refresh-token');

        $this->assertDatabaseHas('google_mail_connections', [
            'sender_email' => self::SENDER_EMAIL,
        ]);
        $encryptedRefreshToken = DB::table('google_mail_connections')
            ->where('sender_email', self::SENDER_EMAIL)
            ->value('refresh_token');
        $this->assertNotSame('private-refresh-token', $encryptedRefreshToken);
        $this->assertSame('private-refresh-token', Crypt::decryptString($encryptedRefreshToken));
    }

    public function test_callback_rejects_a_google_account_that_is_not_the_sender(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);
        $this->mockGoogleProvider($this->googleUser(
            'different@example.com',
            'private-refresh-token',
            [self::GMAIL_SEND_SCOPE],
        ));

        $this->actingAs($sender)
            ->get(route('google-mail.callback'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('google_mail');

        $this->assertDatabaseCount('google_mail_connections', 0);
    }

    public function test_callback_rejects_an_unverified_google_sender_email(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);
        $this->mockGoogleProvider($this->googleUser(
            self::SENDER_EMAIL,
            'private-refresh-token',
            [self::GMAIL_SEND_SCOPE],
            emailVerified: false,
        ));

        $this->actingAs($sender)
            ->get(route('google-mail.callback'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('google_mail');

        $this->assertDatabaseCount('google_mail_connections', 0);
    }

    public function test_callback_rejects_missing_gmail_send_scope(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);
        $this->mockGoogleProvider($this->googleUser(
            self::SENDER_EMAIL,
            'private-refresh-token',
            ['openid', 'email', 'profile'],
        ));

        $this->actingAs($sender)
            ->get(route('google-mail.callback'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('google_mail');

        $this->assertDatabaseCount('google_mail_connections', 0);
    }

    public function test_callback_rejects_a_missing_refresh_token(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);
        $this->mockGoogleProvider($this->googleUser(
            self::SENDER_EMAIL,
            null,
            [self::GMAIL_SEND_SCOPE],
        ));

        $this->actingAs($sender)
            ->get(route('google-mail.callback'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('google_mail');

        $this->assertDatabaseCount('google_mail_connections', 0);
    }

    public function test_callback_rejects_an_invalid_oauth_state(): void
    {
        $this->configureGoogleMail();
        $sender = User::factory()->create(['email' => self::SENDER_EMAIL]);
        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')
            ->once()
            ->andThrow(new InvalidStateException);
        Socialite::shouldReceive('buildProvider')
            ->once()
            ->andReturn($provider);

        $this->actingAs($sender)
            ->get(route('google-mail.callback'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('google_mail');

        $this->assertDatabaseCount('google_mail_connections', 0);
    }

    private function configureGoogleMail(): void
    {
        config([
            'services.google_mail.client_id' => 'gmail-client-id',
            'services.google_mail.client_secret' => 'gmail-client-secret',
            'services.google_mail.sender_email' => self::SENDER_EMAIL,
            'services.google_mail.redirect' => 'http://localhost:8000/auth/google-mail/callback',
        ]);
    }

    /**
     * @param  list<string>  $approvedScopes
     */
    private function googleUser(
        string $email,
        ?string $refreshToken,
        array $approvedScopes,
        bool $emailVerified = true,
    ): GoogleSocialiteUser {
        $googleUser = new GoogleSocialiteUser;
        $googleUser->setRaw(['email_verified' => $emailVerified]);
        $googleUser->map(['email' => $email]);
        $googleUser->refreshToken = $refreshToken;
        $googleUser->approvedScopes = $approvedScopes;

        return $googleUser;
    }

    private function mockGoogleProvider(GoogleSocialiteUser $googleUser): void
    {
        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('buildProvider')
            ->once()
            ->with(GoogleProvider::class, Mockery::type('array'))
            ->andReturn($provider);
    }
}
