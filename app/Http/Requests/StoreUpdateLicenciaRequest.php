<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateLicenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la autorización real la haremos con la Policy
    }

    public function rules(): array
    {
        $id = $this->route('licencia')?->id;

        return [
            'nombre_software'   => ['required', 'string', 'max:120'],
            'codigo_licencia'   => ['required', 'string', 'max:40', Rule::unique('licencias', 'codigo_licencia')->ignore($id)],
            'referencia_compra' => ['required', 'string', 'max:120', Rule::unique('licencias', 'referencia_compra')->ignore($id)],
            'fabricante'        => ['required', 'string', 'max:120'],
            'tipo_licencia'     => ['required', Rule::in(['Perpetua', 'Suscripción', 'Educativa', 'Comercial'])],
            'estado'            => ['required', Rule::in(['Activa', 'Vencida', 'Suspendida', 'En renovación'])],
            'fecha_vencimiento' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max'      => 'El campo :attribute no puede superar :max caracteres.',
            'unique'   => 'Ese :attribute ya está registrado.',
            'in'       => 'El valor de :attribute no es permitido.',
            'date'     => 'El campo :attribute debe ser una fecha válida.',
        ];
    }
}