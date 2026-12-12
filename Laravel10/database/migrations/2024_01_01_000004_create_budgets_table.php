<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel anggaran per kategori per bulan
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->tinyInteger('month');              // Bulan: 1-12
            $table->smallInteger('year');              // Tahun: contoh 2024
            $table->decimal('limit_amount', 15, 2);   // Batas anggaran yang ditetapkan

            // Satu user tidak boleh punya 2 anggaran untuk kategori & bulan yang sama
            $table->unique(['user_id', 'category_id', 'month', 'year']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};

