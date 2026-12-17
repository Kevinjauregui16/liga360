<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Liga360') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 font-sans text-gray-900 antialiased">
    <main class="px-6 text-center">
        <h1 class="text-4xl font-bold text-emerald-700">Liga360</h1>
        <p class="mt-3 text-gray-600">Administración de ligas y torneos de fútbol.</p>
    </main>
</body>
</html>
