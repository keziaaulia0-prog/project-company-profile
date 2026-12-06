<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    use HandlesImageUpload;

    private function rules(): array
    {
        return [
            'judul'   => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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

    public function index(Request $request)
    {
        $artikels = Artikel::when($request->q, function ($query, $cari) {
            $query->where('judul', 'like', "%{$cari}%");
        })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->deleteImage($artikel->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        $this->deleteImage($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Berita berhasil dihapus.');
    }
}
