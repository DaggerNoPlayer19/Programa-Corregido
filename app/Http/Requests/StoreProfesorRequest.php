<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class StoreProfesorRequest extends FormRequest
{
    public function authorize()
    {
        return true; // permite que el request se use
    }

    public function rules()
    {
        return [
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'correo' => 'required|email|unique:profesores,correo|unique:users,email',
            'numero_empleado' => 'required|string|max:20|unique:profesores,numero_empleado',
            'estado' => 'required|in:activo,inactivo',
'fecha_nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $fechaNacimiento = Carbon::parse($value);
                    $edad = $fechaNacimiento->age;
                    
                    if ($edad < 20) {
                        $fail('El profesor debe tener al menos 20 años de edad.');
                    }
                    
                    if ($edad > 65) {
                        $fail('El profesor no puede tener más de 65 años de edad.');
                    }
                    
                    // Validar que no sea fecha futura
                    if ($fechaNacimiento->isFuture()) {
                        $fail('La fecha de nacimiento no puede ser futura.');
                    }
                    
                    // Validar fecha mínima razonable (1900)
                    if ($fechaNacimiento->year < 1900) {
                        $fail('La fecha de nacimiento no es válida.');
                    }
                }
            ],            'descripcion' => 'nullable|string|max:1000', // ✅ nuevo campo

        ];
    }
    
    public function messages()
    {
        return [
            'correo.unique' => 'El correo electrónico ya está registrado en el sistema.',
            'numero_empleado.unique' => 'El número de empleado ya está registrado en el sistema.',
             'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            // ... otros mensajes
        ];
    }
}
