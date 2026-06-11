<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class VendedorController extends Controller
{
    public function index()
    {
        try {
            // 🔥 última ubicación por ID (en vez de created_at)
            $vendedores = DB::table('ubicaciones as u1')
                ->select('u1.vendedor', 'u1.lat', 'u1.lng')
                ->whereRaw('u1.id = (
                    SELECT MAX(u2.id)
                    FROM ubicaciones u2
                    WHERE u2.vendedor = u1.vendedor
                )')
                ->whereNotNull('u1.vendedor')
                ->where('u1.vendedor', '!=', '')
                ->orderBy('u1.vendedor')
                ->get();

            return response()->json([
                'ok' => true,
                'vendedores' => $vendedores
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'error' => 'Error al obtener vendedores',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
