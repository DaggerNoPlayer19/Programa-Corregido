<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PsicoController;
use App\Http\Controllers\PsicoprofesoresController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AlumnoTestController;
use App\Http\Controllers\ProfesorTestController;
use App\Http\Controllers\TMMS24Controller;
use App\Http\Controllers\BigFiveController;
use App\Http\Controllers\TermanController;
use App\Http\Controllers\TestResultadosController;  
use App\Http\Controllers\ObservacionesProfesoresController;
use App\Http\Controllers\AnamnesisController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Tmms24ProfesorController;
use App\Http\Controllers\BigFiveProfesorController;
use App\Http\Controllers\TermanProfesorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
   Route::get('/bitacora/exportar', [App\Http\Controllers\BitacoraController::class, 'exportarPDF'])->name('bitacora.exportar');


// rutas para los malditos tests de profesores y alumnos
Route::post('/profesores/{profesor}/tests', [ProfesorTestController::class, 'store'])->name('profesor.tests.store');
Route::delete('/profesores/{profesor}/tests/{id}', [ProfesorTestController::class, 'destroy']) ->name('profesor.tests.destroy');
Route::post('/alumnos/{alumno}/tests', [AlumnoTestController::class, 'store'])->name('alumnos.tests.store');
Route::delete('/alumnos/{alumno}/tests/{id}', [AlumnoTestController::class, 'destroy'])->name('alumnos.tests.destroy');


// estas mamadas es para las observaciones del alumno, sepa laverga

Route::post('/alumnos/{alumno}/observaciones', [App\Http\Controllers\ObservacionController::class, 'store'])
    ->name('observaciones.store');

Route::delete('/observaciones/{observacion}', [App\Http\Controllers\ObservacionController::class, 'destroy'])
    ->name('observaciones.destroy');

    
Route::post('/profesores/{profesor}/observaciones', 
    [ObservacionesProfesoresController::class, 'store']
)->name('observaciones-profesor.store');

Route::delete('/observaciones-profesor/{observacion}', 
    [ObservacionesProfesoresController::class, 'destroy']
)->name('observaciones-profesor.destroy');


Route::get('/', function () {
    return redirect()->route('login');
});



    // Rutas para gestión de usuarios (solo para administradores)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });


Route::post('/alumno/test/{testNumero}/guardar', [App\Http\Controllers\AlumnoTestController::class, 'guardarRespuestas'])
    ->name('alumno.test.guardar');

Route::get('/alumnos/exportar-pdf', [AlumnoController::class, 'exportarPdf'])
    ->name('alumnos.exportar.pdf');

Route::get('/alumnos/exportar-carrera/{carrera}', [AlumnoController::class, 'exportarPorCarrera'])
    ->name('alumnos.exportar.carrera');

    Route::get('/profesores/exportar-pdf', [ProfesorController::class, 'exportarPdf'])
    ->name('profesores.exportar.pdf');

    Route::get('/anamnesis/{id}/exportar-pdf', [AnamnesisController::class, 'exportarPdf'])
    ->name('anamnesis.exportar.pdf');





    //******************************************************************************************************* */

    // Rutas para gestión de tests de alumnos
Route::prefix('alumno-tests')->group(function () {
    // Rutas existentes...
    
    // Nuevas rutas para reactivar/deshabilitar/habilitar
    Route::post('/{alumnoId}/reactivar/{testId}', [AlumnoTestController::class, 'reactivar'])
        ->name('alumnos.tests.reactivar');
    
    Route::post('/{alumnoId}/deshabilitar/{testId}', [AlumnoTestController::class, 'deshabilitar'])
        ->name('alumnos.tests.deshabilitar');
    
    Route::post('/{alumnoId}/habilitar/{testId}', [AlumnoTestController::class, 'habilitar'])
        ->name('alumnos.tests.habilitar');
});

//---------------------Rutas Para contestar los test-----------------------------



Route::get('/test/bigfive', [TestController::class, 'bigfive'])->name('test.bigfive');
Route::get('/test/terman', [TestController::class, 'terman'])->name('test.terman');
Route::get('/test/tmms', [TestController::class, 'tmms24'])->name('test.tmms24');

// Rutas para mostrar los tests


// Ruta que recibe el click del botón INICIAR

