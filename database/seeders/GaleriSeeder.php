<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['judul' => 'Cuci Satuan',         'keterangan' => 'Pakaian harian bersih, wangi, dan rapi.',          'gambar' => 'images/layanan/cuci-satuan.jpg'],
            ['judul' => 'Cuci Setrika',        'keterangan' => 'Dicuci, dikeringkan, dan disetrika licin.',        'gambar' => 'images/layanan/cuci-setrika.jpg'],
            ['judul' => 'Dry Cleaning',        'keterangan' => 'Perawatan khusus pakaian berbahan halus.',         'gambar' => 'images/layanan/cuci-drycleaning.jpg'],
            ['judul' => 'Cuci Jas & Blazer',   'keterangan' => 'Jas dan blazer tetap rapi seperti baru.',          'gambar' => 'images/layanan/cuci-jas.jpg'],
            ['judul' => 'Cuci Sepatu',         'keterangan' => 'Sepatu kinclong kembali.',                         'gambar' => 'images/layanan/cuci-sepatu.jpg'],
            ['judul' => 'Cuci Karpet',         'keterangan' => 'Karpet bebas debu, noda, dan bau.',                'gambar' => 'images/layanan/cuci-karpet.jpg'],
        ];

        foreach ($data as $item) {
            Galeri::create($item);
        }
    }
}
