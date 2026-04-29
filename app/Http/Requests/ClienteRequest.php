<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'cod_cli' => 'required',
			'nombre' => 'required|string',
			'apellidos' => 'required|string',
			'direccion' => 'required|string',
			'correo' => 'required|string',
			'telefono' => 'required|string',
			'estado' => 'required',
        ];
    }
}
