<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProfesorRequest;
use App\Http\Requests\UpdateProfesorRequest;
use App\Models\ProfesorTestAsignacion;
use App\Models\Tmms24TestProfesor;
use App\Models\BigFiveTestProfesor;
use App\Models\TermanTestProfesor;

class PsicoprofesoresController extends Controller
{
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

        $profesores = $query->orderBy('apellido_paterno')
                           ->paginate(15)
                           ->withQueryString();

        return view('psicoprofe.index', compact('profesores'));
    }

    public function create()
    {
        return view('psicoprofe.create');
    }

    public function store(StoreProfesorRequest $request)
    {
        Profesor::create($request->validated());
        return redirect()->route('psicoprofe.index')->with('success', 'Profesor creado correctamente.');
    }

    public function show(Profesor $profesor, Request $request)
    {       
        // Cargar tests asignados al profesor
        $testsAsignados = ProfesorTestAsignacion::where('profesor_id', $profesor->id)
            ->orderBy('fecha_asignacion', 'desc')
            ->get();
        
        // Obtener el parámetro de orden (si existe)
        $orden = $request->get('orden', 'recientes');
        
        return view('psicoprofe.show', [
            'profesor' => $profesor,
            'testsAsignados' => $testsAsignados,
            'orden' => $orden
        ]);
    }

    public function edit(Profesor $profesor)
    {
        $profesor->load('observaciones');
        return view('psicoprofe.edit', compact('profesor'));
    }

    public function update(UpdateProfesorRequest $request, Profesor $profesor)
    {
        $profesor->update($request->validated());
        return redirect()->route('psicoprofe.index')->with('success', 'Profesor actualizado.');
    }

    public function destroy(Profesor $profesor)
    {
        $profesor->delete();
        return redirect()->route('psicoprofe.index')->with('success', 'Profesor dado de baja.');
    }

    public function verResultadosTest(Profesor $profesor, $testAsignacionId)
    {
        $asignacion = ProfesorTestAsignacion::findOrFail($testAsignacionId);

        switch ($asignacion->test_numero) {

            case 'test_tmms24':
                $intentos = Tmms24TestProfesor::where('profesor_id', $profesor->id)
                    ->where('test_asignado_id', $asignacion->id)
                    ->orderByDesc('finished_at')
                    ->get();
                break;

            case 'test_terman':
                $intentos = TermanTestProfesor::where('profesor_id', $profesor->id)
                    ->orderByDesc('created_at')
                    ->get();
                break;

            case 'test_bigfive':
                $intentos = BigFiveTestProfesor::where('profesor_id', $profesor->id)
                    ->orderByDesc('created_at')
                    ->get();
                break;

            default:
                abort(404, 'Test no soportado');
        }

        return view(
            'psicoprofe.resultados.historial',
            compact('profesor', 'asignacion', 'intentos')
        );
    }
    // En TestController o crear un TestProfesorController
public function verInformeBigFiveProfesor(Profesor $profesor, BigFiveTestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    return view('psico.resultados.bigfive-profesor', compact('profesor', 'intento'));
}

public function verInformeTermanProfesor(Profesor $profesor, TermanTestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    return view('psico.resultados.terman-profesor', compact('profesor', 'intento'));
}

public function verInformeTmms24Profesor(Profesor $profesor, Tmms24TestProfesor $intento)
{
    if ($intento->profesor_id !== $profesor->id) {
        abort(403);
    }

    return view('psico.resultados.tmms24-profesor', compact('profesor', 'intento'));
}
}