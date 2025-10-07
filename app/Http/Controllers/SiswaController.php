<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Tampilkan semua siswa
    public function index()
    {
        $siswas = Siswa::all();
        return view('admin.murid', compact('siswas'));
    }
    public function indexPublik()
    {
        $siswas = Siswa::all();


        return view('total-murid', compact('siswas', 'gurus'));
    }

    // Form tambah siswa
    public function create()
    {
        return view('admin.murid-create');
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:siswas',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tahun_masuk' => 'required|digits:4',
        ], [
            'nisn.unique' => 'NISN sudah terdaftar, silakan gunakan yang lain.',
        ]);

        Siswa::create($request->all());

        return redirect()->route('admin.murid')->with('success', 'Murid berhasil ditambahkan');
    }


   // Form edit siswa
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('admin.murid-edit', compact('siswa'));
    }

    // Update siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nisn'          => 'required|unique:siswas,nisn,' . $id . ',id_siswa',
            'nama_siswa'    => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tahun_masuk'   => 'required|digits:4',
        ]);

        $siswa->update($request->all());

        return redirect()->route('admin.murid')->with('success', 'Murid berhasil diperbarui');
    }

    // // Hapus siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.murid')->with('success', 'Murid berhasil dihapus');
    }

}
