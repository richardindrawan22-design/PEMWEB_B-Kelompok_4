@extends('layouts.app')

@section('title', 'Beranda - Bara Finance')

@section('content')
<div class="flex flex-col w-full gap-space-xl pb-space-2xl">
  <!-- Top Insight & Command Banner -->
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary to-primary-container p-space-xl text-on-primary shadow-md">
    <div class="absolute -right-12 -top-12 h-64 w-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
    <div class="absolute right-1/4 -bottom-16 h-48 w-48 rounded-full bg-secondary-fixed/20 blur-3xl pointer-events-none"></div>
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-space-lg">
      <div class="max-w-2xl">
        <div class="inline-flex items-center gap-space-xs rounded-full bg-white/15 px-3 py-1 backdrop-blur-md mb-space-sm">
          <span class="material-symbols-outlined text-[16px] text-secondary-fixed">verified</span>
          <span class="font-label-sm text-label-sm tracking-wider uppercase text-on-primary">
            Kesehatan Finansial • @if($budgetHealthyPercentage >= 50) Status Sehat @else Perlu Perhatian @endif
          </span>
        </div>
        <h1 class="font-headline-lg text-headline-lg tracking-tight text-white mb-space-xs">
          Pusat Analisis &amp; Ringkasan Arus Kas
        </h1>
        <p class="font-body-md text-body-md text-on-primary-container max-w-xl leading-relaxed">
          @if($monthlyNet >= 0)
            Arus kas bulanan Anda surplus <strong>+Rp {{ number_format($monthlyNet, 0, ',', '.') }}</strong>. Pengeluaran terkendali di bawah batas aman. Maksimalkan alokasi sisa likuiditas Anda sekarang.
          @else
            Arus kas bulanan Anda mengalami defisit <strong>-Rp {{ number_format(abs($monthlyNet), 0, ',', '.') }}</strong>. Evaluasi pos pengeluaran terbesar untuk memulihkan stabilitas kas.
          @endif
        </p>
      </div>
      <!-- Quick Action Pill Group -->
      <div class="flex flex-wrap lg:flex-col gap-space-xs min-w-[240px]">
        <a href="{{ route('transactions.create') }}"
          class="group flex items-center justify-between gap-space-md px-space-md py-2.5 rounded-xl bg-surface-container-lowest text-primary hover:bg-surface-container-low font-label-md text-label-md transition-all shadow-sm">
          <span class="flex items-center gap-space-xs">
            <span class="material-symbols-outlined text-[18px] text-primary">add</span>
            <span>Catat Transaksi Baru</span>
          </span>
          <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
        <a href="{{ route('budgets.index') }}"
          class="group flex items-center justify-between gap-space-md px-space-md py-2.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-label-md text-label-md transition-all shadow-sm">
          <span class="flex items-center gap-space-xs">
            <span class="material-symbols-outlined text-[18px] text-primary-fixed">tune</span>
            <span>Atur Pos Anggaran</span>
          </span>
          <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
        <a href="{{ route('calculator') }}"
          class="group flex items-center justify-between gap-space-md px-space-md py-2.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-label-md text-label-md transition-all shadow-sm">
          <span class="flex items-center gap-space-xs">
            <span class="material-symbols-outlined text-[18px] text-secondary-fixed">calculate</span>
            <span>Buka Kalkulator Finansial</span>
          </span>
          <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Hero Financial KPI Cards -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md">
    <!-- Card 1: Total Saldo Bersih -->
    <div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Total Saldo Bersih</span>
          <h2 class="font-currency-stat text-currency-stat text-on-surface mt-1 tracking-tight">
            Rp {{ number_format($totalBalance, 0, ',', '.') }}
          </h2>
        </div>
        <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
          <span class="material-symbols-outlined text-[24px]">account_balance</span>
        </div>
      </div>
      <div class="mt-space-md pt-space-sm flex items-center justify-between">
        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-secondary bg-surface-container-low px-2 py-0.5 rounded-full">
          <span class="material-symbols-outlined text-[14px]">account_balance_wallet</span>
          {{ $wallets->count() }} Dompet Aktif
        </span>
        <span class="font-label-sm text-label-sm text-outline">Likuiditas Riil</span>
      </div>
    </div>

    <!-- Card 2: Total Pemasukan -->
    <div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Total Pemasukan</span>
          <h2 class="font-currency-stat text-currency-stat text-secondary mt-1 tracking-tight">
            Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
          </h2>
        </div>
        <div class="w-11 h-11 rounded-xl bg-secondary-container/40 flex items-center justify-center text-secondary">
          <span class="material-symbols-outlined text-[24px]">arrow_downward_alt</span>
        </div>
      </div>
      <div class="mt-space-md pt-space-sm flex items-center justify-between">
        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-secondary-container bg-surface-container-high px-2 py-0.5 rounded-full">
          <span class="material-symbols-outlined text-[14px]">done_all</span>
          {{ $incomeCount }} Kali Transaksi
        </span>
        <span class="font-label-sm text-label-sm text-outline">Bulan Ini</span>
      </div>
    </div>

    <!-- Card 3: Total Pengeluaran -->
    <div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Total Pengeluaran</span>
          <h2 class="font-currency-stat text-currency-stat text-tertiary mt-1 tracking-tight">
            Rp {{ number_format($monthlyExpense, 0, ',', '.') }}
          </h2>
        </div>
        <div class="w-11 h-11 rounded-xl bg-error-container/40 flex items-center justify-center text-tertiary">
          <span class="material-symbols-outlined text-[24px]">arrow_upward_alt</span>
        </div>
      </div>
      <div class="mt-space-md pt-space-sm flex flex-col gap-1.5">
        <div class="flex justify-between font-label-sm text-label-sm">
          <span class="text-outline">Pemakaian Anggaran</span>
          <span class="text-tertiary font-semibold">{{ $budgetUsedPercentage }}% terpakai</span>
        </div>
        <div class="w-full h-1.5 rounded-full bg-surface-container">
          <div class="h-1.5 rounded-full bg-tertiary" style="width: {{ $budgetUsedPercentage }}%"></div>
        </div>
      </div>
    </div>

    <!-- Card 4: Sisa Budget Aman -->
    <div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Sisa Budget Aman</span>
          <h2 class="font-currency-stat text-currency-stat text-primary mt-1 tracking-tight">
            Rp {{ number_format($remainingBudget, 0, ',', '.') }}
          </h2>
        </div>
        <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
          <span class="material-symbols-outlined text-[24px]">health_and_safety</span>
        </div>
      </div>
      <div class="mt-space-md pt-space-sm flex items-center justify-between">
        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary bg-primary-fixed px-2 py-0.5 rounded-full font-medium">
          Sisa {{ $budgetHealthyPercentage }}%
        </span>
        <span class="font-label-sm text-label-sm text-outline">Batas {{ now()->locale('id')->translatedFormat('F') }}</span>
      </div>
    </div>
  </section>

  <!-- Main Split Layout: 8 cols (Transactions & Cash Flow) + 4 cols (Wallets & Insights) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
    <!-- Left Column: Transactions Ledger & Cash Flow Analysis (8 Cols) -->
    <div class="lg:col-span-8 flex flex-col gap-space-lg">
      <!-- Recent Transactions Section -->
      <section class="rounded-2xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex items-center justify-between pb-space-md">
          <div class="flex items-center gap-space-sm">
            <div class="w-9 h-9 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
              <span class="material-symbols-outlined text-[20px]">receipt_long</span>
            </div>
            <div>
              <h3 class="font-headline-sm text-headline-sm text-on-surface">Transaksi Terkini</h3>
              <p class="font-body-sm text-body-sm text-outline">Aktivitas keuangan riil Bara Finance</p>
            </div>
          </div>
          <a href="{{ route('transactions.index') }}" class="font-label-md text-label-md text-primary hover:text-primary-container flex items-center gap-0.5 font-semibold">
            <span>Lihat Semua</span>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
          </a>
        </div>

        <!-- Ledger List -->
        <div class="flex flex-col divide-y divide-surface-container-low">
          @forelse($recentTransactions as $t)
            <div class="flex items-center justify-between py-3.5 px-3 rounded-xl hover:bg-surface-container-low/40 transition-colors">
              <div class="flex items-center gap-space-md min-w-0">
                <div class="w-11 h-11 rounded-xl @if($t->type === 'pemasukan') bg-secondary-container/40 text-secondary @else bg-tertiary-fixed text-on-tertiary-fixed @endif flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-[22px]">{{ $t->category->icon ?? 'receipt' }}</span>
                </div>
                <div class="flex flex-col min-w-0">
                  <span class="font-label-lg text-label-lg text-on-surface truncate font-semibold">{{ $t->description }}</span>
                  <span class="font-body-sm text-body-sm text-outline">
                    {{ $t->wallet->name ?? 'Dompet' }} • {{ $t->category->name ?? 'Kategori' }} &bull; {{ date('d M Y', strtotime($t->date)) }}
                  </span>
                </div>
              </div>
              <div class="text-right flex-shrink-0">
                <span class="font-label-lg text-label-lg @if($t->type === 'pemasukan') text-secondary @else text-tertiary @endif font-bold tracking-tight">
                  {{ $t->type === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($t->amount, 0, ',', '.') }}
                </span>
                <span class="block font-label-sm text-label-sm text-outline capitalize">{{ $t->type }}</span>
              </div>
            </div>
          @empty
            <div class="py-8 text-center text-outline">
              <span class="material-symbols-outlined text-[32px] text-outline mb-1">receipt_long</span>
              <p class="text-sm font-medium">Belum ada transaksi terkini.</p>
              <a href="{{ route('transactions.create') }}" class="mt-2 inline-block text-xs font-semibold text-primary hover:underline">+ Catat Transaksi</a>
            </div>
          @endforelse
        </div>
      </section>

      <!-- Pola Cash Flow Mingguan Card -->
      <section class="rounded-2xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-space-md gap-space-sm">
          <div>
            <div class="flex items-center gap-space-xs">
              <span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider">Tren Likuiditas</span>
            </div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Pola Cash Flow Mingguan</h3>
            <p class="font-body-sm text-body-sm text-outline">Visualisasi masuk vs keluar per minggu (Bulan Ini)</p>
          </div>
          <div class="flex items-center gap-space-md">
            <div class="flex items-center gap-1.5">
              <span class="w-3 h-3 rounded-full bg-secondary"></span>
              <span class="font-label-sm text-label-sm text-on-surface-variant">Pemasukan</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="w-3 h-3 rounded-full bg-tertiary"></span>
              <span class="font-label-sm text-label-sm text-on-surface-variant">Pengeluaran</span>
            </div>
          </div>
        </div>

        <!-- Custom Cash Flow Graphic Chart -->
        <div class="mt-space-sm pt-space-sm bg-surface-container-low/40 rounded-xl p-space-md">
          <div class="grid grid-cols-4 gap-space-md h-44 items-end pb-2">
            @foreach($weeklyData as $w => $data)
              <div class="flex flex-col items-center gap-2 h-full justify-end">
                <div class="flex items-end gap-2 w-full justify-center h-32">
                  <div 
                    class="w-6 sm:w-8 bg-secondary rounded-t-lg transition-all hover:opacity-90" 
                    style="height: {{ $data['income_pct'] }}%"
                    title="Pemasukan: Rp {{ number_format($data['income'], 0, ',', '.') }}"></div>
                  <div 
                    class="w-6 sm:w-8 bg-tertiary rounded-t-lg transition-all hover:opacity-90" 
                    style="height: {{ $data['expense_pct'] }}%"
                    title="Pengeluaran: Rp {{ number_format($data['expense'], 0, ',', '.') }}"></div>
                </div>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">{{ $data['label'] }}</span>
              </div>
            @endforeach
          </div>

          <div class="mt-space-md pt-space-sm flex flex-col sm:flex-row items-center justify-between text-body-sm text-on-surface-variant gap-space-xs border-t border-surface-container-low">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-[16px] @if($monthlyNet >= 0) text-secondary @else text-tertiary @endif">
                {{ $monthlyNet >= 0 ? 'check_circle' : 'warning' }}
              </span>
              <span>Surplus bersih terselamatkan: <strong>{{ $monthlyNet >= 0 ? '+' : '-' }}Rp {{ number_format(abs($monthlyNet), 0, ',', '.') }}</strong></span>
            </span>
            <span class="font-label-sm text-label-sm text-outline">{{ now()->locale('id')->translatedFormat('F Y') }}</span>
          </div>
        </div>
      </section>
    </div>

    <!-- Right Column: Recommendations, Wallets, and Shortcuts (4 Cols) -->
    <div class="lg:col-span-4 flex flex-col gap-space-lg">
      <!-- Rekomendasi Hemat Finansial -->
      <section class="rounded-2xl bg-surface-container-lowest p-space-lg shadow-sm relative overflow-hidden">
        <div class="flex items-center gap-space-sm mb-space-sm">
          <div class="w-9 h-9 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]">savings</span>
          </div>
          <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Tips Keuangan</h3>
            <span class="font-label-sm text-label-sm text-secondary font-semibold">Evaluasi Pengeluaran Bulanan</span>
          </div>
        </div>
        <div class="mt-space-sm p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
          <div class="flex items-start gap-space-sm">
            <span class="material-symbols-outlined text-[20px] text-secondary mt-0.5">tips_and_updates</span>
            <p class="font-body-sm text-body-sm text-on-surface leading-snug">
              @if($monthlyNet > 0)
                Bagus! Anda memiliki surplus kas bulan ini. Pertahankan gaya hidup hemat dan sisihkan minimal 20% untuk <strong>Tabungan Darurat</strong>.
              @else
                Peringatan: Pengeluaran bulan ini melebihi pemasukan. Kurangi pos pengeluaran hiburan dan belanja sekunder.
              @endif
            </p>
          </div>
        </div>
      </section>

      <!-- Dompet & Rekening Card -->
      <section class="rounded-2xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex items-center justify-between pb-space-md">
          <div class="flex items-center gap-space-sm">
            <div class="w-9 h-9 rounded-xl bg-surface-container-low text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
            </div>
            <div>
              <h3 class="font-headline-sm text-headline-sm text-on-surface">Dompet &amp; Rekening</h3>
              <span class="font-label-sm text-label-sm text-outline font-medium">{{ $wallets->count() }} Rekening</span>
            </div>
          </div>
          <div class="flex items-center gap-1.5">
            <a href="{{ route('wallets.create') }}" class="px-2.5 py-1.5 rounded-lg bg-primary/10 hover:bg-primary text-primary hover:text-white font-label-sm text-xs font-semibold transition-colors flex items-center gap-1">
              <span class="material-symbols-outlined text-[15px]">add</span>
              <span>Tambah</span>
            </a>
            <a href="{{ route('wallets.index') }}" class="px-2.5 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-sm text-xs font-semibold transition-colors">
              Kelola
            </a>
          </div>
        </div>
        <div class="flex flex-col gap-space-sm">
          @forelse($wallets as $wallet)
            <div class="p-space-md rounded-xl bg-surface-container-low/50 flex items-center justify-between hover:bg-surface-container-low transition-colors">
              <div class="flex items-center gap-space-sm">
                <div class="w-10 h-10 rounded-lg @if($wallet->type === 'bank') bg-primary-fixed text-primary @elseif($wallet->type === 'ewallet') bg-blue-100 text-blue-700 @elseif($wallet->type === 'investment') bg-purple-100 text-purple-700 @else bg-emerald-100 text-secondary @endif flex items-center justify-center font-bold text-xs uppercase">
                  @if($wallet->type === 'cash')
                    <span class="material-symbols-outlined text-[20px]">attach_money</span>
                  @elseif($wallet->type === 'investment')
                    <span class="material-symbols-outlined text-[20px]">trending_up</span>
                  @else
                    {{ strtoupper(substr($wallet->name, 0, 4)) }}
                  @endif
                </div>
                <div class="flex flex-col">
                  <span class="font-label-md text-label-md text-on-surface font-semibold">{{ $wallet->name }}</span>
                  <span class="font-body-sm text-body-sm text-outline capitalize">{{ $wallet->type === 'investment' ? 'Investasi' : $wallet->type }}</span>
                </div>
              </div>
              <div class="text-right">
                <span class="font-label-lg text-label-lg text-on-surface font-bold">
                  Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                </span>
                <span class="block font-label-sm text-label-sm text-secondary">Aktif</span>
              </div>
            </div>
          @empty
            <div class="p-4 text-center text-outline text-sm">
              Belum ada dompet terdaftar.
            </div>
          @endforelse
        </div>
      </section>

      <!-- Pintasan Cepat Card -->
      <section class="rounded-2xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex items-center gap-space-sm pb-space-md">
          <div class="w-9 h-9 rounded-xl bg-surface-container-low text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]">bolt</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-on-surface">Pintasan Cepat</h3>
        </div>
        <div class="flex flex-col gap-space-xs">
          <a href="{{ route('transactions.create') }}"
            class="w-full flex items-center justify-between p-3 rounded-xl hover:bg-surface-container-low transition-colors text-left group">
            <div class="flex items-center gap-space-sm">
              <div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">add</span>
              </div>
              <span class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">Catat Transaksi Baru</span>
            </div>
            <span class="material-symbols-outlined text-[18px] text-outline group-hover:translate-x-1 transition-transform">chevron_right</span>
          </a>
          <a href="{{ route('history') }}"
            class="w-full flex items-center justify-between p-3 rounded-xl hover:bg-surface-container-low transition-colors text-left group">
            <div class="flex items-center gap-space-sm">
              <div class="w-8 h-8 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">analytics</span>
              </div>
              <span class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">Lihat History &amp; Analisis</span>
            </div>
            <span class="material-symbols-outlined text-[18px] text-outline group-hover:translate-x-1 transition-transform">chevron_right</span>
          </a>
          <a href="{{ route('budgets.index') }}"
            class="w-full flex items-center justify-between p-3 rounded-xl hover:bg-surface-container-low transition-colors text-left group">
            <div class="flex items-center gap-space-sm">
              <div class="w-8 h-8 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">tune</span>
              </div>
              <span class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">Atur Pos Anggaran Bulanan</span>
            </div>
            <span class="material-symbols-outlined text-[18px] text-outline group-hover:translate-x-1 transition-transform">chevron_right</span>
          </a>
        </div>
      </section>
    </div>
  </div>
</div>
@endsection
