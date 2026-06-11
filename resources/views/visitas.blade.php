<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitas - Geolocalización</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- NAVBAR -->
<div class="bg-blue-700 text-white flex justify-between px-6 py-4">
    <div class="flex items-center gap-3">
        <img src="{{ asset('images/Logo.png.png') }}" class="h-10">
        <span class="font-semibold">Sistema de Geolocalización</span>
    </div>
    <div>
        <a href="/dashboard" class="bg-blue-800 px-4 py-2 rounded mr-2">Dashboard</a>
        <a href="/logout" class="bg-blue-900 px-4 py-2 rounded">Salir</a>
    </div>
</div>

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 bg-white shadow-xl h-screen p-4">
        <h2 class="font-bold mb-4 border-b pb-2 uppercase text-xs text-gray-500">Menú</h2>

        <a href="/visitas" class="block p-2 bg-blue-50 text-blue-600 rounded mb-2">📊 Visitas</a>
        <a href="/dashboard" class="block p-2 hover:bg-gray-100 rounded">🏠 Dashboard</a>
    </div>

    <!-- CONTENIDO -->
    <div class="flex-1 p-8">

        <h1 class="text-2xl font-bold mb-6">Módulo de Visitas</h1>

        <!-- 🔥 FILTRO -->
        <form method="GET" class="flex gap-4 mb-6">
            <input type="text" name="vendedor" value="{{ $vendedor }}"
                class="border p-2 rounded" placeholder="Vendedor">

            <input type="date" name="fecha" value="{{ $fecha }}"
                class="border p-2 rounded">

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Filtrar
            </button>
        </form>

        <!-- 🔥 RESUMEN -->
        <div class="grid grid-cols-4 gap-4 mb-6">

            <div class="bg-white p-4 rounded shadow text-center">
                <p class="text-gray-500 text-sm">Total</p>
                <p class="text-2xl font-bold">{{ $resumen->total ?? 0 }}</p>
            </div>

            <div class="bg-green-100 p-4 rounded shadow text-center">
                <p class="text-green-700 text-sm">Realizadas</p>
                <p class="text-2xl font-bold">{{ $resumen->realizadas ?? 0 }}</p>
            </div>

            <div class="bg-yellow-100 p-4 rounded shadow text-center">
                <p class="text-yellow-700 text-sm">Pendientes</p>
                <p class="text-2xl font-bold">{{ $resumen->pendientes ?? 0 }}</p>
            </div>

            <div class="bg-blue-100 p-4 rounded shadow text-center">
                <p class="text-blue-700 text-sm">% Cumplimiento</p>
                <p class="text-2xl font-bold">{{ $porcentaje }}%</p>
            </div>

        </div>

        <!-- 🔥 TABLA -->
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Cliente</th>
                        <th class="p-3 text-left">Estado</th>
                        <th class="p-3 text-left">Hora</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($visitas as $v)
                    <tr class="border-b">

                        <!-- 🔢 NUMERO VISITA -->
                        <td class="p-3 font-bold">
                            {{ $v->numero_visita }}
                        </td>

                        <!-- CLIENTE -->
                        <td class="p-3">
                            {{ $v->cliente }}
                        </td>

                        <!-- ESTADO CON COLOR -->
                        <td class="p-3">
                            @if($v->estado == 'Realizada')
                                <span class="bg-green-200 text-green-800 px-2 py-1 rounded">
                                    ✔ Realizada
                                </span>
                            @elseif($v->estado == 'Pendiente')
                                <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded">
                                    ⏳ Pendiente
                                </span>
                            @else
                                <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded">
                                    🔄 En proceso
                                </span>
                            @endif
                        </td>

                        <!-- HORA -->
                        <td class="p-3">
                            {{ \Carbon\Carbon::parse($v->fecha_hora)->format('H:i') }}
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            No hay visitas para este día
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
