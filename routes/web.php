<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout');
});

Route::get('/divisas', function () {
    return view('divisas'); // Asegúrate de que el archivo se llame divisas.blade.php
})->name('divisas');

Route::get('/temperaturas', function () {
    return view('temperatura'); // Asegúrate de que el archivo se llame divisas.blade.php
})->name('temperaturas');

Route::get('/medidas', function () {
    return view('medidas');
})->name('medidas');

Route::get('/liquidos', function () {
    return view('liquidos');
})->name('liquidos');

Route::get('/pesos', function () {
    return view('pesos');
})->name('pesos');
