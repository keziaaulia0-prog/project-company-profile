<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_layanan' => 'Cuci Satuan Reguler',
                'kategori'     => 'Cuci Satuan',
                'deskripsi'    => 'Cuci + kering + lipat/gantung rapi untuk pakaian harian. Pewangi premium, tanpa setrika.',
                'harga'        => 50000,
                'satuan'       => 'pcs',
                'estimasi'     => '2-3 hari',
                'gambar'       => 'images/layanan/cuci-satuan.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Satuan Express',
                'kategori'     => 'Cuci Satuan',
                'deskripsi'    => 'Butuh cepat? Pakaian bersih, wangi, dan lipat rapi selesai dalam 1 hari.',
                'harga'        => 100000,
                'satuan'       => 'pcs',
                'estimasi'     => '1 hari',
                'gambar'       => 'images/layanan/cuci-exspress.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Setrika',
                'kategori'     => 'Cuci Satuan',
                'deskripsi'    => 'Paket komplit: dicuci, dikeringkan, disetrika licin, dan dikemas rapi.',
                'harga'        => 50000,
                'satuan'       => 'pcs',
                'estimasi'     => '2-3 hari',
                'gambar'       => 'images/layanan/cuci-setrika.jpg',
            ],
            [
                'nama_layanan' => 'Setrika Saja/Pressing Only',
                'kategori'     => 'Setrika',
                'deskripsi'    => 'Punya cucian bersih tapi malas nyetrika? Serahkan ke kami, hasil licin dan rapi.',
                'harga'        => 30000,
                'satuan'       => 'pcs',
                'estimasi'     => '1-2 hari',
                'gambar'       => 'images/layanan/setrika-only.jpg',
            ],
            [
                'nama_layanan' => 'Dry Cleaning',
                'kategori'     => 'Satuan',
                'deskripsi'    => 'Perawatan khusus pakaian berbahan halus seperti sutra, wol, dan kebaya.',
                'harga'        => 40000,
                'satuan'       => 'pcs',
                'estimasi'     => '3-4 hari',
                'gambar'       => 'images/layanan/cuci-drycleaning.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Jas & Blazer',
                'kategori'     => 'Satuan',
                'deskripsi'    => 'Jas, blazer, dan setelan formal dicuci hati-hati dan dipress agar bentuk tetap sempurna.',
                'harga'        => 65000,
                'satuan'       => 'pcs',
                'estimasi'     => '3-4 hari',
                'gambar'       => 'images/layanan/cuci-jas.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Selimut & Bedcover',
                'kategori'     => 'Satuan',
                'deskripsi'    => 'Selimut, bedcover, dan sprei besar dicuci bersih, bebas tungau, dan wangi tahan lama.',
                'harga'        => 90000,
                'satuan'       => 'pcs',
                'estimasi'     => '2-3 hari',
                'gambar'       => 'images/layanan/cuci-badcover.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Sepatu',
                'kategori'     => 'Satuan',
                'deskripsi'    => 'Sepatu sneakers, kets, dan sepatu kulit dibersihkan detail sampai kinclong lagi.',
                'harga'        => 90000,
                'satuan'       => 'pasang',
                'estimasi'     => '3-4 hari',
                'gambar'       => 'images/layanan/cuci-sepatu.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Karpet',
                'kategori'     => 'Rumah Tangga',
                'deskripsi'    => 'Karpet dan permadani dibersihkan dari debu, noda, dan bau, lalu dikeringkan sempurna.',
                'harga'        => 55000,
                'satuan'       => 'm2',
                'estimasi'     => '4-5 hari',
                'gambar'       => 'images/layanan/cuci-karpet.jpg',
            ],
            [
                'nama_layanan' => 'Cuci Gorden',
                'kategori'     => 'Rumah Tangga',
                'deskripsi'    => 'Gorden dan tirai dicuci lembut agar warna tidak pudar, siap dipasang kembali.',
                'harga'        => 35000,
                'satuan'       => 'pcs',
                'estimasi'     => '3-4 hari',
                'gambar'       => 'images/layanan/cuci-hordeng.jpg',
            ],
        ];

        foreach ($data as $item) {
            Layanan::create($item);
        }
    }
}