Route::get('/alumno/{alumnoId}/iniciar-test/{testNumero}',[AlumnoTestController::class, 'iniciarTest'])->name('alumno.iniciarTest');


    //aqui se quitaron 


    //Ruta para Iniciar los Test

// TMMS24


//Terman


//BigFive
Route::get('/tmms24/iniciar/{alumnoId}/{testAsignadoId}',[Tmms24Controller::class, 'iniciar'])->name('tmms24.iniciar');


    //Ruta para Iniciar los test(Istrucciones) 
    
// Terman
Route::get('/instrucciones/{alumnoId}/{testAsignadoId}',[TermanController::class, 'instrucciones'])->name('terman.instrucciones');

// BiFive
Route::get('/instrucciones/{alumnoId}/{testAsignadoId}',[BigFiveController::class, 'instrucciones'])->name('bigfive.instrucciones');
 


// Rutas para el TMMS24 

Route::prefix('tmms24')->group(function () {
    
    //Ruta para Iniciar los Test
    Route::get('/tmms24/iniciar/{alumnoId}/{testAsignadoId}',[Tmms24Controller::class, 'iniciar'])->name('tmms24.iniciar');
    
    //Ruta para Iniciar los test(Istrucciones)
    Route::get('/instrucciones/{alumnoId}/{testAsignadoId}', [Tmms24Controller::class, 'instrucciones'])->name('tmms24.instrucciones');
    
    //Ruta para las Preguntas 
    Route::get('/pregunta/{numero}', [Tmms24Controller::class, 'mostrarPregunta'])->name('tmms24.pregunta');
    
    //Ruta para lsa respuetas 
    Route::post('/responder', [Tmms24Controller::class, 'guardarRespuesta'])->name('tmms24.responder');  
    
    //Ruta para la tabla con el resumen de las respuestas 
    Route::get('/tmms24/resumen', [Tmms24Controller::class, 'resumen'])->name('tmms24.resumen');
    
    //Ruta para fianlizar
    Route::post('/tmms24/finalizar', [Tmms24Controller::class, 'finalizar'])->name('tmms24.finalizar');
    
    //Ruta para guardar las respuestas 
    Route::post('/tmms24/guardar', [Tmms24Controller::class, 'guardarRespuesta'])->name('tmms24.guardar');


});


//Rutas Para el TEST BigFive

Route::prefix('bigfive')->group(function () {
     
     
     Route::get('/bigfive/iniciar/{alumnoId}/{testAsignadoId}',[BigFiveController::class, 'iniciar'])->name('bigfive.iniciar');

     //Ruta para Iniciar los test(Istrucciones)
     Route::get('/instrucciones/{alumnoId}/{testAsignadoId}',[BigFiveController::class, 'instrucciones'])->name('bigfive.instrucciones');
     
     // Ruta para mostrar preguntas y tiempo restante 
    
    
     Route::get('/pregunta/{numero}',[BigFiveController::class, 'mostrarPregunta'])->name('bigfive.pregunta');
    

     //Ruta para guardar respuesta en tiempo real (AJAX) 
     
    
     Route::post('/responder',[BigFiveController::class, 'guardarRespuesta'])->name('bigfive.responder');
     
    //Ruta para ver el resumen del Test
    
    
    Route::get('/resumen',[BigFiveController::class, 'resumen'])->name('bigfive.resumen');

     // Ruta para finalizar test manual o por tiempo agotado 
     Route::get('/finalizar/{testId}',[BigFiveController::class, 'finalizar'])->name('bigfive.finalizar');
     

     // Ruta para mostrar resultados 
     Route::get('/resultados/{testId}', [BigFiveController::class, 'resultados'])->name('bigfive.resultados');
      
    });


//Rutas para el TEST Terman 

