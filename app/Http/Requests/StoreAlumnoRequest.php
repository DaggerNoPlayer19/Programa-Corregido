<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class StoreAlumnoRequest extends FormRequest
{
    public function authorize() { 
        return auth()->check(); 
    }

    public function rules()
    {
        return [
            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'nullable|string|max:100',
            'correo' => 'required|email|unique:alumnos,correo|unique:users,email',
            'matricula' => 'required|unique:alumnos,matricula',
            'estado' => 'required|in:activo,inactivo',
            'fecha_nacimiento' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $fechaNacimiento = Carbon::parse($value);
                    $edad = $fechaNacimiento->age;
                    
                    if ($edad < 16) {
                        $fail('El alumno debe tener al menos 16 años de edad.');
                    }
                    
                    if ($edad > 40) {
                        $fail('El alumno no puede tener más de 40 años de edad.');
                    }
                    
                    // Validar que no sea fecha futura
                    if ($fechaNacimiento->isFuture()) {
                        $fail('La fecha de nacimiento no puede ser futura.');
                    }
                    
                    // Validar fecha mínima razonable (1980 para alumnos hasta 40 años)
                    if ($fechaNacimiento->year < 1980) {
                        $fail('La fecha de nacimiento no es válida para un alumno (mínimo año 1980).');
                    }
                }
            ],
            'descripcion' => 'nullable|string|max:1000',
            'carrera_id' => 'nullable|integer|exists:carreras,idcarrera',
        ];
    }

    public function messages()
    {
        return [
            'correo.unique' => 'El correo electrónico ya está registrado en el sistema.',
            'matricula.unique' => 'La matrícula ya está registrada en el sistema.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
        ];
    }
}