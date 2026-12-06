@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<section class="container py-5">
    <div class="mb-4">
        <a href="{{ route('berita.index') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-2">{{ $artikel->judul }}</h2>
            <p class="text-muted">{{ $artikel->created_at->translatedFormat('d F Y') }} &middot; {{ $artikel->penulis }}</p>

            @if ($artikel->gambar)
                <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" class="img-fluid rounded mb-4 w-100 bg-light" style="max-height: 380px; object-fit: contain;">
            @endif

            <div class="fs-6">{!! nl2br(e($artikel->isi)) !!}</div>
        </div>
    </div>
</section>
@endsection
