<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\Profil;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin. Password disimpan dalam bentuk hash (bcrypt).
        User::updateOrCreate(
            ['email' => 'admin@londre.com'],
            [
                'name'     => 'Admin Londre',
                'password' => Hash::make('admin12345'),
            ]
        );

        // Data awal hanya diisi kalau tabelnya masih kosong (aman dijalankan berulang)
        if (Layanan::count() === 0) {
            $this->call(LayananSeeder::class);
        }

        Profil::ambil();

        if (Artikel::count() === 0) {
            $this->call(ArtikelSeeder::class);
        }

        if (Galeri::count() === 0) {
            $this->call(GaleriSeeder::class);
        }
    }
}
