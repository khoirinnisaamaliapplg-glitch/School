<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
     public function profil()
    {
        $profil = Profil::first(); 
        return view('profil', compact('profil'));
    }
   public function index()
    {
        $profil = Profil::first(); 
        return view('admin.profil-sekolah', compact('profil'));
    }

    public function create()
    {
        return view('admin.profil-create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('foto_sekolah')) {
            $data['foto_sekolah'] = $request->file('foto_sekolah')->store('foto_sekolah', 'public');
        }
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }
        if ($request->hasFile('foto_kepala_sekolah')) {
            $data['foto_kepala_sekolah'] = $request->file('foto_kepala', 'public');
        }

        Profil::create($data);

        return redirect()->route('admin.profil-create')->with('success', 'Profil berhasil ditambahkan');
    }

    public function edit($id)
    {
        $profil = Profil::findOrFail($id);
        return view('admin.profil-edit', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $profil = Profil::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto_sekolah')) {
            $data['foto_sekolah'] = $request->file('foto_sekolah')->store('foto_sekolah', 'public');
        }
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }
        if ($request->hasFile('foto_kepala_sekolah')) {
            $data['foto_kepala_sekolah'] = $request->file('foto_kepala_sekolah')->store('foto_kepala', 'public');
        }

        $profil->update($data);

        return redirect()->route('admin.profil')->with('success', 'Profil berhasil diperbarui');
    }

    public function destroy($id)
    {
        $profil = Profil::findOrFail($id);
        $profil->delete();
        return redirect()->route('admin.profil')->with('success', 'Profil berhasil dihapus');
    }
}
