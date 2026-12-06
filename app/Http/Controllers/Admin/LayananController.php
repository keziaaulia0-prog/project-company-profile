<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    use HandlesImageUpload;

    private function rules(bool $gambarWajib): array
    {
        return [
            'nama_layanan' => 'required|string|max:255',
            'kategori'     => 'required|string|max:100',
            'deskripsi'    => 'required|string',
            'harga'        => 'required|integer|min:0',
            'satuan'       => 'required|string|max:50',
            'estimasi'     => 'required|string|max:100',
            'gambar'       => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => ':attribute tidak boleh kurang dari :min.',
            'max'      => ':attribute terlalu panjang atau terlalu besar (maks :max).',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ];
    }

    public function index(Request $request)
    {
        $layanans = Layanan::when($request->q, function ($query, $cari) {
            $query->where('nama_layanan', 'like', "%{$cari}%");
        })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['gambar'] = $this->uploadImage($request->file('gambar'), 'layanan');

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->deleteImage($layanan->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'layanan');
        } else {
            unset($data['gambar']);   // gambar lama dipertahankan
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $this->deleteImage($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }

    // Report PDF: daftar semua layanan
    public function exportPdf()
    {
        $layanans = Layanan::orderBy('kategori')->orderBy('nama_layanan')->get();

        $pdf = Pdf::loadView('admin.layanan.pdf', compact('layanans'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'chroot'          => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('laporan-layanan.pdf');
    }
}
