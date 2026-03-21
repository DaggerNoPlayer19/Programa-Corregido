<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAlumnoRequest extends FormRequest
{
    public function authorize() { 
        return auth()->check(); 
    }

    public function rules()
    {
        $alumnoId = $this->route('alumno') ? $this->route('alumno')->id : null;

        return [
            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'nullable|string|max:100',
            'correo' => [
                'required','email',
                Rule::unique('alumnos','correo')->ignore($alumnoId),
            ],
            'matricula' => [
                'required','string',
                Rule::unique('alumnos','matricula')->ignore($alumnoId),
            ],
            'estado' => 'required|in:activo,inactivo',
            'fecha_nacimiento' => 'nullable|date',
            'descripcion' => 'nullable|string|max:1000', // ✅ nuevo campo
            'carrera_id' => 'nullable|integer|exists:carreras,idcarrera', // ✅ nuevo campo
        ];
    }
}
