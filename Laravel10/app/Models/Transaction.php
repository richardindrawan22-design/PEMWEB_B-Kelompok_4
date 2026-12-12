<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model untuk tabel transaksi (tabel utama CRUD)
class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'category_id',
        'type',
        'amount',
        'description',
        'note',
        'date',
    ];

    // Cast agar amount dan date otomatis bertipe yang benar
    protected $casts = [
        'amount' => 'decimal:2',
        'date'   => 'date',
    ];

    // Relasi: transaksi dimiliki satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: transaksi terjadi di satu dompet
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    // Relasi: transaksi masuk satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

