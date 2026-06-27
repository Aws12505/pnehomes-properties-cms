<?php

namespace Tests\Feature;

use App\Models\ContentSection;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\ContentSectionSeeder;
use Database\Seeders\ReviewSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin, ['admin']);

        return $admin;
    }

    public function test_admin_content_requires_authentication(): void
    {
        $this->getJson('/api/admin/content')->assertStatus(401);
    }

    public function test_admin_can_read_full_document(): void
    {
        $this->seed([ContentSectionSeeder::class, UnitSeeder::class, ReviewSeeder::class]);
        $this->actingAsAdmin();

        $this->getJson('/api/admin/content')
            ->assertOk()
            ->assertJsonStructure(['hero', 'about', 'residents', 'owners', 'footer', 'reviews', 'units', 'meta']);
    }

    public function test_updating_hero_section_persists_and_bumps_meta(): void
    {
        $this->seed(ContentSectionSeeder::class);
        $this->actingAsAdmin();

        $payload = [
            'badge' => 'New Badge',
            'heading1' => 'NEW',
            'heading2' => 'HERO.',
            'tagline' => 'Tagline wired to the API.',
            'backgroundMedia' => ['url' => 'https://example.com/bg.jpg', 'type' => 'image'],
        ];

        $this->putJson('/api/admin/content/hero', $payload)
            ->assertOk()
            ->assertJsonPath('section', 'hero')
            ->assertJsonPath('data.heading1', 'NEW')
            ->assertJsonPath('meta.version', 1);

        $this->assertSame('NEW', ContentSection::where('section', 'hero')->first()->payload['heading1']);
    }

    public function test_updating_hero_with_invalid_payload_fails(): void
    {
        $this->actingAsAdmin();

        $this->putJson('/api/admin/content/hero', ['badge' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['badge', 'heading1', 'tagline']);
    }

    public function test_updating_units_replaces_collection(): void
    {
        $this->seed(UnitSeeder::class);
        $this->actingAsAdmin();
        $this->assertSame(6, Unit::count());

        $payload = ['items' => [[
            'id' => 'abc-1',
            'city' => 'Dublin',
            'price' => 2000,
            'beds' => 3,
            'baths' => 2,
            'sqft' => 1500,
            'address' => '1 Test Way — Dublin, OH',
            'available' => 'June 1',
            'imageUrl' => 'https://example.com/cover.jpg',
            'images' => ['https://example.com/1.jpg'],
            'listingUrl' => '',
            'status' => 'Available',
            'description' => 'A nice place.',
        ]]];

        $this->putJson('/api/admin/content/units', $payload)->assertOk();

        $this->assertSame(1, Unit::count());
        $this->assertDatabaseHas('units', ['code' => 'abc-1', 'city' => 'Dublin']);
    }

    public function test_export_returns_json_download(): void
    {
        $this->seed([ContentSectionSeeder::class, UnitSeeder::class, ReviewSeeder::class]);
        $this->actingAsAdmin();

        $response = $this->get('/api/admin/export');

        $response->assertOk();
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
    }

    public function test_unknown_section_is_rejected(): void
    {
        $this->actingAsAdmin();

        $this->putJson('/api/admin/content/nonsense', [])->assertStatus(404);
    }
}
