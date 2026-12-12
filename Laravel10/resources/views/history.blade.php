@extends('layouts.app')

@section('title', 'History & Analisis - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl">
  <!-- Page Header & Filter Bar -->
  <div class="flex flex-col gap-space-lg mb-space-xl">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
      <div>
        <div class="flex items-center gap-space-xs text-primary font-label-md text-label-md uppercase tracking-wider mb-1">
          <span class="material-symbols-outlined text-[18px]">analytics</span>
          <span>Financial Intelligence &amp; Audit</span>
        </div>
        <h1 class="font-headline-lg text-headline-lg text-on-surface">History &amp; Analisis Keuangan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
          Pantau performa arus kas, perbandingan pemasukan vs pengeluaran, dan komposisi kategori secara mendalam dengan akurasi pembukuan Bara Finance.
        </p>
      </div>

      <!-- Filter Periode (Bulan & Tahun) -->
      <form method="GET" action="{{ route('history') }}" class="flex items-center gap-space-xs bg-surface-container-lowest p-2 rounded-2xl shadow-sm border border-surface-container-low">
        <div class="relative">
          <select name="month" class="h-10 pl-3 pr-8 bg-surface-container-low rounded-xl text-xs font-semibold text-on-surface appearance-none focus:outline-none cursor-pointer">
            @foreach($monthNames as $mNum => $mName)
              <option value="{{ $mNum }}" @selected($month == $mNum)>{{ $mName }}</option>
            @endforeach
          </select>
          <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[16px]">expand_more</span>
        </div>

        <div class="relative">
          <select name="year" class="h-10 pl-3 pr-8 bg-surface-container-low rounded-xl text-xs font-semibold text-on-surface appearance-none focus:outline-none cursor-pointer">
            @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
              <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
            @endfor
          </select>
          <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[16px]">expand_more</span>
        </div>

        <button type="submit" class="h-10 px-3 bg-primary text-white rounded-xl text-xs font-semibold hover:bg-primary-container transition-colors flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">filter_alt</span>
          <span>Pilih</span>
        </button>
      </form>
    </div>
  </div>

  <!-- High-Level Comparison Summary Metric Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
    <!-- Card 1: Pemasukan Bersih -->
    <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-space-sm">
        <span class="font-label-md text-label-md text-outline">Total Pemasukan</span>
        <div class="w-9 h-9 rounded-xl bg-secondary-container/40 text-secondary flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]">trending_up</span>
        </div>
      </div>
      <div>
        <div class="font-currency-stat text-currency-stat text-on-surface font-bold tracking-tight">
          Rp {{ number_format($totalIncome, 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-1 mt-2 text-secondary font-label-sm text-label-sm font-semibold">
          <span class="material-symbols-outlined text-[16px]">north_east</span>
          <span>{{ $incomeSourcesCount }} Kategori Sumber</span>
        </div>
      </div>
      <div class="w-full bg-surface-container-low h-1.5 rounded-full overflow-hidden mt-space-md">
        <div class="bg-secondary h-full rounded-full" style="width: {{ $totalIncome > 0 ? 100 : 0 }}%;"></div>
      </div>
    </div>

    <!-- Card 2: Total Pengeluaran -->
    <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-space-sm">
        <span class="font-label-md text-label-md text-outline">Total Pengeluaran</span>
        <div class="w-9 h-9 rounded-xl bg-error-container/40 text-tertiary flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]">trending_down</span>
        </div>
      </div>
      <div>
        <div class="font-currency-stat text-currency-stat text-on-surface font-bold tracking-tight">
          Rp {{ number_format($totalExpense, 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-1 mt-2 @if($netCashflow >= 0) text-secondary @else text-tertiary @endif font-label-sm text-label-sm font-semibold">
          <span class="material-symbols-outlined text-[16px]">
            {{ $netCashflow >= 0 ? 'check_circle' : 'warning' }}
          </span>
          <span>{{ $netCashflow >= 0 ? 'Terkendali dalam batas kas' : 'Pengeluaran melebihi kas' }}</span>
        </div>
      </div>
      <div class="w-full bg-surface-container-low h-1.5 rounded-full overflow-hidden mt-space-md">
        <div class="bg-tertiary h-full rounded-full" style="width: {{ $totalIncome > 0 ? min(100, round(($totalExpense / $totalIncome) * 100)) : ($totalExpense > 0 ? 100 : 0) }}%;"></div>
      </div>
    </div>

    <!-- Card 3: Rasio Tabungan / Net Cash Flow -->
    <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-space-sm">
        <span class="font-label-md text-label-md text-outline">Net Cash Flow (Surplus)</span>
        <div class="w-9 h-9 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
        </div>
      </div>
      <div>
        <div class="font-currency-stat text-currency-stat @if($netCashflow >= 0) text-primary @else text-tertiary @endif font-bold tracking-tight">
          {{ $netCashflow >= 0 ? '+' : '-' }}Rp {{ number_format(abs($netCashflow), 0, ',', '.') }}
        </div>
        <div class="flex items-center gap-1 mt-2 text-on-surface-variant font-label-sm text-label-sm">
          <span class="px-1.5 py-0.5 rounded @if($netCashflow >= 0) bg-secondary-container text-on-secondary-container @else bg-error-container text-on-error-container @endif font-semibold">
            {{ $netCashflow >= 0 ? 'Surplus' : 'Defisit' }} {{ abs($savingsRatio) }}%
          </span>
        </div>
      </div>
      <div class="w-full bg-surface-container-low h-1.5 rounded-full overflow-hidden mt-space-md">
        <div class="bg-primary h-full rounded-full" style="width: {{ max(0, min(100, $savingsRatio)) }}%;"></div>
      </div>
    </div>

    <!-- Card 4: Rata-rata Pengeluaran Harian -->
    <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-space-sm">
        <span class="font-label-md text-label-md text-outline">Rata-rata Harian</span>
        <div class="w-9 h-9 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]">pace</span>
        </div>
      </div>
      <div>
        <div class="font-currency-stat text-currency-stat text-on-surface font-bold tracking-tight">
          Rp {{ number_format($dailyAverage, 0, ',', '.') }} <span class="font-body-sm text-body-sm font-normal text-outline">/ hari</span>
        </div>
        <div class="flex items-center gap-1 mt-2 text-on-surface-variant font-label-sm text-label-sm">
          <span>Periode {{ $monthNames[$month] }} {{ $year }}</span>
        </div>
      </div>
      <div class="w-full bg-surface-container-low h-1.5 rounded-full overflow-hidden mt-space-md">
        <div class="bg-secondary-fixed-dim h-full rounded-full" style="width: 50%;"></div>
      </div>
    </div>
  </div>

  <!-- Central Visualizations Section: 2 Columns Side-by-Side -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg mb-space-xl">
    <!-- Chart 1 (Left 7 Cols): Histogram / Bar Chart Comparison -->
    <div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
      <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-space-sm">
          <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Arus Kas Mingguan</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Perbandingan Pemasukan vs Pengeluaran per Minggu</p>
          </div>
          <!-- Legend -->
          <div class="flex items-center gap-space-md">
            <div class="flex items-center gap-1.5">
              <span class="w-3 h-3 rounded bg-secondary"></span>
              <span class="font-label-sm text-label-sm text-on-surface-variant">Pemasukan</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="w-3 h-3 rounded bg-tertiary"></span>
              <span class="font-label-sm text-label-sm text-on-surface-variant">Pengeluaran</span>
            </div>
          </div>
        </div>

        <!-- SVG Histogram Chart Dinamis -->
        <div class="w-full h-72 relative mt-space-sm">
          <svg class="w-full h-full overflow-visible" preserveaspectratio="none" viewbox="0 0 540 220">
            <!-- Grid Lines -->
            <line stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1" x1="40" x2="530" y1="20" y2="20"></line>
            <text class="font-label-sm" fill="#747686" font-size="10" text-anchor="end" x="32" y="24">Maks</text>
            <line stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1" x1="40" x2="530" y1="75" y2="75"></line>
            <line stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1" x1="40" x2="530" y1="130" y2="130"></line>
            <line stroke="#CBD5E1" stroke-width="1" x1="40" x2="530" y1="180" y2="180"></line>
            <text class="font-label-sm" fill="#747686" font-size="10" text-anchor="end" x="32" y="184">0</text>

            @php
              $xOffsets = [1 => 80, 2 => 190, 3 => 300, 4 => 410];
            @endphp

            @foreach($weeklyChart as $w => $bar)
              @php
                $xBase = $xOffsets[$w];
              @endphp
              <g class="transition-all hover:opacity-90 cursor-pointer">
                <!-- Bar Pemasukan (Hijau) -->
                <rect fill="#006c49" height="{{ $bar['in_height'] }}" rx="4" width="22" x="{{ $xBase }}" y="{{ $bar['in_y'] }}"></rect>
                <!-- Bar Pengeluaran (Merah) -->
                <rect fill="#9b0015" height="{{ $bar['out_height'] }}" rx="4" width="22" x="{{ $xBase + 26 }}" y="{{ $bar['out_y'] }}"></rect>
                <!-- Label Minggu -->
                <text fill="#0b1c30" font-size="11" font-weight="600" text-anchor="middle" x="{{ $xBase + 24 }}" y="200">{{ $bar['label'] }}</text>
                <!-- Teks Nominal Ringkas -->
                @if($bar['income'] > 0)
                  <text fill="#006c49" font-size="9" font-weight="600" text-anchor="middle" x="{{ $xBase + 11 }}" y="{{ max(14, $bar['in_y'] - 6) }}">
                    {{ $bar['income'] >= 1000000 ? round($bar['income']/1000000, 1).'jt' : round($bar['income']/1000).'k' }}
                  </text>
                @endif
                @if($bar['expense'] > 0)
                  <text fill="#9b0015" font-size="9" font-weight="600" text-anchor="middle" x="{{ $xBase + 37 }}" y="{{ max(14, $bar['out_y'] - 6) }}">
                    {{ $bar['expense'] >= 1000000 ? round($bar['expense']/1000000, 1).'jt' : round($bar['expense']/1000).'k' }}
                  </text>
                @endif
              </g>
            @endforeach
          </svg>
        </div>
      </div>
    </div>

    <!-- Chart 2 (Right 5 Cols): Donut & Category Breakdown -->
    <div class="lg:col-span-5 bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between mb-space-sm">
          <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Komposisi Pengeluaran</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Berdasarkan kategori pengeluaran</p>
          </div>
          <span class="material-symbols-outlined text-outline">pie_chart</span>
        </div>

        <div class="flex flex-col gap-3.5 my-space-md">
          @php
            $barColors = ['bg-primary', 'bg-tertiary', 'bg-orange-500', 'bg-purple-600', 'bg-secondary', 'bg-blue-500', 'bg-pink-500', 'bg-amber-600'];
          @endphp

          @forelse($categoryBreakdown as $idx => $cat)
            @php
              $color = $barColors[$idx % count($barColors)];
            @endphp
            <div>
              <div class="flex items-center justify-between font-label-sm text-label-sm mb-1">
                <span class="text-on-surface font-semibold flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full {{ $color }}"></span>
                  <span>{{ $cat['name'] }}</span>
                </span>
                <span class="text-on-surface-variant font-medium">
                  {{ $cat['percentage'] }}% (Rp {{ number_format($cat['amount'], 0, ',', '.') }})
                </span>
              </div>
              <div class="w-full bg-surface-container-low h-2 rounded-full overflow-hidden">
                <div class="{{ $color }} h-full rounded-full transition-all" style="width: {{ $cat['percentage'] }}%;"></div>
              </div>
            </div>
          @empty
            <div class="py-10 text-center text-outline">
              <span class="material-symbols-outlined text-[32px] text-outline mb-1">pie_chart</span>
              <p class="text-sm font-medium">Belum ada data pengeluaran pada periode ini.</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- Historical Transaction Ledger & Audit Section -->
  <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden flex flex-col">
    <div class="p-space-lg flex flex-col sm:flex-row sm:items-center justify-between gap-space-md border-b border-surface-container-low">
      <div>
        <h2 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Transaksi ({{ $monthNames[$month] }} {{ $year }})</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Daftar mutasi transaksi pada periode terpilih</p>
      </div>
      <a href="{{ route('transactions.index') }}" class="text-primary font-label-md text-label-md font-semibold hover:underline flex items-center gap-1">
        <span>Kelola di Menu Transaksi</span>
        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
      </a>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto">
      <table class="w-full text-left font-body-sm text-body-sm">
        <thead class="bg-surface-container-low text-outline uppercase font-label-sm text-label-sm tracking-wider">
          <tr>
            <th class="py-3 px-space-lg" scope="col">Tanggal</th>
            <th class="py-3 px-space-md" scope="col">Keterangan</th>
            <th class="py-3 px-space-md" scope="col">Kategori</th>
            <th class="py-3 px-space-md" scope="col">Dompet</th>
            <th class="py-3 px-space-lg text-right" scope="col">Jumlah (IDR)</th>
          </tr>
        </thead>
        <tbody class="text-on-surface divide-y divide-surface-container">
          @forelse($transactions as $t)
            <tr class="hover:bg-surface-container-low/50 transition-colors">
              <td class="py-space-md px-space-lg whitespace-nowrap font-medium">
                {{ date('d M Y', strtotime($t->date)) }}
              </td>
              <td class="py-space-md px-space-md font-semibold text-on-surface">
                {{ $t->description }}
              </td>
              <td class="py-space-md px-space-md whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-full @if($t->type === 'pemasukan') bg-secondary-container/50 text-secondary @else bg-surface-container text-on-surface-variant @endif font-label-sm text-label-sm font-semibold inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px]">{{ $t->category->icon ?? 'category' }}</span>
                  <span>{{ $t->category->name ?? 'Lainnya' }}</span>
                </span>
              </td>
              <td class="py-space-md px-space-md whitespace-nowrap">
                {{ $t->wallet->name ?? 'Dompet' }}
              </td>
              <td class="py-space-md px-space-lg text-right font-bold whitespace-nowrap @if($t->type === 'pemasukan') text-secondary @else text-tertiary @endif">
                {{ $t->type === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($t->amount, 0, ',', '.') }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-outline">
                Tidak ada data transaksi pada periode {{ $monthNames[$month] }} {{ $year }}.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
