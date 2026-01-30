<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mon App')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Header --}}
    <header class="bg-blue-600 text-white p-4">
        <h1 class="text-xl font-bold">My Laravel App</h1>
    </header>

    {{-- Contenu --}}
    <main class="flex-1 container mx-auto p-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-white text-center p-3">
        © {{ date('Y') }} - Rami Ben Slima
    </footer>

</body>
</html>
