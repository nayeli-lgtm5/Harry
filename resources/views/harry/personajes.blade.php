@extends('harry.layouts.app')

@section('content')

<style>
    .card-img { height: 300px; object-fit: cover; }
    @media (max-width: 768px) { .card-img { height: 220px; } }
</style>

<h1 class="text-3xl font-bold text-center text-[#d4af37] mb-4">Personajes</h1>

<p class="text-center text-gray-300 mb-6">Se muestran personajes. Haz click en una card para ver más detalles.</p>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($personajes as $p)
        <div class="bg-[#1a1a24] rounded-xl overflow-hidden border border-[#6a0dad] shadow-lg cursor-pointer"
             onclick="openPersonModal(@json($p))">
            <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="w-full card-img" onerror="this.onerror=null;this.src='{{ asset('images/train.png') }}'">
            <div class="p-4">
                <h2 class="text-xl font-bold text-[#d4af37]">{{ $p['name'] }}</h2>
                <p class="text-sm text-gray-300">{{ $p['house'] ?: 'Sin casa' }}</p>
                <p class="text-sm text-gray-400 mt-2 truncate">{{ $p['ancestry'] ?: '' }} · {{ $p['species'] ?? '' }}</p>
            </div>
        </div>
    @endforeach
</div>

<!-- Modal de personaje -->
<div id="personModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center p-4" onclick="clickOutsidePersonModal(event)">
    <div class="bg-[#121016] max-w-3xl w-full rounded-xl border border-[#6a0dad] overflow-auto" onclick="event.stopPropagation()">
        <div class="p-4 flex justify-between items-start">
            <h3 id="pmName" class="text-2xl font-bold text-[#d4af37]"></h3>
            <button onclick="closePersonModal()" class="text-gray-300 px-3 py-1 rounded hover:text-white">Cerrar</button>
        </div>

        <div class="px-4 pb-6">
            <img id="pmImg" src="" alt="imagen" class="w-full h-64 object-cover rounded mb-4" onerror="this.onerror=null;this.src='{{ asset('images/train.png') }}'">

            <!-- Nivel 1: Información general -->
            <div class="bg-[#0f0d12] p-4 rounded mb-3 border border-[#2a143d]">
                <h4 class="font-semibold text-[#d4af37]">Información</h4>
                <p class="text-gray-300 mt-2" id="pmInfo"></p>
            </div>

            <!-- Nivel 2: Varita (wand) -->
            <div class="bg-[#0f0d12] p-4 rounded mb-3 border border-[#2a143d]">
                <h4 class="font-semibold text-[#d4af37]">Varita</h4>
                <p class="text-gray-300 mt-2" id="pmWandSummary"></p>

                <!-- Nivel 3: Propiedades internas -->
                <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-3 bg-[#15111a] rounded border border-[#31144b]">
                        <strong class="text-sm text-gray-300">Madera</strong>
                        <div id="pmWandWood" class="text-gray-200 mt-1"></div>
                    </div>
                    <div class="p-3 bg-[#15111a] rounded border border-[#31144b]">
                        <strong class="text-sm text-gray-300">Núcleo</strong>
                        <div id="pmWandCore" class="text-gray-200 mt-1"></div>
                    </div>
                    <div class="p-3 bg-[#15111a] rounded border border-[#31144b]">
                        <strong class="text-sm text-gray-300">Longitud</strong>
                        <div id="pmWandLength" class="text-gray-200 mt-1"></div>
                    </div>
                </div>
            </div>

            <!-- Complementos -->
            <div class="bg-[#0f0d12] p-4 rounded border border-[#2a143d]">
                <h4 class="font-semibold text-[#d4af37]">Más</h4>
                <ul class="mt-2 text-gray-300 space-y-1">
                    <li><strong>Actor:</strong> <span id="pmActor"></span></li>
                    <li><strong>Año de nacimiento:</strong> <span id="pmYear"></span></li>
                    <li><strong>Patronus:</strong> <span id="pmPatronus"></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function openPersonModal(p) {
        // p es el objeto del personaje (JSON)
        document.getElementById('pmName').innerText = p.name || '—';
        document.getElementById('pmImg').src = p.image || '{{ asset('images/train.png') }}';
        document.getElementById('pmInfo').innerText =
            `Género: ${p.gender || '—'} · Casa: ${p.house || '—'} · Especie: ${p.species || '—'}`;

        // Nivel 2: wand
        const wand = p.wand || {};
        document.getElementById('pmWandSummary').innerText = wand.wood || wand.core || wand.length ? 'Detalles de la varita:' : 'Sin información de varita';
        document.getElementById('pmWandWood').innerText = wand.wood || 'Desconocida';
        document.getElementById('pmWandCore').innerText = wand.core || 'Desconocido';
        document.getElementById('pmWandLength').innerText = wand.length ? (wand.length + ' in') : 'N/A';

        document.getElementById('pmActor').innerText = p.actor || '—';
        document.getElementById('pmYear').innerText = p.yearOfBirth || '—';
        document.getElementById('pmPatronus').innerText = p.patronus || '—';

        const modal = document.getElementById('personModal');
        modal.classList.remove('hidden');
        modal.style.display = 'flex';

        // cerrar con ESC
        document.addEventListener('keydown', keyListener);
    }

    function closePersonModal() {
        const modal = document.getElementById('personModal');
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.removeEventListener('keydown', keyListener);
    }

    function clickOutsidePersonModal(e) {
        if (e.target.id === 'personModal') closePersonModal();
    }

    function keyListener(e) {
        if (e.key === 'Escape') closePersonModal();
    }
</script>

@endsection
