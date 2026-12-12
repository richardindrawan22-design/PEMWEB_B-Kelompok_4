<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel kategori transaksi
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // user_id nullable: NULL berarti kategori bawaan sistem (semua user bisa pakai)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            $table->string('name');           // Contoh: "Makanan & Minuman", "Gaji"
            $table->string('type');           // Jenis: pemasukan | pengeluaran
            $table->string('icon')->default('category'); // Nama ikon Material Symbols

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

