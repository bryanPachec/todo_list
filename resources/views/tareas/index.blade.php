@extends('layouts.app')

@section('content')

<h1 class="mb-3">Lista de tareas</h1>

<a href="{{ route('tareas.create') }}" class="btn btn-primary mb-3">
    Nueva tarea
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Título</th>
            <th>Estado</th>
            <th>Fecha vencimiento</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    @foreach($tareas as $tarea)
        <tr>
            <td>{{ $tarea->extensiones->first()?->titulo ?? '-' }}</td>
            <td>{{ $tarea->estado }}</td>
            <td>{{ $tarea->fecha_vencimiento }}</td>
            <td>
                <a href="{{ route('tareas.edit', $tarea->id) }}"
                   class="btn btn-sm btn-warning">Editar</a>

                <form action="{{ route('tareas.destroy', $tarea->id) }}"
                      method="POST" style="display:inline"
                      onsubmit="return confirm('¿Eliminar tarea?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
