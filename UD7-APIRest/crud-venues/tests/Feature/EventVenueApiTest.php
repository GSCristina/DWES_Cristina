<?php

namespace Tests\Feature;

use App\Models\EventVenue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventVenueApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_list_and_show_event_venues(): void
    {
        $venues = EventVenue::factory()->count(5)->create();

        $listResponse = $this->getJson('/api/v1/event-venues');
        $listResponse->assertStatus(200)
            ->assertJsonCount(5);

        $first = $venues->first();
        $showResponse = $this->getJson("/api/v1/event-venues/{$first->id}");
        $showResponse->assertStatus(200)
            ->assertJsonFragment([
                'id' => $first->id,
                'name' => $first->name,
                'capacity' => $first->capacity,
                'city' => $first->city,
                'country' => $first->country,
            ]);
    }

    public function test_user_can_register_and_login_and_get_token(): void
    {
        $registerResponse = $this->postJson('/api/v1/auth/register', [
            'name' => 'Profe',
            'email' => 'profe@demo.com',
            'password' => '123456',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonStructure([
                'user' => ['id', 'name', 'email', 'created_at', 'updated_at'],
                'token',
            ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'profe@demo.com',
            'password' => '123456',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token']);
    }

    public function test_login_with_invalid_credentials_fails_with_422(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'Admin1234!',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_protected_routes_require_authentication(): void
    {
        $venue = EventVenue::factory()->create();

        $this->postJson('/api/v1/event-venues', [
            'name' => 'Auditorio Marín',
            'capacity' => 1200,
            'city' => 'Sevilla',
            'country' => 'España',
        ])->assertStatus(401);

        $this->putJson("/api/v1/event-venues/{$venue->id}", [
            'name' => 'Nuevo Nombre',
            'capacity' => 500,
            'city' => 'Madrid',
            'country' => 'España',
        ])->assertStatus(401);

        $this->patchJson("/api/v1/event-venues/{$venue->id}", [
            'capacity' => 500,
        ])->assertStatus(401);

        $this->deleteJson("/api/v1/event-venues/{$venue->id}")
            ->assertStatus(401);

        $this->postJson('/api/v1/auth/logout')
            ->assertStatus(401);
    }

    public function test_authenticated_user_can_create_update_and_delete_venue(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;

        // Create
        $createResponse = $this->withToken($token)->postJson('/api/v1/event-venues', [
            'name' => 'Auditorio Marín',
            'capacity' => 1200,
            'city' => 'Sevilla',
            'country' => 'España',
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Auditorio Marín',
                'capacity' => 1200,
                'city' => 'Sevilla',
                'country' => 'España',
            ]);

        $id = $createResponse->json('id');

        // Partial update (PATCH)
        $patchResponse = $this->withToken($token)->patchJson("/api/v1/event-venues/{$id}", [
            'capacity' => 1500,
        ]);

        $patchResponse->assertStatus(200)
            ->assertJsonFragment([
                'id' => $id,
                'capacity' => 1500,
            ]);

        // Full update (PUT)
        $putResponse = $this->withToken($token)->putJson("/api/v1/event-venues/{$id}", [
            'name' => 'Auditorio Cartuja',
            'capacity' => 2000,
            'city' => 'Sevilla',
            'country' => 'España',
        ]);

        $putResponse->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Auditorio Cartuja',
                'capacity' => 2000,
            ]);

        // Delete
        $deleteResponse = $this->withToken($token)->deleteJson("/api/v1/event-venues/{$id}");
        $deleteResponse->assertStatus(204);

        $this->assertDatabaseMissing('event_venues', ['id' => $id]);
    }

    public function test_validation_errors_when_creating_or_updating_venue_with_invalid_data(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;
        $venue = EventVenue::factory()->create();

        $this->withToken($token)->postJson('/api/v1/event-venues', [
            'name' => '',
            'capacity' => -10,
            'city' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'capacity', 'city', 'country']);

        $this->withToken($token)->patchJson("/api/v1/event-venues/{$venue->id}", [
            'capacity' => 'no-es-numero',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['capacity']);
    }

    public function test_token_cannot_be_reused_after_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;

        $logoutResponse = $this->withToken($token)->postJson('/api/v1/auth/logout');
        $logoutResponse->assertStatus(200)
            ->assertJson(['message' => 'Logout OK']);

        // Clear cached auth guard in test runtime so Sanctum re-validates the Bearer token against DB
        $this->app['auth']->forgetGuards();

        $afterLogoutResponse = $this->withToken($token)->postJson('/api/v1/event-venues', [
            'name' => 'Venue Tras Logout',
            'capacity' => 300,
            'city' => 'Granada',
            'country' => 'España',
        ]);

        $afterLogoutResponse->assertStatus(401);
    }
}
