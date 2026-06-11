<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class VisitasController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/');
        }

        try {

            // 🔥 PARAMETROS
            $vendedor = $request->get('vendedor', 'andres'); // default
            $fecha = $request->get('fecha', date('Y-m-d'));

            // 🔥 VISITAS DEL DIA (AGENDA)
            $visitas = DB::table('visitas')
                ->where('vendedor', $vendedor)
                ->where('fecha', $fecha)
                ->orderBy('numero_visita', 'asc')
                ->get();

            // 🔥 RESUMEN
            $resumen = DB::table('visitas')
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'Realizada' THEN 1 ELSE 0 END) as realizadas,
                    SUM(CASE WHEN estado = 'Pendiente' THEN 1 ELSE 0 END) as pendientes,
                    SUM(CASE WHEN estado = 'En proceso' THEN 1 ELSE 0 END) as proceso
                ")
                ->where('vendedor', $vendedor)
                ->where('fecha', $fecha)
                ->first();

            // 🔥 PORCENTAJE
            $total = $resumen->total ?? 0;
            $realizadas = $resumen->realizadas ?? 0;

            $porcentaje = $total > 0 ? round(($realizadas / 14) * 100) : 0;

        } catch (\Exception $e) {
            $visitas = collect([]);
            $resumen = null;
            $porcentaje = 0;
            $error = "Error: " . $e->getMessage();

            return view('visitas', compact('visitas', 'error'));
        }

        return view('visitas', compact(
            'visitas',
            'resumen',
            'porcentaje',
            'vendedor',
            'fecha'
        ));
    }
}
