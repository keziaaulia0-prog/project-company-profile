@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="container py-5">
    <h2 class="section-title mb-4">Tentang {{ $profil->nama_usaha }}</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            @foreach (array_filter(preg_split('/\R/', $profil->tentang), fn ($p) => trim($p) !== '') as $paragraf)
                <p>{{ $paragraf }}</p>
            @endforeach

            <h5 class="mt-4">Visi</h5>
            <p>{{ $profil->visi }}</p>

            <h5>Misi</h5>
            <ul>
                @foreach (array_filter(preg_split('/\R/', $profil->misi), fn ($m) => trim($m) !== '') as $poin)
                    <li>{{ $poin }}</li>
                @endforeach
            </ul>
        </div>
        <div class="col-lg-5">
            @if ($profil->gambar)
                <div class="ratio ratio-4x3 mb-4">
                    <img src="{{ asset($profil->gambar) }}" alt="{{ $profil->nama_usaha }}"
                        class="rounded shadow-sm object-fit-cover">
                </div>
            @endif

           <div class="fitur-box h-auto">
                <h5>Proses Kerja Kami</h5>
                <ol class="mb-0">
                    <li>Pakaian diterima dan dicek</li>
                    <li>Dipisah berdasarkan warna & bahan</li>
                    <li>Dicuci dan dikeringkan</li>
                    <li>Disetrika dan dilipat/digantung rapi</li>
                    <li>Dikemas dan siap diambil/diantar ke counter</li>
                </ol>
            </div>
        </div>
    </div>
</section>
@endsection