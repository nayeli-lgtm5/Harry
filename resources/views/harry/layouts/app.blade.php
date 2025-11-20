<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Hogwarts - API Real</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #0b0b0f; color: #fff; }
        a { text-decoration: none; }
    </style>
</head>
<body class="min-h-screen">

<nav class="bg-[#0f0e13] border-b border-[#6a0dad] p-4">
    <div class="container mx-auto flex items-center justify-between">
        <div class="text-2xl font-bold text-[#d4af37]">Hogwarts (API Real)</div>
        <div class="flex gap-6">
            <a href="{{ route('harry.home') }}" class="hover:text-[#d4af37]">Inicio</a>
            <a href="{{ route('harry.personajes') }}" class="hover:text-[#d4af37]">Personajes</a>
            <a href="{{ route('harry.hechizos') }}" class="hover:text-[#d4af37]">Hechizos</a>
        </div>
    </div>
</nav>

<main class="container mx-auto mt-6 mb-10 px-4">
    @yield('content')
</main>

</body>
</html>
