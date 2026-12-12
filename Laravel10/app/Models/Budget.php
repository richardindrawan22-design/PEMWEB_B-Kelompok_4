<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model untuk tabel anggaran bulanan per kategori
class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'month',
        'year',
        'limit_amount',
    ];

    protected $casts = [
        'limit_amount' => 'decimal:2',
    ];

    // Relasi: anggaran dimiliki satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: anggaran untuk satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

