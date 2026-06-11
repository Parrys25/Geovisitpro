<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitaController extends Controller
{
    // 🔥 GUARDAR VISITA (CON NUMERO AUTOMATICO Y LIMITE 14)
    public function store(Request $request)
    {
        try {

            $vendedor = $request->input('vendedor');
            $cliente = $request->input('cliente');
            $estado = $request->input('estado');
            $comentario = $request->input('comentario');
            $fecha = $request->input('fecha') ?? date('Y-m-d');

            if (!$vendedor || !$cliente || !$estado) {
                return response()->json([
                    'error' => 'Faltan datos',
                    'recibido' => $request->all()
                ], 400);
            }

            // 🔥 CONTAR VISITAS DEL DIA
            $cantidad = DB::table('visitas')
                ->where('vendedor', $vendedor)
                ->where('fecha', $fecha)
                ->count();

            if ($cantidad >= 14) {
                return response()->json([
                    'error' => 'Máximo de 14 visitas alcanzado para este día'
                ], 400);
            }

            // 🔥 OBTENER SIGUIENTE NUMERO
            $ultimo = DB::table('visitas')
                ->where('vendedor', $vendedor)
                ->where('fecha', $fecha)
                ->max('numero_visita');

            $numero = $ultimo ? $ultimo + 1 : 1;

            // 🔥 INSERTAR
            DB::table('visitas')->insert([
                'vendedor' => $vendedor,
                'cliente' => $cliente,
                'estado' => $estado,
                'comentario' => $comentario,
                'numero_visita' => $numero,
                'fecha' => $fecha,
                'fecha_hora' => now(),
                'created_at' => now()
            ]);

            return response()->json([
                'ok' => true,
                'mensaje' => 'Visita guardada',
                'numero_visita' => $numero
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al guardar visita',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    // 🔥 LISTAR VISITAS (AGENDA)
    public function index(Request $request)
    {
        try {

            $vendedor = $request->query('vendedor');
            $fecha = $request->query('fecha'); // opcional

            if (!$vendedor) {
                return response()->json([
                    'error' => 'Falta vendedor'
                ], 400);
            }

            $query = DB::table('visitas')
                ->where('vendedor', $vendedor);

            // 🔥 SI VIENE FECHA → AGENDA DEL DIA
            if ($fecha) {
                $query->where('fecha', $fecha);
            }

            $visitas = $query
                ->orderBy('fecha', 'asc')
                ->orderBy('numero_visita', 'asc')
                ->get();

            return response()->json($visitas);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener visitas',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
