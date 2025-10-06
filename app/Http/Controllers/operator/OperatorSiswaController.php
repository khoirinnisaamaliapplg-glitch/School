<?php

namespace App\Http\Controllers\operator;

use App\Models\Siswa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class OperatorSiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        $jumlahMurid = $siswas->count(); 

        return view('admin.murid', compact('siswas', 'jumlahMurid'));
    }
}
