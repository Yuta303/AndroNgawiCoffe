<?php

namespace Tests\Feature;

use App\Models\BrewLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

class GoogleForumAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_login_cannot_share_a_recipe(): void
    {
        $user = User::factory()->create();
        $recipe = $this->createRecipe($user);

        $this->actingAs($user)
            ->from(route('brew-logs.show', $recipe))
            ->withSession(['auth_provider' => 'password'])
            ->patch(route('brew-logs.share', $recipe))
            ->assertRedirect(route('brew-logs.show', $recipe))
            ->assertSessionHasErrors('google');

        $this->assertDatabaseHas('brew_logs', [
            'id' => (int) $recipe->getKey(),
            'is_public' => false,
        ]);
    }

    public function test_password_login_is_prompted_to_use_google_on_a_recipe(): void
    {
        $user = User::factory()->create();
        $recipe = $this->createRecipe($user);

        $this->actingAs($user)
            ->withSession(['auth_provider' => 'password'])
            ->get(route('brew-logs.show', $recipe))
            ->assertOk()
            ->assertSee('Masuk Google untuk Berbagi')
            ->assertSee(route('google.redirect'));
    }

    public function test_google_login_can_share_a_recipe(): void
    {
        $user = User::factory()->create();
        $recipe = $this->createRecipe($user);

        $this->actingAs($user)
            ->withSession(['auth_provider' => 'google'])
            ->patch(route('brew-logs.share', $recipe))
            ->assertRedirect();

        $this->assertDatabaseHas('brew_logs', [
            'id' => (int) $recipe->getKey(),
            'is_public' => true,
        ]);
    }

    public function test_google_login_creates_an_account_and_authenticates_the_user(): void
    {
        $this->mockGoogleUser([
            'id' => 'google-user-123',
            'email' => 'barista@example.com',
            'name' => 'Google Barista',
            'email_verified' => true,
        ]);

        $response = $this->get(route('google.callback'));

        $user = User::query()->where('email', 'barista@example.com')->firstOrFail();

        $response->assertRedirect(route('forum.index'))
            ->assertSessionHas('auth_provider', 'google');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => (int) $user->getKey(),
            'google_id' => 'google-user-123',
        ]);
    }

    public function test_google_login_links_an_existing_account_with_a_verified_email(): void
    {
        $user = User::factory()->create([
            'email' => 'barista@example.com',
        ]);
        $this->mockGoogleUser([
            'id' => 'google-user-456',
            'email' => 'barista@example.com',
            'name' => 'Google Barista',
            'email_verified' => true,
        ]);

        $response = $this->get(route('google.callback'));

        $response->assertRedirect(route('forum.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => (int) $user->getKey(),
            'google_id' => 'google-user-456',
        ]);
    }

    public function test_google_login_rejects_an_unverified_email(): void
    {
        $this->mockGoogleUser([
            'id' => 'google-user-789',
            'email' => 'unverified@example.com',
            'name' => 'Unverified User',
            'email_verified' => false,
        ]);

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'unverified@example.com']);
    }

    public function test_google_login_button_starts_oauth_redirect(): void
    {
        config([
            'services.google.client_id' => 'google-client',
            'services.google.client_secret' => 'google-secret',
        ]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect()->away('https://accounts.google.com/o/oauth2/auth'));
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $this->get(route('google.redirect'))
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_google_login_redirect_reports_missing_credentials(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get(route('google.redirect'))
            ->assertServiceUnavailable();
    }

    /**
     * @param  array{id: string, email: string, name: string, email_verified: bool}  $attributes
     */
    private function mockGoogleUser(array $attributes): void
    {
        $googleUser = (new GoogleUser)
            ->setRaw(['email_verified' => $attributes['email_verified']])
            ->map([
                'id' => $attributes['id'],
                'email' => $attributes['email'],
                'name' => $attributes['name'],
            ]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);
    }

    private function createRecipe(User $user): BrewLog
    {
        $bean = $user->beans()->create([
            'nama_kopi' => 'Test Coffee',
            'roastery' => 'Test Roastery',
            'origin' => 'Aceh Gayo',
            'proses' => 'Washed',
            'roast_level' => 'Medium',
            'roast_date' => now()->subDays(7)->toDateString(),
            'berat_awal_gram' => 250,
            'sisa_gram' => 250,
            'status' => 'aktif',
        ]);

        return $user->brewLogs()->create([
            'bean_id' => $bean->id,
            'alat_seduh' => 'V60',
            'grind_size' => 'Medium-fine',
            'dose_gram' => 15,
            'yield_gram' => 250,
            'waktu_detik' => 150,
            'suhu_air' => 92,
            'rating' => 5,
            'is_favorite' => false,
        ]);
    }
}
