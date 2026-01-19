<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TareaWebController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ConfigController;


Route::get('/', fn () => redirect()->route('tareas.index'));
Route::resource('tareas', TareaWebController::class);

Route::get('/logs', [LogController::class, 'index'])->name('logs.index');

Route::get('/configuracion', [ConfigController::class, 'edit'])->name('configuracion.edit');
Route::post('/configuracion', [ConfigController::class, 'update'])->name('configuracion.update');
