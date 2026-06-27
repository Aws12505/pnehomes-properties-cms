<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_login_and_receive_token(): void
    {
        $this->admin();

        $response = $this->postJson('/api/admin/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role']]);
        $this->assertSame('admin', $response->json('user.role'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->admin();

        $this->postJson('/api/admin/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong',
        ])->assertStatus(422);
    }

    public function test_non_admin_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);

        $this->postJson('/api/admin/auth/login', [
            'email' => 'user@example.com',
            'password' => 'secret123',
        ])->assertStatus(422);
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/admin/auth/me')->assertStatus(401);
    }

    public function test_authenticated_admin_can_fetch_profile(): void
    {
        $admin = $this->admin();
        $token = $admin->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/admin/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@example.com');
    }
}
