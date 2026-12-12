<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Category;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi dengan fitur pencarian dan filter
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Query dasar: hanya transaksi milik user yang sedang login
        $query = Transaction::where('user_id', $userId)
            ->with(['wallet', 'category']);

        // 2. Filter Pencarian Teks (keterangan, catatan, atau nominal)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('note', 'like', "%{$search}%")
                  ->orWhere('amount', 'like', "%{$search}%");
            });
        }

        // 3. Filter Jenis Transaksi (pemasukan atau pengeluaran)
        if ($request->filled('type') && in_array($request->type, ['pemasukan', 'pengeluaran'])) {
            $query->where('type', $request->type);
        }

        // 4. Filter Berdasarkan Dompet
        if ($request->filled('wallet_id')) {
            $query->where('wallet_id', $request->wallet_id);
        }

        // 5. Filter Berdasarkan Kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Urutkan transaksi terbaru berdasarkan tanggal dan ID
        $transactions = $query->latest('date')->latest('id')->paginate(10)->withQueryString();

        // 6. Hitung Statistik Ringkasan Milik User
        $userTransactions = Transaction::where('user_id', $userId);
        $totalCount       = $userTransactions->count();
        $totalIncome      = (clone $userTransactions)->where('type', 'pemasukan')->sum('amount');
        $totalExpense     = (clone $userTransactions)->where('type', 'pengeluaran')->sum('amount');
        $netCashflow      = $totalIncome - $totalExpense;

        // 7. Ambil data dompet dan kategori untuk dropdown filter & opsi
        $wallets = Wallet::where('user_id', $userId)->get();
        $categories = Category::where(function ($q) use ($userId) {
            $q->whereNull('user_id')->orWhere('user_id', $userId);
        })->get();

        return view('transactions.index', compact(
            'transactions',
            'wallets',
            'categories',
            'totalCount',
            'totalIncome',
            'totalExpense',
            'netCashflow'
        ));
    }

    /**
     * Menampilkan form untuk menambah transaksi baru
     */
    public function create()
    {
        $userId = Auth::id();

        // Ambil dompet milik user
        $wallets = Wallet::where('user_id', $userId)->get();

        // Ambil kategori (bawaan sistem dan milik user)
        $categories = Category::where(function ($q) use ($userId) {
            $q->whereNull('user_id')->orWhere('user_id', $userId);
        })->get();

        return view('transactions.create', compact('wallets', 'categories'));
    }

    /**
     * Validasi input form transaksi termasuk kesesuaian kategori dengan jenis transaksi
     */
    protected function validateTransaction(Request $request, int $userId): array
    {
        $type = $request->input('type');

        return $request->validate([
            'date'        => ['required', 'date'],
            'type'        => ['required', 'in:pemasukan,pengeluaran'],
            'wallet_id'   => [
                'required',
                Rule::exists('wallets', 'id')->where(function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) use ($userId, $type) {
                    $query->where('type', $type)
                          ->where(function ($q) use ($userId) {
                              $q->whereNull('user_id')->orWhere('user_id', $userId);
                          });
                })
            ],
            'amount'      => ['required', 'numeric', 'min:1'],
            'description' => ['required', 'string', 'max:255'],
            'note'        => ['nullable', 'string', 'max:1000'],
        ], [
            'date.required'        => 'Tanggal transaksi wajib diisi.',
            'type.required'        => 'Pilih jenis transaksi (pemasukan / pengeluaran).',
            'type.in'              => 'Jenis transaksi harus berupa pemasukan atau pengeluaran.',
            'wallet_id.required'   => 'Pilih dompet atau rekening yang digunakan.',
            'wallet_id.exists'     => 'Dompet tidak ditemukan atau bukan milik Anda.',
            'category_id.required' => 'Pilih kategori transaksi.',
            'category_id.exists'   => 'Kategori tidak valid atau tidak sesuai dengan jenis transaksi yang dipilih.',
            'amount.required'      => 'Nominal transaksi wajib diisi.',
            'amount.numeric'       => 'Nominal transaksi harus berupa angka.',
            'amount.min'           => 'Nominal minimal Rp 1.',
            'description.required' => 'Keterangan transaksi wajib diisi.',
            'description.max'      => 'Keterangan maksimal 255 karakter.',
        ]);
    }

    /**
     * Menyimpan data transaksi baru ke database
     */
    public function store(Request $request)
    {
        $userId = Auth::id();
        $validated = $this->validateTransaction($request, $userId);

        DB::transaction(function () use ($userId, $validated) {
            Transaction::create([
                'user_id'     => $userId,
                'wallet_id'   => $validated['wallet_id'],
                'category_id' => $validated['category_id'],
                'type'        => $validated['type'],
                'amount'      => $validated['amount'],
                'description' => $validated['description'],
                'note'        => $validated['note'] ?? null,
                'date'        => $validated['date'],
            ]);

            $wallet = Wallet::where('id', $validated['wallet_id'])->where('user_id', $userId)->first();
            if ($wallet) {
                if ($validated['type'] === 'pemasukan') {
                    $wallet->increment('balance', $validated['amount']);
                } else {
                    $wallet->decrement('balance', $validated['amount']);
                }
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat!');
    }

    /**
     * Menampilkan form untuk mengedit transaksi
     */
    public function edit(Transaction $transaction)
    {
        // Pastikan hanya pemilik yang bisa mengedit transaksi ini
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $userId = Auth::id();
        $wallets = Wallet::where('user_id', $userId)->get();
        $categories = Category::where(function ($q) use ($userId) {
            $q->whereNull('user_id')->orWhere('user_id', $userId);
        })->get();

        return view('transactions.edit', compact('transaction', 'wallets', 'categories'));
    }

    /**
     * Menyimpan pembaruan transaksi yang telah diedit
     */
    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $userId = Auth::id();
        $validated = $this->validateTransaction($request, $userId);

        DB::transaction(function () use ($transaction, $userId, $validated) {
            // 1. Kembalikan efek saldo lama pada dompet lama
            $oldWallet = Wallet::where('id', $transaction->wallet_id)->where('user_id', $userId)->first();
            if ($oldWallet) {
                if ($transaction->type === 'pemasukan') {
                    $oldWallet->decrement('balance', $transaction->amount);
                } else {
                    $oldWallet->increment('balance', $transaction->amount);
                }
            }

            // 2. Terapkan efek saldo baru pada dompet baru
            $newWallet = Wallet::where('id', $validated['wallet_id'])->where('user_id', $userId)->first();
            if ($newWallet) {
                if ($validated['type'] === 'pemasukan') {
                    $newWallet->increment('balance', $validated['amount']);
                } else {
                    $newWallet->decrement('balance', $validated['amount']);
                }
            }

            // 3. Perbarui data transaksi
            $transaction->update([
                'wallet_id'   => $validated['wallet_id'],
                'category_id' => $validated['category_id'],
                'type'        => $validated['type'],
                'amount'      => $validated['amount'],
                'description' => $validated['description'],
                'note'        => $validated['note'] ?? null,
                'date'        => $validated['date'],
            ]);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Menghapus transaksi dan mengembalikan saldo dompet
     */
    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $userId = Auth::id();

        DB::transaction(function () use ($transaction, $userId) {
            $wallet = Wallet::where('id', $transaction->wallet_id)->where('user_id', $userId)->first();
            if ($wallet) {
                if ($transaction->type === 'pemasukan') {
                    $wallet->decrement('balance', $transaction->amount);
                } else {
                    $wallet->increment('balance', $transaction->amount);
                }
            }

            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan saldo dompet telah disesuaikan.');
    }
}
