<?php

use App\Models\User;
use App\Notifications\ForgotPasswordEmail;
use App\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

test('forgot password screen can be rendered', function () {
    $response = $this->get(route('password.request'));

    $response->assertStatus(200);
    $response->assertViewIs('auth.forgot-password');
});

test('reset password link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create();

    $response = $this->post(route('password.email'), [
        'email' => $user->email,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas(
        'status',
        'Se ha enviado un enlace de restablecimiento de contraseña a su correo electrónico.'
    );

    $this->assertDatabaseHas('password_reset_tokens', [
        'email' => $user->email,
    ]);

    Notification::assertSentTo($user, ForgotPasswordEmail::class);
});

test('email is required to request a reset link', function () {
    Notification::fake();

    $response = $this->post(route('password.email'), [
        'email' => '',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'El correo electrónico es obligatorio.',
    ]);

    Notification::assertNothingSent();
});

test('email must be a valid email address', function () {
    Notification::fake();

    $response = $this->post(route('password.email'), [
        'email' => 'not-an-email',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'Ingresa un correo electrónico válido.',
    ]);

    Notification::assertNothingSent();
});

test('email must exist in users table', function () {
    Notification::fake();

    $response = $this->post(route('password.email'), [
        'email' => 'nonexistent@example.com',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'No encontramos una cuenta con ese correo electrónico.',
    ]);

    Notification::assertNothingSent();
});

test('throws exception when password reset token is not a string', function () {
    $user = User::factory()->create();

    expect(fn() => $user->sendPasswordResetNotification(123))
        ->toThrow(InvalidArgumentException::class, 'El token de restablecimiento debe ser un string.');
});

test('verify email notification uses mail channel', function () {
    $user = User::factory()->make();
    $notification = new VerifyEmail();

    expect($notification->via($user))->toBe(['mail']);
});

test('verify email notification builds signed verification mail message', function () {
    config(['app.name' => 'SaasCash']);

    $user = User::factory()->create([
        'name' => 'User',
        'email' => 'user@example.com',
    ]);

    $notification = new VerifyEmail();
    $mail = $notification->toMail($user);

    expect($mail)->toBeInstanceOf(MailMessage::class)
        ->and($mail->subject)->toBe('Verificación de correo electrónico')
        ->and($mail->greeting)->toBe('¡Hola User!')
        ->and($mail->actionText)->toBe('Verificar Correo')
        ->and($mail->actionUrl)->toContain('/email/verify/' . $user->id . '/' . sha1($user->email));

    expect(URL::hasValidSignature(
        \Illuminate\Http\Request::create($mail->actionUrl)
    ))->toBeTrue();
});
