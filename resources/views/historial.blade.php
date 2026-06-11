<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - Geolocalización</title>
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
    <div class="w-64 bg-white shadow-xl h-screen p-4 overflow-y-auto">
        <h2 class="font-bold mb-4 border-b pb-2 uppercase text-xs text-gray-500 tracking-wider">Menú Principal</h2>
        <ul class="space-y-2 mb-6 text-sm">
            <li>
                <a href="/dashboard" class="flex items-center gap-2 p-2 text-gray-700 hover:bg-gray-100 rounded transition font-medium">
                    <span>🏠</span> Dashboard
                </a>
            </li>
            <li>
                <a href="/vendedores" class="flex items-center gap-2 p-2 text-gray-700 hover:bg-gray-100 rounded transition font-medium">
                    <span>👥</span> Vendedores en ruta
                </a>
            </li>
            <li>
                <a href="/historial" class="flex items-center gap-2 p-2 text-blue-600 font-semibold bg-blue-50 rounded transition">
                    <span>📚</span> Historial
                </a>
            </li>
            <li>
                <a href="/visitas" class="flex items-center gap-2 p-2 text-gray-700 hover:bg-gray-100 rounded transition font-medium">
                    <span>📊</span> Visitas
                </a>
            </li>
        </ul>
    </div>

    <!-- CONTENIDO -->
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Historial de Ubicaciones</h1>
            <button onclick="window.location.reload()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow flex items-center gap-2 transition">
                <span>🔄</span> Actualizar
            </button>
        </div>

        @if(isset($error))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ $error }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vendedor</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ubicación</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dirección</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha / Hora</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ubicaciones as $u)
                    <tr class="row-ubicacion" data-lat="{{ $u->lat }}" data-lng="{{ $u->lng }}">
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $u->vendedor }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-600 text-xs">{{ $u->lat }}, {{ $u->lng }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap direccion-text">Cargando dirección...</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $u->updated_at ?? 'N/A' }}</p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-500 italic">
                            No hay registros en el historial.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.row-ubicacion');

        async function getAddress(lat, lng, element) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                    headers: {
                        'Accept-Language': 'es'
                    }
                });
                const data = await response.json();
                element.innerText = data.display_name || 'Dirección no encontrada';
            } catch (error) {
                console.error('Error al obtener dirección:', error);
                element.innerText = 'Error al cargar';
            }
        }

        // Procesar con un pequeño retraso para evitar bloqueo de la API de Nominatim (rate limiting)
        rows.forEach((row, index) => {
            const lat = row.getAttribute('data-lat');
            const lng = row.getAttribute('data-lng');
            const element = row.querySelector('.direccion-text');

            if (lat && lng && lat != 0 && lng != 0) {
                setTimeout(() => {
                    getAddress(lat, lng, element);
                }, index * 1000); // 1 segundo de intervalo entre peticiones para respetar la política de Nominatim
            } else {
                element.innerText = 'Sin coordenadas';
            }
        });
    });
</script>

</body>
</html>
