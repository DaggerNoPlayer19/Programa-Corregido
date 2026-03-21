<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anamnesis extends Model
{
    use HasFactory;

    protected $table = 'anamnesis';

    protected $fillable = [
        'alumno_id',
        'fecha_cuestionario',
        'curso_actual',
        'repitencia',
        'repitencia_curso',
        'repitencia_anio',
        'numero_hijos',
        'lugar_ocupado',
        'personas_vive',
        'persona_responsable',
        'padre_nombre',
        'padre_edad',
        'padre_escolaridad',
        'padre_ocupacion',
        'madre_nombre',
        'madre_edad',
        'madre_escolaridad',
        'madre_ocupacion',
        'relacion_madre',
        'relacion_padre',
        'relacion_hermanos',
        'relacion_otros',
        'sala_cuna',
        'edad_ingreso_sala',
        'prebasica',
        'edad_ingreso_prebasica',
        'basica',
        'edad_ingreso_basica',
        'cambios_colegio',
        'colegio_anterior',
        'embarazo_enfermedades',
        'embarazo_medicamentos',
        'embarazo_perdida',
        'embarazo_nutricional',
        'embarazo_emocional',
        'parto_semanas',
        'parto_peso',
        'parto_talla',
        'parto_apgar',
        'parto_problemas',
        'postnatal_tratamientos',
        'postnatal_encefalitis',
        'postnatal_meningitis',
        'postnatal_poliomielitis',
        'postnatal_tuberculosis',
        'postnatal_hepatitis',
        'postnatal_perdida_conciencia',
        'postnatal_operaciones',
        'postnatal_problemas_vision',
        'postnatal_anteojos',
        'postnatal_tipo_anteojos',
        'postnatal_problemas_audicion',
        'postnatal_tipo_audicion',
        'controlo_cabeza',
        'se_sento',
        'se_paro',
        'camino',
        'controlo_esfinter',
        'durmiro_solo',
        'primeras_palabras',
        'oraciones',
        'comprendio_instrucciones',
        'eval_neurologica',
        'eval_neurologica_fecha',
        'eval_psicologica',
        'eval_psicologica_fecha',
        'eval_psiquiatrica',
        'eval_psiquiatrica_fecha',
        'eval_psicopedagogica',
        'eval_psicopedagogica_fecha',
        'problemas_dormir',
        'horas_sueno',
        'habitos_estudio',
        'cuales_habitos',
        'actividades_intereses',
        'autoestima_tolerancia',
        'observaciones'
    ];

    protected $dates = ['fecha_cuestionario'];

    // Relación con Alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    // Calcular edad automáticamente (se hará en el controlador)
}