<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CitaservicioRequest extends FormRequest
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
			'cod_serv' => 'required',
			'cod_ci' => 'required',
			'motivo' => 'required',
			'fecha' => 'required',
			'costo' => 'required',
			'estado' => 'required',
        ];
    }
}
