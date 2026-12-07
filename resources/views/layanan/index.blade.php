@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<section class="container py-5">
    <div class="text-center mb-4">
        <h2 class="section-title">Daftar Layanan Kami</h2>
        <p class="text-muted">Pilih layanan sesuai kebutuhan cucianmu.</p>
    </div>

    {{-- Filter kategori --}}
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <a href="{{ route('layanan.index') }}"
           class="btn btn-sm {{ request('kategori') ? 'btn-outline-primary' : 'btn-utama' }}">Semua</a>
        @foreach ($kategoriList as $kat)
            <a href="{{ route('layanan.index', ['kategori' => $kat]) }}"
               class="btn btn-sm {{ request('kategori') === $kat ? 'btn-utama' : 'btn-outline-primary' }}">{{ $kat }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($layanans as $l)
            <div class="col-sm-6 col-lg-4">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($l->gambar) }}" class="card-img-top" alt="{{ $l->nama_layanan }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-kategori align-self-start mb-2">{{ $l->kategori }}</span>
                        <h5 class="card-title">{{ $l->nama_layanan }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ $l->deskripsi }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="harga">Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan }}</span>
                            <small class="text-muted">⏱ {{ $l->estimasi }}</small>
                        </div>
                        <a href="{{ route('layanan.show', $l) }}" class="btn btn-utama w-100 mt-3">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada data layanan!.</p>
        @endforelse
    </div>
        <div class="d-flex justify-content-center mt-5">
        {{ $layanans->links() }}
    </div>
</section>
@endsection