<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OperatorEkstrakurikulerController extends Controller
{
    public function index()
    {
        $ekskuls = Ekstrakurikuler::all();
        return view('operator.ekskul', compact('ekskuls'));
    }

    public function create()
    {
        return view('operator.ekskul-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_eskul' => 'required|string|max:255',
            'pembina' => 'required|string|max:255',
            'jadwal_latihan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('ekskul', 'public');
        }

        Ekstrakurikuler::create($data);

        return redirect()->route('operator.ekskul')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Ekstrakurikuler $ekskul)
    {
        return view('operator.ekskul.edit', compact('ekskul'));
    }

    public function update(Request $request, Ekstrakurikuler $ekskul)
    {
        $data = $request->validate([
            'nama_eskul' => 'required|string|max:255',
            'pembina' => 'required|string|max:255',
            'jadwal_latihan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('ekskul', 'public');
        }

        $ekskul->update($data);

        return redirect()->route('operator.ekskul')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Ekstrakurikuler $ekskul)
    {
        if ($ekskul->gambar) {
            Storage::disk('public')->delete($ekskul->gambar);
        }

        $ekskul->delete();

        return redirect()->route('operator.ekskul')->with('success', 'Data berhasil dihapus');
    }
}
