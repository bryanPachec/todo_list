@extends('layouts.app')

@section('content')
<h3>Editar tarea</h3>

<form method="POST" action="{{ route('tareas.update', $tarea->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text"
               name="titulo"
               class="form-control"
               value="{{ $tarea->extensiones->first()?->titulo }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion"
                  class="form-control"
                  rows="4">{{ $tarea->extensiones->first()?->descripcion }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de vencimiento</label>
        <input type="date"
               name="fecha_vencimiento"
               class="form-control"
               value="{{ $tarea->fecha_vencimiento }}">
    </div>

    <div class="mb-4">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control">
            <option value="pendiente"
                {{ $tarea->estado == 'pendiente' ? 'selected' : '' }}>
                Pendiente
            </option>

            <option value="en proceso"
                {{ $tarea->estado == 'en proceso' ? 'selected' : '' }}>
                En proceso
            </option>

            <option value="completada"
                {{ $tarea->estado == 'completada' ? 'selected' : '' }}>
                Completada
            </option>
        </select>
    </div>

    <button class="btn btn-success">Actualizar</button>
    <a href="{{ route('tareas.index') }}" class="btn btn-secondary">
        Cancelar
    </a>
</form>
@endsection
