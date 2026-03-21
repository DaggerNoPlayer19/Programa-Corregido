<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use App\Models\ProfesorTestAsignacion;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProfesorRequest;
use App\Http\Requests\UpdateProfesorRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Traits\RegistraBitacora; // 👈 AGREGADO

class ProfesorController extends Controller
{
    use RegistraBitacora; // 👈 AGREGADO
    
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Profesor::query();

        if ($request->filled('numero_empleado')) {
            $query->where('numero_empleado', $request->numero_empleado);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $profesores = $query->orderBy('estado', 'desc')
                            ->orderBy('apellido_paterno')
                            ->orderBy('apellido_materno')
                            ->orderBy('nombre')
                            ->paginate(15)
                            ->withQueryString();

        return view('profesores.index', compact('profesores'));
    }

    public function create()
    {
        return view('profesores.create');
    }

    public function store(StoreProfesorRequest $request)
    {
        // Verificar si el correo ya existe en la tabla de profesores
        if (Profesor::where('correo', $request->correo)->exists()) {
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

        // Verificar si el número de empleado ya existe
        if (Profesor::where('numero_empleado', $request->numero_empleado)->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['numero_empleado' => 'El número de empleado ya está registrado en el sistema.']);
        }

        // PRIMERO crear el usuario
        $user = User::create([
            'name' => $request->nombre . ' ' . $request->apellido_paterno . ' ' . ($request->apellido_materno ?? ''),
            'email' => $request->correo,
            'password' => Hash::make($request->numero_empleado),
            'rol_id' => 5,
            'email_verified_at' => now(),
        ]);

        // LUEGO crear el profesor asociado al usuario (GUARDAR EN VARIABLE)
        $profesor = Profesor::create([
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'correo' => $request->correo,
            'numero_empleado' => $request->numero_empleado,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'descripcion' => $request->descripcion,
            'user_id' => $user->id,
            'estado' => 'activo',
        ]);

        // 👇 REGISTRAR EN BITÁCORA
        $this->bitacoraCrear(
            'PROFESOR', 
            $profesor->numero_empleado, 
            $profesor->nombre . ' ' . $profesor->apellido_paterno
        );

        return redirect()->route('profesores.index')
            ->with('success', 'Profesor creado correctamente y usuario generado.');
    }

    public function show(Profesor $profesor)
    {       
        $profesor->load('tests');
        return view('profesores.show', compact('profesor'));
    }

    public function edit(Profesor $profesor)
    {
        return view('profesores.edit', compact('profesor'));
    }

    public function update(UpdateProfesorRequest $request, Profesor $profesor)
    {
        // Si el profesor tiene usuario asociado, actualizarlo también
        if ($profesor->user_id) {
            $user = User::find($profesor->user_id);
            if ($user) {
                $user->update([
                    'name' => $request->nombre . ' ' . $request->apellido_paterno . ' ' . ($request->apellido_materno ?? ''),
                    'email' => $request->correo,
                ]);
            }
        }

        $profesor->update($request->validated());

        // 👇 REGISTRAR EN BITÁCORA
        $this->bitacoraEditar(
            'PROFESOR', 
            $profesor->numero_empleado, 
            $profesor->nombre . ' ' . $profesor->apellido_paterno
        );

        return redirect()->route('profesores.index')
            ->with('success', 'Profesor actualizado correctamente.');
    }

