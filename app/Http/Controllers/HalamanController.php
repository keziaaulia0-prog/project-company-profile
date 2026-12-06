<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Profil;

class HalamanController extends Controller
{
    public function tentang()
    {
        $profil = Profil::ambil();

        return view('tentang', compact('profil'));
    }

    public function kontak()
    {
        $profil = Profil::ambil();

        return view('kontak', compact('profil'));
    }

    public function galeri()
    {
        $galeris = Galeri::latest()->paginate(12);

        return view('galeri', compact('galeris'));
    }
}
