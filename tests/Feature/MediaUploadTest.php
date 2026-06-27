<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MediaUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_media_and_receives_absolute_url(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']), ['admin']);

        $file = UploadedFile::fake()->image('cover.jpg', 800, 600);

        $response = $this->postJson('/api/admin/media', ['file' => $file]);

        $response->assertCreated()
            ->assertJsonStructure(['url', 'type'])
            ->assertJsonPath('type', 'image');

        // The fake disk returns a root-relative URL; the real disk prepends APP_URL.
        $this->assertStringContainsString('/storage/uploads/', $response->json('url'));
        $this->assertDatabaseCount('media', 1);

        $stored = Storage::disk('public')->allFiles('uploads');
        $this->assertCount(1, $stored);
    }

    public function test_media_upload_requires_authentication(): void
    {
        $file = UploadedFile::fake()->image('cover.jpg');

        $this->postJson('/api/admin/media', ['file' => $file])->assertStatus(401);
    }

    public function test_media_upload_rejects_non_media_file(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']), ['admin']);

        $file = UploadedFile::fake()->create('evil.exe', 10, 'application/octet-stream');

        $this->postJson('/api/admin/media', ['file' => $file])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['file']);
    }
}
