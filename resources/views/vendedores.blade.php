<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Vendedores - Geolocalización</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
.leaflet-popup-content-wrapper {
    border-radius: 8px;
    box-shadow: 0 3px 14px rgba(0,0,0,0.4);
}
    .item-vendedor:hover {
        border-left: 4px solid #1d4ed8;
        background-color: #f3f4f6;
    }
    .status-active {
        font-size: 10px;
        background-color: #dcfce7;
        color: #166534;
        padding: 2px 6px;
        border-radius: 9999px;
        font-weight: 600;
        text-transform: uppercase;
    }
    /* Estilo para el marcador de dirección (tipo Google Maps) */
    .marker-direction {
        width: 14px;
        height: 14px;
        background: #ef4444;
        border: 2px solid white;
        border-radius: 50%;
        box-shadow: 0 0 5px rgba(0,0,0,0.5);
        position: relative;
    }
    .marker-direction::after {
        content: '';
        position: absolute;
        top: -9px;
        left: 50%;
        transform: translateX(-50%);
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-bottom: 7px solid #ef4444;
    }
    .popup-vendedor {
        text-align: center;
        font-family: sans-serif;
    }
    .popup-vendedor b {
        color: #1d4ed8;
        display: block;
        margin-bottom: 2px;
    }
    .popup-vendedor span {
        font-size: 11px;
        color: #666;
    }
</style>

</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<div class="bg-blue-700 text-white flex justify-between px-6 py-4">
    <div class="flex items-center gap-3">
        <img src="{{ asset('images/Logo.png.png') }}" class="h-10">
        <span class="font-semibold">Sistema de Geolocalización</span>
    </div>

    <div>
        <a href="/dashboard" class="bg-blue-800 px-4 py-2 rounded mr-1">Dashboard</a>
        <a href="/historial" class="bg-blue-800 px-4 py-2 rounded mr-1">Historial</a>
        <a href="/visitas" class="bg-blue-800 px-4 py-2 rounded mr-1">Visitas</a>
        <a href="/logout" class="bg-blue-900 px-4 py-2 rounded">Salir</a>
    </div>
</div>

<div class="flex">

<!-- SIDEBAR -->
<div class="w-72 bg-white p-4 overflow-y-auto">

<h2 class="font-bold mb-4">Vendedores</h2>

<ul id="listaVendedores">
@foreach($vendedores as $v)
<li class="p-2 cursor-pointer item-vendedor flex justify-between items-center"
onclick="mostrarVendedor({{ $v->lat ?? 0 }}, {{ $v->lng ?? 0 }}, '{{ $v->vendedor }}')">
    <span>{{ $v->vendedor }}</span>
    <span class="status-active">Activo</span>
</li>
@endforeach
</ul>

</div>

<!-- MAPA -->
<div class="flex-1">
<div id="map" class="h-screen w-full"></div>
</div>

</div>

<script>

// ===== MAPA GOOGLE STYLE =====
var map = L.map('map', {
    zoomControl: false
}).setView([-33.45, -70.66], 12);

L.control.zoom({
    position: 'bottomright'
}).addTo(map);

// 🔥 CAPA GOOGLE (calles)
L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    maxZoom: 20,
    subdomains:['mt0','mt1','mt2','mt3'],
    attribution: 'Google Maps'
}).addTo(map);

// ===== MI UBICACIÓN =====
var pulseIcon = L.divIcon({
    className: 'relative',
    html: '<div class="absolute -left-2 -top-2 w-4 h-4 bg-blue-500 rounded-full border-2 border-white shadow-lg shadow-blue-500/50"></div>' +
          '<div class="absolute -left-2 -top-2 w-4 h-4 bg-blue-500 rounded-full animate-ping opacity-75"></div>',
    iconSize: [0, 0]
});

var markerMiUbicacion = L.marker([-33.45, -70.66], {icon: pulseIcon}).addTo(map);
markerMiUbicacion.bindPopup("<b>Estás aquí</b>");

// GPS REAL
if (navigator.geolocation) {
    navigator.geolocation.watchPosition(function(pos) {
        var lat = pos.coords.latitude;
        var lng = pos.coords.longitude;

        markerMiUbicacion.setLatLng([lat, lng]);
    }, null, { enableHighAccuracy: true });
}

// ===== VENDEDORES =====
var markersVendedores = {};

// 🔴 ICONO TIPO PUNTO CON DIRECCIÓN
var divIconVendedor = function(nombre) {
    return L.divIcon({
        className: 'custom-div-icon',
        html: `<div class="marker-direction"></div>`,
        iconSize: [14, 14],
        iconAnchor: [7, 7],
        popupAnchor: [0, -10]
    });
};

// ===== ACTUALIZAR VENDEDORES =====
function actualizarVendedores() {

    fetch('/api/vendedores')
    .then(res => res.json())
    .then(data => {

        console.log("API:", data);

        if (!data.ok) return;

        data.vendedores.forEach(v => {

            let lat = parseFloat(v.lat);
            let lng = parseFloat(v.lng);

            if (!lat || !lng) return;

            if (markersVendedores[v.vendedor]) {

                markersVendedores[v.vendedor].setLatLng([lat, lng]);

            } else {

                markersVendedores[v.vendedor] = L.marker([lat, lng], {
                    icon: divIconVendedor(v.vendedor)
                }).addTo(map);

                markersVendedores[v.vendedor]
                .bindPopup(`<div class="popup-vendedor">
                    <b>${v.vendedor}</b>
                    <span class="status-active" style="display:inline-block; margin-top:5px;">Activo</span><br>
                    <span>🚚 En ruta ahora</span>
                </div>`);
            }

        });

    })
    .catch(err => console.log("Error:", err));
}

// AUTO REFRESH
setInterval(actualizarVendedores, 5000);
actualizarVendedores();

// ===== CLICK EN LISTA =====
function mostrarVendedor(lat, lng, nombre) {

    if (!lat || !lng) {
        alert("Sin ubicación");
        return;
    }

    map.setView([lat, lng], 16);

    if (markersVendedores[nombre]) {
        markersVendedores[nombre].openPopup();
    }
}

</script>

</body>
</html>
