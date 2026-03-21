<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Anamnesis - {{ $alumno->nombre }} {{ $alumno->apellido_paterno }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 24px;
            color: #333;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-item {
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 3px;
        }
        
        .info-value {
            color: #333;
            font-size: 12px;
        }
        
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #2c5282;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
            page-break-after: avoid;
        }
        
        .subsection {
            margin-bottom: 15px;
        }
        
        .subsection-title {
            font-size: 14px;
            font-weight: bold;
            color: #555;
            margin-bottom: 8px;
        }
        
        .content {
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .badge-yes {
            background-color: #e53e3e;
            color: white;
        }
        
        .badge-no {
            background-color: #38a169;
            color: white;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        
        .border-box {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        @media print {
            body {
                margin: 15px;
            }
            
            .no-print {
                display: none;
            }
            
            .page-break {
                page-break-after: always;
            }
        }
        
        .value-item {
            margin-bottom: 8px;
        }
        
        .value-item:last-child {
            margin-bottom: 0;
        }
        
        .empty-value {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CUESTIONARIO DE ANAMNESIS</h1>
        <div class="subtitle">Historial Clínico Psicológico</div>
        <div class="subtitle">Generado: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
    
    <!-- Información del alumno -->
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Alumno</span>
            <span class="info-value">{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Fecha nacimiento</span>
            <span class="info-value">{{ $alumno->fecha_nacimiento->format('d/m/Y') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Edad</span>
            <span class="info-value">{{ $edad }} años</span>
        </div>
        <div class="info-item">
            <span class="info-label">Fecha cuestionario</span>
            <span class="info-value">{{ $anamnesis->fecha_cuestionario->format('d/m/Y') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Curso actual</span>
            <span class="info-value">{{ $anamnesis->curso_actual ?? 'No especificado' }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Repitencia</span>
            <span class="info-value">
                @if($anamnesis->repitencia == 'si')
                    SÍ ({{ $anamnesis->repitencia_curso ?? '' }} - {{ $anamnesis->repitencia_anio ?? '' }})
                @else
                    NO
                @endif
            </span>
        </div>
        <div class="info-item">
            <span class="info-label">Matrícula</span>
            <span class="info-value">{{ $alumno->matricula }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Correo</span>
            <span class="info-value">{{ $alumno->correo }}</span>
        </div>
    </div>
    
    <!-- Sección 1: Antecedentes Familiares -->
    <div class="section">
        <div class="section-title">1. ANTECEDENTES FAMILIARES</div>
        
        <div class="grid-2">
            <div class="subsection">
                <div class="subsection-title">Información familiar básica</div>
                <div class="content">
                    @php
                        $familiares = [
                            'Número de hijos' => $anamnesis->numero_hijos,
                            'Lugar que ocupa' => $anamnesis->lugar_ocupado,
                            'Personas con quien vive' => $anamnesis->personas_vive,
                            'Persona responsable' => $anamnesis->persona_responsable
                        ];
                    @endphp
                    
                    @foreach($familiares as $label => $value)
                        @if($value)
                            <div class="value-item">
                                <strong>{{ $label }}:</strong> {{ $value }}
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            
            <div class="grid-2">
                <div class="border-box">
                    <div class="subsection-title">Padre</div>
                    <div class="content">
                        @if($anamnesis->padre_nombre)
                            <div class="value-item"><strong>Nombre:</strong> {{ $anamnesis->padre_nombre }}</div>
                        @endif
                        @if($anamnesis->padre_edad)
                            <div class="value-item"><strong>Edad:</strong> {{ $anamnesis->padre_edad }} años</div>
                        @endif
                        @if($anamnesis->padre_escolaridad)
                            <div class="value-item"><strong>Escolaridad:</strong> {{ $anamnesis->padre_escolaridad }}</div>
                        @endif
                        @if($anamnesis->padre_ocupacion)
                            <div class="value-item"><strong>Ocupación:</strong> {{ $anamnesis->padre_ocupacion }}</div>
                        @endif
                        @if($anamnesis->relacion_padre)
                            <div class="value-item"><strong>Relación:</strong> {{ ucfirst($anamnesis->relacion_padre) }}</div>
                        @endif
                    </div>
                </div>
                
                <div class="border-box">
                    <div class="subsection-title">Madre</div>
                    <div class="content">
                        @if($anamnesis->madre_nombre)
                            <div class="value-item"><strong>Nombre:</strong> {{ $anamnesis->madre_nombre }}</div>
                        @endif
                        @if($anamnesis->madre_edad)
                            <div class="value-item"><strong>Edad:</strong> {{ $anamnesis->madre_edad }} años</div>
                        @endif
                        @if($anamnesis->madre_escolaridad)
                            <div class="value-item"><strong>Escolaridad:</strong> {{ $anamnesis->madre_escolaridad }}</div>
                        @endif
                        @if($anamnesis->madre_ocupacion)
                            <div class="value-item"><strong>Ocupación:</strong> {{ $anamnesis->madre_ocupacion }}</div>
                        @endif
                        @if($anamnesis->relacion_madre)
                            <div class="value-item"><strong>Relación:</strong> {{ ucfirst($anamnesis->relacion_madre) }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sección 2: Relaciones Familiares -->
    @if($anamnesis->relacion_madre || $anamnesis->relacion_padre || $anamnesis->relacion_hermanos || $anamnesis->relacion_otros)
    <div class="section">
        <div class="section-title">2. RELACIONES FAMILIARES</div>
        <div class="grid-4">
            @php
                $relaciones = [
                    'Con la madre' => $anamnesis->relacion_madre,
                    'Con el padre' => $anamnesis->relacion_padre,
                    'Con hermanos' => $anamnesis->relacion_hermanos,
                    'Con otros' => $anamnesis->relacion_otros
                ];
            @endphp
            
            @foreach($relaciones as $label => $value)
                @if($value)
                    <div class="border-box">
                        <div class="subsection-title">{{ $label }}</div>
                        <div class="content">
                            <span class="badge {{ $value == 'excelente' || $value == 'buena' ? 'badge-no' : 'badge-yes' }}">
                                {{ strtoupper($value) }}
                            </span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Sección 3: Antecedentes Escolares -->
    @if($anamnesis->sala_cuna || $anamnesis->prebasica || $anamnesis->basica || $anamnesis->cambios_colegio || $anamnesis->colegio_anterior)
    <div class="section">
        <div class="section-title">3. ANTECEDENTES ESCOLARES</div>
        
        <div class="content">
            @php
                $escolares = [
                    ['label' => 'Sala cuna/Jardín infantil', 'info' => $anamnesis->sala_cuna, 'edad' => $anamnesis->edad_ingreso_sala],
                    ['label' => 'Prebásica', 'info' => $anamnesis->prebasica, 'edad' => $anamnesis->edad_ingreso_prebasica],
                    ['label' => 'Educación Básica', 'info' => $anamnesis->basica, 'edad' => $anamnesis->edad_ingreso_basica]
                ];
            @endphp
            
            @foreach($escolares as $item)
                @if($item['info'])
                    <div class="subsection">
                        <div class="subsection-title">{{ $item['label'] }}</div>
                        <div class="content">
                            <p>{{ $item['info'] }}</p>
                            @if($item['edad'])
                                <p><strong>Edad de ingreso:</strong> {{ $item['edad'] }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
            
            @if($anamnesis->cambios_colegio)
                <div class="subsection">
                    <div class="subsection-title">Cambios de colegio</div>
                    <div class="content">{{ $anamnesis->cambios_colegio }}</div>
                </div>
            @endif
            
            @if($anamnesis->colegio_anterior)
                <div class="subsection">
                    <div class="subsection-title">Antecedentes del colegio anterior</div>
                    <div class="content">{{ $anamnesis->colegio_anterior }}</div>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Sección 4: Antecedentes Prenatales -->
    @if($anamnesis->embarazo_enfermedades || $anamnesis->embarazo_medicamentos || $anamnesis->embarazo_perdida || 
        $anamnesis->embarazo_nutricional || $anamnesis->embarazo_emocional || $anamnesis->parto_semanas)
    <div class="section">
        <div class="section-title">4. ANTECEDENTES PRENATALES</div>
        
        <div class="content">
            @php
                $prenatales = [
                    'Enfermedades de la madre' => $anamnesis->embarazo_enfermedades,
                    'Medicamentos' => $anamnesis->embarazo_medicamentos,
                    'Síntomas de pérdida' => $anamnesis->embarazo_perdida,
                    'Estado nutricional' => $anamnesis->embarazo_nutricional,
                    'Estado emocional' => $anamnesis->embarazo_emocional
                ];
            @endphp
            
            @foreach($prenatales as $label => $value)
                @if($value)
                    <div class="value-item">
                        <strong>{{ $label }}:</strong> {{ $value }}
                    </div>
                @endif
            @endforeach
            
            <div class="grid-4" style="margin-top: 15px;">
                @php
                    $parto = [
                        'Parto (semanas)' => $anamnesis->parto_semanas,
                        'Peso' => $anamnesis->parto_peso,
                        'Talla' => $anamnesis->parto_talla,
                        'Apgar' => $anamnesis->parto_apgar
                    ];
                @endphp
                
                @foreach($parto as $label => $value)
                    @if($value)
                        <div class="border-box">
                            <div class="info-label">{{ $label }}</div>
                            <div class="info-value">{{ $value }}</div>
                        </div>
                    @endif
                @endforeach
            </div>
            
            @if($anamnesis->parto_problemas)
                <div class="subsection" style="margin-top: 15px;">
                    <div class="subsection-title">Problemas durante el parto</div>
                    <div class="content">{{ $anamnesis->parto_problemas }}</div>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Sección 5: Antecedentes Postnatales -->
    @if($anamnesis->postnatal_tratamientos || $anamnesis->postnatal_operaciones || 
        $anamnesis->postnatal_problemas_vision == 'si' || $anamnesis->postnatal_problemas_audicion == 'si')
    <div class="section">
        <div class="section-title">5. ANTECEDENTES POSTNATALES</div>
        
        <div class="content">
            @if($anamnesis->postnatal_tratamientos)
                <div class="subsection">
                    <div class="subsection-title">Tratamientos posteriores al parto</div>
                    <div class="content">{{ $anamnesis->postnatal_tratamientos }}</div>
                </div>
            @endif
            
            <!-- Enfermedades importantes -->
            @php
                $enfermedades = [
                    'encefalitis' => 'Encefalitis',
                    'meningitis' => 'Meningitis',
                    'poliomielitis' => 'Poliomielitis',
                    'tuberculosis' => 'Tuberculosis',
                    'hepatitis' => 'Hepatitis',
                    'perdida_conciencia' => 'Pérdida de conciencia'
                ];
                $hayEnfermedades = false;
            @endphp
            
            @foreach($enfermedades as $key => $label)
                @if($anamnesis->{'postnatal_' . $key} == 'si')
                    @if(!$hayEnfermedades)
                        <div class="subsection">
                            <div class="subsection-title">Enfermedades importantes</div>
                            <div class="content">
                                <ul style="margin: 0; padding-left: 20px;">
                        @php $hayEnfermedades = true; @endphp
                    @endif
                    <li>{{ $label }}</li>
                @endif
            @endforeach
            
            @if($hayEnfermedades)
                                </ul>
                            </div>
                        </div>
            @endif
            
            @if($anamnesis->postnatal_operaciones)
                <div class="subsection">
                    <div class="subsection-title">Operaciones y hospitalizaciones</div>
                    <div class="content">{{ $anamnesis->postnatal_operaciones }}</div>
                </div>
            @endif
            
            <!-- Problemas de visión y audición -->
            <div class="grid-2" style="margin-top: 15px; gap: 20px;">
                @if($anamnesis->postnatal_problemas_vision == 'si')
                    <div class="border-box">
                        <div class="subsection-title">Problemas de visión</div>
                        <div class="content">
                            <span class="badge badge-yes">SÍ</span>
                            @if($anamnesis->postnatal_anteojos == 'si')
                                <div style="margin-top: 5px;">Usa anteojos: SÍ</div>
                            @endif
                            @if($anamnesis->postnatal_tipo_anteojos)
                                <div>Tipo: {{ $anamnesis->postnatal_tipo_anteojos }}</div>
                            @endif
                        </div>
                    </div>
                @endif
                
                @if($anamnesis->postnatal_problemas_audicion == 'si')
                    <div class="border-box">
                        <div class="subsection-title">Problemas de audición</div>
                        <div class="content">
                            <span class="badge badge-yes">SÍ</span>
                            @if($anamnesis->postnatal_tipo_audicion)
                                <div style="margin-top: 5px;">Tipo: {{ $anamnesis->postnatal_tipo_audicion }}</div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
    
    <!-- Sección 6: Desarrollo Psicomotor -->
    @php
        $psicomotor = [
            'Controló la cabeza' => $anamnesis->controlo_cabeza,
            'Se sentó' => $anamnesis->se_sento,
            'Se paró' => $anamnesis->se_paro,
            'Caminó' => $anamnesis->camino,
            'Controló esfínter' => $anamnesis->controlo_esfinter,
            'Durmió solo' => $anamnesis->durmiro_solo
        ];
        $hayPsicomotor = false;
    @endphp
    
    @foreach($psicomotor as $value)
        @if($value)
            @php $hayPsicomotor = true; @endphp
            @break
        @endif
    @endforeach
    
    @if($hayPsicomotor)
    <div class="section">
        <div class="section-title">6. DESARROLLO PSICOMOTOR</div>
        <div class="grid-3">
            @foreach($psicomotor as $label => $value)
                @if($value)
                    <div class="border-box">
                        <div class="info-label">{{ $label }}</div>
                        <div class="info-value">{{ $value }}</div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Sección 7: Desarrollo del Lenguaje -->
    @if($anamnesis->primeras_palabras || $anamnesis->oraciones || $anamnesis->comprendio_instrucciones)
    <div class="section">
        <div class="section-title">7. DESARROLLO DEL LENGUAJE</div>
        <div class="grid-3">
            @if($anamnesis->primeras_palabras)
                <div class="border-box">
                    <div class="info-label">Primeras palabras</div>
                    <div class="info-value">{{ $anamnesis->primeras_palabras }}</div>
                </div>
            @endif
            
            @if($anamnesis->oraciones)
                <div class="border-box">
                    <div class="info-label">Oraciones</div>
                    <div class="info-value">{{ $anamnesis->oraciones }}</div>
                </div>
            @endif
            
            @if($anamnesis->comprendio_instrucciones)
                <div class="border-box">
                    <div class="info-label">Comprendió instrucciones</div>
                    <div class="info-value">{{ $anamnesis->comprendio_instrucciones }}</div>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Sección 8: Evaluaciones Anteriores -->
    @php
        $evaluaciones = [
            'neurologica' => 'Neurológica',
            'psicologica' => 'Psicológica',
            'psiquiatrica' => 'Psiquiátrica',
            'psicopedagogica' => 'Psicopedagógica'
        ];
        $hayEvaluaciones = false;
    @endphp
    
    @foreach($evaluaciones as $key => $label)
        @if($anamnesis->{'eval_' . $key} == 'si')
            @php $hayEvaluaciones = true; @endphp
            @break
        @endif
    @endforeach
    
    @if($hayEvaluaciones)
    <div class="section">
        <div class="section-title">8. EVALUACIONES ANTERIORES</div>
        <div class="grid-4">
            @foreach($evaluaciones as $key => $label)
                @if($anamnesis->{'eval_' . $key} == 'si')
                    <div class="border-box">
                        <div class="subsection-title">{{ $label }}</div>
                        <div class="content">
                            <span class="badge badge-yes">SÍ</span>
                            @if($anamnesis->{'eval_' . $key . '_fecha'})
                                <div style="margin-top: 5px; font-size: 10px;">
                                    Fecha: {{ $anamnesis->{'eval_' . $key . '_fecha'} }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Sección 9: Hábitos -->
    @if($anamnesis->problemas_dormir || $anamnesis->habitos_estudio || $anamnesis->actividades_intereses)
    <div class="section">
        <div class="section-title">9. HÁBITOS</div>
        
        <div class="content">
            <div class="grid-2" style="gap: 20px; margin-bottom: 15px;">
                @if($anamnesis->problemas_dormir)
                    <div class="border-box">
                        <div class="subsection-title">Problemas para dormir</div>
                        <div class="content">
                            <span class="badge {{ $anamnesis->problemas_dormir == 'si' ? 'badge-yes' : 'badge-no' }}">
                                {{ $anamnesis->problemas_dormir == 'si' ? 'SÍ' : 'NO' }}
                            </span>
                            @if($anamnesis->horas_sueno)
                                <div style="margin-top: 5px;">Horas de sueño: {{ $anamnesis->horas_sueno }}</div>
                            @endif
                        </div>
                    </div>
                @endif
                
                @if($anamnesis->habitos_estudio)
                    <div class="border-box">
                        <div class="subsection-title">Hábitos de estudio</div>
                        <div class="content">
                            <span class="badge {{ $anamnesis->habitos_estudio == 'si' ? 'badge-yes' : 'badge-no' }}">
                                {{ $anamnesis->habitos_estudio == 'si' ? 'SÍ' : 'NO' }}
                            </span>
                            @if($anamnesis->habitos_estudio == 'si' && $anamnesis->cuales_habitos)
                                <div style="margin-top: 5px;">{{ $anamnesis->cuales_habitos }}</div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
            
            @if($anamnesis->actividades_intereses)
                <div class="subsection">
                    <div class="subsection-title">Actividades habituales e intereses</div>
                    <div class="content">{{ $anamnesis->actividades_intereses }}</div>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Sección 10: Otros -->
    @if($anamnesis->autoestima_tolerancia || $anamnesis->observaciones)
    <div class="section">
        <div class="section-title">10. OTROS</div>
        
        <div class="content">
            @if($anamnesis->autoestima_tolerancia)
                <div class="subsection">
                    <div class="subsection-title">Autoestima y tolerancia a la frustración</div>
                    <div class="content">{{ $anamnesis->autoestima_tolerancia }}</div>
                </div>
            @endif
            
            @if($anamnesis->observaciones)
                <div class="subsection">
                    <div class="subsection-title">Observaciones adicionales</div>
                    <div class="content">{{ $anamnesis->observaciones }}</div>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Footer -->
    <div class="footer">
        Sistema de Gestión Psicológica | 
        Página <span class="page-number"></span> de <span class="page-count"></span> | 
        Generado el {{ now()->format('d/m/Y') }}
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
            $size = 10;
            $font = $fontMetrics->getFont("Arial");
            $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 35;
            $pdf->page_text($x, $y, $text, $font, $size);
        }
    </script>
</body>
</html>