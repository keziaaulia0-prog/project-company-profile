@extends('admin.layout')

@section('title', 'Profil Perusahaan')
@section('heading', 'Profil Perusahaan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Usaha</label>
                        <input type="text" name="nama_usaha" class="form-control @error('nama_usaha') is-invalid @enderror"
                            value="{{ old('nama_usaha', $profil->nama_usaha) }}">
                        @error('nama_usaha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tagline (opsional)</label>
                        <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror"
                            value="{{ old('tagline', $profil->tagline) }}">
                        @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Tentang Kami</label>
                        <textarea name="tentang" rows="5" class="form-control @error('tentang') is-invalid @enderror">{{ old('tentang', $profil->tentang) }}</textarea>
                        <div class="form-text">Satu paragraf per baris.</div>
                        @error('tentang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Visi</label>
                        <textarea name="visi" rows="4" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi) }}</textarea>
                        @error('visi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Misi</label>
                        <textarea name="misi" rows="4" class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi) }}</textarea>
                        <div class="form-text">Satu poin per baris.</div>
                        @error('misi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Gambar "Tentang Kami" (opsional)</label>
                        @if ($profil->gambar)
                            <div class="mb-2">
                                <img src="{{ asset($profil->gambar) }}" alt="" class="thumb-lg">
                                <div class="form-text">Pilih file baru hanya kalau ingin mengganti gambar.</div>
                            </div>
                        @endif
                        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                        <div class="form-text">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.</div>
                        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                            value="{{ old('alamat', $profil->alamat) }}">
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Telepon / WhatsApp</label>
                        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror"
                            value="{{ old('telepon', $profil->telepon) }}">
                        @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Email (opsional)</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $profil->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="jam_operasional" class="form-control @error('jam_operasional') is-invalid @enderror"
                            value="{{ old('jam_operasional', $profil->jam_operasional) }}">
                        @error('jam_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection