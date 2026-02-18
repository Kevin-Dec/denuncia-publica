<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PreguntaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\UsuarioController;

// Ruta pública para el Código QR
Route::get('/ingreso-denuncia', [PermisoController::class, 'VistaQR'])->name('denuncia.qr');

Route::get('/registro', [UsuarioController::class, 'index'])->name('users.index');
Route::post('/nuevo-usuario', [UsuarioController::class, 'SaveUser'])->name('nuevo-usuario');


    Route::get('/', [HomeController::class, 'Home'])->name('home-home');

    Route::post('/guardar-estado-preguntas', [PermisoController::class, 'SavePreguntas'])->name('prem-save-preguntas');
    Route::post('/guardar-estado-pregunta', [PermisoController::class, 'SavePregunta'])->name('prem-save-pregunta');

    Route::get('/LoadPage/{Vista}', [HomeController::class, 'GetVista'])->name('Home.LPage');

    Route::get('/get-preguntas-form/{idForm?}/{nuevo?}', [PreguntaController::class, 'GetPreguntasForm'])->name('preguntas-form');
    Route::get('/get-preguntas-hijas/{pregunta?}/{opcion?}/{seccion?}/{loading?}', [PreguntaController::class, 'GetPreguntasHijas'])->name('get-preguntas-hijas');
    Route::get('/get/{DEPA_ID?}', [PreguntaController::class, 'get'])->name('get');
    Route::get('/vista-formulario', [PermisoController::class, 'FormPermiso'])->name('Proyecto.Form');
    Route::get('/ProyectoView', [ProyectoController::class, 'ViewProyectos'])->name('Proyecto.View');
    Route::get('/GetPreguntas/{IdSector?}', [ProyectoController::class, 'GetPreguntasSector'])->name('Proyecto.GetPreguntas');
    Route::get('/Seguimiento', [ProyectoController::class, 'Seguimiento'])->name('segimineto.index');
    Route::post('/guardar-permiso', [PermisoController::class, 'GuardarPermiso'])->name('guardar-permiso');

    Route::get('/Permiso-form', [ProyectoController::class, 'PermisosForm'])->name('permisos.form');
    Route::get('/permisos/{Id?}', [PermisoController::class, 'index'])->name('permisos.index');
    Route::get('/listar/}', [PermisoController::class, 'listar'])->name('listar-denuncias');
    Route::get('/buscar/{Id?}', [PermisoController::class, 'Buscar'])->name('buscar-denuncia');
    Route::get('/validarmun/{Mun}',[PermisoController::class,'ValidarMunDep'])->name('validarMunicipio');

    Route::get('/form', [ProyectoController::class, 'FunctionName'])->name('form');

