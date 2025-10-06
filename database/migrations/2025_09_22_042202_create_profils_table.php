<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profils', function (Blueprint $table) {
        $table->id('id_profil');
        $table->string('nama_sekolah');
        $table->string('alamat');
        $table->string('telepon')->nullable();
        $table->string('email')->nullable();
        $table->string('npsn')->nullable();
        $table->string('tahun_berdiri')->nullable();
        $table->string('nama_kepala_sekolah')->nullable();
        $table->string('foto_kepala_sekolah')->nullable();
        $table->string('foto_sekolah')->nullable();
        $table->string('logo')->nullable();
        $table->text('visi')->nullable();
        $table->text('misi')->nullable();
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('profils');
    }
};
