@extends('admin.layout')

@section('title', 'Kelola Galeri')
@section('heading', 'Kelola Galeri')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Foto Galeri</h5>
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-utama">+ Tambah Foto</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th width="110">Foto</th>
                            <th>Judul</th>
                            <th>Keterangan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galeris as $g)
                            <tr>
                                <td>{{ $galeris->firstItem() + $loop->index }}</td>
                                <td><img src="{{ asset($g->gambar) }}" alt="{{ $g->judul }}" class="thumb"></td>
                                <td>{{ $g->judul }}</td>
                                <td>{{ $g->keterangan ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.galeri.edit', $g) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.galeri.destroy', $g) }}" method="POST"
                                            onsubmit="return confirm('Hapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada foto.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $galeris->links() }}
            </div>
        </div>
    </div>
@endsection
