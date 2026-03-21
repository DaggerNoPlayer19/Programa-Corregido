<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AlumnoTestAsignacion;
use App\Models\Carrera;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAlumnoRequest;
use App\Http\Requests\UpdateAlumnoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use League\Csv\Statement;
use Exception;
use App\Traits\RegistraBitacora; // LÍNEA 1 - ARRIBA, CON LOS USE

class AlumnoController extends Controller
{
        use RegistraBitacora; // 👈 LÍNEA 2 - DEBAJO DE class AlumnoController extends Controller
    
    public function __construct()
    {
        $this->middleware('auth');
    }

    // LISTA DE TEST DISPONIBLES
    private $testNames = [
        'test01' => 'Test de Personalidad',
        'test02' => 'Test de Ansiedad',
        'test03' => 'Test de Depresión',
        'tmms24' => 'TMMS-24 Inteligencia Emocional',
    ];

    public function index(Request $request)
    {
        $query = Alumno::query()->with('carrera');

        if ($request->filled('matricula')) {
            $query->where('matricula', $request->matricula);
        }

        if ($request->filled('carrera_id')) {
            $query->where('carrera_id', $request->carrera_id);
        }

        // FILTRAR POR ESTADO (si viene en la petición)
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        // Por defecto, mostrar TODOS los alumnos (activos e inactivos)

        $alumnos = $query->orderBy('estado', 'desc') // Primero activos, luego inactivos
                         ->orderBy('apellido_paterno')
                         ->orderBy('apellido_materno')
                         ->orderBy('nombre')
                         ->paginate(15)
                         ->withQueryString();

        $carreras = Carrera::orderBy('descripcion')->get();

        return view('alumnos.index', compact('alumnos', 'carreras'));
    }

    public function create()
    {
        $carreras = Carrera::orderBy('descripcion')->get();
        return view('alumnos.create', compact('carreras'));
    }

