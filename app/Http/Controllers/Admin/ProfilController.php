<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    use HandlesImageUpload;

    public function edit()
    {
        $profil = Profil::ambil();

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_usaha'      => 'required|string|max:255',
            'tagline'         => 'nullable|string|max:255',
            'tentang'         => 'required|string',
            'visi'            => 'required|string',
            'misi'            => 'required|string',
            'alamat'          => 'required|string|max:255',
            'telepon'         => 'required|string|max:30',
            'email'           => 'nullable|email|max:255',
            'jam_operasional' => 'required|string|max:255',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'max'      => ':attribute terlalu panjang atau terlalu besar (maks :max).',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ]);

        $profil = Profil::ambil();

        if ($request->hasFile('gambar')) {
            $this->deleteImage($profil->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'profil');
        } else {
            unset($data['gambar']);   // gambar lama dipertahankan
        }

        $profil->update($data);

        return redirect()->route('admin.profil.edit')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}