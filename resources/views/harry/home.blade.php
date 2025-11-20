@extends('harry.layouts.app')

@section('content')
<div class="relative w-full h-screen overflow-hidden rounded-lg">
    <!-- Si prefieres usar asset, cambia la src a {{ asset('images/train.png') }} -->
    <img {{ asset('images/train.png') }}
         alt="Hogwarts Express" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center px-4">
        <h1 class="text-5xl md:text-6xl font-bold text-[#d4af37] drop-shadow-lg text-center">Hogwarts Express</h1>
        <p class="mt-4 text-lg md:text-xl text-gray-200 text-center max-w-2xl">Bienvenido — explora personajes y hechizos .</p>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('harry.personajes') }}" class="bg-[#6a0dad] text-white px-5 py-3 rounded-lg font-semibold">Ver Personajes</a>
            <a href="{{ route('harry.hechizos') }}" class="bg-[#d4af37] text-black px-5 py-3 rounded-lg font-semibold">Ver Hechizos</a>
        </div>
    </div>
</div>
@endsection
