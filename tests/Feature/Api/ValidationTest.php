<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('menolak registrasi dengan data tidak valid', function () {
    $this->postJson('/api/register', [
        'name' => '',
        'email' => 'email-tidak-valid',
        'password' => '123',
        'password_confirmation' => '456',
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors([
        'name',
        'email',
        'password',
    ]);
});

it('menolak penambahan blog dengan data tidak valid', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['blogs:create']);

    $this->postJson('/api/blogs', [
        'title' => '',
        'content' => '',
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors([
        'title',
        'content',
    ]);
});

it('menolak perubahan blog dengan data tidak valid', function () {
    $owner = User::factory()->create();

    $blog = $owner->blogs()->create([
        'title' => 'Judul awal',
        'content' => 'Isi awal',
    ]);

    Sanctum::actingAs($owner, ['blogs:update']);

    $this->putJson("/api/blog/{$blog->id}", [
        'title' => '',
        'content' => '',
    ])
    ->assertUnprocessable()
    ->assertJsonValidationErrors([
        'title',
        'content',
    ]);
});