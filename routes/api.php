<?php

//con esto importo la clase Route para  poder usarla abreviada
use Illuminate\Support\Facades\Route;

//con :: se importa la clase y le indicamos que estamos creando una ruta que responda a solicitudes GET
//y esto es una funcion que tiene dos parámetros
Route::get('health', fn() => response() ->json([
    'success' => true,
    'message' =>'Api running',
]));

Route::get('products', [ProductController::class, 'index']);
Route::post('products', [ProductController::class, 'store']);
Route::get('products/{product}', [ProductController::class, 'show']);
Route::put('products/{product}', [ProductController::class, 'update']);
Route::patch('products/{product}', [ProductController::class, 'update']);
Route::delete('products/{product}', [ProductController::class, 'destroy']);