<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
            value="{{ old('judul', $artikel?->judul) }}">
        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror"
            value="{{ old('penulis', $artikel?->penulis ?? Auth::user()->name) }}">
        @error('penulis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Isi Berita</label>
        <textarea name="isi" rows="8" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel?->isi) }}</textarea>
        @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Gambar (opsional)</label>
        @if ($artikel?->gambar)
            <div class="mb-2">
                <img src="{{ asset($artikel->gambar) }}" alt="" class="thumb-lg">
                <div class="form-text">Pilih file baru hanya kalau ingin mengganti gambar.</div>
            </div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.</div>
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-utama">Simpan</button>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
</div>
