<?php

namespace Database\Seeders;

use App\Models\ContentSection;
use Illuminate\Database\Seeder;

/**
 * Seeds the singleton content blocks (hero/about/residents/owners/footer),
 * mirroring the DEFAULTS in each
 * real-estate/src/app/realestateadmins/sections/*Admin.tsx component.
 */
class ContentSectionSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->sections() as $section => $payload) {
            ContentSection::updateOrCreate(
                ['section' => $section],
                ['payload' => $payload, 'version' => 1],
            );
        }
    }

    /** @return array<string, array<string, mixed>> */
    private function sections(): array
    {
        return [
            'hero' => [
                'badge' => "Central Ohio's Premier Property Management",
                'heading1' => 'PREMIER',
                'heading2' => 'OVERSIGHT.',
                'tagline' => 'Distinguished Management. Absolute Reliability.',
                'backgroundMedia' => [
                    'url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1920&q=80',
                    'type' => 'image',
                ],
            ],
            'about' => [
                'badge' => 'About Us',
                'heading' => 'Built on Trust. Driven by Results.',
                'paragraph1' => "PNE Property Management was founded with one mission: to make property ownership and renting a seamless, stress-free experience for everyone involved. Based in Grove City, Ohio, we've spent years building deep roots across Central Ohio's communities.",
                'paragraph2' => 'We combine decades of hands-on real estate expertise with modern technology and a people-first approach — bringing the same dedication, transparency, and professionalism to every interaction.',
                'image' => [
                    'url' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=700&q=80',
                    'type' => 'image',
                ],
                'stats' => [
                    ['value' => '200+', 'label' => 'Units Managed'],
                    ['value' => '10+', 'label' => 'Years Experience'],
                    ['value' => '5★', 'label' => 'Client Rated'],
                ],
            ],
            'residents' => [
                'chapter' => [
                    'badge' => 'For Residents',
                    'headingLine1' => 'Why',
                    'headingLine2' => 'Residents',
                    'headingLine3' => 'Choose',
                    'headingAccent' => 'PNE',
                    'description' => "We believe a great home starts with great management. From your very first application to the day you move out, we're committed to making your experience smooth, transparent, and genuinely stress-free.",
                    'backgroundMedia' => [
                        'url' => 'https://images.unsplash.com/photo-1555636222-cae831e670b3?auto=format&fit=crop&w=1920&q=80',
                        'type' => 'image',
                    ],
                ],
                'section' => [
                    'heading' => 'Residents',
                    'tagline' => 'Quality living you can depend on.',
                    'image' => [
                        'url' => 'https://images.unsplash.com/photo-1555636222-cae831e670b3?auto=format&fit=crop&w=900&q=80',
                        'type' => 'image',
                    ],
                    'services' => [
                        ['id' => 'rs1', 'icon' => '📋', 'title' => 'Easy Online Applications', 'description' => 'Apply from anywhere — fast approvals, digital lease signing, and zero paperwork stress.'],
                        ['id' => 'rs2', 'icon' => '💳', 'title' => 'Flexible Online Payments', 'description' => 'Pay rent on your schedule through our secure resident portal with multiple payment methods.'],
                        ['id' => 'rs3', 'icon' => '🔧', 'title' => '24/7 Maintenance Support', 'description' => 'Submit requests anytime and track progress — fast, reliable repairs from vetted local contractors.'],
                        ['id' => 'rs4', 'icon' => '🤝', 'title' => 'Local Experts, Real Care', 'description' => 'Honest communication and responsive support from the day you move in to the day you move out.'],
                    ],
                ],
            ],
            'owners' => [
                'chapter' => [
                    'badge' => 'For Owners',
                    'headingLine1' => 'Why',
                    'headingLine2' => 'Property',
                    'headingLine3' => 'Owners',
                    'headingAccent' => 'Trust PNE',
                    'description' => 'Your investment deserves more than a hands-off management company. We bring proven systems, local expertise, and complete financial transparency to every property we manage.',
                    'backgroundMedia' => [
                        'url' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=1920&q=80',
                        'type' => 'image',
                    ],
                ],
                'section' => [
                    'heading' => 'Owners & Investors',
                    'tagline' => 'Oversight made efficient and rewarding.',
                    'image' => [
                        'url' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=800&q=80',
                        'type' => 'image',
                    ],
                    'services' => [
                        ['id' => 'os1', 'icon' => '📢', 'title' => 'Full-Service Leasing', 'description' => 'Professional listings across high-traffic platforms ensuring fast placement of high-quality tenants.'],
                        ['id' => 'os2', 'icon' => '💰', 'title' => 'Rent Collection & Direct Deposit', 'description' => 'Automated rent collection with real-time tracking and direct deposits straight to your account.'],
                        ['id' => 'os3', 'icon' => '📊', 'title' => 'Transparent Owner Reporting', 'description' => 'Detailed monthly statements and tax-ready documentation accessible through your dedicated owner portal.'],
                        ['id' => 'os4', 'icon' => '📉', 'title' => 'Strategic Vacancy Minimization', 'description' => 'Proactive marketing and tenant retention to keep your units occupied and ROI maximized.'],
                    ],
                ],
            ],
            'footer' => [
                'brandDescription' => "Central Ohio's premier property management company. Serving residents and investors across Columbus, Hilliard, Grove City, and Worthington.",
                'contactAddress' => 'Grove City, Ohio',
                'contactPhone' => '',
                'contactEmail' => '',
                'serviceAreas' => ['Columbus, OH', 'Hilliard, OH', 'Grove City, OH', 'Worthington, OH', 'Central Ohio'],
                'socialLinks' => [
                    ['id' => 'sl1', 'platform' => 'facebook', 'url' => ''],
                    ['id' => 'sl2', 'platform' => 'instagram', 'url' => ''],
                    ['id' => 'sl3', 'platform' => 'x', 'url' => ''],
                ],
            ],
        ];
    }
}
