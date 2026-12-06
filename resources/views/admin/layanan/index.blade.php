@extends('admin.layout')

@section('title', 'Kelola Layanan')
@section('heading', 'Kelola Layanan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <form action="{{ route('admin.layanan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama layanan">
                <button class="btn btn-secondary">Cari</button>
            </form>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.layanan.pdf') }}" target="_blank" class="btn btn-danger">Cetak PDF</a>
                <a href="{{ route('admin.layanan.create') }}" class="btn btn-utama">+ Tambah Layanan</a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th width="90">Gambar</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Estimasi</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($layanans as $l)
                            <tr>
                                <td>{{ $layanans->firstItem() + $loop->index }}</td>
                                <td><img src="{{ asset($l->gambar) }}" alt="{{ $l->nama_layanan }}" class="thumb"></td>
                                <td>{{ $l->nama_layanan }}</td>
                                <td>{{ $l->kategori }}</td>
                                <td>Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan }}</td>
                                <td>{{ $l->estimasi }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.layanan.edit', $l) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.layanan.destroy', $l) }}" method="POST"
                                            onsubmit="return confirm('Hapus layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada data layanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $layanans->links() }}
            </div>
        </div>
    </div>
@endsection
