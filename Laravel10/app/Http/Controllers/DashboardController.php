<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\Budget;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Beranda Bara Finance dengan data riil dari database
     */
    public function index()
    {
        $userId = Auth::id();
        $now = Carbon::now();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        // 1. Ambil data dompet dan hitung total saldo bersih milik user
        $wallets = Wallet::where('user_id', $userId)->get();
        $totalBalance = $wallets->sum('balance');

        // 2. Ambil transaksi bulan berjalan milik user
        $monthTransactions = Transaction::where('user_id', $userId)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->get();

        $monthlyIncome  = $monthTransactions->where('type', 'pemasukan')->sum('amount');
        $monthlyExpense = $monthTransactions->where('type', 'pengeluaran')->sum('amount');
        $monthlyNet     = $monthlyIncome - $monthlyExpense;
        $incomeCount    = $monthTransactions->where('type', 'pemasukan')->count();

        // 3. Status Anggaran Bulan Ini
        $totalBudget = Budget::where('user_id', $userId)
            ->where('month', $currentMonth)
            ->where('year', $currentYear)
            ->sum('limit_amount');

        $remainingBudget = max(0, $totalBudget - $monthlyExpense);
        $budgetUsedPercentage = $totalBudget > 0 ? min(100, round(($monthlyExpense / $totalBudget) * 100, 1)) : 0;
        $budgetHealthyPercentage = 100 - $budgetUsedPercentage;

        // 4. Ambil 5 Transaksi Terkini
        $recentTransactions = Transaction::where('user_id', $userId)
            ->with(['wallet', 'category'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 5. Pola Cash Flow Mingguan (Bulan Berjalan)
        $weeks = [
            1 => ['label' => 'Minggu 1', 'start' => 1, 'end' => 7],
            2 => ['label' => 'Minggu 2', 'start' => 8, 'end' => 14],
            3 => ['label' => 'Minggu 3', 'start' => 15, 'end' => 21],
            4 => ['label' => 'Minggu 4', 'start' => 22, 'end' => 31],
        ];

        $weeklyData = [];
        $maxWeekly = 1;

        foreach ($weeks as $w => $info) {
            $in = $monthTransactions->filter(function ($t) use ($info) {
                $day = Carbon::parse($t->date)->day;
                return $t->type === 'pemasukan' && $day >= $info['start'] && $day <= $info['end'];
            })->sum('amount');

            $out = $monthTransactions->filter(function ($t) use ($info) {
                $day = Carbon::parse($t->date)->day;
                return $t->type === 'pengeluaran' && $day >= $info['start'] && $day <= $info['end'];
            })->sum('amount');

            if ($in > $maxWeekly) $maxWeekly = $in;
            if ($out > $maxWeekly) $maxWeekly = $out;

            $weeklyData[$w] = [
                'label'   => $info['label'],
                'income'  => $in,
                'expense' => $out,
            ];
        }

        foreach ($weeklyData as $w => $data) {
            $weeklyData[$w]['income_pct'] = max(4, round(($data['income'] / $maxWeekly) * 100));
            $weeklyData[$w]['expense_pct'] = max(4, round(($data['expense'] / $maxWeekly) * 100));
        }

        return view('dashboard', compact(
            'wallets',
            'totalBalance',
            'monthlyIncome',
            'monthlyExpense',
            'monthlyNet',
            'incomeCount',
            'totalBudget',
            'remainingBudget',
            'budgetUsedPercentage',
            'budgetHealthyPercentage',
            'recentTransactions',
            'weeklyData'
        ));
    }
}
