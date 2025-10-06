<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profil;

class OperatorProfilController extends Controller
{
    //
    public function index()
    {
        $profil = Profil::first(); // hanya ada 1 profil
        return view('operator.profil-sekolah', compact('profil'));
    }
}
