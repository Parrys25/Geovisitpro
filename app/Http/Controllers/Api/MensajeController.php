<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\FirebaseService;

class MensajeController extends Controller
{
    // ================== 🔥 OBTENER MENSAJES ==================
    public function index(Request $request)
    {
        try {

            $emisor = $request->query('emisor');
            $receptor = $request->query('receptor');
            $grupo = $request->query('grupo');

            // ================== 🟢 CHAT GRUPAL ==================
            if ($grupo) {
                $mensajes = DB::table('mensajes')
                    ->where('grupo', $grupo)
                    ->orderBy('created_at', 'asc')
                    ->get();

                return response()->json($mensajes);
            }

            // ================== 🔵 CHAT PRIVADO ==================
            $query = DB::table('mensajes');

            if ($emisor && $receptor) {
                $query->where(function ($q) use ($emisor, $receptor) {
                    $q->where('emisor', $emisor)
                      ->where('receptor', $receptor);
                })->orWhere(function ($q) use ($emisor, $receptor) {
                    $q->where('emisor', $receptor)
                      ->where('receptor', $emisor);
                });
            }

            $mensajes = $query->orderBy('created_at', 'asc')->get();

            return response()->json($mensajes);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener mensajes',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    // ================== 🔥 GUARDAR MENSAJE ==================
    public function store(Request $request)
    {
        try {

            $emisor = $request->input('emisor');
            $receptor = $request->input('receptor');
            $mensaje = $request->input('mensaje');
            $grupo = $request->input('grupo');

            // ================== 🟢 GRUPO ==================
            if ($grupo) {

                if (!$emisor || !$mensaje) {
                    return response()->json([
                        'error' => 'Faltan datos (grupo)',
                        'recibido' => $request->all()
                    ], 400);
                }

                DB::table('mensajes')->insert([
                    'emisor' => $emisor,
                    'receptor' => null,
                    'mensaje' => $mensaje,
                    'grupo' => $grupo,
                    'created_at' => now()
                ]);

                // 🔥 LOG PARA DEBUG
                \Log::info("Mensaje GRUPO guardado", [
                    'grupo' => $grupo,
                    'emisor' => $emisor,
                    'mensaje' => $mensaje
                ]);

                // 🔔 NOTIFICAR (sin enviarse a sí mismo)
                try {

                    $tokens = DB::table('users_tokens')
                        ->where('vendedor', '!=', $emisor)
                        ->pluck('token');

                    $firebase = new FirebaseService();

                    foreach ($tokens as $token) {
                        $firebase->enviarNotificacion(
                            $token,
                            "Grupo: $grupo",
                            "$emisor: $mensaje"
                        );
                    }

                } catch (\Exception $e) {
                    \Log::error("Error Firebase Grupo: " . $e->getMessage());
                }

                return response()->json(['ok' => true]);
            }

            // ================== 🔵 PRIVADO ==================
            if (!$emisor || !$receptor || !$mensaje) {
                return response()->json([
                    'error' => 'Faltan datos',
                    'recibido' => $request->all()
                ], 400);
            }

            DB::table('mensajes')->insert([
                'emisor' => $emisor,
                'receptor' => $receptor,
                'mensaje' => $mensaje,
                'created_at' => now()
            ]);

            // 🔔 NOTIFICACIÓN PRIVADA
            try {

                $token = DB::table('users_tokens')
                    ->where('vendedor', $receptor)
                    ->value('token');

                if ($token) {
                    $firebase = new FirebaseService();

                    $firebase->enviarNotificacion(
                        $token,
                        "Nuevo mensaje de $emisor",
                        $mensaje
                    );
                }

            } catch (\Exception $e) {
                \Log::error("Error Firebase Privado: " . $e->getMessage());
            }

            return response()->json(['ok' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al guardar',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    // ================== 🔥 ELIMINAR ==================
    public function destroy($id)
    {
        try {

            DB::table('mensajes')->where('id', $id)->delete();

            return response()->json([
                'ok' => true,
                'mensaje' => 'Mensaje eliminado'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
