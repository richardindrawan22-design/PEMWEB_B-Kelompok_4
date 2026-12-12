<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel transaksi (tabel utama CRUD)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Relasi ke tiga tabel lain
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('wallet_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->string('type');                    // pemasukan | pengeluaran
            $table->decimal('amount', 15, 2);          // Jumlah uang
            $table->string('description');             // Keterangan singkat wajib diisi
            $table->text('note')->nullable();          // Catatan tambahan (opsional)
            $table->date('date');                      // Tanggal transaksi

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

