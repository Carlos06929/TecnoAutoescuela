<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmpRequest extends FormRequest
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
            'ci' => ['required', 'numeric', 'min:7'],  // Validar que CI sea numérico y tenga 8 dígitos
            'email' => ['required', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'], // Validar que el email sea del tipo correcto
            'sexo' => [''],
            'telefono' => ['required', 'numeric', 'digits:8'], // Validar que teléfono sea numérico y tenga 9 dígitos
            'tipo' => [''],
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
