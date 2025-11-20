<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HarryController extends Controller
{
    // Home no necesita datos complejos
    public function home()
    {
        return view('harry.home');
    }

    // Consume la API real y pasa personajes con imagen
    public function personajes(Request $request)
    {
        // Llamada a la API pública
        $resp = Http::get('https://hp-api.onrender.com/api/characters');

        $all = $resp->successful() ? $resp->json() : [];

        // Filtrar: sólo personajes con image no vacía y https
        $withImage = array_filter($all, function($p){
            return !empty($p['image']) && str_starts_with($p['image'], 'http');
        });

        // Opcional: lista de personajes "relevantes" (si quieres limitar)
        $relevantes = [
            'Harry Potter','Hermione Granger','Ron Weasley',
            'Albus Dumbledore','Minerva McGonagall',
            'Severus Snape','Draco Malfoy','Lord Voldemort',
            'Luna Lovegood','Cedric Diggory','Nymphadora Tonks','Bellatrix Lestrange'
        ];

        // Ordenar y filtrar por relevantes si existen
        $selected = [];
        foreach ($withImage as $p) {
            if (in_array($p['name'], $relevantes)) {
                $selected[] = $p;
            }
        }

        // Si por alguna razón no hay suficientes relevantes, completa con otros con imagen
        if (count($selected) < 12) {
            foreach ($withImage as $p) {
                if (!in_array($p, $selected)) $selected[] = $p;
                if (count($selected) >= 12) break;
            }
        }

        // Pasamos al view
        return view('harry.personajes', [
            'personajes' => array_values($selected)
        ]);
    }

    // Consume hechizos de la API
    public function hechizos()
    {
        $resp = Http::get('https://hp-api.onrender.com/api/spells');
        $spells = $resp->successful() ? $resp->json() : [];

        // Mapa de traducciones cortas al español (para los hechizos más comunes)
        $traducciones = [
            'Expelliarmus' => 'Desarma al oponente (hace que la varita salga volando).',
            'Lumos' => 'Ilumina la punta de la varita (como una linterna).',
            'Wingardium Leviosa' => 'Hace levitar objetos.',
            'Expecto Patronum' => 'Convoca un Patronus que repele Dementores.',
            'Avada Kedavra' => 'Maldición asesina (fatal).',
            'Stupefy' => 'Aturde al objetivo temporalmente.',
        ];

        // Añadir explicación en Español cuando se conozca
        foreach ($spells as &$s) {
            $name = $s['name'] ?? '';
            $s['explain_es'] = $traducciones[$name] ?? ($s['description'] ?? '');
        }

        return view('harry.hechizos', compact('spells'));
    }
}
