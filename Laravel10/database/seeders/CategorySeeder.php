<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

// Seeder untuk mengisi kategori bawaan sistem (berlaku untuk semua user)
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Daftar kategori khusus PENGELUARAN (user_id = null → milik sistem)
        $pengeluaran = [
            ['name' => 'Makanan & Minuman',   'icon' => 'restaurant'],
            ['name' => 'Transportasi',        'icon' => 'directions_car'],
            ['name' => 'Belanja & Kebutuhan', 'icon' => 'shopping_cart'],
            ['name' => 'Tagihan & Utilitas',  'icon' => 'receipt'],
            ['name' => 'Hiburan',             'icon' => 'movie'],
            ['name' => 'Kesehatan',           'icon' => 'health_and_safety'],
            ['name' => 'Pendidikan',          'icon' => 'school'],
            ['name' => 'Cicilan & Pinjaman',  'icon' => 'credit_card'],
            ['name' => 'Donasi & Sosial',     'icon' => 'volunteer_activism'],
            ['name' => 'Lainnya',             'icon' => 'category'],
        ];

        // Daftar kategori khusus PEMASUKAN
        $pemasukan = [
            ['name' => 'Gaji',                'icon' => 'payments'],
            ['name' => 'Freelance/Proyek',    'icon' => 'work'],
            ['name' => 'Bonus',               'icon' => 'star'],
            ['name' => 'Hasil Usaha',         'icon' => 'storefront'],
            ['name' => 'Investasi & Dividen', 'icon' => 'trending_up'],
            ['name' => 'Hadiah & Tunjangan',  'icon' => 'redeem'],
            ['name' => 'Refund & Cashback',   'icon' => 'currency_exchange'],
            ['name' => 'Lainnya',             'icon' => 'add_circle'],
        ];

        // Simpan kategori pengeluaran ke database
        foreach ($pengeluaran as $item) {
            Category::create([
                'user_id' => null,          // null = kategori sistem
                'name'    => $item['name'],
                'type'    => 'pengeluaran',
                'icon'    => $item['icon'],
            ]);
        }

        // Simpan kategori pemasukan ke database
        foreach ($pemasukan as $item) {
            Category::create([
                'user_id' => null,
                'name'    => $item['name'],
                'type'    => 'pemasukan',
                'icon'    => $item['icon'],
            ]);
        }
    }
}
