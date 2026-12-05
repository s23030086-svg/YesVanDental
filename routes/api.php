
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\OdontologoController;
use App\Http\Controllers\Api\TratamientoController;
use App\Http\Controllers\Api\CitaController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\RecetaController;
use App\Http\Controllers\Api\ExpedienteController;
use App\Http\Controllers\Api\AuthController;

// INICIAR SESION
Route::post('/login', [AuthController::class, 'login']);

// CONFIGURACION OPTIONS
Route::options('{all:.*}', function () {
    return response()->json([], 200);
});

// RUTAS PROTEGIDAS
Route::middleware('auth:sanctum')->group(function () {

    // CERRAR SESION
    Route::post('/logout', [AuthController::class, 'logout']);

    // OBTENER USUARIO AUTENTICADO
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD DE PACIENTES
    Route::apiResource('pacientes', PacienteController::class);

    // CRUD DE ODONTOLOGOS
    Route::apiResource('odontologos', OdontologoController::class);

    // CRUD DE TRATAMIENTOS
    Route::apiResource('tratamientos', TratamientoController::class);

    // CRUD DE CITAS
    Route::apiResource('citas', CitaController::class);

    // CRUD DE PAGOS
    Route::apiResource('pagos', PagoController::class);

    // CRUD DE RECETAS
    Route::apiResource('recetas', RecetaController::class);

    // CRUD DE EXPEDIENTES
    Route::apiResource('expedientes', ExpedienteController::class);

});
