<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\BajaEquipoController;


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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
]);

Route::middleware(['auth', 'acceso'])->group(function () {
    // Cambiar contraseña propia
    Route::get('/cuenta/password', [\App\Http\Controllers\CuentaController::class, 'editarPassword'])
        ->name('cuenta.password.edit');
    Route::put('/cuenta/password', [\App\Http\Controllers\CuentaController::class, 'actualizarPassword'])
        ->name('cuenta.password.update');

    // Módulo Usuarios (solo administrador)
    Route::middleware('can:gestionar-usuarios')->group(function () {
        Route::post('/usuarios/{usuario}/estado', [\App\Http\Controllers\UsuarioController::class, 'cambiarEstado'])
            ->name('usuarios.estado');
        Route::put('/usuarios/{usuario}/password', [\App\Http\Controllers\UsuarioController::class, 'restablecerPassword'])
            ->name('usuarios.password');

        Route::resource('usuarios', \App\Http\Controllers\UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['destroy']);   // quitamos 'show' del except
    });

    // BAJAS ADMINISTRATIVAS DE EQUIPOS (solo administradores activos)
    Route::middleware('can:gestionar-bajas')->group(function () {
        Route::get('/bajas-equipos', [BajaEquipoController::class, 'index'])
            ->name('bajas-equipos.index');

        Route::get('/bajas-equipos/create', [BajaEquipoController::class, 'create'])
            ->name('bajas-equipos.create');

        Route::post('/bajas-equipos', [BajaEquipoController::class, 'store'])
            ->name('bajas-equipos.store');

        // Exportación de bajas administrativas.
        Route::post('/bajas-equipos/export/excel', [BajaEquipoController::class, 'exportExcel'])
            ->name('bajas-equipos.export.excel');

        Route::post('/bajas-equipos/export/pdf', [BajaEquipoController::class, 'exportPdf'])
            ->name('bajas-equipos.export.pdf');

        Route::get('/bajas-equipos/{bajas_equipo}', [BajaEquipoController::class, 'show'])
            ->whereNumber('bajas_equipo')
            ->name('bajas-equipos.show');

        Route::get('/bajas-equipos/{bajas_equipo}/edit', [BajaEquipoController::class, 'edit'])
            ->whereNumber('bajas_equipo')
            ->name('bajas-equipos.edit');

        Route::put('/bajas-equipos/{bajas_equipo}', [BajaEquipoController::class, 'update'])
            ->whereNumber('bajas_equipo')
            ->name('bajas-equipos.update');

        Route::delete('/bajas-equipos/{bajas_equipo}', [BajaEquipoController::class, 'destroy'])
            ->whereNumber('bajas_equipo')
            ->name('bajas-equipos.destroy');
    });

    //HOME:
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    //UBICACIONES
    Route::resource('ubicaciones', App\Http\Controllers\UbicacioneController::class);

    //TIPOS DE EQUIPO
    Route::resource('tipos-equipo', App\Http\Controllers\TiposEquipoController::class);

    //EQUIPOS
    Route::post('/equipos/{equipo}/accesorios', [EquipoController::class, 'guardarAccesorios'])
        ->name('equipos.accesorios.store');
    Route::post('/equipos/export/pdf', [EquipoController::class, 'exportPdf'])
        ->name('equipos.export.pdf');
    Route::post('/equipos/export-excel', [EquipoController::class, 'exportExcel'])
        ->name('equipos.export.excel');
    Route::get('/equipos/verificar-serie', [EquipoController::class, 'verificarSerie'])
        ->name('equipos.verificarSerie');
    Route::get('/equipos/verificar-serie-accesorio', [EquipoController::class, 'verificarSerieAccesorio'])
        ->name('equipos.verificarSerieAccesorio');
    Route::post('/equipos/{equipo}/auditar-impresion', [EquipoController::class, 'auditarImpresion'])
        ->name('equipos.auditar-impresion');


    Route::resource('equipos', App\Http\Controllers\EquipoController::class);

    //ESPECIFICACIONES LAPTOP
    Route::get(
        '/especificaciones-laptop/buscar-equipos',
        [App\Http\Controllers\EspecificacionesLaptopController::class, 'buscarEquipos']
    )->name('especificaciones-laptop.buscarEquipos');
    Route::resource('especificaciones-laptop', App\Http\Controllers\EspecificacionesLaptopController::class);

    //ACCESORIOS EQUIPO
    Route::get(
        '/accesorios-equipo/buscar-equipos',
        [App\Http\Controllers\AccesoriosEquipoController::class, 'buscarEquipos']
    )->name('accesorios-equipo.buscarEquipos');
    Route::resource('accesorios-equipo', App\Http\Controllers\AccesoriosEquipoController::class);

    //DOCENTES
    Route::resource('docentes', App\Http\Controllers\DocenteController::class);

    //PRESTAMOS
    Route::post(
        '/prestamos/registrar-docente',
        [PrestamoController::class, 'registrarDocente']
    )->name('prestamos.registrarDocente');
    Route::get(
        '/prestamos/equipos-por-tipo/{tipoId}',
        [PrestamoController::class, 'equiposPorTipo']
    )->name('prestamos.equiposPorTipo');
    Route::get(
        '/prestamos/buscar-equipos',
        [PrestamoController::class, 'buscarEquipos']
    )->name('prestamos.buscarEquipos');
        Route::get(
        '/prestamos/buscar-accesorios',
        [PrestamoController::class, 'buscarAccesorios']
    )->name('prestamos.buscarAccesorios');
    Route::post('/prestamos/export/excel', [PrestamoController::class, 'exportExcel'])
        ->name('prestamos.export.excel');
    Route::post('/prestamos/export/pdf', [PrestamoController::class, 'exportPdf'])
        ->name('prestamos.export.pdf');
    Route::get('/prestamos/{prestamo}/acta/pdf', [PrestamoController::class, 'actaPdf'])
        ->name('prestamos.acta.pdf');
    Route::get('/prestamos/{prestamo}/acta/excel', [PrestamoController::class, 'actaExcel'])
        ->name('prestamos.acta.excel');
    Route::post(
        '/prestamos/{prestamo}/auditar-impresion',
        [PrestamoController::class, 'auditarImpresion']
    )->name('prestamos.auditar-impresion');

    Route::resource('prestamos', App\Http\Controllers\PrestamoController::class);

    // MANUAL DE USUARIO
    // La vista web se genera desde resources/manual/manual.json (ManualController).
    // La vista anterior (manual/index.blade.php) se conserva sin cambios.
    Route::get('/manual-usuario', [\App\Http\Controllers\ManualController::class, 'index'])
        ->name('manual.index');
    Route::get('/manual-usuario/pdf', [\App\Http\Controllers\ManualController::class, 'pdf'])
        ->name('manual.pdf');
    Route::get('/manual-usuario/anterior.pdf', [\App\Http\Controllers\ManualController::class, 'pdfAnterior'])
        ->name('manual.anterior.pdf');
});
Route::get('/inicio-previo', function () {
    return view('inicio-previo');
})->name('inicio.previo');
