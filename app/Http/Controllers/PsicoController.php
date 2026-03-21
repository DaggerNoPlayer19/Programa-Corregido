<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Carrera;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAlumnoRequest;
use App\Http\Requests\UpdateAlumnoRequest;
use App\Models\AlumnoTestAsignacion;
use App\Models\Tmms24Test;
use App\Models\BigFiveTest;
use App\Models\TermanTest;
use Illuminate\Support\Facades\Schema;


class PsicoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // proteger rutas
    }

   public function index(Request $request)
{
    $query = Alumno::query()->with('carrera');

    if ($request->filled('matricula')) {
        $query->where('matricula', $request->matricula);
    }

    if ($request->filled('carrera_id')) {
        $query->where('carrera_id', $request->carrera_id);
    }

    $alumnos = $query->orderBy('apellido_paterno')
                     ->paginate(15)
                     ->withQueryString();

    // ✅ Obtener todas las carreras
    $carreras = Carrera::orderBy('descripcion')->get();

    // ✅ Pasar también las carreras a la vista
    return view('psico.index', compact('alumnos', 'carreras'));
}


    public function create()
    {
        $carreras = Carrera::orderBy('descripcion')->get(); // 👈 enviamos carreras a la vista
        return view('psico.create', compact('carreras'));
    }

    public function store(StoreAlumnoRequest $request)
    {
        Alumno::create($request->validated());
        return redirect()->route('psico.index')->with('success', 'Alumno creado correctamente.');
    }




public function show(Alumno $alumno, Request $request)
{
    // Cargar carrera
    $alumno->load('carrera');

    // Obtener tests asignados al alumno
    $testsAsignados = AlumnoTestAsignacion::where('alumno_id', $alumno->id)
        ->orderBy('fecha_asignacion', 'desc')
        ->get();

    // Cargar los intentos de cada test (adaptado a la estructura real)
    foreach ($testsAsignados as $test) {
        $test->intento = match($test->test_numero) {
            'test_tmms24' => \App\Models\Tmms24Test::where('alumno_id', $alumno->id)
                ->where('test_asignado_id', $test->id) // Solo para TMMS24
                ->first(),
                
            'test_terman' => \App\Models\TermanTest::where('alumno_id', $alumno->id)
                ->latest() // Obtener el más reciente
                ->first(),
                
            'test_bigfive' => \App\Models\BigFiveTest::where('alumno_id', $alumno->id)
                ->latest() // Obtener el más reciente
                ->first(),
                
            default => null
        };
    }

    $orden = $request->get('orden', 'recientes');
    
    return view('psico.show', [
        'alumno' => $alumno,
        'testsAsignados' => $testsAsignados,
        'orden' => $orden
    ]);
}



    public function edit(Alumno $alumno)

    {
        $alumno->load('observaciones');
        $carreras = Carrera::orderBy('descripcion')->get(); // 👈 enviamos carreras al editar
        return view('psico.edit', compact('alumno', 'carreras'));
    }

    public function update(UpdateAlumnoRequest $request, Alumno $alumno)
    {
        $alumno->update($request->validated());
        return redirect()->route('psico.index')->with('success', 'Alumno actualizado.');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete(); // Soft delete o delete normal según tu modelo
        return redirect()->route('psico.index')->with('success', 'Alumno dado de baja.');
    }
        // codigo de mierda no sirve para nada xd
    public function tests()
{
    return $this->hasMany(\App\Models\AlumnoTestAsignacion::class, 'alumno_id');
}   




    // En el método verResultadosTest
public function verResultadosTest(Alumno $alumno, $testAsignacionId)
{
    $asignacion = AlumnoTestAsignacion::findOrFail($testAsignacionId);

    switch ($asignacion->test_numero) {

        case 'test_tmms24':
            // Para TMMS24, usar test_asignado_id si existe
            $query = Tmms24Test::where('alumno_id', $alumno->id);
            if (Schema::hasColumn('tmms24_tests', 'test_asignado_id')) {
                $query->where('test_asignado_id', $asignacion->id);
            }
            $intentos = $query->orderByDesc('finished_at')->get();
            break;

        case 'test_terman':
            // Para Terman, solo usar alumno_id
            $intentos = TermanTest::where('alumno_id', $alumno->id)
                ->orderByDesc('created_at')
                ->get();
            break;

        case 'test_bigfive':
            // Para Big Five, solo usar alumno_id
            $intentos = BigFiveTest::where('alumno_id', $alumno->id)
                ->orderByDesc('created_at')
                ->get();
            break;

        default:
            abort(404, 'Test no soportado');
    }

    return view(
        'psico.resultados.historial',
        compact('alumno', 'asignacion', 'intentos')
    );
}

}
