<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehiculoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $placa = $this->input('placa');

        if (is_string($placa) && $placa !== '') {
            $this->merge([
                'placa' => preg_replace('/[^A-Z0-9]/', '', mb_strtoupper($placa)),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'placa' => [
                'required', 'string', 'size:6', 'regex:/^[A-Z]{3}[0-9]{3}$/',
                Rule::unique('vehiculos', 'placa')->ignore($this->route('vehiculo')),
            ],
            'marca' => ['required', 'string', 'max:50'],
            'modelo' => ['required', 'string', 'max:50'],
            'anio' => ['required', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'tipo_vehiculo' => ['required', 'string', 'max:50'],
            'capacidad_carga' => ['required', 'numeric', 'min:0.01'],
            'estado' => ['required', Rule::in(['disponible', 'en_ruta', 'mantenimiento', 'inactivo'])],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'unique' => 'El valor de :attribute ya está registrado.',
            'size' => 'El campo :attribute debe tener 6 caracteres.',
            'regex' => 'La placa debe tener 3 letras seguidas de 3 números (ej. ABC123).',
            'numeric' => 'El campo :attribute debe ser numérico.',
            'integer' => 'El campo :attribute debe ser un número entero.',
        ];
    }

    public function attributes(): array
    {
        return [
            'placa' => 'placa',
            'marca' => 'marca',
            'modelo' => 'modelo',
            'anio' => 'año',
            'tipo_vehiculo' => 'tipo de vehículo',
            'capacidad_carga' => 'capacidad de carga (m³)',
            'estado' => 'estado',
        ];
    }
}
