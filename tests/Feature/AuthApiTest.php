<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('logs in and returns a bearer token with user role', function () {
    User::factory()->admin()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('user.role', User::ROLE_ADMIN)
        ->assertJsonStructure(['access_token']);
});

it('protects admin endpoints from pengguna role', function () {
    User::factory()->create([
        'email' => 'pengguna@example.com',
        'password' => 'password',
    ]);

    $token = $this->postJson('/api/login', [
        'email' => 'pengguna@example.com',
        'password' => 'password',
    ])->json('access_token');

    $this->withToken($token)
        ->getJson('/api/admin/profile')
        ->assertForbidden();

    $this->withToken($token)
        ->getJson('/api/pengguna/profile')
        ->assertOk()
        ->assertJsonPath('message', 'Halo pengguna, endpoint ini hanya untuk pengguna.');
});

it('logs out by revoking the active token', function () {
    User::factory()->create([
        'email' => 'pengguna@example.com',
        'password' => 'password',
    ]);

    $token = $this->postJson('/api/login', [
        'email' => 'pengguna@example.com',
        'password' => 'password',
    ])->json('access_token');

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertOk();

    $this->withToken($token)
        ->getJson('/api/me')
        ->assertUnauthorized();
});

it('allows admin to create users through the API', function () {
    User::factory()->admin()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $token = $this->postJson('/api/login', [
        'email' => 'admin@example.com',
        'password' => 'password',
    ])->json('access_token');

    $this->withToken($token)
        ->postJson('/api/admin/users', [
            'name' => 'User Baru',
            'email' => 'userbaru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_PENGGUNA,
        ])
        ->assertCreated()
        ->assertJsonPath('message', 'Pengguna berhasil ditambahkan.')
        ->assertJsonPath('user.email', 'userbaru@example.com')
        ->assertJsonPath('user.role', User::ROLE_PENGGUNA);

    $this->assertDatabaseHas('users', [
        'email' => 'userbaru@example.com',
        'role' => User::ROLE_PENGGUNA,
    ]);
});

it('prevents pengguna role from creating users through the API', function () {
    User::factory()->create([
        'email' => 'pengguna@example.com',
        'password' => 'password',
    ]);

    $token = $this->postJson('/api/login', [
        'email' => 'pengguna@example.com',
        'password' => 'password',
    ])->json('access_token');

    $this->withToken($token)
        ->postJson('/api/admin/users', [
            'name' => 'User Baru',
            'email' => 'userbaru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_PENGGUNA,
        ])
        ->assertForbidden();
});
