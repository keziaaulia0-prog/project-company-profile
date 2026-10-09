@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="container py-5">
    <h2 class="section-title mb-4">Tentang Londre</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            <p>Londre Profesional adalah usaha laundry pakaian yang berdiri sejak 2007 dengan komitmen memberikan hasil cucian bersih, wangi, dan rapi dengan harga menengah atas.</p>
            <p>Kami menggunakan mesin cuci modern, deterjen berkualitas, dan tim yang berpengalaman sehingga pakaian kamu tetap awet dan nyaman dipakai.</p>
            <h5 class="mt-4">Visi</h5>
            <p>Menjadi laundry pilihan utama yang mengutamakan kebersihan, ketepatan waktu, dan kepuasan pelanggan.</p>
            <h5>Misi</h5>
            <ul>
                <li>Memberikan layanan cepat dan berkualitas.</li>
                <li>Menjaga kebersihan dan keamanan setiap pakaian.</li>
                <li>Memberikan harga yang transparan.</li>
            </ul>
        </div>
        <div class="col-lg-5">
            <div class="fitur-box">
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
