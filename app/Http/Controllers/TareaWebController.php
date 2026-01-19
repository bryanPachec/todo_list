<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TareaData;
use App\Models\TareaDataExten;

class TareaWebController extends Controller
{

    public function index()
    {
    $tareas = TareaData::with('extensiones')->get();
    return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        return view('tareas.create');
    }

    public function edit(TareaData $tarea)
    {
    $tarea->load('extensiones');

    return view('tareas.edit', compact('tarea'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'titulo' => 'required',
        'estado' => 'required|in:pendiente,en proceso,completada',
    ]);

    $tarea = TareaData::with('extensiones')->findOrFail($id);

    $tarea->update([
        'fecha_vencimiento' => $request->fecha_vencimiento,
        'estado' => $request->estado,
    ]);

    $extension = $tarea->extensiones->first();

    if ($extension) {
        $extension->update([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
        ]);
    }

    return redirect()
        ->route('tareas.index')
        ->with('success', 'Tarea actualizada correctamente');
    }



    public function store(Request $request)
    {


    $request->validate([
        'titulo' => 'required',
        'estado' => 'required|in:pendiente,en proceso,completada',
    ]);

    $tarea = TareaData::create([
        'fecha_creacion' => now(),
        'fecha_vencimiento' => $request->fecha_vencimiento,
        'estado' => $request->estado,
        'aux1' => '',
    ]);

    TareaDataExten::create([
        'tarea_data_id' => $tarea->id,
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'aux1' => '',
    ]);

    return redirect()
        ->route('tareas.index')
        ->with('success', 'Tarea creada correctamente');
    }

    public function destroy(TareaData $tarea)
    {
    TareaDataExten::where('tarea_data_id', $tarea->id)->delete();

    $tarea->delete();

    return redirect()
        ->route('tareas.index')
        ->with('success', 'Tarea eliminada correctamente');
    }
}
