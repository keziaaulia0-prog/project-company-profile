@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card stat-layanan">
                <div class="stat-angka">{{ $total['layanan'] }}</div>
                <div>Total Layanan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card stat-kategori">
                <div class="stat-angka">{{ $total['kategori'] }}</div>
                <div>Kategori Layanan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card stat-artikel">
                <div class="stat-angka">{{ $total['artikel'] }}</div>
                <div>Berita</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card stat-galeri">
                <div class="stat-angka">{{ $total['galeri'] }}</div>
                <div>Foto Galeri</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><a href="{{ route('admin.layanan.index') }}" class="menu-card">Kelola Layanan</a></div>
        <div class="col-md-3"><a href="{{ route('admin.artikel.index') }}" class="menu-card">Kelola Berita</a></div>
        <div class="col-md-3"><a href="{{ route('admin.galeri.index') }}" class="menu-card">Kelola Galeri</a></div>
        <div class="col-md-3"><a href="{{ route('admin.profil.edit') }}" class="menu-card">Profil Perusahaan</a></div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Layanan Terbaru</h5>
            <a href="{{ route('admin.layanan.pdf') }}" target="_blank" class="btn btn-danger btn-sm">Cetak Laporan PDF</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Estimasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($layananTerbaru as $l)
                            <tr>
                                <td>{{ $l->nama_layanan }}</td>
                                <td>{{ $l->kategori }}</td>
                                <td>Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan }}</td>
                                <td>{{ $l->estimasi }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
