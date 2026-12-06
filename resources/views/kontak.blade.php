@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="container py-5">
    <h2 class="section-title mb-4">Hubungi Kami</h2>
    <div class="row g-4">
        <div class="col-md-4"><div class="fitur-box"><div class="ikon">📍</div><h5 class="mt-2">Alamat</h5><p class="mb-0">{{ $profil->alamat }}</p></div></div>
        <div class="col-md-4"><div class="fitur-box"><div class="ikon">📞</div><h5 class="mt-2">Telepon / WhatsApp</h5><p class="mb-0">{{ $profil->telepon }}</p>@if ($profil->email)<p class="mb-0">{{ $profil->email }}</p>@endif</div></div>
        <div class="col-md-4"><div class="fitur-box"><div class="ikon">🕒</div><h5 class="mt-2">Jam Operasional</h5><p class="mb-0">{{ $profil->jam_operasional }}</p></div></div>
    </div>
</section>
@endsection
