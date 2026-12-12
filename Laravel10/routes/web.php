<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\WalletController;

/*
|--------------------------------------------------------------------------
| Web Routes Bara Finance
|--------------------------------------------------------------------------
*/

// ==========================================
// RUTE KHUSUS TAMU (GUEST) - Belum Login
// ==========================================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ==========================================
// RUTE KHUSUS PENGGUNA (AUTH) - Sudah Login
// ==========================================
Route::middleware('auth')->group(function () {
    // Halaman utama otomatis diarahkan ke Beranda
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // 1. Beranda
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. History & Analisis
    Route::get('/history', [HistoryController::class, 'index'])->name('history');

    // 3. Kelola Transaksi (CRUD Lengkap)
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // 4. Anggaran & Perencanaan (CRUD Lengkap)
    Route::get('/anggaran', [BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/anggaran/tambah', [BudgetController::class, 'create'])->name('budgets.create');
    Route::post('/anggaran', [BudgetController::class, 'store'])->name('budgets.store');
    Route::get('/anggaran/{budget}/edit', [BudgetController::class, 'edit'])->name('budgets.edit');
    Route::put('/anggaran/{budget}', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/anggaran/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    // 5. Kelola Dompet & Rekening (CRUD Lengkap)
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallets.index');
    Route::get('/dompet/tambah', [WalletController::class, 'create'])->name('wallets.create');
    Route::post('/dompet', [WalletController::class, 'store'])->name('wallets.store');
    Route::get('/dompet/{wallet}/edit', [WalletController::class, 'edit'])->name('wallets.edit');
    Route::put('/dompet/{wallet}', [WalletController::class, 'update'])->name('wallets.update');
    Route::delete('/dompet/{wallet}', [WalletController::class, 'destroy'])->name('wallets.destroy');

    // 6. Kalkulator Finansial (Halaman Statis)
    Route::get('/kalkulator', [CalculatorController::class, 'index'])->name('calculator');

    // 7. Pengaturan (Tampilan Profil User & Logout)
    Route::get('/pengaturan', function () {
        return view('settings');
    })->name('settings');

    // Logout
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});
