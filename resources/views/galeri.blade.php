@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Galeri</h2>
        <p class="text-muted">Dokumentasi layanan dan hasil kerja kami.</p>
    </div>

    <div class="row g-4">
        @forelse ($galeris as $g)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-layanan h-100">
                    <img src="{{ asset($g->gambar) }}" class="card-img-top" alt="{{ $g->judul }}">
                    <div class="card-body">
                        <h6 class="card-title mb-1">{{ $g->judul }}</h6>
                        @if ($g->keterangan)
                            <small class="text-muted">{{ $g->keterangan }}</small>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada foto di galeri.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $galeris->links() }}
    </div>
</section>
@endsection
