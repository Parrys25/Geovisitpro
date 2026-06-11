<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class HistorialController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) {
            return redirect('/');
        }

        try {
            $ubicaciones = DB::table('ubicaciones')->orderBy('id', 'desc')->get();
        } catch (\Exception $e) {
            $ubicaciones = collect([]);
            $error = "Error al acceder a la tabla ubicaciones: " . $e->getMessage();
            return view('historial', compact('ubicaciones', 'error'));
        }

        return view('historial', compact('ubicaciones'));
    }
}