Route::prefix('terman')->group(function () {
    //Ruta para las instrucciones 
    Route::get('/instrucciones/{alumnoId}/{testAsignadoId}', [TermanController::class, 'instrucciones'])->name('terman.instrucciones');

    //Ruta para Iniciar
    Route::post('iniciar',[TermanController::class, 'iniciar'])->name('terman.iniciar');
     
    
    //Ruta para Realizar
    Route::get('realizar/{test}',[TermanController::class, 'realizar'])->name('terman.realizar');
    
    //Ruta para Guardar las respuestas
    Route::post('guardar-respuesta',[TermanController::class, 'guardarRespuesta'])->name('terman.guardarRespuesta');
    
    //Ruta para Finalizar el Test
    Route::get('finalizar/{test}',[TermanController::class, 'finalizar'])->name('terman.finalizar');
    
    //Ruta para el Resumen
    Route::get('/resumen/{testId}', [TermanController::class, 'resumen'])->name('terman.resumen'); 
    });


    //Ruta para ver el Historial de los resultados 
    
    //Ruta para los Resultados individual
    
    //Route::get('/psico/{alumno}/{test}/resultado/{intento}',[TestResultadosController::class, 'show'])->name('psico.test.resultados.show');


   


    //Ruta para el PDF
    //Route::get('/psico/{alumno}/{test}/{test_id}/pdf',[ResultadosController::class, 'pdf'])->name('psico.test.resultado.pdf');



    //Rutas para ver los resultados 

    Route::get('/psico/{alumno}/test/{testId}/resultados',[PsicoController::class, 'verResultadosTest'])->name('psico.test.resultados');
    

    // INFORMES
    //Ruta para el informe de Terman
    Route::get('/psico/{alumno}/terman/{intento}',[TermanController::class, 'verInforme'])->name('psico.terman.informe');
    //Ruta para el informe de BigFIve
    Route::get('/psico/{alumno}/bigfive/{intento}',[BigFiveController::class, 'verInforme'])->name('psico.bigfive.informe');
    //Rura para el Informe TMMS24
    Route::get('/psico/{alumno}/tmms24/{intento}',[TMMS24Controller::class, 'verInforme'])->name('psico.tmms24.informe');
    // Ruta para cambiar género (POST)
    Route::post('/psico/{alumno}/tmms24/{intento}/cambiar-genero', [TMMS24Controller::class, 'cambiarGeneroInforme'])->name('psico.tmms24.cambiar-genero');


    Route::get('/psico/tmms24/resultados/{alumno}/{test}',[Tmms24ResultadoController::class, 'show'])->name('psico.tmms24.resultado');



    Route::get('/tmms24/{alumno}/{intento}/pdf',[Tmms24Controller::class, 'generarPdf'])->name('tmms24.pdf');
    
    Route::get('/psico/alumno/{alumno}/bigfive/{intento}/pdf',[BigFiveController::class, 'generarPDF'])->name('bigfive.pdf');

    Route::get('/terman/{alumno}/{intento}/pdf',[TermanController::class, 'pdf'])->name('terman.pdf');






    //######################################################################################################################################################################

// ====================================================
// RUTAS PARA PROFESORES - TESTS PSICOLÓGICOS
// ====================================================

// Ruta que recibe el click del botón INICIAR (para profesores)
Route::get('/profesor/{profesorId}/iniciar-test/{testNumero}',[ProfesorTestController::class, 'iniciarTest'])->name('profesor.iniciarTest');

// ====================================================
// RUTAS PARA EL TMMS-24 (PROFESORES)
// ====================================================
Route::prefix('tmms24/profesor')->group(function () {
    
    // Ruta para Iniciar los Test
     Route::get('/iniciar/{profesorId}/{testAsignadoId}', [Tmms24ProfesorController::class, 'iniciar'])->name('tmms24.iniciar.profesor');
    
    // Ruta para las Instrucciones
    Route::get('/instrucciones/{profesorId}/{testAsignadoId}', [Tmms24ProfesorController::class, 'instrucciones'])->name('tmms24.instrucciones.profesor');
    
    // Ruta para las Preguntas 
    Route::get('/pregunta/{numero}', [Tmms24ProfesorController::class, 'mostrarPregunta'])->name('tmms24.pregunta.profesor');
    
    // Ruta para las respuestas 
    Route::post('/responder', [Tmms24ProfesorController::class, 'guardarRespuesta'])->name('tmms24.responder.profesor');  
    
    // Ruta para la tabla con el resumen de las respuestas 
    Route::get('/resumen', [Tmms24ProfesorController::class, 'resumen'])->name('tmms24.resumen.profesor');
    
    // Ruta para finalizar
    Route::post('/finalizar', [Tmms24ProfesorController::class, 'finalizar'])->name('tmms24.finalizar.profesor');
    
    // Ruta para guardar las respuestas (alias por si acaso)
    Route::post('/guardar', [Tmms24ProfesorController::class, 'guardarRespuesta'])->name('tmms24.guardar.profesor');
});

