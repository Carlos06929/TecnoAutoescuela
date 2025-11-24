<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProveedorRequest extends FormRequest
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
            'nombre' => ['required'],
            'correo' => ['required', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'], // Validar que el email sea del tipo correcto
            'celular' => ['required', 'numeric', 'digits:8'],
            'direccion' => ['required'],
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
