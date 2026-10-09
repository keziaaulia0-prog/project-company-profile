<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Menu 1: Beranda -3 lynanan unggulan
    public function beranda()
    {
        $unggulan = Layanan::orderBy('id')->take(3)->get();
        return view('beranda', compact('unggulan'));
    }

    // Menu 2: Layanan data+gambar
    public function index(Request $request)
    {
        $kategoriList = Layanan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

       $layanans = Layanan::when($request->kategori, function ($q, $kategori) {
        $q->where('kategori', $kategori);
    })
    ->orderBy('id')
    ->paginate(6)
    ->withQueryString();

        return view('layanan.index', compact('layanans', 'kategoriList'));
    }
}