   public function store(StoreAlumnoRequest $request)
{
    // Verificar si el correo ya existe en la tabla de alumnos
    if (Alumno::where('correo', $request->correo)->exists()) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['correo' => 'El correo electrónico ya está registrado en el sistema.']);
    }

    // Verificar si el correo ya existe en la tabla de usuarios
    if (User::where('email', $request->correo)->exists()) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['correo' => 'El correo electrónico ya está registrado en el sistema.']);
    }

    // Crear usuario primero
    $user = User::create([
        'name' => $request->nombre . ' ' . $request->apellido_paterno . ' ' . ($request->apellido_materno ?? ''),
        'email' => $request->correo,
        'password' => Hash::make($request->matricula), // Contraseña = matrícula
        'rol_id' => 4, // ALUMNO
        'email_verified_at' => now(),
    ]);

    // Crear alumno asociado
    $alumno = Alumno::create([
        'nombre' => $request->nombre,
        'apellido_paterno' => $request->apellido_paterno,
        'apellido_materno' => $request->apellido_materno,
        'correo' => $request->correo,
        'matricula' => $request->matricula,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'descripcion' => $request->descripcion,
        'carrera_id' => $request->carrera_id,
        'user_id' => $user->id,
        'estado' => 'activo', // Por defecto, activo al crear
    ]);
    // 👇 REGISTRAR EN BITÁCORA - ANTES DEL RETURN
    $this->bitacoraCrear('ALUMNO', $alumno->matricula, $alumno->nombre . ' ' . $alumno->apellido_paterno);
    
    return redirect()->route('alumnos.index')
        ->with('success', 'Alumno creado correctamente.');
        
}

    public function show(Alumno $alumno)
    {
        $alumno->load(['carrera', 'tests']);
        $testNames = $this->testNames;

        return view('alumnos.show', compact('alumno', 'testNames'));
    }

    public function edit(Alumno $alumno)
    {
        $alumno->load('observaciones');
        $carreras = Carrera::orderBy('descripcion')->get();
        
        return view('alumnos.edit', compact('alumno', 'carreras'));
    }

    public function update(UpdateAlumnoRequest $request, Alumno $alumno)
    {
        if ($alumno->user_id) {
            $user = User::find($alumno->user_id);
            if ($user) {
                $user->update([
                    'name' => $request->nombre . ' ' . $request->apellido_paterno . ' ' . ($request->apellido_materno ?? ''),
                    'email' => $request->correo,
                ]);
            }
        }

        $alumno->update($request->validated());
    // 👇 AGREGAR
        $this->bitacoraEditar('ALUMNO', $alumno->matricula, $alumno->nombre . ' ' . $alumno->apellido_paterno);
        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno)
    {
        DB::beginTransaction();
        
        try {
            // 1. Cambiar contraseña del usuario a una aleatoria para bloquear acceso
            if ($alumno->user_id) {
                $user = User::find($alumno->user_id);
                if ($user) {
                    // Generar contraseña aleatoria muy larga para bloquear acceso
                    $randomPassword = bin2hex(random_bytes(32)); // 64 caracteres hex
                    $user->update([
                        'password' => Hash::make($randomPassword)
                    ]);
                    
                    // Opcional: Cambiar email temporalmente para evitar login
                    // $user->update(['email' => 'inactivo_' . time() . '_' . $user->email]);
                }
            }

            // 2. Actualizar el estado del alumno a "inactivo"
            $alumno->update([
                'estado' => 'inactivo'
                // Mantenemos el user_id para poder reactivar después
            ]);

            DB::commit();

            return redirect()->route('alumnos.index')
                ->with('success', 'Alumno dado de baja correctamente. Su estado ha cambiado a "inactivo" y ya no podrá acceder al sistema.');

        } catch (\Exception $e) {
            DB::rollback();
               // 👇 AGREGAR (antes del return)
        $this->bitacoraBaja('ALUMNO', $alumno->matricula, $alumno->nombre . ' ' . $alumno->apellido_paterno);
            return redirect()->route('alumnos.index')
                ->with('error', 'Error al dar de baja al alumno: ' . $e->getMessage());
        }
    }

    public function reactivar(Request $request, Alumno $alumno)
    {
        DB::beginTransaction();
        
        try {
            // Solo reactivar si está inactivo
            if ($alumno->estado != 'inactivo') {
                return redirect()->back()->with('error', 'Este alumno ya está activo');
            }

            // Verificar si tiene usuario asociado
            if (!$alumno->user_id) {
                // Si no tiene usuario, crear uno nuevo
                $user = User::create([
                    'name' => $alumno->nombre . ' ' . $alumno->apellido_paterno . ' ' . ($alumno->apellido_materno ?? ''),
                    'email' => $alumno->correo,
                    'password' => Hash::make($alumno->matricula),
                    'rol_id' => 4,
                    'email_verified_at' => now(),
                ]);
                
                // Actualizar el user_id del alumno
                $alumno->update(['user_id' => $user->id]);
                
                $message = 'Alumno reactivado correctamente. Se ha creado un nuevo usuario con contraseña igual a su matrícula (' . $alumno->matricula . ').';
            } else {
                $user = User::find($alumno->user_id);
                if (!$user) {
                    // Si el usuario no existe, crear uno nuevo
                    $user = User::create([
                        'name' => $alumno->nombre . ' ' . $alumno->apellido_paterno . ' ' . ($alumno->apellido_materno ?? ''),
                        'email' => $alumno->correo,
                        'password' => Hash::make($alumno->matricula),
                        'rol_id' => 4,
                        'email_verified_at' => now(),
                    ]);
                    
                    $alumno->update(['user_id' => $user->id]);
                    $message = 'Alumno reactivado correctamente. Se ha creado un nuevo usuario con contraseña igual a su matrícula (' . $alumno->matricula . ').';
                } else {
                    // Restablecer contraseña a la matrícula
                    $user->update([
                        'password' => Hash::make($alumno->matricula),
                        // Si cambiaste el email, restaurarlo
                        // 'email' => $alumno->correo
                    ]);
                    
                    $message = 'Alumno reactivado correctamente. La contraseña se ha restablecido a su matrícula (' . $alumno->matricula . ').';
                }
            }

            // 2. Actualizar alumno a activo
            $alumno->update([
                'estado' => 'activo'
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
                 // 👇 AGREGAR
        $this->bitacoraReactivar('ALUMNO', $alumno->matricula, $alumno->nombre . ' ' . $alumno->apellido_paterno);
            return redirect()->back()
                ->with('error', 'Error al reactivar al alumno: ' . $e->getMessage());
        }
    }

    // VISTA DEL ALUMNO LOGUEADO PARA VER SUS TESTS ASIGNADOS
   public function misTestsAsignados()
{
    if (Auth::user()->rol_id != 4) {
        abort(403, 'No tienes permiso para acceder a esta página.');
    }

    $alumno = Alumno::where('correo', Auth::user()->email)->first();

    if (!$alumno) {
        return redirect()->route('dashboard')
            ->with('error', 'No se encontró información del alumno');
    }

    // Obtener tests con ordenamiento por estado
    $testsAsignados = AlumnoTestAsignacion::where('alumno_id', $alumno->id)
        ->orderByRaw("
            CASE 
                WHEN estado = 'pendiente' THEN 1
                WHEN estado = 'completado' AND puede_reintentar = true THEN 2
                WHEN estado = 'completado' AND puede_reintentar = false THEN 3
                ELSE 4
            END
        ")
        ->orderBy('fecha_asignacion', 'desc')
        ->get();

    return view('alumno2.test', [
        'testsAsignados' => $testsAsignados,
        'alumno' => $alumno,
        'testNames' => $this->testNames
    ]);
}

    public function exportarPdf(Request $request)
    {
        // Obtener parámetros
        $carreraId = $request->input('pdf_carrera_id');
        $matricula = $request->input('pdf_matricula');
        $estado = $request->input('pdf_estado');
        
        // Consulta base - TODOS los alumnos (activos e inactivos)
        $query = Alumno::with('carrera')
            ->orderBy('estado', 'desc') // Primero activos, luego inactivos
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->orderBy('nombre');
        
        // Aplicar filtros si existen
        if ($carreraId) {
            $query->where('carrera_id', $carreraId);
        }
        
        if ($matricula) {
            $query->where('matricula', 'like', "%{$matricula}%");
        }
        
        if ($estado) {
            $query->where('estado', $estado);
        }
        
        $alumnos = $query->get();
        
        // Obtener nombre de la carrera
        $carreraNombre = 'Todas las Carreras';
        if ($carreraId) {
            $carrera = Carrera::find($carreraId);
            $carreraNombre = $carrera ? $carrera->descripcion : 'Carrera no encontrada';
        }
        
        // Obtener estado para el título
        $estadoNombre = 'Todos los estados';
        if ($estado) {
            $estadoNombre = $estado == 'activo' ? 'Activos' : 'Inactivos';
        }
        
        // Generar nombre del archivo
        $fileName = 'alumnos_' . ($estado ? $estado . '_' : '') . ($carreraId ? str_replace(' ', '_', strtolower($carreraNombre)) : 'todas') . '_' . now()->format('Ymd_His') . '.pdf';
        
        $pdf = Pdf::loadView('alumnos.pdf', [
            'alumnos' => $alumnos,
            'carrera_nombre' => $carreraNombre,
            'estado_nombre' => $estadoNombre,
        ]);
        
        $pdf->setPaper('letter', 'landscape');
        
        if ($request->input('action') === 'download') {
            return $pdf->download($fileName);
        }
        
        return $pdf->stream($fileName);
    }

    // Método para mostrar solo alumnos activos
    public function activos(Request $request)
    {
        $request->merge(['estado' => 'activo']);
        return $this->index($request);
    }

    // Método para mostrar solo alumnos inactivos
    public function inactivos(Request $request)
    {
        $request->merge(['estado' => 'inactivo']);
        return $this->index($request);
    }
    public function importCsv(Request $request)
{
    // 1. Validar que se haya subido un archivo CSV
    $request->validate([
        'csv_file' => 'required|file|mimes:csv,txt|max:10240', // 10MB máximo
    ]);

    $file = $request->file('csv_file');
    
    try {
        // Cargar el CSV
        $csv = Reader::createFromPath($file->getPathname(), 'r');
        $csv->setHeaderOffset(0); // Usamos la primera fila como encabezados
        
        // Definir los encabezados requeridos y su orden
        $requiredHeaders = [
            'nombre', 
            'apellido_paterno', 
            'apellido_materno', 
            'correo', 
            'matricula', 
            'fecha_nacimiento', 
            'carrera_id'
        ];
        
        $headers = $csv->getHeader();
        
        // Verificar que todos los encabezados requeridos estén presentes
        $missingHeaders = array_diff($requiredHeaders, $headers);
        if (!empty($missingHeaders)) {
            return redirect()->back()
                ->with('error', 'El archivo CSV no contiene las columnas requeridas: ' . implode(', ', $missingHeaders))
                ->withInput();
        }
        
        $records = Statement::create()->process($csv);
        
        $successCount = 0;
        $errors = [];
        $rowNumber = 1; // Empezamos después del encabezado
        
        DB::beginTransaction();
        
        foreach ($records as $row) {
            $rowNumber++;
            
            // Limpiar espacios en blanco
            $row = array_map('trim', $row);
            
            // Validar campos requeridos
            $validator = Validator::make($row, [
                'nombre'            => 'required|string|max:255',
                'apellido_paterno'  => 'required|string|max:255',
                'apellido_materno'  => 'nullable|string|max:255',
                'correo'            => 'required|email|max:255',
                'matricula'         => 'required|string|max:50',
                'fecha_nacimiento'  => 'required|date_format:Y-m-d',
                'carrera_id'        => 'required|integer|exists:carreras,idcarrera',
                'descripcion'       => 'nullable|string',
            ]);
            
            if ($validator->fails()) {
                $errors[] = "Fila {$rowNumber}: " . implode(', ', $validator->errors()->all());
                continue;
            }
            
            // Verificar si el correo ya existe en alumnos o users
            if (Alumno::where('correo', $row['correo'])->exists() ||
                User::where('email', $row['correo'])->exists()) {
                $errors[] = "Fila {$rowNumber}: El correo '{$row['correo']}' ya está registrado.";
                continue;
            }
            
            // Verificar si la matrícula ya existe
            if (Alumno::where('matricula', $row['matricula'])->exists()) {
                $errors[] = "Fila {$rowNumber}: La matrícula '{$row['matricula']}' ya está registrada.";
                continue;
            }
            
            try {
                // Crear usuario
                $user = User::create([
                    'name' => $row['nombre'] . ' ' . $row['apellido_paterno'] . ' ' . ($row['apellido_materno'] ?? ''),
                    'email' => $row['correo'],
                    'password' => Hash::make($row['matricula']),
                    'rol_id' => 4, // ALUMNO
                    'email_verified_at' => now(),
                ]);
                
                // Crear alumno asociado
                Alumno::create([
                    'nombre'            => $row['nombre'],
                    'apellido_paterno'  => $row['apellido_paterno'],
                    'apellido_materno'  => $row['apellido_materno'] ?? null,
                    'correo'            => $row['correo'],
                    'matricula'         => $row['matricula'],
                    'fecha_nacimiento'  => $row['fecha_nacimiento'],
                    'descripcion'       => $row['descripcion'] ?? null,
                    'carrera_id'        => $row['carrera_id'],
                    'user_id'           => $user->id,
                    'estado'            => 'activo',
                ]);
                
                $successCount++;
                
            } catch (Exception $e) {
                $errors[] = "Fila {$rowNumber}: Error al guardar - " . $e->getMessage();
            }
        }
        
        if ($successCount > 0) {
            DB::commit();
            $message = "Se importaron {$successCount} alumnos correctamente.";
            if (!empty($errors)) {
                $message .= " Sin embargo, ocurrieron errores en " . count($errors) . " filas. Revisa los detalles.";
                return redirect()->back()
                    ->with('warning', $message)
                    ->with('import_errors', $errors);
            }
            return redirect()->back()->with('success', $message);
        } else {
            DB::rollBack();
            $errorMsg = "No se pudo importar ningún alumno. Errores encontrados:";
            return redirect()->back()
                ->with('error', $errorMsg)
                ->with('import_errors', $errors);
        }
        
    } catch (Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Error al procesar el archivo CSV: ' . $e->getMessage())
            ->withInput();
    }
}
}