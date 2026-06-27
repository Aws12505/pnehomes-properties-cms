<?php

namespace Tests\Feature;

use Database\Seeders\ContentSectionSeeder;
use Database\Seeders\ReviewSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_units_endpoint_returns_frontend_shape(): void
    {
        $this->seed(UnitSeeder::class);

        $response = $this->getJson('/api/units');

        $response->assertOk()->assertJsonCount(6);
        $response->assertJsonStructure([
            ['id', 'city', 'price', 'beds', 'baths', 'sqft', 'address', 'available', 'imageUrl', 'images', 'listingUrl', 'status', 'description'],
        ]);
        $this->assertSame('58784', $response->json('0.id'));
    }

    public function test_reviews_endpoint_includes_derived_initial(): void
    {
        $this->seed(ReviewSeeder::class);

        $response = $this->getJson('/api/reviews');

        $response->assertOk()->assertJsonCount(10);
        $this->assertSame('O', $response->json('0.initial'));
        $this->assertSame('Oliviana Contreras', $response->json('0.name'));
    }

    public function test_content_endpoint_returns_full_document(): void
    {
        $this->seed([ContentSectionSeeder::class, UnitSeeder::class, ReviewSeeder::class]);

        $response = $this->getJson('/api/content');

        $response->assertOk()->assertJsonStructure([
            'hero' => ['badge', 'heading1', 'heading2', 'tagline', 'backgroundMedia' => ['url', 'type']],
            'about', 'residents' => ['chapter', 'section'], 'owners', 'footer',
            'reviews', 'units', 'meta' => ['version', 'updatedAt', 'updatedBy'],
        ]);
        $this->assertCount(6, $response->json('units'));
        $this->assertCount(10, $response->json('reviews'));
    }
}
