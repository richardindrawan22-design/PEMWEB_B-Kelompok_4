<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Budget;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Langkah 1: Isi kategori sistem terlebih dahulu
        $this->call(CategorySeeder::class);

        // Langkah 2: Buat akun demo untuk pengujian
        $user = User::create([
            'name'     => 'Siti Rahmawati',
            'email'    => 'demo@bara.com',
            'password' => Hash::make('password'), // Password: "password"
        ]);

        // Langkah 3: Buat dompet milik user demo
        $bankJago = Wallet::create([
            'user_id' => $user->id,
            'name'    => 'Bank Jago',
            'type'    => 'bank',
            'balance' => 75500000,
        ]);
        $dana = Wallet::create([
            'user_id' => $user->id,
            'name'    => 'DANA',
            'type'    => 'ewallet',
            'balance' => 24500000,
        ]);
        $tunai = Wallet::create([
            'user_id' => $user->id,
            'name'    => 'Uang Tunai',
            'type'    => 'cash',
            'balance' => 12000000,
        ]);

        // Langkah 4: Ambil kategori sistem dari database (sudah diisi CategorySeeder)
        $catMakanan     = Category::where('name', 'Makanan & Minuman')->where('type', 'pengeluaran')->first();
        $catTransport   = Category::where('name', 'Transportasi')->where('type', 'pengeluaran')->first();
        $catBelanja     = Category::where('name', 'Belanja & Kebutuhan')->where('type', 'pengeluaran')->first();
        $catTagihan     = Category::where('name', 'Tagihan & Utilitas')->where('type', 'pengeluaran')->first();
        $catHiburan     = Category::where('name', 'Hiburan')->where('type', 'pengeluaran')->first();
        $catGaji        = Category::where('name', 'Gaji')->where('type', 'pemasukan')->first();
        $catFreelance   = Category::where('name', 'Freelance/Proyek')->where('type', 'pemasukan')->first();

        // Langkah 5: Buat transaksi contoh bulan ini
        $bulanIni = now()->format('Y-m');

        $transaksi = [
            // Pemasukan
            [
                'user_id'     => $user->id,
                'wallet_id'   => $bankJago->id,
                'category_id' => $catGaji->id,
                'type'        => 'pemasukan',
                'amount'      => 8500000,
                'description' => 'Gaji ' . now()->locale('id')->translatedFormat('F Y'),
                'note'        => 'Transfer dari kantor',
                'date'        => $bulanIni . '-01',
            ],
            [
                'user_id'     => $user->id,
                'wallet_id'   => $bankJago->id,
                'category_id' => $catFreelance->id,
                'type'        => 'pemasukan',
                'amount'      => 2000000,
                'description' => 'Proyek desain website',
                'note'        => null,
                'date'        => $bulanIni . '-10',
            ],
            // Pengeluaran
            [
                'user_id'     => $user->id,
                'wallet_id'   => $dana->id,
                'category_id' => $catMakanan->id,
                'type'        => 'pengeluaran',
                'amount'      => 85000,
                'description' => 'Makan siang di warteg',
                'note'        => null,
                'date'        => $bulanIni . '-15',
            ],
            [
                'user_id'     => $user->id,
                'wallet_id'   => $dana->id,
                'category_id' => $catTransport->id,
                'type'        => 'pengeluaran',
                'amount'      => 45000,
                'description' => 'Ojek online ke kantor',
                'note'        => null,
                'date'        => $bulanIni . '-16',
            ],
            [
                'user_id'     => $user->id,
                'wallet_id'   => $bankJago->id,
                'category_id' => $catTagihan->id,
                'type'        => 'pengeluaran',
                'amount'      => 350000,
                'description' => 'Tagihan listrik & air',
                'note'        => 'Bayar via mobile banking',
                'date'        => $bulanIni . '-05',
            ],
            [
                'user_id'     => $user->id,
                'wallet_id'   => $tunai->id,
                'category_id' => $catMakanan->id,
                'type'        => 'pengeluaran',
                'amount'      => 120000,
                'description' => 'Belanja sayur dan bahan masak',
                'note'        => null,
                'date'        => $bulanIni . '-18',
            ],
            [
                'user_id'     => $user->id,
                'wallet_id'   => $dana->id,
                'category_id' => $catHiburan->id,
                'type'        => 'pengeluaran',
                'amount'      => 60000,
                'description' => 'Nonton bioskop',
                'note'        => null,
                'date'        => $bulanIni . '-20',
            ],
            [
                'user_id'     => $user->id,
                'wallet_id'   => $bankJago->id,
                'category_id' => $catBelanja->id,
                'type'        => 'pengeluaran',
                'amount'      => 450000,
                'description' => 'Belanja kebutuhan bulanan',
                'note'        => 'Beli deterjen, sabun, shampoo',
                'date'        => $bulanIni . '-12',
            ],
        ];

        foreach ($transaksi as $t) {
            Transaction::create($t);
        }

        // Langkah 6: Buat anggaran contoh untuk bulan ini
        $bulan = (int) now()->format('m');
        $tahun = (int) now()->format('Y');

        $anggaran = [
            ['category_id' => $catMakanan->id,   'limit_amount' => 1500000],
            ['category_id' => $catTransport->id,  'limit_amount' => 500000],
            ['category_id' => $catBelanja->id,    'limit_amount' => 1000000],
            ['category_id' => $catTagihan->id,    'limit_amount' => 600000],
            ['category_id' => $catHiburan->id,    'limit_amount' => 300000],
        ];

        foreach ($anggaran as $a) {
            Budget::create([
                'user_id'      => $user->id,
                'category_id'  => $a['category_id'],
                'month'        => $bulan,
                'year'         => $tahun,
                'limit_amount' => $a['limit_amount'],
            ]);
        }
    }
}
