<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Geolocalización</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>

<style>
    .leaflet-popup-content-wrapper {
        border-radius: 8px;
        box-shadow: 0 3px 14px rgba(0,0,0,0.4);
    }
</style>

<body class="bg-gray-100">

<!-- NAVBAR -->

<div class="bg-blue-700 text-white flex items-center justify-between px-6 py-4 shadow-md">

<div class="flex items-center gap-3">

<img src="{{ asset('images/Logo.png.png') }}" class="h-10">

<span class="font-semibold text-lg">
Sistema de Geolocalización
</span>

</div>

<div>

<a href="/logout" class="bg-blue-900 hover:bg-red-700 transition px-4 py-2 rounded text-sm font-medium">
Cerrar sesión
</a>

</div>

</div>


<div class="flex">

<!-- SIDEBAR -->

<div class="w-64 bg-white shadow-xl h-screen p-4 overflow-y-auto">

<h2 class="font-bold mb-4 border-b pb-2 uppercase text-xs text-gray-500 tracking-wider">Menú Principal</h2>

<ul class="space-y-2 mb-6 text-sm">

<li class="flex items-center gap-2 p-2 text-blue-600 font-semibold cursor-pointer hover:bg-blue-50 rounded transition" onclick="centrarEnMi()">
    <span>🏠</span> Mi Ubicación actual
</li>
<li>
    <a href="/vendedores" class="flex items-center gap-2 p-2 text-gray-700 hover:bg-gray-100 rounded transition font-medium">
        <span>👥</span> Vendedores en ruta
    </a>
</li>
<li>
    <a href="/historial" class="flex items-center gap-2 p-2 text-gray-700 hover:bg-gray-100 rounded transition font-medium">
        <span>📚</span> historial
    </a>
</li>
<li>
    <a href="/visitas" class="flex items-center gap-2 p-2 text-gray-700 hover:bg-gray-100 rounded transition font-medium">
        <span>📊</span> visitas
    </a>
</li>

</ul>

</div>


<!-- MAPA -->

<div class="flex-1 relative">

<div id="map" class="h-screen w-full"></div>

<!-- Botón flotante -->
<button onclick="centrarEnMi()" class="absolute bottom-8 right-8 z-[1000] bg-white p-3 rounded-full shadow-lg hover:bg-gray-100 border border-gray-200">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
</button>

</div>

</div>


<script>

var map = L.map('map', {
    zoomControl: false
}).setView([-33.45, -70.66], 12);

L.control.zoom({
    position: 'bottomright'
}).addTo(map);

// Capa tipo Google Maps
var googleStreets = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
    maxZoom: 20,
    subdomains:['mt0','mt1','mt2','mt3'],
    attribution: 'Google Maps'
}).addTo(map);

// Icono pulsante para mi ubicación
var pulseIcon = L.divIcon({
    className: 'relative',
    html: '<div class="absolute -left-2 -top-2 w-4 h-4 bg-blue-500 rounded-full border-2 border-white shadow-lg shadow-blue-500/50"></div>' +
          '<div class="absolute -left-2 -top-2 w-4 h-4 bg-blue-500 rounded-full animate-ping opacity-75"></div>',
    iconSize: [0, 0]
});

var markerMiUbicacion = L.marker([-33.45, -70.66], {icon: pulseIcon}).addTo(map);
markerMiUbicacion.bindPopup("<b>Estás aquí</b>").openPopup();

var initialCentering = true;

// Obtener ubicación actual real
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(function(position) {
        var lat = position.coords.latitude;
        var lon = position.coords.longitude;

        markerMiUbicacion.setLatLng([lat, lon]);

        if (initialCentering) {
            map.flyTo([lat, lon], 14);
            initialCentering = false;
        }
    }, function() {
        console.log("Error al obtener la ubicación");
    }, {
        enableHighAccuracy: true,
        timeout: 5000,
        maximumAge: 0
    });
}

function centrarEnMi() {
    var latlng = markerMiUbicacion.getLatLng();
    map.flyTo(latlng, 15);
    markerMiUbicacion.openPopup();
}

</script>

</body>

</html>
