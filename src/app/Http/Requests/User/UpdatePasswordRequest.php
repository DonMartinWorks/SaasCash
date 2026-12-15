<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Returns the validation messages.
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Debes ingresar tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual es incorrecta.',
            'password.required' => 'La Nueva Contraseña no puede ir vacia',
            'password.min' => 'La Contraseña debe tener al menos :min caracteres.',
            'password.confirmed' => 'Las Nuevas Contraseñas no coinciden.',
            'password.letters' => 'La Nueva Contraseña debe contener al menos una letra.',
            'password.mixed' => 'La Nueva Contraseña debe contener al menos una mayúscula y una minúscula.',
            'password.numbers' => 'La Nueva Contraseña debe contener al menos un número.',
            'password.symbols' => 'La Nueva Contraseña debe contener al menos un símbolo.',
            'password.uncompromised' => 'La Nueva Contraseña ha aparecido en una filtración de datos. Por favor, elige otra diferente.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()],
        ];
    }
}
