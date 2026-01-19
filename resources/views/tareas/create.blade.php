@extends('layouts.app')

@section('content')
<h3>Nueva tarea</h3>

<form method="POST" action="{{ route('tareas.store') }}">
@csrf

<input class="form-control mb-2" name="titulo" placeholder="Título" required>

<textarea class="form-control mb-2" name="descripcion" placeholder="Descripción"></textarea>

<input type="date" class="form-control mb-2" name="fecha_vencimiento" required>

<select name="estado" class="form-control mb-3">
  <option value="pendiente">Pendiente</option>
  <option value="en proceso">En proceso</option>
  <option value="completada">Completada</option>
</select>

<button class="btn btn-success">Guardar</button>
</form>
@endsection
