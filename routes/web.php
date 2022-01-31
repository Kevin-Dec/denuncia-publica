<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AndaController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PreguntaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\UsuarioController;


Route::get('/registro', [UsuarioController::class, 'index'])->name('users.index');
Route::post('/nuevo-usuario', [UsuarioController::class, 'SaveUser'])->name('nuevo-usuario');

Route::group(['middleware' => ['auth']], function(){

    Route::get('/', [HomeController::class, 'Home'])->name('home-home');

    Route::post('/guardar-estado-preguntas', [PermisoController::class, 'SavePreguntas'])->name('prem-save-preguntas');
    Route::post('/guardar-estado-pregunta', [PermisoController::class, 'SavePregunta'])->name('prem-save-pregunta');

    Route::get('/LoadPage/{Vista}', [HomeController::class, 'GetVista'])->name('Home.LPage');

    Route::get('/get-preguntas-form/{idForm?}/{nuevo?}', [PreguntaController::class, 'GetPreguntasForm'])->name('preguntas-form');
    Route::get('/get-preguntas-hijas/{pregunta?}/{opcion?}/{seccion?}/{loading?}', [PreguntaController::class, 'GetPreguntasHijas'])->name('get-preguntas-hijas');

    Route::get('/vista-formulario', [PermisoController::class, 'FormPermiso'])->name('Proyecto.Form');
    Route::get('/ProyectoView', [ProyectoController::class, 'ViewProyectos'])->name('Proyecto.View');
    Route::get('/GetPreguntas/{IdSector?}', [ProyectoController::class, 'GetPreguntasSector'])->name('Proyecto.GetPreguntas');
    Route::get('/Seguimiento', [ProyectoController::class, 'Seguimiento'])->name('segimineto.index');
    Route::post('/guardar-permiso', [PermisoController::class, 'GuardarPermiso'])->name('guardar-permiso');

    Route::get('/Permiso-form', [ProyectoController::class, 'PermisosForm'])->name('permisos.form');
    Route::get('/permisos', [PermisoController::class, 'index'])->name('permisos.index');

    Route::get('/form', [ProyectoController::class, 'FunctionName'])->name('form');
    Route::get('/estadisticas', [HomeController::class, 'Estadisticas']);

    Route::get('/anda', [AndaController::class, 'index'])->name('index-anda');
    Route::get('/anda-orden', [AndaController::class, 'UpdateOrden'])->name('anda-orden');
    Route::get('/get-preguntas-form-anda/{idForm?}/{codigo?}', [AndaController::class, 'GetPreguntasForm'])->name('preguntas-form-anda');
    Route::get('/get-preguntas-hijas-anda/{pregunta?}/{opcion?}/{seccion?}/{loading?}', [AndaController::class, 'GetPreguntasHijas'])->name('get-preguntas-hijas-anda');
    Route::post('/guardar-formulario-anda', [AndaController::class, 'SavePreguntas'])->name('guardar-form-anda');
});

