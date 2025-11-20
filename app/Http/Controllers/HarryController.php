<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HarryController extends Controller
{
    public function home()
    {
        return view('harry.home');
    }

    public function gallery()
    {
        return view('harry.gallery');
    }

    public function spells()
    {
        return view('harry.spells');
    }
}
