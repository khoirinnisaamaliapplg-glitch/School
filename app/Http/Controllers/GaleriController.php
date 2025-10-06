<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::all();
        return view('admin.galeri', compact('galeris'));
    } 
    public function indexPublik()
    {
        $galeris = Galeri::all(); 
        return view('galeri', compact('galeris')); 
    }

    public function create()
    {
        return view('admin.galeri-create');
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

        return redirect()->route('admin.galeri')->with('success', 'Galeri berhasil ditambahkan!');
    }

   public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeri-edit', compact('galeri'));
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

    return redirect()->route('admin.galeri')->with('success', 'Galeri berhasil diperbarui!');
}


public function destroy($id)
{
    $galeri = Galeri::findOrFail($id);

    if (!empty($galeri->file)) {
        $path = public_path($galeri->file);

        if (file_exists($path)) {
            unlink($path);
        }
    }

    $galeri->delete();

    return redirect()->route('admin.galeri')->with('success', 'Galeri berhasil dihapus!');
}

}
