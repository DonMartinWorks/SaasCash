<?php

use App\Models\User;
use App\Notifications\ForgotPasswordEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

test('reset password screen can be rendered with token and email', function () {
    $response = $this->get(route('password.reset', [
        'token' => 'sample-reset-token',
        'email' => 'test@example.com',
    ]));

    $response->assertStatus(200);
    $response->assertViewIs('auth.reset-password');
    $response->assertViewHas('token', 'sample-reset-token');
    $response->assertViewHas('email', 'test@example.com');
});

test('password can be reset with valid token and strong password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    $token = Password::createToken($user);

    $response = $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'NewStr0ng!Pass2026',
        'password_confirmation' => 'NewStr0ng!Pass2026',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('status', 'Su contraseña ha sido restablecida correctamente.');

    $user->refresh();
    expect(Hash::check('NewStr0ng!Pass2026', $user->password))->toBeTrue();
    expect($user->remember_token)->not->toBeNull();
});

test('password reset fails with invalid or expired token', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);

    $response = $this->from(route('password.reset', [
        'token' => 'invalid-token',
        'email' => $user->email,
    ]))->post(route('password.update'), [
        'token' => 'invalid-token',
        'email' => $user->email,
        'password' => 'NewStr0ng!Pass2026',
        'password_confirmation' => 'NewStr0ng!Pass2026',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasErrors([
        'token' => 'El token de restablecimiento de contraseña es inválido o ha expirado.',
    ]);

    $user->refresh();
    expect(Hash::check('OldPassword123!', $user->password))->toBeTrue();
});

test('required fields are validated when resetting password', function () {
    $response = $this->post(route('password.update'), []);

    $response->assertSessionHasErrors([
        'token' => 'El token de recuperación es obligatorio.',
        'email' => 'El correo electrónico es obligatorio.',
        'password' => 'La contraseña es obligatoria.',
    ]);
});

test('email must be valid and exist in users table when resetting password', function () {
    $response = $this->post(route('password.update'), [
        'token' => 'some-token',
        'email' => 'not-an-email',
        'password' => 'NewStr0ng!Pass2026',
        'password_confirmation' => 'NewStr0ng!Pass2026',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'Debes ingresar un correo electrónico válido.',
    ]);

    $response = $this->post(route('password.update'), [
        'token' => 'some-token',
        'email' => 'missing@example.com',
        'password' => 'NewStr0ng!Pass2026',
        'password_confirmation' => 'NewStr0ng!Pass2026',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'No encontramos una cuenta con ese correo electrónico.',
    ]);
});

test('password must be confirmed when resetting password', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $response = $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'NewStr0ng!Pass2026',
        'password_confirmation' => 'DifferentPass!2026',
    ]);

    $response->assertSessionHasErrors([
        'password' => 'La confirmación de la contraseña no coincide.',
    ]);
});

test('password must satisfy strength rules when resetting password', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $response = $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'weak',
        'password_confirmation' => 'weak',
    ]);

    $response->assertSessionHasErrors(['password']);
});

test('forgot password email notification builds expected mail message', function () {
    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $notification = new ForgotPasswordEmail('token-123');
    $mail = $notification->toMail($user);

    expect($notification->via($user))->toBe(['mail'])
        ->and($mail)->toBeInstanceOf(MailMessage::class)
        ->and($mail->subject)->toBe('Restablecer contraseña')
        ->and($mail->greeting)->toBe('Saludos Test User,')
        ->and($mail->actionText)->toBe('Restablecer contraseña')
        ->and($mail->actionUrl)->toBe(route('password.reset', [
            'token' => 'token-123',
            'email' => 'test@example.com',
        ]));
});
