<?php

use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\NotaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/estudiantes');
});

Route::get('/estudiantes', [EstudianteController::class, 'mostrarEstudiantes'])->name('estudiantes');
Route::get('/materias', [MateriaController::class, 'mostrarMaterias'])->name('materias');
Route::get('/notas', [NotaController::class, 'mostrarNotas'])->name('notas');

Route::get('/notas/crear', [NotaController::class, 'crear'])->name('notas.crear');
Route::post('/notas', [NotaController::class, 'agregarNota'])->name('notas.guardar');