// ====================================================
// RUTAS PARA EL TEST BIG FIVE (PROFESORES)
// ====================================================
Route::prefix('bigfive/profesor')->group(function () {
     
    // Ruta para Iniciar los Test
    Route::get('/iniciar/{profesorId}/{testAsignadoId}',[BigFiveProfesorController::class, 'iniciar'])->name('bigfive.iniciar.profesor');

    // Ruta para las Instrucciones
    Route::get('/instrucciones/{profesorId}/{testAsignadoId}',[BigFiveProfesorController::class, 'instrucciones'])->name('bigfive.instrucciones.profesor');
      
    // Ruta para mostrar preguntas
    Route::get('/pregunta/{numero}',[BigFiveProfesorController::class, 'mostrarPregunta'])->name('bigfive.pregunta.profesor');
    
    // Ruta para guardar respuesta
    Route::post('/responder',[BigFiveProfesorController::class, 'guardarRespuesta'])->name('bigfive.responder.profesor');
     
    // Ruta para ver el resumen del Test
    Route::get('/resumen',[BigFiveProfesorController::class, 'resumen'])->name('bigfive.resumen.profesor');

    // Ruta para finalizar test
    Route::post('/finalizar',[BigFiveProfesorController::class, 'finalizar'])->name('bigfive.finalizar.profesor');
});


// ====================================================
// RUTAS PARA EL TEST TERMAN (PROFESORES)
// ====================================================
Route::prefix('terman/profesor')->group(function () {

    // Ruta para las instrucciones 
    Route::get('/instrucciones/{profesorId}/{testAsignadoId}', [TermanProfesorController::class, 'instrucciones'])
        ->name('terman.instrucciones.profesor');
    
    // Ruta para Iniciar (POST)
    Route::post('/iniciar', [TermanProfesorController::class, 'iniciar'])
        ->name('terman.iniciar.profesor');
    
    // Ruta para Realizar
    Route::get('/realizar/{test}', [TermanProfesorController::class, 'realizar'])
        ->name('terman.realizar.profesor');
    
    // Ruta para Guardar las respuestas
    Route::post('/guardar-respuesta', [TermanProfesorController::class, 'guardarRespuesta'])
        ->name('terman.guardarRespuesta.profesor');
    
    // Ruta para Finalizar el Test
    Route::get('/finalizar/{test}', [TermanProfesorController::class, 'finalizar'])
        ->name('terman.finalizar.profesor');
    
    // Ruta para el Resumen
    Route::get('/resumen/{testId}', [TermanProfesorController::class, 'resumen'])
        ->name('terman.resumen.profesor'); 
});




// Ruta para resultados de tests de profesores
Route::get('/psico/profesor/{profesor}/test/{test}/resultados', [PsicoController::class, 'testResultadosProfesor'])->name('psico.test.resultados.profesor');




// routes/web.php
Route::prefix('psicoprofe')->group(function () {
    Route::get('/', [PsicoprofesoresController::class, 'index'])->name('psicoprofe.index');
    Route::get('/create', [PsicoprofesoresController::class, 'create'])->name('psicoprofe.create');
    Route::post('/', [PsicoprofesoresController::class, 'store'])->name('psicoprofe.store');
    Route::get('/{profesor}', [PsicoprofesoresController::class, 'show'])->name('psicoprofe.show');
    Route::get('/{profesor}/edit', [PsicoprofesoresController::class, 'edit'])->name('psicoprofe.edit');
    Route::put('/{profesor}', [PsicoprofesController::class, 'update'])->name('psicoprofe.update');
    Route::delete('/{profesor}', [PsicoprofesoresController::class, 'destroy'])->name('psicoprofe.destroy');
    
    // Nueva ruta para resultados
    Route::get('/{profesor}/resultados/{testAsignacion}', 
        [PsicoprofesoresController::class, 'verResultadosTest'])
        ->name('psicoprofe.resultados');
});


