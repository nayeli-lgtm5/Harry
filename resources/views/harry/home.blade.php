@extends('harry.layouts.app')

@section('content')
<style>
    .intro {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .train {
        position: absolute;
        bottom: 8%;
        left: -40%;
        width: 60%;
        max-width: 900px;
        transform: translateX(0);
        animation: trainMove 8s linear forwards;
        filter: drop-shadow(0 12px 20px rgba(0,0,0,0.6));
    }

    @keyframes trainMove {
        from { left: -60%; transform: scale(.9); opacity: 0; }
        30% { opacity: 1; transform: scale(1); }
        to { left: 100%; transform: scale(1.05); opacity: 1; }
    }

    .smoke {
        position: absolute;
        bottom: 55%;
        left: 20%;
        width: 120px;
        height: 120px;
        background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.16), rgba(255,255,255,0.02));
        border-radius: 50%;
        filter: blur(10px);
        animation: smokeUp 4s ease-in-out infinite;
        opacity: .6;
    }
    @keyframes smokeUp {
        0% { transform: translateY(0) scale(.9); opacity:.6; }
        50% { transform: translateY(-80px) scale(1.1); opacity:.35; }
        100% { transform: translateY(-160px) scale(1.3); opacity:0; }
    }

    .intro-title {
        z-index: 20;
        text-align: center;
        color: #d4af37;
        text-shadow: 0 4px 24px rgba(0,0,0,0.6);
        transform-origin: center;
        animation: fadeUp 1.2s ease-out;
        padding: 16px;
    }
    @keyframes fadeUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .skip {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 40;
    }

    @media (max-width: 768px) {
        .train { bottom: 6%; width: 110%; }
        .smoke { left: 10%; }
        .intro-title h1 { font-size: 1.8rem; }
    }
</style>

<div class="intro">
    <button class="skip bg-[#6a0dad] text-white px-3 py-2 rounded-lg" onclick="skipIntro()">Saltar Intro</button>

    <div class="smoke" aria-hidden="true"></div>
    <div class="smoke" style="left: 30%; animation-delay: .8s;"></div>

    <div class="intro-title">
        <h1 class="text-5xl md:text-6xl font-bold mb-4">Hogwarts Express</h1>
        <p class="text-lg md:text-xl text-gray-200">Bienvenido a la galería de personajes y hechizos</p>
        <div class="mt-6 flex justify-center gap-4">
            <a href="{{ route('harry.gallery') }}" class="bg-[#6a0dad] text-white px-5 py-3 rounded-lg font-semibold">Ver Personajes</a>
            <a href="{{ route('harry.spells') }}" class="bg-[#d4af37] text-black px-5 py-3 rounded-lg font-semibold">Ver Hechizos</a>
        </div>
    </div>

<script>
    function skipIntro(){
        const train = document.getElementById('trainImg');
        train.style.animation = 'none';
        train.style.left = '110%';
        window.location.href = "{{ route('harry.gallery') }}";
    }
</script>

@endsection
