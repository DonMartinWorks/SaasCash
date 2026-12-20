<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('guests cannot view or update profile', function () {
    $this->get(route('settings.profile'))
        ->assertRedirect(route('login'));

    $this->put(route('settings.profile.update'), [
        'name' => 'Guest Name',
        'email' => 'guest@example.com',
    ])->assertRedirect(route('login'));
});

test('authenticated user can view the update profile screen', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.profile'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Settings/UpdateProfile')
        );
});

test('authenticated user can update their own profile', function () {
    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);

    $otherUser = User::factory()->create([
        'name' => 'Other User',
        'email' => 'other@example.com',
    ]);

    $response = $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => 'User Name',
            'email' => 'user.name@example.com',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Perfil actualizado correctamente');

    $user->refresh();
    $otherUser->refresh();

    expect($user->name)->toBe('User Name')
        ->and($user->email)->toBe('user.name@example.com')
        ->and($otherUser->name)->toBe('Other User')
        ->and($otherUser->email)->toBe('other@example.com');
});

test('authenticated user can keep their own email when updating name', function () {
    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'me@example.com',
    ]);

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => 'Updated Name',
            'email' => 'me@example.com',
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Perfil actualizado correctamente');

    expect($user->refresh()->name)->toBe('Updated Name');
});

test('name and email are required when updating profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => '',
            'email' => '',
        ])
        ->assertSessionHasErrors([
            'name' => 'El nombre es obligatorio.',
            'email' => 'El email es obligatorio.',
        ]);
});

test('name and email cannot exceed max length when updating profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => str_repeat('a', 101),
            'email' => str_repeat('a', 92) . '@example.com',
        ])
        ->assertSessionHasErrors([
            'name' => 'El nombre no debe exceder 100 caracteres.',
            'email' => 'El email no debe exceder 100 caracteres.',
        ]);
});

test('email must be valid and unique when updating profile', function () {
    User::factory()->create(['email' => 'taken@example.com']);
    $user = User::factory()->create(['email' => 'me@example.com']);

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => 'User Name',
            'email' => 'not-an-email',
        ])
        ->assertSessionHasErrors([
            'email' => 'Ingresa un email válido.',
        ]);

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => 'User Name',
            'email' => 'taken@example.com',
        ])
        ->assertSessionHasErrors([
            'email' => 'Este email ya está en uso.',
        ]);
});
