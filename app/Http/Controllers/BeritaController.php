<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class BeritaController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->paginate(6);

        return view('berita.index', compact('artikels'));
    }

    public function show(Artikel $artikel)
    {
        return view('berita.show', compact('artikel'));
    }
}
