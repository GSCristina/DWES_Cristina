<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_set_database_config(): void
    {
        Artisan::call('migrate:reset');
        Artisan::call('migrate');
        Artisan::call('db:seed');

        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_get_users_list(): void
    {
        $response = $this->get('api/users');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            ['id', 'name', 'email', 'email_verified_at', 'created_at', 'updated_at'],
        ]);
        $response->assertJsonFragment(['name' => 'Cristina']);
        $response->assertJsonCount(4);
    }

    public function test_get_user_detail(): void
    {
        $userId = 1;
        $response = $this->get("api/users/{$userId}");
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'id', 'name', 'email', 'email_verified_at', 'created_at', 'updated_at',
        ]);
        $response->assertJsonFragment(['id' => $userId, 'name' => 'Cristina']);
    }

    public function test_get_non_existing_user_detail(): void
    {
        $response = $this->get("api/users/9999");
        $response->assertStatus(404);
    }
}