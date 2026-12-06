<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control @error('nama_layanan') is-invalid @enderror"
            value="{{ old('nama_layanan', $layanan?->nama_layanan) }}">
        @error('nama_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
            value="{{ old('kategori', $layanan?->kategori) }}" placeholder="Contoh: Cuci Satuan">
        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $layanan?->deskripsi) }}</textarea>
        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" min="0" name="harga" class="form-control @error('harga') is-invalid @enderror"
            value="{{ old('harga', $layanan?->harga) }}">
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
            value="{{ old('satuan', $layanan?->satuan) }}" placeholder="kg / pcs / m2 / pasang">
        @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Estimasi</label>
        <input type="text" name="estimasi" class="form-control @error('estimasi') is-invalid @enderror"
            value="{{ old('estimasi', $layanan?->estimasi) }}" placeholder="Contoh: 2-3 hari">
        @error('estimasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Gambar</label>
        @if ($layanan?->gambar)
            <div class="mb-2">
                <img src="{{ asset($layanan->gambar) }}" alt="" class="thumb-lg">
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
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Batal</a>
</div>
