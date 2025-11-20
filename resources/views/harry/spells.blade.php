@extends('harry.layouts.app')

@section('content')

<style>
    .hechizo-card { background: #1a1a24; border: 1px solid #6a0dad; padding: 20px; border-radius: 12px; }
    .cast-btn {
        background: linear-gradient(90deg,#6a0dad,#8f3bd9);
        color: white;
        padding: .6rem 1rem;
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(106,13,173,0.15);
        border: none;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    .glow { box-shadow: 0 0 24px #d4af37, 0 0 48px rgba(214,175,55,0.45); transition: box-shadow .45s ease; }
    .ripple { position: absolute; border-radius: 50%; transform: scale(0); animation: ripple 700ms linear; background: rgba(212,175,55,0.25); }
    @keyframes ripple { to { transform: scale(4); opacity: 0; } }
</style>

<h1 class="text-center text-3xl font-bold text-[#d4af37]">Hechizos con Efectos</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
    <div class="hechizo-card">
        <h3 class="text-[#d4af37] text-xl font-bold">✨ Expelliarmus</h3>
        <p class="text-gray-300 mt-2">Desarma al oponente; útil para quitar la varita del adversario.</p>
        <div class="mt-4">
            <button class="cast-btn" onclick="castSpell(event, this, 'Expelliarmus')">Lanzar Expelliarmus</button>
        </div>
    </div>

    <div class="hechizo-card">
        <h3 class="text-[#d4af37] text-xl font-bold">✨ Lumos</h3>
        <p class="text-gray-300 mt-2">Ilumina la punta de la varita, perfecto para lugares oscuros.</p>
        <div class="mt-4">
            <button class="cast-btn" onclick="castSpell(event, this, 'Lumos')">Lanzar Lumos</button>
        </div>
    </div>

    <div class="hechizo-card">
        <h3 class="text-[#d4af37] text-xl font-bold">✨ Wingardium Leviosa</h3>
        <p class="text-gray-300 mt-2">Hace levitar objetos suavemente.</p>
        <div class="mt-4">
            <button class="cast-btn" onclick="castSpell(event, this, 'Wingardium Leviosa')">Lanzar Wingardium</button>
        </div>
    </div>
</div>

<!-- área para los efectos -->
<div id="spellEffect" style="pointer-events:none; position: fixed; inset:0; z-index:60;"></div>

<script>
    function castSpell(ev, btn, name) {
        // Ripple
        const rect = btn.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        const size = Math.max(rect.width, rect.height);
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = (ev.clientX - rect.left - size/2) + 'px';
        ripple.style.top = (ev.clientY - rect.top - size/2) + 'px';
        btn.appendChild(ripple);
        setTimeout(()=> ripple.remove(), 800);

        // Glow
        btn.classList.add('glow');
        setTimeout(()=> btn.classList.remove('glow'), 700);

        // Destello central
        const effectArea = document.getElementById('spellEffect');
        const el = document.createElement('div');
        el.style.position = 'absolute';
        el.style.left = (rect.left + rect.width/2) + 'px';
        el.style.top = (rect.top + rect.height/2) + 'px';
        el.style.width = el.style.height = '220px';
        el.style.marginLeft = '-110px';
        el.style.marginTop = '-110px';
        el.style.borderRadius = '50%';
        el.style.background = 'radial-gradient(circle, rgba(212,175,55,0.18) 0%, rgba(106,13,173,0.06) 40%, rgba(10,8,12,0) 70%)';
        el.style.filter = 'blur(8px)';
        el.style.opacity = '0';
        el.style.transform = 'scale(.6)';
        el.style.transition = 'opacity .35s ease, transform .6s cubic-bezier(.2,.9,.3,1)';
        effectArea.appendChild(el);

        requestAnimationFrame(()=> {
            el.style.opacity = '1';
            el.style.transform = 'scale(1.05)';
        });

        setTimeout(()=>{
            el.style.opacity = '0';
            el.style.transform = 'scale(1.6)';
            setTimeout(()=> el.remove(), 600);
        }, 350);

        showToast(`Has lanzado: ${name}`);
    }

    function showToast(msg) {
        const t = document.createElement('div');
        t.textContent = msg;
        t.style.position = 'fixed';
        t.style.right = '20px';
        t.style.bottom = '20px';
        t.style.background = 'rgba(0,0,0,0.65)';
        t.style.color = 'white';
        t.style.padding = '10px 14px';
        t.style.borderRadius = '10px';
        t.style.border = '1px solid rgba(214,175,55,0.12)';
        t.style.zIndex = 120;
        document.body.appendChild(t);
        setTimeout(()=> t.remove(), 1400);
    }
</script>

@endsection
