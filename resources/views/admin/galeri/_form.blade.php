<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
            value="{{ old('judul', $galeri?->judul) }}">
        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Keterangan (opsional)</label>
        <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $galeri?->keterangan) }}</textarea>
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Foto</label>
        @if ($galeri?->gambar)
            <div class="mb-2">
                <img src="{{ asset($galeri->gambar) }}" alt="" class="thumb-lg">
                <div class="form-text">Pilih file baru hanya kalau ingin mengganti foto.</div>
            </div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.</div>
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-utama">Simpan</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
</div>
