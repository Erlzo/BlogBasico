<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return ('Primer texto en Laravel');
});

Route::get('/usuario/{nombre}', function ($nombre) {
    return ('Hola ' . $nombre . ' que tal estas?');
});

Route::get('/suma/{a}/{b}', function ($a, $b ) {
    return ('La suma es: ' . ($a + $b));
});

Route::get('/inicio', [App\Http\Controllers\PaginaController::class, 'inicio']);
Route::get('/contacto', [App\Http\Controllers\PaginaController::class, 'contacto']);