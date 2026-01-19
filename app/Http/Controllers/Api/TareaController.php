<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\TareaData;
use App\Models\TareaDataExten;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = TareaData::with('extensiones')->get();
        return response()->json($tareas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha_vencimiento' => 'required|date',
            'estado' => 'required|in:pendiente,en proceso,completada',
            'titulo' => 'required|string',
            'descripcion' => 'required|string',
        ]);

        $tarea = TareaData::create([
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'estado' => $request->estado,
        ]);

        TareaDataExten::create([
            'tarea_data_id' => $tarea->id,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
        ]);

        return response()->json([
            'message' => 'Tarea creada exitosamente',
            'tarea' => $tarea->load('extensiones')
        ]);
    }

    public function show($id)
    {
        $tarea = TareaData::with('extensiones')->findOrFail($id);
        return response()->json($tarea);
    }

    public function update(Request $request, $id)
    {
        $tarea = TareaData::findOrFail($id);

        $request->validate([
            'fecha_vencimiento' => 'sometimes|date',
            'estado' => 'sometimes|in:pendiente,en proceso,completada',
            'titulo' => 'sometimes|string',
            'descripcion' => 'sometimes|string',
        ]);

        $tarea->update($request->only(['fecha_vencimiento', 'estado']));

        if($tarea->extensiones()->exists()){
            $tarea->extensiones()->first()->update($request->only(['titulo', 'descripcion']));
        }

        return response()->json([
            'message' => 'Tarea actualizada',
            'tarea' => $tarea->load('extensiones')
        ]);
    }

    public function destroy($id)
    {
        $tarea = TareaData::findOrFail($id);
        $tarea->delete(); 
        return response()->json([
            'message' => 'Tarea eliminada'
        ]);
    }
}
