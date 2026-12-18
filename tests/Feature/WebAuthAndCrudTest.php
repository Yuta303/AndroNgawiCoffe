<?php

namespace Tests\Feature;

use App\Models\Bean;
use App\Models\BrewLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAuthAndCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_diarahkan_ke_login_dan_bisa_register_login_logout(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('beans.index'))->assertRedirect(route('login'));
        $this->get(route('brew-logs.index'))->assertRedirect(route('login'));

        // Register
        $registerResponse = $this->post(route('register.store'), [
            'name' => 'Barista Test',
            'email' => 'barista@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'barista@example.com']);

        $user = User::where('email', 'barista@example.com')->firstOrFail();
        $this->assertNotNull($user->fresh()->email_verified_at);

        // Logout
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        // Login
        $this->post(route('login.attempt'), [
            'email' => 'barista@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_akun_unverified_tetap_masuk(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => 'unverified@example.com',
            'password' => 'rahasia123',
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'unverified@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_crud_beans_dan_proteksi_kepemilikan(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        // Create bean
        $storeRes = $this->actingAs($user)->post(route('beans.store'), [
            'nama_kopi' => 'Toraja Sapan',
            'roastery' => 'Androngawi Roasters',
            'origin' => 'Tana Toraja',
            'proses' => 'Washed',
            'roast_level' => 'Medium',
            'roast_date' => now()->subDays(7)->toDateString(),
            'berat_awal_gram' => 250,
        ]);

        $bean = Bean::firstOrFail();
        $storeRes->assertRedirect(route('beans.show', $bean));
        $this->assertEquals(250.0, $bean->sisa_gram);
        $this->assertEquals('aktif', $bean->status);

        // Index & Show
        $this->actingAs($user)->get(route('beans.index'))->assertOk()->assertSee('Toraja Sapan');
        $this->actingAs($user)->get(route('beans.show', $bean))->assertOk()->assertSee('Toraja Sapan');

        // Other user forbidden
        $this->actingAs($otherUser)->get(route('beans.show', $bean))->assertForbidden();
        $this->actingAs($otherUser)->get(route('beans.edit', $bean))->assertForbidden();
        $this->actingAs($otherUser)->delete(route('beans.destroy', $bean))->assertForbidden();

        // Update bean
        $this->actingAs($user)->put(route('beans.update', $bean), [
            'nama_kopi' => 'Toraja Sapan Reserve',
            'roastery' => 'Androngawi Roasters',
            'origin' => 'Tana Toraja',
            'proses' => 'Honey',
            'roast_level' => 'Light-Medium',
            'roast_date' => now()->subDays(7)->toDateString(),
            'berat_awal_gram' => 250,
            'sisa_gram' => 0,
            'status' => 'aktif',
        ])->assertRedirect(route('beans.show', $bean));

        $bean->refresh();
        $this->assertEquals('Toraja Sapan Reserve', $bean->nama_kopi);
        $this->assertEquals('habis', $bean->status);

        // Delete bean
        $this->actingAs($user)->delete(route('beans.destroy', $bean))
            ->assertRedirect(route('beans.index'));
        $this->assertDatabaseMissing('beans', ['id' => $bean->id]);
    }

    public function test_crud_brew_logs_dan_sinkronisasi_stok_otomatis(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $bean = Bean::create([
            'user_id' => $user->id,
            'nama_kopi' => 'Gayo Pantan Musara',
            'roastery' => 'Androngawi Roasters',
            'origin' => 'Aceh Gayo',
            'proses' => 'Washed',
            'roast_level' => 'Light-Medium',
            'roast_date' => now()->subDays(10)->toDateString(),
            'berat_awal_gram' => 200,
            'sisa_gram' => 200,
            'status' => 'aktif',
        ]);

        // Store brew log (dose 15g -> sisa 185g)
        $storeRes = $this->actingAs($user)->post(route('brew-logs.store'), [
            'bean_id' => $bean->id,
            'alat_seduh' => 'V60',
            'grind_size' => '22 klik',
            'dose_gram' => 15,
            'yield_gram' => 250,
            'waktu_detik' => 150,
            'suhu_air' => 92,
            'tasting_notes' => 'Floral dan manis',
            'rating' => 5,
            'is_favorite' => 1,
        ]);

        $brewLog = BrewLog::firstOrFail();
        $storeRes->assertRedirect(route('brew-logs.show', $brewLog));

        $bean->refresh();
        $this->assertEquals(185.0, $bean->sisa_gram);
        $this->assertTrue($brewLog->is_favorite);

        // Other user forbidden
        $this->actingAs($otherUser)->get(route('brew-logs.show', $brewLog))->assertForbidden();

        // Update brew log (dose 20g -> sisa 180g)
        $this->actingAs($user)->put(route('brew-logs.update', $brewLog), [
            'bean_id' => $bean->id,
            'alat_seduh' => 'Origami Dripper',
            'grind_size' => '21 klik',
            'dose_gram' => 20,
            'yield_gram' => 300,
            'waktu_detik' => 160,
            'suhu_air' => 93,
            'tasting_notes' => 'Lebih juicy',
            'rating' => 4,
        ])->assertRedirect(route('brew-logs.show', $brewLog));

        $bean->refresh();
        $brewLog->refresh();
        $this->assertEquals(180.0, $bean->sisa_gram);
        $this->assertFalse($brewLog->is_favorite);

        // Toggle favorite
        $this->actingAs($user)->patch(route('brew-logs.favorite', $brewLog))
            ->assertRedirect();
        $this->assertTrue($brewLog->fresh()->is_favorite);

        // Destroy brew log (kembalikan 20g -> sisa 200g)
        $this->actingAs($user)->delete(route('brew-logs.destroy', $brewLog))
            ->assertRedirect(route('brew-logs.index'));

        $bean->refresh();
        $this->assertEquals(200.0, $bean->sisa_gram);
        $this->assertDatabaseMissing('brew_logs', ['id' => $brewLog->id]);
    }
}
