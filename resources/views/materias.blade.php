@extends('layouts.app')

@section('content')

  <h2>Lista de Materias</h2>

  <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
        </tr>
    </thead>
    <tbody>            
      @foreach ($materias as $materia)
          <tr>
              <td>{{ $materia->id }}</td>
              <td>{{ $materia->nombre }}</td>
          </tr>
      @endforeach
    </tbody>
  </table>

@endsection