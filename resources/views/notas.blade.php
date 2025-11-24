@extends('layouts.app')

@section('content')
  <a href="/notas/crear">Agregar Nota</a>

  <h2>Lista de Notas</h2>

  <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre del Estudiante</th>
            <th>Materias</th>
            <th>Promedio</th>
        </tr>
    </thead>
    <tbody>            
      @foreach ($notas as $nota)
          <tr>
              <td>{{ $nota->estudiante->id }}</td>
              <td>{{ $nota->estudiante->nombre }}</td>
              <td>{{ $nota->materia->nombre }}</td>
              <td>{{ number_format($nota->promedio, 2) }}</td>
          </tr>
      @endforeach
    </tbody>
  </table>
@endsection