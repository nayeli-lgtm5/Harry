@extends('harry.layouts.app')

@section('content')

<style>
    .casa-card:hover { transform: scale(1.06); transition: .25s; box-shadow: 0 0 30px #d4af37; }
    /* responsive tweaks */
    @media (max-width: 640px) {
        .grid-casas { grid-template-columns: repeat(2,1fr); }
        .grid-personajes { grid-template-columns: repeat(1,1fr); }
    }
</style>

<h1 class="text-center text-3xl font-bold mt-4 text-[#d4af37]">Personajes de Hogwarts</h1>

<h2 class="text-xl text-center mt-6 text-[#6a0dad] font-semibold">Selecciona una Casa</h2>

<div class="grid grid-cols-2 md:grid-cols-4 gap-6 p-6 grid-casas">

    <div onclick="filtrar('gryffindor')" class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
        <img src="https://i.imgur.com/jqR0V3b.png" class="w-full rounded" alt="Gryffindor">
        <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Gryffindor</p>
    </div>

    <div onclick="filtrar('slytherin')" class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
        <img src="https://i.imgur.com/7SK2w9w.png" class="w-full rounded" alt="Slytherin">
        <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Slytherin</p>
    </div>

    <div onclick="filtrar('ravenclaw')" class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
        <img src="https://i.imgur.com/Mt1nOcu.png" class="w-full rounded" alt="Ravenclaw">
        <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Ravenclaw</p>
    </div>

    <div onclick="filtrar('hufflepuff')" class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
        <img src="https://i.imgur.com/iPi9Hq5.png" class="w-full rounded" alt="Hufflepuff">
        <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Hufflepuff</p>
    </div>

</div>

<div id="personajes" class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 grid-personajes"></div>

<!-- Modal: clic afuera cierra -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-70 hidden justify-center items-center p-4" onclick="cerrarModalExterior(event)">
    <div class="bg-[#1a1a24] p-6 rounded-xl border border-[#6a0dad] w-full max-w-2xl" onclick="event.stopPropagation()">
        <div class="flex justify-between items-start gap-4">
            <h2 class="text-2xl font-bold text-[#d4af37]" id="modalNombre"></h2>
            <button onclick="cerrarModal()" class="text-gray-300 bg-transparent px-3 py-1 rounded hover:text-white">X</button>
        </div>
        <img id="modalImg" class="w-full rounded-lg my-3" alt="imagen personaje">
        <p id="modalInfo" class="text-gray-300"></p>
    </div>
</div>

<script>
    // personajes con imágenes que cargan
    const personajes = {
        gryffindor: [
            { nombre: "Harry Potter", img: "https://hp-api.onrender.com/images/harry.jpg", info: "El niño que sobrevivió. Patronus: Ciervo." },
            { nombre: "Hermione Granger", img: "https://hp-api.onrender.com/images/hermione.jpeg", info: "La bruja más brillante de su edad. Patronus: Nutria." },
            { nombre: "Ron Weasley", img: "https://hp-api.onrender.com/images/ron.jpg", info: "Amigo leal y valiente." },
            { nombre: "Albus Dumbledore", img: "https://hp-api.onrender.com/images/dumbledore.jpg", info: "Director de Hogwarts y mago legendario." },
            { nombre: "Minerva McGonagall", img: "https://hp-api.onrender.com/images/mcgonagall.jpg", info: "Profesora de Transformaciones." }
        ],
        slytherin: [
            { nombre: "Draco Malfoy", img: "https://hp-api.onrender.com/images/draco.jpg", info: "Heredero de una familia poderosa." },
            { nombre: "Severus Snape", img: "https://hp-api.onrender.com/images/snape.jpg", info: "Maestro de Pociones y espía de Dumbledore." },
            { nombre: "Lord Voldemort", img: "https://hp-api.onrender.com/images/voldemort.jpg", info: "El mago tenebroso más temido." },
            { nombre: "Bellatrix Lestrange", img: "https://hp-api.onrender.com/images/bellatrix.jpg", info: "Mortífaga extremadamente leal a Voldemort." }
        ],
        ravenclaw: [
            { nombre: "Luna Lovegood", img: "https://hp-api.onrender.com/images/luna.jpg", info: "Excéntrica, creativa y muy sabia." },
            { nombre: "Cho Chang", img: "https://hp-api.onrender.com/images/cho.jpg", info: "Buscadora de Quidditch." }
        ],
        hufflepuff: [
            { nombre: "Cedric Diggory", img: "https://hp-api.onrender.com/images/cedric.png", info: "Campeón de los Tres Magos." },
            { nombre: "Nymphadora Tonks", img: "https://hp-api.onrender.com/images/tonks.jpg", info: "Aurora metamorfomaga y valiente luchadora." }
        ],
    };

    function filtrar(casa) {
        const cont = document.getElementById("personajes");
        cont.innerHTML = "";

        personajes[casa].forEach(p => {
            cont.innerHTML += `
                <div onclick="abrirModal('${escapeSingle(p.nombre)}','${p.img}','${escapeSingle(p.info)}')"
                     class="bg-[#1a1a24] border border-[#6a0dad] p-4 rounded-xl text-center shadow-xl cursor-pointer hover:scale-105 transition">
                    <img src="${p.img}" class="w-full rounded-lg mb-3" alt="${p.nombre}">
                    <p class="text-xl font-bold text-[#d4af37]">${p.nombre}</p>
                    <p class="text-sm text-gray-400 mt-1">(Toca para más información)</p>
                </div>
            `;
        });
    }

    function abrirModal(nombre, img, info) {
        document.getElementById("modalNombre").innerText = nombre;
        document.getElementById("modalImg").src = img;
        document.getElementById("modalInfo").innerText = info;

        const modal = document.getElementById("modal");
        modal.classList.remove("hidden");
        modal.classList.add("flex");
    }

    function cerrarModal() {
        const modal = document.getElementById("modal");
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }

    function cerrarModalExterior(event) {
        if (event.target.id === "modal") {
            cerrarModal();
        }
    }

    function escapeSingle(str) {
        return (str || '').replace(/'/g, "\\'");
    }

    // cargar por defecto una casa (ej: Gryffindor)
    document.addEventListener('DOMContentLoaded', () => filtrar('gryffindor'));
</script>

@endsection


