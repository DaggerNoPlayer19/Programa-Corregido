<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfesorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Obtiene el ID del profesor que se está editando
        $profesorId = $this->route('profesor')->id ?? null;

        return [
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'correo' => [
                'required',
                'email',
                Rule::unique('profesores', 'correo')->ignore($profesorId),
            ],
            'numero_empleado' => [
                'required',
                'string',
                Rule::unique('profesores', 'numero_empleado')->ignore($profesorId),
            ],
            'estado' => 'required|in:activo,inactivo',
            'fecha_nacimiento' => 'required|date',
           'descripcion' => 'nullable|string|max:1000', // ✅ nuevo campo

        ];
    }
}
