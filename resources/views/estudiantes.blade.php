@extends('layouts.app')

@section('content')
  <a href="/notas/crear">Agregar Nota</a>

  <h2>Lista de Estudiantes</h2>

  <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Ci</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>            
      @foreach ($estudiantes as $estudiante)
          <tr>
              <td>{{ $estudiante->id }}</td>
              <td>{{ $estudiante->nombre }}</td>
              <td>{{ $estudiante->ci }}</td>
              <td>{{ $estudiante->email }}</td>
          </tr>
      @endforeach
    </tbody>
  </table>

@endsection