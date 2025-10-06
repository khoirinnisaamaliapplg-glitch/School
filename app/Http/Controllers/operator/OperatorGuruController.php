<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;

class OperatorGuruController extends Controller
{
    //
     public function index()
    {
        $gurus = Guru::all();
        $jumlahGuru = $gurus->count();
        return view('operator.guru', compact('gurus', 'jumlahGuru'));
    }
}
