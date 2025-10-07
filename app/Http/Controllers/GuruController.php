<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Tampilkan semua guru
    public function index()
    {
        $gurus = Guru::all();
        return view('admin.guru', compact('gurus'));
    }

    // Form tambah guru
    public function create()
    {
        return view('admin.guru-create');
    }

    // Simpan guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_guru' => 'required',
            'nip'       => 'required|unique:gurus',
            'mapel'     => 'required',
            'foto'      => 'required|image|mimes:jpg,png,jpeg|max:2048'
        ], [
            'nip.unique' => 'NIP sudah terdaftar, silakan gunakan yang lain.',
        ]);

        // Simpan foto
        $path = $request->file('foto')->store('foto_guru', 'public');

        Guru::create([
            'nama_guru' => $request->nama_guru,
            'nip'       => $request->nip,
            'mapel'     => $request->mapel,
            'foto'      => $path
        ]);

        return redirect()->route('admin.guru')->with('success', 'Guru berhasil ditambahkan');
    }

    // Form edit guru
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru-edit', compact('guru'));
    }

    // Update data guru
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama_guru' => 'required',
            'nip'       => 'required|unique:gurus,nip,' . $id . ',id_guru',
            'mapel'     => 'required',
            'foto'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->only(['nama_guru', 'nip', 'mapel']);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto_guru', 'public');
            $data['foto'] = $path;
        }

        $guru->update($data);

        return redirect()->route('admin.guru')->with('success', 'Guru berhasil diperbarui');
    }

    // Hapus guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('admin.guru')->with('success', 'Guru berhasil dihapus');
    }
}
