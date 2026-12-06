<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    use HandlesImageUpload;

    private function rules(bool $gambarWajib): array
    {
        return [
            'judul'      => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'gambar'     => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang atau terlalu besar (maks :max).',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ];
    }

    public function index()
    {
        $galeris = Galeri::orderByDesc('id')->paginate(12);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['gambar'] = $this->uploadImage($request->file('gambar'), 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->deleteImage($galeri->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'galeri');
        } else {
            unset($data['gambar']);
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->deleteImage($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
