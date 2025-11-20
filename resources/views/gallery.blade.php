<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personajes de Harry Potter</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #0b0b0f;
        }

        .casa-card:hover {
            transform: scale(1.07);
            transition: 0.3s;
            box-shadow: 0 0 20px #d4af37;
        }
    </style>
</head>

<body class="text-white">

    <h1 class="text-center text-4xl font-bold mt-6 text-[#d4af37]">
        Hogwarts - Personajes Relevantes
    </h1>

    <!-- Menú de casas -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 p-6">

        <!-- Gryffindor -->
        <div onclick="filtrar('gryffindor')"
            class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
            <img src="https://i.imgur.com/jqR0V3b.png" class="w-full rounded" alt="Gryffindor">
            <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Gryffindor</p>
        </div>

        <!-- Slytherin -->
        <div onclick="filtrar('slytherin')"
            class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
            <img src="https://i.imgur.com/7SK2w9w.png" class="w-full rounded" alt="Slytherin">
            <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Slytherin</p>
        </div>

        <!-- Ravenclaw -->
        <div onclick="filtrar('ravenclaw')"
            class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
            <img src="https://i.imgur.com/Mt1nOcu.png" class="w-full rounded" alt="Ravenclaw">
            <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Ravenclaw</p>
        </div>

        <!-- Hufflepuff -->
        <div onclick="filtrar('hufflepuff')"
            class="casa-card p-3 rounded-xl cursor-pointer bg-[#1a1a24] border border-[#6a0dad]">
            <img src="https://i.imgur.com/iPi9Hq5.png" class="w-full rounded" alt="Hufflepuff">
            <p class="text-center text-xl mt-2 font-bold text-[#d4af37]">Hufflepuff</p>
        </div>

    </div>

    <!-- Contenedor de personajes -->
    <div id="personajes" class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6"></div>

    <script>
        const personajes = {
            gryffindor: [
                { nombre: "Harry Potter", img: "https://hp-api.herokuapp.com/images/harry.jpg" },
                { nombre: "Hermione Granger", img: "https://hp-api.herokuapp.com/images/hermione.jpeg" },
                { nombre: "Ron Weasley", img: "https://hp-api.herokuapp.com/images/ron.jpg" }
            ],
            slytherin: [
                { nombre: "Draco Malfoy", img: "https://hp-api.herokuapp.com/images/draco.jpg" },
                { nombre: "Severus Snape", img: "https://hp-api.herokuapp.com/images/snape.jpg" },
                { nombre: "Lord Voldemort", img: "https://hp-api.herokuapp.com/images/voldemort.jpg" }
            ],
            ravenclaw: [
                { nombre: "Luna Lovegood", img: "https://hp-api.herokuapp.com/images/luna.jpg" }
            ],
            hufflepuff: [
                { nombre: "Cedric Diggory", img: "https://hp-api.herokuapp.com/images/cedric.png" }
            ],
        };

        function filtrar(casa) {
            const cont = document.getElementById("personajes");
            cont.innerHTML = "";

            personajes[casa].forEach(p => {
                cont.innerHTML += `
                    <div class="bg-[#1a1a24] border border-[#6a0dad] p-4 rounded-xl text-center shadow-xl">
                        <img src="${p.img}" class="w-full rounded-lg mb-3">
                        <p class="text-xl font-bold text-[#d4af37]">${p.nombre}</p>
                    </div>
                `;
            });
        }
    </script>

</body>
</html>
