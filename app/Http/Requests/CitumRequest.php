<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CitumRequest extends FormRequest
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
			'cod_ci' => 'required',
			'motivo' => 'required|string',
			'fecha' => 'required',
			'costo' => 'required',
			'estado' => 'required',
			'cod_vet' => 'required',
			'cod_mas' => 'required',
        ];
    }
}
