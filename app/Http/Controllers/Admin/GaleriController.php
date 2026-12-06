<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // Menampilkan daftar galeri
    public function index(Request $request)
    {
        $search = $request->input('search');

        $galeris = Galeri::when($search, function ($query, $search) {
            $query->where('judul', 'like', '%' . $search . '%')
                ->orWhere('kategori', 'like', '%' . $search . '%');
        })
        ->orderBy('urutan')
        ->latest()
        ->paginate(5)
        ->withQueryString();

        return view('admin.galeri.index', compact('galeris', 'search'));
    }

    // Form tambah galeri
    public function create()
    {
        return view('admin.galeri.create');
    }

    // Menyimpan galeri
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $foto = $request->file('foto')->store('galeri', 'public');

        Galeri::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'urutan' => $request->urutan ?? 0,
            'status' => $request->boolean('status'),
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    // Form edit galeri
    public function edit($id_galeri)
    {
        $galeri = Galeri::findOrFail($id_galeri);

        return view('admin.galeri.edit', compact('galeri'));
    }

    // Memperbarui galeri
    public function update(Request $request, $id_galeri)
    {
        $galeri = Galeri::findOrFail($id_galeri);

        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $data = [
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan ?? 0,
            'status' => $request->boolean('status'),
        ];

        if ($request->hasFile('foto')) {
            if ($galeri->foto) {
                Storage::disk('public')->delete($galeri->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('galeri', 'public');
        }

        $galeri->update($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diperbarui!');
    }

    // Menghapus galeri
    public function destroy($id_galeri)
    {
        $galeri = Galeri::findOrFail($id_galeri);

        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus!');
    }
}
