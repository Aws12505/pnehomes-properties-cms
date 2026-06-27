<?php

namespace Database\Seeders;

use App\Services\ReviewService;
use Illuminate\Database\Seeder;

/**
 * Seeds testimonials, mirroring real-estate/src/data/static.ts (staticReviews).
 */
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        app(ReviewService::class)->replaceAll($this->reviews());
    }

    /** @return array<int, array<string, mixed>> */
    private function reviews(): array
    {
        return [
            ['id' => '1', 'name' => 'Oliviana Contreras', 'role' => 'Verified Client', 'rating' => 5, 'text' => 'The team was responsive, helpful, and made the whole process feel smooth and professional.'],
            ['id' => '2', 'name' => 'Genesis Garza', 'role' => 'Verified Client', 'rating' => 5, 'text' => "Their attention to detail is unmatched. I've never had a more reliable management partner."],
            ['id' => '3', 'name' => 'Becky Alvarez', 'role' => 'Verified Client', 'rating' => 5, 'text' => 'Found a great tenant immediately. The digital lease signing made everything incredibly easy.'],
            ['id' => '4', 'name' => 'Marcus Whitfield', 'role' => 'Verified Client', 'rating' => 5, 'text' => 'Owner reporting is crystal-clear and rent hits my account like clockwork. Highly recommend.'],
            ['id' => '5', 'name' => 'Sofia Reyes', 'role' => 'Verified Client', 'rating' => 5, 'text' => 'Maintenance requests get answered fast. As a tenant, I always feel taken care of.'],
            ['id' => '6', 'name' => 'Jordan Williams', 'role' => 'Verified Tenant', 'rating' => 5, 'text' => 'Moving in was seamless — everything was ready on day one. The team handled every detail without me asking.'],
            ['id' => '7', 'name' => 'Priya Nair', 'role' => 'Verified Owner', 'rating' => 5, 'text' => "My vacancy rate dropped to nearly zero since switching to PNE. Outstanding leasing team, couldn't be happier."],
            ['id' => '8', 'name' => 'Derek Thompson', 'role' => 'Verified Owner', 'rating' => 5, 'text' => "The owner portal gives me full visibility into everything. I always know exactly what's happening with my properties."],
            ['id' => '9', 'name' => 'Layla Hassan', 'role' => 'Verified Tenant', 'rating' => 5, 'text' => "Responsive, professional, and genuinely caring. Best rental experience I've had in years — truly exceptional."],
            ['id' => '10', 'name' => 'Carlos Mendez', 'role' => 'Verified Owner', 'rating' => 5, 'text' => 'Rent hits my account on time every single month without me lifting a finger. Exactly what I needed.'],
        ];
    }
}
