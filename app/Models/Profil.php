<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profils';
    protected $primaryKey = 'id_profil';

    protected $fillable = [
        'nama_sekolah',
        'alamat',
        'telepon',
        'email',
        'npsn',
        'tahun_berdiri',
        'nama_kepala_sekolah',
        'foto_kepala_sekolah',
        'foto_sekolah',
        'logo',
        'visi',
        'misi',
        'deskripsi',
    ];
}