// ====================================================
// RUTAS PARA VER RESULTADOS DE PROFESORES
// ====================================================

// Ruta para ver historial de resultados de test del profesor
Route::get('/psicoprofe/{profesor}/test/{testId}/resultados', 
    [PsicoprofesoresController::class, 'verResultadosTest'])
    ->name('psicoprofe.test.resultados');

// ====================================================
// RUTAS PARA INFORMES DE PROFESORES
// ====================================================

// Informe de Terman para profesores
Route::get('/psicoprofe/{profesor}/terman/{intento}', 
    [TermanProfesorController::class, 'verInforme'])
    ->name('psicoprofe.terman.informe');

// Informe de BigFive para profesores  
Route::get('/psicoprofe/{profesor}/bigfive/{intento}', 
    [BigFiveProfesorController::class, 'verInforme'])
    ->name('psicoprofe.bigfive.informe');

// Informe de TMMS-24 para profesores
Route::get('/psicoprofe/{profesor}/tmms24/{intento}', 
    [Tmms24ProfesorController::class, 'verInforme'])
    ->name('psicoprofe.tmms24.informe');
// Cambiar género en el informe de profesor
Route::post('/psicoprofe/{profesor}/tmms24/{intento}/cambiar-genero', 
    [Tmms24ProfesorController::class, 'cambiarGeneroInforme'])
    ->name('psicoprofe.tmms24.cambiar-genero');

// ====================================================
// RUTAS PARA RESULTADOS DETALLADOS (si las necesitas)
// ====================================================

// Resultado detallado de TMMS-24 para profesores
Route::get('/psicoprofe/tmms24/resultados/{profesor}/{test}', 
    [Tmms24ResultadoProfesorController::class, 'show'])
    ->name('psicoprofe.tmms24.resultado');

// ====================================================
// RUTAS PARA GENERAR PDFs DE PROFESORES
// ====================================================

// PDF de TMMS-24 para profesores
Route::get('/tmms24/profesor/{profesor}/{intento}/pdf', 
    [Tmms24ProfesorController::class, 'generarPdf'])
    ->name('tmms24.profesor.pdf');

// PDF de BigFive para profesores
Route::get('/psicoprofe/profesor/{profesor}/bigfive/{intento}/pdf', 
    [BigFiveProfesorController::class, 'generarPDF'])
    ->name('bigfive.profesor.pdf');

// PDF de Terman para profesores
Route::get('/terman/profesor/{profesor}/{intento}/pdf', 
    [TermanProfesorController::class, 'pdf'])
    ->name('terman.profesor.pdf');


// **********************************************
// Rutas para gestión de tests de profesores
//********************************************** */
Route::prefix('profesor-tests')->group(function () {
    // Rutas existentes...
    
    // NUEVAS RUTAS PARA REACTIVAR/DESHABILITAR
    Route::post('/{profesorId}/reactivar/{testId}', [ProfesorTestController::class, 'reactivar'])->name('profesor.tests.reactivar');
    
    Route::post('/{profesorId}/deshabilitar/{testId}', [ProfesorTestController::class, 'deshabilitar'])->name('profesor.tests.deshabilitar');
    
    // Ruta existente para eliminar
    Route::delete('/{profesorId}/{id}', [ProfesorTestController::class, 'destroy'])->name('profesor.tests.destroy');
});

// O si prefieres rutas separadas:
Route::post('/profesor-tests/{profesorId}/reactivar/{testId}', [ProfesorTestController::class, 'reactivar'])->name('profesor.tests.reactivar');

Route::post('/profesor-tests/{profesorId}/deshabilitar/{testId}', [ProfesorTestController::class, 'deshabilitar'])->name('profesor.tests.deshabilitar');


Route::post('/profesor-tests/{profesorId}/habilitar/{testId}', [ProfesorTestController::class, 'habilitar'])->name('profesor.tests.habilitar');

Route::post('/profesor-tests/{profesorId}/deshabilitar/{testId}', [ProfesorTestController::class, 'deshabilitar'])->name('profesor.tests.deshabilitar');

Route::post('/profesor-tests/{profesorId}/reactivar/{testId}', [ProfesorTestController::class, 'reactivar'])->name('profesor.tests.reactivar');


