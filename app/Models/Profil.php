<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profils';

    protected $fillable = [
        'nama_usaha',
        'tagline',
        'tentang',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
        'jam_operasional',
        'gambar',
    ];

    /**
     * Profil perusahaan hanya satu baris.
     * Kalau belum ada, dibuat otomatis dari data awal di bawah ini.
     */
    public static function ambil(): self
    {
        return static::first() ?? static::create([
            'nama_usaha'      => 'Londre Profesional',
            'tagline'         => 'Bersih, Wangi, Rapi.',
            'tentang'         => "Londre Profesional adalah usaha laundry pakaian yang berdiri sejak 2007 dengan komitmen memberikan hasil cucian bersih, wangi, dan rapi dengan harga menengah atas.\nKami menggunakan mesin cuci modern, deterjen berkualitas, dan tim yang berpengalaman sehingga pakaian kamu tetap awet dan nyaman dipakai.",
            'visi'            => 'Menjadi laundry pilihan utama yang mengutamakan kebersihan, ketepatan waktu, dan kepuasan pelanggan.',
            'misi'            => "Memberikan layanan cepat dan berkualitas.\nMenjaga kebersihan dan keamanan setiap pakaian.\nMemberikan harga yang transparan.",
            'alamat'          => 'Jl. Aria Barat No. 123, Ciputat, Tangerang Selatan, Banten',
            'telepon'         => '0821-3456-7890',
            'email'           => null,
            'jam_operasional' => 'Senin-Sabtu, 09.00 - 17.00 WIB',
        ]);
    }
}