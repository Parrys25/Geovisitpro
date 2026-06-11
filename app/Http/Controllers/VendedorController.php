<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Vendedor;

class VendedorController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) {
            return redirect('/');
        }

        try {
            // Obtenemos los últimos registros de cada vendedor para evitar duplicados en la lista
            $vendedores = Vendedor::orderBy('vendedor')
                ->get()
                ->unique('vendedor');
        } catch (\Exception $e) {
            // Si la tabla no existe o hay error de conexión, enviamos una lista vacía
            $vendedores = collect([]);
            $error = "Error al acceder a la tabla ubicaciones: " . $e->getMessage();
            return view('vendedores', compact('vendedores', 'error'));
        }

        return view('vendedores', compact('vendedores'));
    }

    public function getVendedoresJson()
    {
        if (!Session::has('user')) {
            return response()->json(['error' => 'No autorizado'], 401);
        }

        try {
            // Obtenemos la última ubicación conocida de cada vendedor único
            $vendedor = Vendedor::all()
                ->unique('vendedor')
                ->values();
            return response()->json([
                'ok' => true,
                'vendedor' => $vendedor
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

