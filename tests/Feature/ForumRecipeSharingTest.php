<?php

namespace Tests\Feature;

use App\Models\BrewLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ForumRecipeSharingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_shared_forum_recipes(): void
    {
        $recipe = $this->createRecipe(User::factory()->create(), true);

        $this->get(route('forum.index'))
            ->assertOk()
            ->assertSee('Test Coffee');

        $this->get(route('forum.show', $recipe))
            ->assertOk()
            ->assertSee('Medium-fine');
    }

    public function test_forum_lists_shared_recipes_and_hides_private_recipes(): void
    {
        $user = User::factory()->create();
        $sharedRecipe = $this->createRecipe($user, true, [
            'tasting_notes' => 'Floral dan manis',
        ]);
        $privateRecipe = $this->createRecipe($user, false, [
            'tasting_notes' => 'Catatan pribadi',
        ]);

        $response = $this->actingAs($user)->get(route('forum.index'));

        $response->assertOk()
            ->assertSee('Test Coffee')
            ->assertSee('Floral dan manis')
            ->assertDontSee('Catatan pribadi');

        $this->get(route('forum.show', $sharedRecipe))->assertOk();
        $this->get(route('forum.show', $privateRecipe))->assertNotFound();
    }

    public function test_owner_can_publish_and_unpublish_a_recipe(): void
    {
        $user = User::factory()->create();
        $recipe = $this->createRecipe($user);

        $this->actingAs($user)
            ->withSession(['auth_provider' => 'google'])
            ->from(route('brew-logs.show', $recipe))
            ->patch(route('brew-logs.share', $recipe))
            ->assertRedirect(route('brew-logs.show', $recipe));

        $this->assertDatabaseHas('brew_logs', [
            'id' => (int) $recipe->getKey(),
            'is_public' => true,
        ]);
        $this->get(route('forum.show', $recipe))->assertOk();

        $this->from(route('brew-logs.show', $recipe))
            ->withSession(['auth_provider' => 'google'])
            ->patch(route('brew-logs.share', $recipe))
            ->assertRedirect(route('brew-logs.show', $recipe));

        $this->assertDatabaseHas('brew_logs', [
            'id' => (int) $recipe->getKey(),
            'is_public' => false,
        ]);
        $this->get(route('forum.show', $recipe))->assertNotFound();
    }

    public function test_user_cannot_publish_another_users_recipe(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $recipe = $this->createRecipe($owner);

        $this->actingAs($otherUser)
            ->withSession(['auth_provider' => 'google'])
            ->patch(route('brew-logs.share', $recipe))
            ->assertForbidden();

        $this->assertDatabaseHas('brew_logs', [
            'id' => (int) $recipe->getKey(),
            'is_public' => false,
        ]);
    }

    public function test_forum_escapes_user_supplied_content(): void
    {
        $maliciousText = '<script>alert(1)</script>';
        $user = User::factory()->create([
            'name' => $maliciousText,
        ]);
        $recipe = $this->createRecipe($user, true, [
            'tasting_notes' => $maliciousText,
        ]);

        $response = $this->actingAs($user)->get(route('forum.show', $recipe));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($maliciousText, false);
    }

    public function test_user_can_like_dislike_and_remove_a_forum_reaction(): void
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        $recipe = $this->createRecipe($owner, true);

        $this->actingAs($viewer)
            ->post(route('forum.reaction', $recipe), ['value' => 1])
            ->assertRedirect();

        $this->assertDatabaseHas('brew_log_reactions', [
            'brew_log_id' => $recipe->id,
            'user_id' => $viewer->id,
            'value' => 1,
        ]);

        $this->post(route('forum.reaction', $recipe), ['value' => -1])
            ->assertRedirect();

        $this->assertDatabaseHas('brew_log_reactions', [
            'brew_log_id' => $recipe->id,
            'user_id' => $viewer->id,
            'value' => -1,
        ]);

        $this->post(route('forum.reaction', $recipe), ['value' => -1])
            ->assertRedirect();

        $this->assertDatabaseMissing('brew_log_reactions', [
            'brew_log_id' => $recipe->id,
            'user_id' => $viewer->id,
        ]);
    }

    public function test_guest_cannot_react_to_a_recipe(): void
    {
        $recipe = $this->createRecipe(User::factory()->create(), true);

        $this->post(route('forum.reaction', $recipe), ['value' => 1])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('brew_log_reactions', 0);
    }

    public function test_user_can_upload_a_recipe_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $bean = $user->beans()->create([
            'nama_kopi' => 'Gayo',
            'roastery' => 'Androngawi',
            'origin' => 'Aceh',
            'proses' => 'Washed',
            'roast_level' => 'Medium',
            'roast_date' => now()->subDays(7)->toDateString(),
            'berat_awal_gram' => 250,
            'sisa_gram' => 250,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($user)->post(route('brew-logs.store'), [
            'bean_id' => $bean->id,
            'alat_seduh' => 'V60',
            'grind_size' => 'Medium-fine',
            'dose_gram' => 15,
            'yield_gram' => 250,
            'waktu_detik' => 150,
            'suhu_air' => 92,
            'tasting_notes' => 'Manis',
            'rating' => 5,
            'image' => UploadedFile::fake()->image('recipe.jpg', 800, 600),
        ]);

        $recipe = $user->brewLogs()->firstOrFail();
        $response->assertRedirect(route('brew-logs.show', $recipe));
        $this->assertNotNull($recipe->image_path);
        Storage::disk('public')->assertExists($recipe->image_path);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createRecipe(User $user, bool $isPublic = false, array $attributes = []): BrewLog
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

        return $user->brewLogs()->create(array_merge([
            'bean_id' => $bean->id,
            'alat_seduh' => 'V60',
            'grind_size' => 'Medium-fine',
            'dose_gram' => 15,
            'yield_gram' => 250,
            'waktu_detik' => 150,
            'suhu_air' => 92,
            'tasting_notes' => null,
            'rating' => 5,
            'is_favorite' => false,
            'is_public' => $isPublic,
        ], $attributes));
    }
}
