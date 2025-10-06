<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Guru;
use App\Models\Ekstrakurikuler;

class DashboardController extends Controller
{
  public function index()
{
    // Ambil data profil sekolah (misal hanya 1 row)
    $profil = \App\Models\Profil::first();

    // Data guru dan murid
    $gurus = \App\Models\Guru::all();
    $siswas = \App\Models\Siswa::all();
    $jumlahGuru = $gurus->count();
    $jumlahMurid = $siswas->count();

    // Data ekstrakurikuler
    $ekskuls = \App\Models\Ekstrakurikuler::all();
    $jumlahEkskul = $ekskuls->count();

    // Data berita dan galeri
    $beritas = \App\Models\Berita::orderBy('tanggal', 'desc')->take(6)->get();
    $galeris = \App\Models\Galeri::orderBy('tanggal', 'desc')->take(8)->get();

    return view('admin.homeadmin', compact(
        'profil', 
        'gurus', 
        'siswas', 
        'jumlahGuru',
        'jumlahMurid',
        'jumlahEkskul',
        'beritas', 
        'galeris'
    ));
}


public function indexoperator()
{
    $profil = \App\Models\Profil::first(); 
    $gurus = \App\Models\Guru::count();
    $siswas = \App\Models\Siswa::count();
    $beritas = \App\Models\Berita::orderBy('tanggal', 'desc')->take(6)->get();
    $galeris = \App\Models\Galeri::orderBy('tanggal', 'desc')->take(8)->get();
    $ekskuls = \App\Models\Ekstrakurikuler::all();
    $jumlahEkskul = $ekskuls->count();

    return view('operator.home', compact('profil', 'gurus', 'siswas', 'beritas', 'galeris','jumlahEkskul'));
}


}
