<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_galeri';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $dates = ['tanggal'];
    protected $fillable = ['judul', 'keterangan', 'file', 'kategori', 'tanggal'];
}
