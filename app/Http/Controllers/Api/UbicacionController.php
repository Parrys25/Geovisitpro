<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class UbicacionController extends Controller
{
    // 🔥 LISTAR UBICACIONES
    public function index()
    {
        try {
            $ubicaciones = DB::table('ubicaciones')
                ->orderBy('id', 'desc') // 👈 CAMBIO CLAVE
                ->get();

            return response()->json([
                'ok' => true,
                'ubicaciones' => $ubicaciones
            ]);

        } catch (Exception $e) {
            return response()->json([
                'ok' => false,
                'error' => 'Error al obtener ubicaciones',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    // 🔥 GUARDAR UBICACIÓN
    public function guardar(Request $request)
    {
        try {
            $vendedor = $request->input('vendedor');
            $lat = $request->input('lat');
            $lng = $request->input('lng');

            if (!$vendedor || !$lat || !$lng) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Faltan datos'
                ], 400);
            }

            DB::table('ubicaciones')->insert([
                'vendedor' => $vendedor,
                'lat' => $lat,
                'lng' => $lng,
                'updated_at' => now() // 👈 usa esta si existe
            ]);

            return response()->json([
                'ok' => true,
                'mensaje' => 'Ubicación guardada'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'ok' => false,
                'error' => 'Error al guardar ubicación',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
