<?php

use Illuminate\Support\Facades\Route;

// Esta es la ruta que hace que el enlace del menú funcione
Route::get('/actividad11/dashboard', function () {
    return view('actividad11.dashboard');
});

