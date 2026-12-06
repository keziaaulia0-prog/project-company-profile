@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4">Cucian Bersih, Wangi, dan Rapi Tanpa Ribet</h1>
                <p class="lead mt-3">Laundry Profesional melayani cuci satuan, setrika, dry cleaning, sampai cuci sepatu dan karpet.</p>
                <a href="{{ route('layanan.index') }}" class="btn btn-light btn-lg mt-3 me-2">Lihat Layanan</a>
                <a href="{{ route('kontak') }}" class="btn btn-outline-light btn-lg mt-3">Hubungi Kami</a>
            </div>

            @if (file_exists(public_path('images/banner.jpg')))
                <div class="col-lg-5 mt-5 mt-lg-0 text-center">
                    <img src="{{ asset('images/banner.jpg') }}" alt="Londre Profesional"
                        class="img-fluid rounded-4 shadow-lg">
                </div>
            @endif
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Kenapa Pilih Kami?</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6"><div class="fitur-box"><div class="ikon">⏱️</div><h5 class="mt-2">Tepat Waktu</h5><p class="mb-0">Pengerjaan sesuai estimasi, tersedia layanan express 1 hari.</p></div></div>
        <div class="col-md-6"><div class="fitur-box"><div class="ikon">🌸</div><h5 class="mt-2">Wangi Tahan Lama</h5><p class="mb-0">Deterjen dan pewangi pilihan, aman untuk kulit dan pakaian.</p></div></div>
    </div>
</section>

<section class="container pb-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="section-title mb-0">Layanan Unggulan</h2>
        <a href="{{ route('layanan.index') }}">Lihat semua &rarr;</a>
    </div>
    <div class="row g-4">
        @foreach ($unggulan as $l)
            <div class="col-md-4">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($l->gambar) }}" class="card-img-top" alt="{{ $l->nama_layanan }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $l->nama_layanan }}</h5>
                        <p class="card-text text-muted">{{ $l->deskripsi }}</p>
                        <div class="harga">Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@if ($artikelTerbaru->count())
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="section-title mb-0">Berita Terbaru</h2>
        <a href="{{ route('berita.index') }}">Lihat semua &rarr;</a>
    </div>
    <div class="row g-4">
        @foreach ($artikelTerbaru as $a)
            <div class="col-md-4">
                <div class="card card-layanan h-100">
                    @if ($a->gambar)
                        <img src="{{ asset($a->gambar) }}" class="card-img-top" alt="{{ $a->judul }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted mb-1">{{ $a->created_at->translatedFormat('d F Y') }}</small>
                        <h5 class="card-title">{{ $a->judul }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit(strip_tags($a->isi), 110) }}</p>
                        <a href="{{ route('berita.show', $a) }}">Baca selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection