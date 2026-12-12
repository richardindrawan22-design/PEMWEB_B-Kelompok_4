<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model untuk tabel kategori transaksi
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'type', 'icon'];

    // Relasi: kategori bisa dimiliki user (nullable → kategori sistem jika null)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: satu kategori bisa dipakai di banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Relasi: satu kategori bisa punya banyak anggaran (tiap bulan)
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}

