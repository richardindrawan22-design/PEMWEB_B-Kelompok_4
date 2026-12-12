<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model untuk tabel dompet/rekening
class Wallet extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi lewat form (mass assignment)
    protected $fillable = ['user_id', 'name', 'type', 'balance'];

    // Pastikan balance selalu bertipe angka (decimal)
    protected $casts = [
        'balance' => 'decimal:2',
    ];

    // Relasi: satu dompet dimiliki satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: satu dompet bisa punya banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}