    public function destroy(Profesor $profesor)
    {
        DB::beginTransaction();
        
        try {
            // Guardar datos para bitácora ANTES de modificar
            $numeroEmpleado = $profesor->numero_empleado;
            $nombreCompleto = $profesor->nombre . ' ' . $profesor->apellido_paterno;
            
            // 1. Cambiar contraseña del usuario a una aleatoria para bloquear acceso
            if ($profesor->user_id) {
                $user = User::find($profesor->user_id);
                if ($user) {
                    $randomPassword = bin2hex(random_bytes(32));
                    $user->update([
                        'password' => Hash::make($randomPassword)
                    ]);
                }
            }

            // 2. Actualizar el estado del profesor a "inactivo"
            $profesor->update([
                'estado' => 'inactivo'
            ]);

            DB::commit();

            // 👇 REGISTRAR EN BITÁCORA
            $this->bitacoraBaja(
                'PROFESOR', 
                $numeroEmpleado, 
                $nombreCompleto
            );

            return redirect()->route('profesores.index')
                ->with('success', 'Profesor dado de baja correctamente. Su estado ha cambiado a "inactivo" y ya no podrá acceder al sistema.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('profesores.index')
                ->with('error', 'Error al dar de baja al profesor: ' . $e->getMessage());
        }
    }

    public function reactivar(Request $request, Profesor $profesor)
    {
        DB::beginTransaction();
        
        try {
            // Solo reactivar si está inactivo
            if ($profesor->estado != 'inactivo') {
                return redirect()->back()->with('error', 'Este profesor ya está activo');
            }

            // Guardar datos para bitácora
            $numeroEmpleado = $profesor->numero_empleado;
            $nombreCompleto = $profesor->nombre . ' ' . $profesor->apellido_paterno;

            // Verificar si el email ya está en uso por otro usuario
            $existingUser = User::where('email', $profesor->correo)->first();
            
            if ($existingUser) {
                if ($profesor->user_id && $profesor->user_id == $existingUser->id) {
                    $existingUser->update([
                        'password' => Hash::make($profesor->numero_empleado),
                        'rol_id' => 5,
                    ]);
                    $message = 'Profesor reactivado correctamente. La contraseña se ha restablecido a su número de empleado (' . $profesor->numero_empleado . ').';
                } else {
                    DB::rollback();
                    return redirect()->back()
                        ->with('error', 'No se puede reactivar este profesor. El correo electrónico ya está en uso por otro usuario.');
                }
            } else {
                if ($profesor->user_id) {
                    $user = User::find($profesor->user_id);
                    if ($user) {
                        $user->update([
                            'email' => $profesor->correo,
                            'password' => Hash::make($profesor->numero_empleado),
                            'name' => $profesor->nombre . ' ' . $profesor->apellido_paterno . ' ' . ($profesor->apellido_materno ?? ''),
                            'rol_id' => 5,
                        ]);
                        $message = 'Profesor reactivado correctamente. La contraseña se ha restablecido a su número de empleado (' . $profesor->numero_empleado . ').';
                    } else {
                        $user = User::create([
                            'name' => $profesor->nombre . ' ' . $profesor->apellido_paterno . ' ' . ($profesor->apellido_materno ?? ''),
                            'email' => $profesor->correo,
                            'password' => Hash::make($profesor->numero_empleado),
                            'rol_id' => 5,
                            'email_verified_at' => now(),
                        ]);
                        $profesor->update(['user_id' => $user->id]);
                        $message = 'Profesor reactivado correctamente. Se ha creado un nuevo usuario con contraseña igual a su número de empleado (' . $profesor->numero_empleado . ').';
                    }
                } else {
                    $user = User::create([
                        'name' => $profesor->nombre . ' ' . $profesor->apellido_paterno . ' ' . ($profesor->apellido_materno ?? ''),
                        'email' => $profesor->correo,
                        'password' => Hash::make($profesor->numero_empleado),
                        'rol_id' => 5,
                        'email_verified_at' => now(),
                    ]);
                    $profesor->update(['user_id' => $user->id]);
                    $message = 'Profesor reactivado correctamente. Se ha creado un nuevo usuario con contraseña igual a su número de empleado (' . $profesor->numero_empleado . ').';
                }
            }

            // Actualizar profesor a activo
            $profesor->update([
                'estado' => 'activo'
            ]);

            DB::commit();

            // 👇 REGISTRAR EN BITÁCORA
            $this->bitacoraReactivar(
                'PROFESOR', 
                $numeroEmpleado, 
                $nombreCompleto
            );

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Error al reactivar al profesor: ' . $e->getMessage());
        }
    }

    public function misTestsAsignados()
    {
        if (Auth::user()->rol_id != 5) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $profesor = Profesor::where('correo', Auth::user()->email)->first();
        
        if (!$profesor) {
            return redirect()->route('dashboard')
                ->with('error', 'No se encontró tu información como profesor. Contacta al administrador.');
        }
        
        $testsAsignados = ProfesorTestAsignacion::where('profesor_id', $profesor->id)
            ->orderByRaw("
                CASE 
                    WHEN estado = 'pendiente' THEN 1
                    WHEN estado = 'completado' AND puede_reintentar = true THEN 2
                    WHEN estado = 'completado' AND puede_reintentar = false THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('test_numero')
            ->get();
        
        $testNames = [
            'test_tmms24' => 'Test TMMS-24',
            'test_terman' => 'Test Terman-Merril',
            'test_bigfive' => 'Test Big Five'
        ];
        
        return view('profesor2.test', compact('testsAsignados', 'profesor', 'testNames'));
    }

    public function exportarPdf(Request $request)
    {
        $numeroEmpleado = $request->input('pdf_numero_empleado');
        $estado = $request->input('pdf_estado');
        
        $query = Profesor::query()
            ->orderBy('estado', 'desc')
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->orderBy('nombre');
        
        if ($numeroEmpleado) {
            $query->where('numero_empleado', 'like', "%{$numeroEmpleado}%");
        }
        
        if ($estado) {
            $query->where('estado', $estado);
        }
        
        $profesores = $query->get();
        
        $estadoNombre = 'Todos los estados';
        if ($estado) {
            $estadoNombre = $estado == 'activo' ? 'Activos' : 'Inactivos';
        }
        
        $fileName = 'profesores_' . ($estado ? $estado . '_' : '') . ($numeroEmpleado ? 'filtrados_' : '') . now()->format('Ymd_His') . '.pdf';
        
        $pdf = Pdf::loadView('profesores.pdf', [
            'profesores' => $profesores,
            'filtro_numero_empleado' => $numeroEmpleado,
            'estado_nombre' => $estadoNombre,
        ]);
        
        $pdf->setPaper('letter', 'landscape');
        
        if ($request->input('action') === 'download') {
            return $pdf->download($fileName);
        }
        
        return $pdf->stream($fileName);
    }

    public function activos(Request $request)
    {
        $request->merge(['estado' => 'activo']);
        return $this->index($request);
    }

    public function inactivos(Request $request)
    {
        $request->merge(['estado' => 'inactivo']);
        return $this->index($request);
    }
}