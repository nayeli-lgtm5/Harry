@extends('harry.layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-center text-[#d4af37] mb-4">Hechizos</h1>
<p class="text-center text-gray-300 mb-6">Listado de hechizos obtenido.</p>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($spells as $s)
        <div class="bg-[#1a1a24] p-4 rounded-xl border border-[#6a0dad] shadow">
            <h3 class="text-xl font-bold text-[#d4af37]">{{ $s['name'] }}</h3>
            <p class="text-gray-300 mt-2">{{ $s['explain_es'] }}</p>
            @if(!empty($s['type']))
                <p class="text-sm text-gray-400 mt-1">Tipo: {{ $s['type'] }}</p>
            @endif
        </div>
    @endforeach
</div>

@endsection
