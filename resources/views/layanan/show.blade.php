@extends('layouts.app')

@section('title', $layanan->nama_layanan)

@section('content')
<section class="container py-5">
    <div class="mb-4">
        <a href="{{ route('layanan.index') }}" class="btn btn-secondary">&larr; Kembali ke Layanan</a>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="ratio ratio-4x3">
                <img src="{{ asset($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}"
                    class="rounded shadow-sm object-fit-cover">
            </div>
        </div>

        <div class="col-md-6">
            <span class="badge badge-kategori mb-2">{{ $layanan->kategori }}</span>
            <h2 class="fw-bold">{{ $layanan->nama_layanan }}</h2>
            <p class="text-muted fs-5">{{ $layanan->deskripsi }}</p>

            <div class="fitur-box h-auto mb-4">
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="text-muted">Harga</span>
                    <span class="harga">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="text-muted">Satuan</span>
                    <span class="fw-semibold">per {{ $layanan->satuan }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Estimasi pengerjaan</span>
                    <span class="fw-semibold">⏱ {{ $layanan->estimasi }}</span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-success btn-lg">Pesan via WhatsApp</a>
                <a href="{{ route('kontak') }}" class="btn btn-outline-secondary btn-lg">Hubungi Kami</a>
            </div>
        </div>
    </div>

    @if ($lainnya->count())
        <div class="mt-5 pt-3">
            <h4 class="section-title mb-4">Layanan Lainnya di Kategori Ini</h4>
            <div class="row g-4">
                @foreach ($lainnya as $l)
                    <div class="col-sm-6 col-lg-4">
                        <div class="card card-layanan h-100">
                            <img src="{{ asset($l->gambar) }}" class="card-img-top" alt="{{ $l->nama_layanan }}">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $l->nama_layanan }}</h5>
                                <div class="harga mb-3">Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan }}</div>
                                <a href="{{ route('layanan.show', $l) }}" class="btn btn-utama w-100 mt-auto">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection