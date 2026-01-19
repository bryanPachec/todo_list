<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function edit()
    {
        $url = config('services.webhook_url');

        return view('configuracion.edit', compact('url'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'webhook_url' => 'required|url'
        ]);

        file_put_contents(
            base_path('.env'),
            preg_replace(
                '/^WEBHOOK_URL=.*/m',
                'WEBHOOK_URL='.$request->webhook_url,
                file_get_contents(base_path('.env'))
            )
        );

        return redirect('/configuracion')->with('success', 'Configuración actualizada');
    }
}
