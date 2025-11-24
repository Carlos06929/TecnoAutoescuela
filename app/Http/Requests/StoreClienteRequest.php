<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => ['required'],
            'ci' => ['required', 'unique:users,ci', 'numeric', 'min:7'],  // Validar que CI sea numérico y tenga 8 dígitos
            'email' => ['required', 'unique:users,email', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'], // Validar que el email sea del tipo correcto
            'sexo' => ['required'],
            'telefono' => ['required', 'unique:users,telefono', 'numeric', 'digits:8'], // Validar que teléfono sea numérico y tenga 9 dígitos
            'tipo' => [''],
            'password' => ['required', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[@$!%*?&]/'],
            'password_confirmation' => ['required', 'same:password'],
        ];
    }

    public function messages()
    {
        return [
            'email.regex' => 'El formato de correo electrónico no es válido. Ejemplo: usuario@dominio.com',
            'password.regex' => 'La contraseña debe contener al menos una letra mayúscula, una letra minúscula, un número y un símbolo especial. Ejemplo: Password1!',
        ];
    }
}
