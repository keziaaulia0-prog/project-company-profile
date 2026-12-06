<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;

trait HandlesImageUpload
{
    /**
     * Simpan gambar ke public/images/{folder} dan kembalikan path relatifnya
     * (contoh: images/layanan/abc123.jpg), sama seperti format data layanan yang sudah ada.
     */
    protected function uploadImage(UploadedFile $file, string $folder): string
    {
        $name = $file->hashName();
        $file->move(public_path("images/{$folder}"), $name);

        return "images/{$folder}/{$name}";
    }

    /**
     * Hapus file gambar lama. Hanya file di dalam public/images yang boleh dihapus.
     */
    protected function deleteImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'images/') || str_contains($path, '..')) {
            return;
        }

        $full = public_path($path);

        if (is_file($full)) {
            @unlink($full);
        }
    }
}
