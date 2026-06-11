<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Acceso - Curaprox</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen">

<!-- LOGO -->

<div class="mb-8 text-center">

<img src="{{ asset('images/Logo.png.png') }}" class="w-40 mx-auto mb-4">

<h1 class="text-3xl font-bold text-gray-800">
Optimizacion y Planificacion de Rutas
</h1>

<p class="text-sm text-gray-500 tracking-widest">
BIENVENIDO - CURAPROX
</p>

</div>

<!-- LOGIN CARD -->

<div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">

@if(session('error'))
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
{{ session('error') }}
</div>
@endif

<form method="POST" action="/login">

@csrf

<!-- EMAIL -->

<div class="mb-5">

<label class="text-sm text-gray-600">
Correo electrónico
</label>

<div class="flex items-center border rounded-lg mt-1 px-3">

<i class="fa fa-envelope text-gray-400"></i>

<input
type="email"
name="email"
required
class="w-full p-3 outline-none"
/>

</div>

</div>

<!-- PASSWORD -->

<div class="mb-5">

<label class="text-sm text-gray-600">
Contraseña
</label>

<div class="flex items-center border rounded-lg mt-1 px-3">

<i class="fa fa-lock text-gray-400"></i>

<input
type="password"
name="password"
required
class="w-full p-3 outline-none"
/>

</div>

</div>

<button
type="submit"
class="w-full bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-lg font-semibold tracking-wider shadow">

INICIAR SESIÓN

</button>

</form>

</div>

<p class="text-xs text-gray-400 mt-8">

© 2026 CURAPROX CHILE-
Desarrollado-Por-Monkey_System

</p>

</body>
</html>
