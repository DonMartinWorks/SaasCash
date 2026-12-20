<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('guests cannot view or update password', function () {
    $this->get(route('settings.password'))
        ->assertRedirect(route('login'));

    $this->put(route('settings.password.update'), [
        'current_password' => 'OldPassword123!',
        'password' => 'NewStr0ng!Pass2026',
        'password_confirmation' => 'NewStr0ng!Pass2026',
    ])->assertRedirect(route('login'));
});

test('authenticated user can view the update password screen', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.password'))
        ->assertOk()
        ->assertInertia(
            fn(Assert $page) => $page
                ->component('Settings/UpdatePassword')
        );
});

test('authenticated user can update their own password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    $otherUser = User::factory()->create([
        'password' => Hash::make('OtherPass123!'),
    ]);

    $response = $this->actingAs($user)
        ->put(route('settings.password.update'), [
            'current_password' => 'OldPassword123!',
            'password' => 'NewStr0ng!Pass2026',
            'password_confirmation' => 'NewStr0ng!Pass2026',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'La contraseña se actualizó correctamente');

    $user->refresh();
    $otherUser->refresh();

    expect(Hash::check('NewStr0ng!Pass2026', $user->password))->toBeTrue()
        ->and(Hash::check('OtherPass123!', $otherUser->password))->toBeTrue();
});

test('current password and new password are required', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.password.update'), [
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertSessionHasErrors([
            'current_password' => 'Debes ingresar tu contraseña actual.',
            'password' => 'La Nueva Contraseña no puede ir vacia',
        ]);
});

test('current password must be correct to update password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    $this->actingAs($user)
        ->put(route('settings.password.update'), [
            'current_password' => 'WrongPassword123!',
            'password' => 'NewStr0ng!Pass2026',
            'password_confirmation' => 'NewStr0ng!Pass2026',
        ])
        ->assertSessionHasErrors([
            'current_password' => 'La contraseña actual es incorrecta.',
        ]);

    expect(Hash::check('OldPassword123!', $user->refresh()->password))->toBeTrue();
});

test('new password must be confirmed', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    $this->actingAs($user)
        ->put(route('settings.password.update'), [
            'current_password' => 'OldPassword123!',
            'password' => 'NewStr0ng!Pass2026',
            'password_confirmation' => 'DifferentPass!2026',
        ])
        ->assertSessionHasErrors([
            'password' => 'Las Nuevas Contraseñas no coinciden.',
        ]);
});

test('new password must satisfy complexity rules', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    $this->actingAs($user)
        ->put(route('settings.password.update'), [
            'current_password' => 'OldPassword123!',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])
        ->assertSessionHasErrors(['password']);
});
