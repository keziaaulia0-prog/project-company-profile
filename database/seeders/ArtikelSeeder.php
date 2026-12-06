<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul'   => 'Tips Merawat Pakaian Agar Awet dan Tidak Cepat Pudar',
                'penulis' => 'Admin Londre',
                'gambar'  => 'images/layanan/cuci-satuan.jpg',
                'isi'     => "Pakaian yang dirawat dengan benar bisa bertahan jauh lebih lama. Pisahkan pakaian putih dan berwarna sebelum dicuci agar warna tidak saling luntur.\n\nBalik pakaian sebelum dicuci, terutama kaos bergambar dan pakaian berwarna gelap. Hindari deterjen berlebihan karena sisa sabun bisa membuat kain kaku dan cepat kusam.\n\nKeringkan pakaian di tempat teduh dengan sirkulasi udara yang baik. 
                              Paparan matahari langsung terlalu lama dapat membuat warna memudar.",
            ],
            [
                'judul'   => 'Cara Mencuci Sepatu Sneakers yang Benar',
                'penulis' => 'Admin Londre',
                'gambar'  => 'images/layanan/cuci-sepatu.jpg',
                'isi'     => "Lepas tali dan insole sepatu, lalu bersihkan debu dengan sikat halus. Gunakan sabun lembut dan air dingin, jangan memakai air panas karena dapat merusak lem sepatu.\n\nSikat bagian sol dan upper secara bergantian dengan lembut. Bilas sampai bersih, lalu keringkan dengan cara diangin-anginkan, bukan dijemur langsung di bawah terik matahari.
                            \n\nKalau noda membandel atau bahan sepatu kulit, serahkan ke layanan Cuci Sepatu kami agar hasilnya maksimal.",
            ],
            [
                'judul'   => 'Kenapa Dry Cleaning Cocok untuk Pakaian Berbahan Halus?',
                'penulis' => 'Admin Londre',
                'gambar'  => 'images/layanan/cuci-drycleaning.jpg',
                'isi'     => "Pakaian berbahan sutra, wol, dan kebaya mudah rusak kalau dicuci biasa. Dry cleaning memakai cairan pelarut khusus sehingga serat kain tidak menyusut dan bentuk pakaian tetap terjaga.\n\nProses ini juga efektif mengangkat noda minyak yang sulit hilang dengan air. 
                            Hasilnya pakaian bersih, wangi, dan tetap rapi tanpa merusak detail seperti payet atau bordir.",
            ],
        ];

        foreach ($data as $item) {
            Artikel::create($item);
        }
    }
}
