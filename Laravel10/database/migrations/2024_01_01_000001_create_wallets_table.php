<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel dompet/rekening milik user
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();

            // Setiap dompet dimiliki oleh satu user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('name');           // Contoh: "Bank Jago", "DANA", "Uang Tunai"
            $table->string('type');           // Jenis: bank | ewallet | cash
            $table->decimal('balance', 15, 2)->default(0); // Saldo dengan 2 desimal

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};

