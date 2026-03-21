<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreObservacionProfesorRequest extends FormRequest
{
    public function authorize()
    {
        // Solo psicólogos, psicopedagogos y admin pueden crear observaciones
        $rolesPermitidos = [1, 2, 3]; // PSICOLOGA, PSICOPEDAGOGA, ADMINISTRADOR
        return auth()->check() && in_array(auth()->user()->rol_id, $rolesPermitidos);
    }

    public function rules()
    {
        return [
            'contenido' => [
                'required',
                'string',
                'min:10', // mínimo de caracteres razonable para 5 palabras
                'max:200', // máximo 200 caracteres
                function ($attribute, $value, $fail) {
                    // Limpiar el texto
                    $cleanText = trim($value);
                    
                    // Validar máximo de caracteres
                    if (mb_strlen($cleanText) > 200) {
                        $fail('La observación no puede exceder los 200 caracteres.');
                        return;
                    }
                    
                    // Validar mínimo de palabras
                    $wordCount = $this->countWords($cleanText);
                    
                    if ($wordCount < 5) {
                        $fail('La observación debe tener al menos 5 palabras.');
                    }
                },
            ],
        ];
    }

    public function messages()
    {
        return [
            'contenido.required' => 'El contenido de la observación es obligatorio.',
            'contenido.min' => 'La observación debe tener al menos 10 caracteres.',
            'contenido.max' => 'La observación no puede exceder los 200 caracteres.',
        ];
    }

    /**
     * Cuenta palabras de forma precisa
     */
    private function countWords($text)
    {
        if (empty(trim($text))) {
            return 0;
        }
        
        // Usar str_word_count con caracteres especiales en español
        return str_word_count($text, 0, 'áéíóúÁÉÍÓÚñÑüÜàèìòùÀÈÌÒÙâêîôûÂÊÎÔÛäëïöüÄËÏÖÜ');
    }
}