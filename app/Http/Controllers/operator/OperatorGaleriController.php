<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

class OperatorGaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::all();
        return view('operator.galeri', compact('galeris'));
    }

    public function create()
    {
        return view('operator.galeri-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'keterangan' => 'required',
            'file' => 'required|mimes:jpg,jpeg,png,mp4|max:20480',
            'kategori' => 'required|in:Foto,Video',
            'tanggal' => 'required|date',
        ]);

        $fileName = time() . '.' . $request->file->extension();
        $request->file->move(public_path('uploads/galeri'), $fileName);

        Galeri::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'file' => 'uploads/galeri/' . $fileName,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('operator.galeri')->with('success', 'Galeri berhasil ditambahkan!');
    }

   public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('operator.galeri-edit', compact('galeri'));
    }

    public function update(Request $request, $id)
{
    $galeri = Galeri::findOrFail($id);

    $request->validate([
        'judul' => 'required',
        'keterangan' => 'required',
        'kategori' => 'required|in:Foto,Video',
        'tanggal' => 'required|date',
    ]);

    $data = $request->only(['judul', 'keterangan', 'kategori', 'tanggal']);

    if ($request->hasFile('file')) {
        $fileName = time() . '.' . $request->file->extension();
        $request->file->move(public_path('uploads/galeri'), $fileName);
        $data['file'] = 'uploads/galeri/' . $fileName;
    }

    $galeri->update($data);

    return redirect()->route('operator.galeri')->with('success', 'Galeri berhasil diperbarui!');
}


    public function destroy(Galeri $galeri)
    {
        if (file_exists(public_path($galeri->file))) {
            unlink(public_path($galeri->file));
        }

        $galeri->delete();

        return redirect()->route('operator.galeri')->with('success', 'Galeri berhasil dihapus!');
    }
}
