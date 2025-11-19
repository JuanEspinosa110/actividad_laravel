<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonasController;

Route::get('/', function () {
    return redirect()->route('personas.index');
});
Route::resource('personas', PersonasController::class);
