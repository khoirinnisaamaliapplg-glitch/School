<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profil;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Berita;
use App\Models\Ekstrakurikuler;
use App\Models\Galeri;

class HomeController extends Controller
{
    public function index()
    {
        $profil = Profil::first();       // Ambil profil sekolah
        $gurus = Guru::all();            // Semua guru
        $siswas = Siswa::all();          // Semua siswa
        $beritas = Berita::latest()->take(6)->get();  // Berita terbaru
        $galeris = Galeri::latest()->take(8)->get();  // Galeri terbaru
        $ekskuls = Ekstrakurikuler::all();           // Semua ekstrakurikuler

        return view('home', compact('profil','gurus','siswas','beritas','galeris','ekskuls'));
    }
     public function totalMurid()
    {
        $siswas = Siswa::all(); // ambil semua siswa
        return view('total-murid', compact('siswas'));
    }

    public function totalGuru()
    {
        $gurus = Guru::all(); // ambil semua guru
        return view('total-guru', compact('gurus'));
    }
}
