<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\productosController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExistenciasController;

use App\Http\Controllers\facturasController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);
///consulta de la lista de productos

Route::middleware('auth:sanctum')->group(function () {
        // Cualquier usuario autenticado
        Route::get('/productos',[productosController::class, 'index'] );
        ///consulta de un producto
        Route::get('/productos/{id}',[productosController::class, 'show'] );
        // Solo admins pueden crear productos
        //creacion de un producto 
        Route::post('/productos',[productosController::class, 'store'] );

        //Eliminacion  de un producto 
        Route::delete('/productos/{id}',[productosController::class, 'destroy'] );

        //actualizacion  de un producto todos los campos
        Route::put('/productos/{id}',[productosController::class, 'update'] );
        //actualizacion  de un producto 
        Route::patch('/productos/{id}',[productosController::class, 'updatereg'] );

       Route::get('/facturas',[facturasController::class, 'index'] );
        Route::get('/existencia/{bode}/{vend}/{art}',[ExistenciasController::class, 'consultaexist'] );

        
});


