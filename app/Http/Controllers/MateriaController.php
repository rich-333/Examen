<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function mostrarMaterias() {
        $materias = Materia::all();

        return view('materias', compact('materias'));
    }
}