//######################################################################################################################################################################





//psico y demas vistas jeje vale verga no mover por dios nya

Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');

// esta vaina es para la vista de alumno no mover por dios nya

Route::middleware(['auth'])->group(function () {
    Route::resource('alumnos', AlumnoController::class);
 
});

// Esta mamada es para la vista de psicologia si no jalaba nada, y solo tenia que aparecer los datos de alumnos de psicologia perrita
//como diria mi tio si funcioan no le muevas
//o no te metas dedos en el culo jijijiji nya
Route::get('/psico/{alumno}', [PsicoController::class, 'show'])->name('psico.show');
Route::resource('psico', PsicoController::class);

Route::controller(PsicoController::class)->group(function () {
    Route::get('/psico', 'index')->name('psico.index');
    Route::get('/psico/{alumno}', 'show')->name('psico.show');
    Route::get('/psico/{alumno}/test/{testId}/resultados', 'verResultadosTest')->name('psico.test.resultados');
    Route::get('/psico/{alumno}/test/{testId}/pdf', 'generarPDF')->name('psico.test.pdf');
});


//de nuevo esta mamdda para quer funciones lo de profesores
Route::get('/psicoprofe/{profesor}', [PsicoprofesoresController::class, 'show'])->name('psicoprofe.show');
Route::resource('psicoprofe', PsicoprofesoresController::class);
// esta mamada va aqui porque si no no jalaba lo de profesores

Route::resource('profesores', ProfesorController::class)->parameters([
    'profesores' => 'profesor'
]);

// para el jodido tests o la vista donde aparecen todos los tests

Route::get('/tests', [TestController::class, 'index'])->name('tests.index');

//pruebas perra
Route::get('/profesor/mis-tests', [ProfesorController::class, 'misTestsAsignados'])
     ->name('profesor.tests');
// Ruta CORRECTA
Route::get('/alumno/mis-tests', [AlumnoController::class, 'misTestsAsignados'])
     ->name('alumno.tests');

//edicion de perfil no mover por dios nya
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//mierda de anamnesis

// Rutas para Anamnesis
Route::middleware(['auth'])->group(function () {
    Route::prefix('anamnesis')->group(function () {
        Route::get('/alumno/{alumno_id}', [AnamnesisController::class, 'index'])
            ->name('anamnesis.index');
            
        Route::get('/create/{alumno_id}', [AnamnesisController::class, 'create'])
            ->name('anamnesis.create');
            
        Route::post('/store/{alumno_id}', [AnamnesisController::class, 'store'])
            ->name('anamnesis.store');
            
        Route::get('/{id}', [AnamnesisController::class, 'show'])
            ->name('anamnesis.show');
            
        Route::get('/{id}/edit', [AnamnesisController::class, 'edit'])
            ->name('anamnesis.edit');
            
        Route::put('/{id}', [AnamnesisController::class, 'update'])
            ->name('anamnesis.update');
            
        Route::delete('/{id}', [AnamnesisController::class, 'destroy'])
            ->name('anamnesis.destroy');
    });
});

require __DIR__.'/auth.php';
Route::post('/alumnos/import-csv', [AlumnoController::class, 'importCsv'])->name('alumnos.import.csv');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');


    // En routes/web.php
// Asegúrate de que tengas estas rutas
Route::resource('alumnos', AlumnoController::class)->middleware('auth');
Route::post('/alumnos/{alumno}/reactivar', [AlumnoController::class, 'reactivar'])->name('alumnos.reactivar')->middleware('auth');
// Rutas para profesores
Route::resource('profesores', ProfesorController::class);
Route::post('/profesores/{profesor}/reactivar', [ProfesorController::class, 'reactivar'])->name('profesores.reactivar');
Route::get('/profesores/exportar/pdf', [ProfesorController::class, 'exportarPdf'])->name('profesores.exportar.pdf');
Route::get('/profesores/activos', [ProfesorController::class, 'activos'])->name('profesores.activos');
Route::get('/profesores/inactivos', [ProfesorController::class, 'inactivos'])->name('profesores.inactivos');


// Rutas para gestión de usuarios
Route::resource('users', UserController::class);

// Rutas adicionales para soft deletes
Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
Route::delete('/users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');