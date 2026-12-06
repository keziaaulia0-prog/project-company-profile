@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Berita & Tips</h2>
        <p class="text-muted">Informasi dan tips perawatan pakaian dari Londre.</p>
    </div>

    <div class="row g-4">
        @forelse ($artikels as $a)
            <div class="col-sm-6 col-lg-4">
                <div class="card card-layanan h-100">
                    @if ($a->gambar)
                        <img src="{{ asset($a->gambar) }}" class="card-img-top" alt="{{ $a->judul }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted mb-1">{{ $a->created_at->translatedFormat('d F Y') }} &middot; {{ $a->penulis }}</small>
                        <h5 class="card-title">{{ $a->judul }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit(strip_tags($a->isi), 120) }}</p>
                        <a href="{{ route('berita.show', $a) }}">Baca selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada berita.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $artikels->links() }}
    </div>
</section>
@endsection
