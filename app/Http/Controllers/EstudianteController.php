<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function mostrarEstudiantes() {
        $estudiantes = Estudiante::all();

        return view ('estudiantes', compact('estudiantes'));
    }
}
