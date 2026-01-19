<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class LogController extends Controller
{
    public function index()
    {
        $path = storage_path('logs/laravel.log');

        $logs = File::exists($path)
            ? File::lines($path)
            : [];

        return view('logs.index', compact('logs'));
    }
}
