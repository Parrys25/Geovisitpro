<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TokenController extends Controller
{
    // 🔥 GUARDAR TOKEN (desde Flutter)
    public function store(Request $request)
    {
        try {

            $vendedor = $request->input('vendedor');
            $token = $request->input('token');

            if (!$vendedor || !$token) {
                return response()->json([
                    'error' => 'Faltan datos',
                    'recibido' => $request->all()
                ], 400);
            }

            DB::table('users_tokens')->updateOrInsert(
                ['vendedor' => $vendedor],
                [
                    'token' => $token,
                    'created_at' => now()
                ]
            );

            return response()->json([
                'ok' => true
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al guardar token',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    // 🔥 OBTENER TOKENS (para enviar notificaciones)
    public function index()
    {
        try {

            $tokens = DB::table('users_tokens')->get();

            return response()->json([
                'ok' => true,
                'tokens' => $tokens
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener tokens',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
