<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns the standard success envelope when a user registers', function () {
    $response = $this->postJson('/api/v1/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => ['user' => ['id', 'name', 'email'], 'token'],
            'errors',
        ])
        ->assertJsonPath('success', true);
});

it('returns the standard validation error envelope', function () {
    $this->postJson('/api/v1/register', [])
        ->assertUnprocessable()
        ->assertJsonPath('success', false)
        ->assertJsonStructure(['success', 'message', 'data', 'errors']);
});

it('returns a standard unauthorized envelope for invalid login', function () {
    $this->postJson('/api/v1/login', [
        'email' => 'missing@example.com',
        'password' => 'wrong-password',
    ])->assertUnauthorized()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Invalid credentials')
        ->assertJsonStructure(['success', 'message', 'data', 'errors']);
});

it('returns the standard envelope for unauthenticated protected requests', function () {
    $this->getJson('/api/v1/user')
        ->assertUnauthorized()
        ->assertJsonPath('success', false)
        ->assertJsonStructure(['success', 'message', 'data', 'errors']);
});

it('returns the standard success envelope for authenticated user retrieval', function () {
    $user = User::factory()->create();

    $this->withToken($user->createToken('test')->plainTextToken)
        ->getJson('/api/v1/user')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.email', $user->email)
        ->assertJsonStructure(['success', 'message', 'data' => ['user'], 'errors']);
});
