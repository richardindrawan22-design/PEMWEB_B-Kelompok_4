<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;

class BudgetController extends Controller
{
    /**
     * Menampilkan daftar pos anggaran per kategori untuk bulan dan tahun terpilih
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Ambil filter bulan & tahun (default: bulan dan tahun berjalan)
        $month = (int) $request->input('month', now()->month);
        $year  = (int) $request->input('year', now()->year);

        // 2. Ambil seluruh pos anggaran milik user pada periode tersebut
        $budgets = Budget::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->with('category')
            ->get();

        // 3. Hitung realisasi pengeluaran dan sisa anggaran untuk setiap pos
        $budgets->transform(function ($b) use ($userId, $month, $year) {
            $spent = Transaction::where('user_id', $userId)
                ->where('category_id', $b->category_id)
                ->where('type', 'pengeluaran')
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->sum('amount');

            $b->spent        = (float) $spent;
            $b->remaining    = (float) ($b->limit_amount - $spent);
            $b->usage_pct    = $b->limit_amount > 0 ? round(($spent / $b->limit_amount) * 100, 1) : 0;
            $b->is_over      = $spent > $b->limit_amount;

            return $b;
        });

        // 4. Hitung Statistik Ringkasan Pagu Keseluruhan
        $totalLimit     = $budgets->sum('limit_amount');
        $totalSpent     = $budgets->sum('spent');
        $totalRemaining = max(0, $totalLimit - $totalSpent);
        $totalUsagePct  = $totalLimit > 0 ? round(($totalSpent / $totalLimit) * 100, 1) : 0;

        // Pos pengeluaran terbesar di antara anggaran yang ada
        $maxSpentBudget = $budgets->sortByDesc('spent')->first();

        // Periksa apakah ada pos anggaran yang terlampaui (overbudget)
        $hasOverbudget = $budgets->contains('is_over', true);

        // Daftar nama bulan dalam Bahasa Indonesia
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('budgets.index', compact(
            'budgets',
            'month',
            'year',
            'monthNames',
            'totalLimit',
            'totalSpent',
            'totalRemaining',
            'totalUsagePct',
            'maxSpentBudget',
            'hasOverbudget'
        ));
    }

    /**
     * Menampilkan form untuk membuat pagu anggaran baru
     */
    public function create()
    {
        $userId = Auth::id();

        // Ambil hanya kategori bertipe pengeluaran
        $categories = Category::where('type', 'pengeluaran')
            ->where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->get();

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('budgets.create', compact('categories', 'monthNames'));
    }

    /**
     * Menyimpan pagu anggaran baru ke database
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        // 1. Validasi input
        $validated = $request->validate([
            'category_id'  => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) use ($userId) {
                    $query->where('type', 'pengeluaran')
                          ->where(function ($q) use ($userId) {
                              $q->whereNull('user_id')->orWhere('user_id', $userId);
                          });
                }),
            ],
            'month'        => ['required', 'integer', 'between:1,12'],
            'year'         => ['required', 'integer', 'min:2020', 'max:2099'],
            'limit_amount' => ['required', 'numeric', 'min:1'],
        ], [
            'category_id.required'  => 'Pilih kategori pengeluaran.',
            'category_id.exists'    => 'Kategori harus berupa kategori pengeluaran yang valid.',
            'month.required'        => 'Bulan anggaran wajib dipilih.',
            'year.required'         => 'Tahun anggaran wajib diisi.',
            'limit_amount.required' => 'Batas nominal anggaran wajib diisi.',
            'limit_amount.numeric'  => 'Batas nominal harus berupa angka.',
            'limit_amount.min'      => 'Batas nominal anggaran minimal Rp 1.',
        ]);

        // 2. Pastikan belum ada anggaran untuk kategori & periode yang sama
        $exists = Budget::where('user_id', $userId)
            ->where('category_id', $validated['category_id'])
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'category_id' => 'Anggaran untuk kategori ini pada bulan tersebut sudah pernah dibuat. Silakan edit anggaran yang sudah ada.',
            ]);
        }

        // 3. Simpan ke database
        Budget::create([
            'user_id'      => $userId,
            'category_id'  => $validated['category_id'],
            'month'        => $validated['month'],
            'year'         => $validated['year'],
            'limit_amount' => $validated['limit_amount'],
        ]);

        return redirect()->route('budgets.index', [
            'month' => $validated['month'],
            'year'  => $validated['year']
        ])->with('success', 'Pos anggaran baru berhasil dibuat!');
    }

    /**
     * Menampilkan form edit batas pagu anggaran
     */
    public function edit(Budget $budget)
    {
        // Pastikan hanya pemilik yang bisa mengedit
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses ke data anggaran ini.');
        }

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('budgets.edit', compact('budget', 'monthNames'));
    }

    /**
     * Memperbarui batas pagu anggaran di database
     */
    public function update(Request $request, Budget $budget)
    {
        // Pastikan hanya pemilik yang bisa memperbarui
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses ke data anggaran ini.');
        }

        // 1. Validasi input
        $validated = $request->validate([
            'limit_amount' => ['required', 'numeric', 'min:1'],
        ], [
            'limit_amount.required' => 'Batas nominal anggaran wajib diisi.',
            'limit_amount.numeric'  => 'Batas nominal harus berupa angka.',
            'limit_amount.min'      => 'Batas nominal anggaran minimal Rp 1.',
        ]);

        // 2. Perbarui limit
        $budget->update([
            'limit_amount' => $validated['limit_amount'],
        ]);

        return redirect()->route('budgets.index', [
            'month' => $budget->month,
            'year'  => $budget->year
        ])->with('success', 'Batas pos anggaran berhasil diperbarui!');
    }

    /**
     * Menghapus pos anggaran dari database
     */
    public function destroy(Budget $budget)
    {
        // Pastikan hanya pemilik yang bisa menghapus
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses ke data anggaran ini.');
        }

        $month = $budget->month;
        $year  = $budget->year;

        $budget->delete();

        return redirect()->route('budgets.index', [
            'month' => $month,
            'year'  => $year
        ])->with('success', 'Pos anggaran berhasil dihapus.');
    }
}
