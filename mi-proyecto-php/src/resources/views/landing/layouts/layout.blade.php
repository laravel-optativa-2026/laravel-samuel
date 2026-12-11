<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto">
        @yield('content')
    </main>

    <footer>
        @include('_partials.footer')
        @yield('footer')
    </footer>
</body>
</html>
