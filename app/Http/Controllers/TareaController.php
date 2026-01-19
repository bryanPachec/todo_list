<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TareaData;
use App\Models\TareaDataExten;
use App\Services\WebhookService;
use App\Services\LogService;

class TareaController extends Controller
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

        WebhookService::send('create', $tarea->load('extensiones'));

        LogService::write('CREATE', 'Tarea ID '.$tarea->id);

        return redirect()->route('tareas.index');
    }

    public function edit($id)
    {
        $tarea = TareaData::with('extensiones')->findOrFail($id);
        return view('tareas.edit', compact('tarea'));
    }

    public function update(Request $request, $id)
    {
        $tarea = TareaData::findOrFail($id);

        $tarea->update($request->only(['fecha_vencimiento', 'estado']));

        if ($tarea->extensiones()->exists()) {
            $tarea->extensiones()->first()
                  ->update($request->only(['titulo', 'descripcion']));
        }

        WebhookService::send('update', $tarea->load('extensiones'));
        LogService::write('UPDATE', 'Tarea ID '.$tarea->id);

        return redirect()->route('tareas.index');
    }

    public function destroy($id)
    {
        $tarea = TareaData::findOrFail($id);
        $tarea->delete();

        WebhookService::send('delete', ['id' => $id]);
        LogService::write('DELETE', 'Tarea ID '.$id);

        return redirect()->route('tareas.index');
    }
}
