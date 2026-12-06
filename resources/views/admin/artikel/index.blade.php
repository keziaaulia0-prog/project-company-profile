@extends('admin.layout')

@section('title', 'Kelola Berita')
@section('heading', 'Kelola Berita')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <form action="{{ route('admin.artikel.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul berita">
                <button class="btn btn-secondary">Cari</button>
            </form>
            <a href="{{ route('admin.artikel.create') }}" class="btn btn-utama">+ Tambah Berita</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th width="90">Gambar</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($artikels as $a)
                            <tr>
                                <td>{{ $artikels->firstItem() + $loop->index }}</td>
                                <td>
                                    @if ($a->gambar)
                                        <img src="{{ asset($a->gambar) }}" alt="{{ $a->judul }}" class="thumb">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $a->judul }}</td>
                                <td>{{ $a->penulis }}</td>
                                <td>{{ $a->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.artikel.edit', $a) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.artikel.destroy', $a) }}" method="POST"
                                            onsubmit="return confirm('Hapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $artikels->links() }}
            </div>
        </div>
    </div>
@endsection
