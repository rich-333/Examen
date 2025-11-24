<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Nota;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function mostrarNotas() {
        $notas = Nota::with(['estudiante', 'materia'])
            ->select('estudiante_id', 'materia_id')
            ->selectRaw('AVG(nota) as promedio')
            ->groupBy('estudiante_id', 'materia_id')
            ->get();

        return view('notas', compact('notas'));
    }

    public function agregarNota(Request $request) {
        $request->validate([
            'estudiante_id' => 'required|integer',
            'materia_id' => 'required|integer',
            'nota' => 'required|numeric|between:0,100|decimal:0,2'
        ]);

        Nota::create([
            'estudiante_id' => $request->estudiante_id,
            'materia_id' => $request->materia_id,
            'nota' => $request->nota,
        ]);

        return redirect()->route('notas')->with('success', 'Nota creada correctamente');
    }

    
    public function crear() {
        $estudiantes = Estudiante::all();
        $materias = Materia::all();

        return view('notas.crear', compact('estudiantes', 'materias'));
    }
}
