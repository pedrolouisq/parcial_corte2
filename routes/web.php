<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CancionController;

Route::get('/', function () {
    return redirect()->route('canciones.index');
});

Route::resource('canciones', CancionController::class);
