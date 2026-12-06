<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;

class DashboardController extends Controller
{
    public function index()
    {
        $total = [
            'layanan'  => Layanan::count(),
            'kategori' => Layanan::distinct()->count('kategori'),
            'artikel'  => Artikel::count(),
            'galeri'   => Galeri::count(),
        ];

        $layananTerbaru = Layanan::orderByDesc('id')->take(5)->get();

        return view('admin.dashboard', compact('total', 'layananTerbaru'));
    }
}
