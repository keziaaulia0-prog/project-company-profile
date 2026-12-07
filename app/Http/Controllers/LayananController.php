<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Layanan;
use App\Models\Profil;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    //Beranda - 3 layanan unggulan + 3 berita terbaru
    public function beranda()
    {
        $unggulan = Layanan::orderBy('id')->take(3)->get();
        $artikelTerbaru = Artikel::latest()->take(3)->get();

        return view('beranda', compact('unggulan', 'artikelTerbaru'));
    }

    // Layanan data + gambar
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

    // Detail layanan
    public function show(Layanan $layanan)
    {
        // layanan lain di kategori yang sama
        $lainnya = Layanan::where('kategori', $layanan->kategori)
            ->where('id', '!=', $layanan->id)
            ->orderBy('id')
            ->take(3)
            ->get();

        // link WhatsApp dari nomor telepon di Profil Perusahaan (0821... -> 62821...)
        $nomor = preg_replace('/\D/', '', Profil::ambil()->telepon);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        $pesan = "Halo Londre Profesional, saya ingin memesan layanan {$layanan->nama_layanan}.";
        $whatsapp = "https://wa.me/{$nomor}?text=" . rawurlencode($pesan);

        return view('layanan.show', compact('layanan', 'lainnya', 'whatsapp'));
    }
}