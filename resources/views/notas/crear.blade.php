@extends('layouts.app')

@section('content')
  
  <h2>➕ Agregar Nueva Nota</h2>
  
  <form action="{{ route('notas.guardar') }}" 
      method="POST">
      @csrf
      
      <div>
          <label for="estudiante_id">Seleccionar Estudiante:</label>
          <select id="estudiante_id" name="estudiante_id" required 
                  style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc;">
              <option value="">-- Seleccione un estudiante --</option>
              @foreach ($estudiantes as $estudiante)
                  <option value="{{ $estudiante->id }}">
                      {{ $estudiante->nombre }} (ID: {{ $estudiante->id }})
                  </option>
              @endforeach
          </select>
      </div>

      <div>
          <label for="materia_id">Seleccionar Materia:</label>
          <select id="materia_id" name="materia_id" required 
                  style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc;">
              <option value="">-- Seleccione una materia --</option>
              @foreach ($materias as $materia)
                  <option value="{{ $materia->id }}">
                      {{ $materia->nombre }} (ID: {{ $materia->id }})
                  </option>
              @endforeach
          </select>
      </div>
      
      <div>
          <label for="nota">Nota :</label>
          <input type="number" id="nota" name="nota" step="0.01" min="0" max="100" required 
              value=""
              style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc;">
      </div>
      
      <button type="submit" 
              style="padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">
        Guardar Nota
      </button>
  </form>
@endsection