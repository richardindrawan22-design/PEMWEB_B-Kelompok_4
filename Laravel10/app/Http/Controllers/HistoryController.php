<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;

class HistoryController extends Controller
{
    /**
     * Menampilkan halaman History & Analisis Keuangan dengan data riil dari database
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Ambil filter bulan dan tahun (default: bulan & tahun sekarang)
        $month = (int) $request->input('month', now()->month);
        $year  = (int) $request->input('year', now()->year);

        // 2. Ambil transaksi pada periode yang dipilih
        $transactions = Transaction::where('user_id', $userId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->with(['wallet', 'category'])
            ->latest('date')
            ->latest('id')
            ->get();

        // 3. Ringkasan Finansial
        $totalIncome  = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalExpense = $transactions->where('type', 'pengeluaran')->sum('amount');
        $netCashflow  = $totalIncome - $totalExpense;
        $savingsRatio = $totalIncome > 0 ? round(($netCashflow / $totalIncome) * 100, 1) : 0;

        $incomeSourcesCount = $transactions->where('type', 'pemasukan')->pluck('category_id')->unique()->count();

        // Rata-rata pengeluaran harian
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $dailyAverage = $daysInMonth > 0 ? round($totalExpense / $daysInMonth) : 0;

        // 4. Komposisi Pengeluaran per Kategori
        $expenseTransactions = $transactions->where('type', 'pengeluaran');
        $categoryBreakdown = [];

        if ($totalExpense > 0) {
            $grouped = $expenseTransactions->groupBy('category_id');
            foreach ($grouped as $catId => $items) {
                $cat = $items->first()->category;
                $sum = $items->sum('amount');
                $pct = round(($sum / $totalExpense) * 100, 1);

                $categoryBreakdown[] = [
                    'name'       => $cat ? $cat->name : 'Lainnya',
                    'icon'       => $cat ? $cat->icon : 'category',
                    'amount'     => $sum,
                    'percentage' => $pct,
                ];
            }

            // Urutkan dari pengeluaran terbesar
            usort($categoryBreakdown, function ($a, $b) {
                return $b['amount'] <=> $a['amount'];
            });
        }

        // 5. Data Histogram Mingguan
        $weeks = [
            1 => ['label' => 'Minggu 1', 'start' => 1, 'end' => 7],
            2 => ['label' => 'Minggu 2', 'start' => 8, 'end' => 14],
            3 => ['label' => 'Minggu 3', 'start' => 15, 'end' => 21],
            4 => ['label' => 'Minggu 4', 'start' => 22, 'end' => 31],
        ];

        $weeklyChart = [];
        $maxAmount = 1;

        foreach ($weeks as $w => $info) {
            $in = $transactions->filter(function ($t) use ($info) {
                $day = Carbon::parse($t->date)->day;
                return $t->type === 'pemasukan' && $day >= $info['start'] && $day <= $info['end'];
            })->sum('amount');

            $out = $transactions->filter(function ($t) use ($info) {
                $day = Carbon::parse($t->date)->day;
                return $t->type === 'pengeluaran' && $day >= $info['start'] && $day <= $info['end'];
            })->sum('amount');

            if ($in > $maxAmount) $maxAmount = $in;
            if ($out > $maxAmount) $maxAmount = $out;

            $weeklyChart[$w] = [
                'label'   => $info['label'],
                'income'  => $in,
                'expense' => $out,
            ];
        }

        // Hitung koordinat dan tinggi bar di SVG
        foreach ($weeklyChart as $w => $data) {
            $weeklyChart[$w]['in_height'] = $maxAmount > 0 && $data['income'] > 0 ? max(4, round(($data['income'] / $maxAmount) * 130)) : 4;
            $weeklyChart[$w]['in_y'] = 180 - $weeklyChart[$w]['in_height'];

            $weeklyChart[$w]['out_height'] = $maxAmount > 0 && $data['expense'] > 0 ? max(4, round(($data['expense'] / $maxAmount) * 130)) : 4;
            $weeklyChart[$w]['out_y'] = 180 - $weeklyChart[$w]['out_height'];
        }

        // Daftar Nama Bulan
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('history', compact(
            'transactions',
            'month',
            'year',
            'monthNames',
            'totalIncome',
            'totalExpense',
            'netCashflow',
            'savingsRatio',
            'incomeSourcesCount',
            'dailyAverage',
            'categoryBreakdown',
            'weeklyChart',
            'maxAmount'
        ));
    }
}
