<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
             $table->string('judul',35)->nullable();
            $table->string('penulis',64)->nullable();
            $table->string('cover',100)->nullable();
            $table->integer('jumlah_halaman');
            $table->string('penerbit')->nullable();
            $table->year('tahun_terbit',4)->nullable();
            $table->text('sinopsis')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
