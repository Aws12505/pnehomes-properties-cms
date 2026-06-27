<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_is_persisted(): void
    {
        $response = $this->postJson('/api/contact', [
            'type' => 'tenant',
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+1 614-555-00', // 13 chars — within the frontend's 7-15 rule
            'message' => 'I would love to rent one of your units.',
        ]);

        $response->assertCreated()->assertJson(['ok' => true]);
        $this->assertDatabaseHas('contact_submissions', [
            'email' => 'jane@example.com',
            'type' => 'tenant',
            'first_name' => 'Jane',
        ]);
    }

    public function test_phone_longer_than_frontend_limit_is_rejected(): void
    {
        // 17 chars — accepted by the old {7,20} rule but rejected now that the
        // backend mirrors the frontend's {7,15} phone pattern exactly.
        $response = $this->postJson('/api/contact', [
            'type' => 'tenant',
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+1 (614) 555-0000',
            'message' => 'I would love to rent one of your units.',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['phone']);
        $this->assertSame(0, ContactSubmission::count());
    }

    public function test_invalid_contact_is_rejected(): void
    {
        $response = $this->postJson('/api/contact', [
            'type' => 'invalid',
            'firstName' => 'J',
            'lastName' => 'Doe',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['type', 'firstName', 'email', 'message']);
        $this->assertSame(0, ContactSubmission::count());
    }
}
