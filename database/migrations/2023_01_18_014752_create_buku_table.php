<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul_buku');
            $table->string('no_rak');
            $table->string('nama_pengarang');
            $table->string('penerbit');
            $table->string('tahun_terbit');
            $table->integer('jumlah');
            $table->string('jenis_buku');
            $table->string('no_klasifikasi');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('buku');
    }
};
