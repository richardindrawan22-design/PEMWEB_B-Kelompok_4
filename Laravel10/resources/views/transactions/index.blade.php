@extends('layouts.app')

@section('title', 'Kelola Transaksi - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl">
  <!-- Top Bar: Title & Primary Action -->
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-xl">
    <div>
      <div class="flex items-center gap-space-sm mb-space-xs">
        <span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">
          <span class="material-symbols-outlined text-[14px] text-primary">receipt_long</span>
          Ledger &amp; Pembukuan
        </span>
        <span class="text-outline text-label-sm">•</span>
        <span class="font-label-sm text-label-sm text-secondary flex items-center gap-1 font-semibold">
          <span class="w-2 h-2 rounded-full bg-secondary inline-block animate-pulse"></span>
          Data Real-time
        </span>
      </div>
      <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Kelola Transaksi</h1>
      <p class="font-body-md text-body-md text-outline mt-1 max-w-2xl">
        Pencatatan real-time dan validasi sistem pembukuan terpadu Bara Finance.
      </p>
    </div>
    <!-- Tombol Catat Transaksi Baru -->
    <div class="flex flex-wrap items-center gap-space-sm">
      <a href="{{ route('transactions.create') }}" class="h-11 px-space-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md rounded-xl shadow-md flex items-center gap-space-sm transition-all">
        <span class="material-symbols-outlined text-[18px]">add</span>
        <span>Catat Transaksi</span>
      </a>
    </div>
  </div>

  <!-- Flash Message Notifikasi Sukses -->
  @if(session('success'))
    <div class="mb-space-lg p-space-md rounded-xl bg-secondary-container/50 border border-secondary/30 flex items-center justify-between text-on-secondary-container text-sm">
      <div class="flex items-center gap-space-sm">
        <span class="material-symbols-outlined text-secondary text-[22px]">check_circle</span>
        <span class="font-medium">{{ session('success') }}</span>
      </div>
      <button type="button" onclick="this.parentElement.remove()" class="text-on-secondary-container/70 hover:text-on-secondary-container">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
  @endif

  <!-- Metric Badges / Ringkasan Finansial -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md mb-space-xl">
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
      <div>
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Total Transaksi</p>
        <p class="font-currency-stat text-currency-stat text-on-surface mt-1">{{ number_format($totalCount, 0, ',', '.') }} <span class="font-label-md text-label-md text-outline font-normal">Data</span></p>
        <span class="font-body-sm text-body-sm text-outline mt-0.5 block">Semua riwayat</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
        <span class="material-symbols-outlined text-[24px]">dataset</span>
      </div>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
      <div>
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Total Pemasukan</p>
        <p class="font-currency-stat text-currency-stat text-secondary mt-1">+Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
        <span class="font-body-sm text-body-sm text-secondary mt-0.5 block font-semibold">Arus Kas Masuk</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
        <span class="material-symbols-outlined text-[24px]">arrow_downward_alt</span>
      </div>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
      <div>
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Total Pengeluaran</p>
        <p class="font-currency-stat text-currency-stat text-tertiary mt-1">-Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        <span class="font-body-sm text-body-sm text-tertiary mt-0.5 block font-semibold">Arus Kas Keluar</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-error-container text-on-error-container flex items-center justify-center">
        <span class="material-symbols-outlined text-[24px]">arrow_upward_alt</span>
      </div>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
      <div>
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Net Cashflow</p>
        <p class="font-currency-stat text-currency-stat @if($netCashflow >= 0) text-secondary @else text-tertiary @endif mt-1">
          {{ $netCashflow >= 0 ? '+' : '-' }}Rp {{ number_format(abs($netCashflow), 0, ',', '.') }}
        </p>
        <span class="font-body-sm text-body-sm @if($netCashflow >= 0) text-secondary @else text-tertiary @endif font-medium mt-0.5 flex items-center gap-0.5">
          <span class="material-symbols-outlined text-[14px]">{{ $netCashflow >= 0 ? 'trending_up' : 'trending_down' }}</span>
          {{ $netCashflow >= 0 ? 'Surplus operasional' : 'Defisit operasional' }}
        </span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-secondary">
        <span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
      </div>
    </div>
  </div>

  <!-- Filter & Search Toolbar (Form GET) -->
  <form method="GET" action="{{ route('transactions.index') }}" class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm mb-space-lg">
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
      <!-- Search Input -->
      <div class="relative flex-1 min-w-[260px]">
        <span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
        <input 
          type="text" 
          name="search" 
          value="{{ request('search') }}"
          placeholder="Cari keterangan, catatan, atau nominal..."
          class="w-full h-11 pl-11 pr-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all"
        />
      </div>

      <!-- Filters Group -->
      <div class="flex flex-wrap items-center gap-space-xs">
        <!-- Filter Tabs Jenis -->
        <input type="hidden" name="type" id="filterTypeInput" value="{{ request('type') }}">
        <div class="flex items-center gap-1 bg-surface-container-low p-1 rounded-xl">
          <button 
            type="button" 
            onclick="setTypeFilter('')" 
            class="px-space-md py-1.5 rounded-lg text-sm font-semibold transition-all @if(!request('type')) bg-surface-container-lowest text-primary shadow-sm @else text-outline hover:text-on-surface @endif">
            Semua
          </button>
          <button 
            type="button" 
            onclick="setTypeFilter('pemasukan')" 
            class="px-space-md py-1.5 rounded-lg text-sm font-semibold transition-all @if(request('type') == 'pemasukan') bg-surface-container-lowest text-secondary shadow-sm @else text-outline hover:text-on-surface @endif">
            Pemasukan
          </button>
          <button 
            type="button" 
            onclick="setTypeFilter('pengeluaran')" 
            class="px-space-md py-1.5 rounded-lg text-sm font-semibold transition-all @if(request('type') == 'pengeluaran') bg-surface-container-lowest text-tertiary shadow-sm @else text-outline hover:text-on-surface @endif">
            Pengeluaran
          </button>
        </div>

        <!-- Filter Dompet -->
        <div class="relative">
          <select 
            name="wallet_id" 
            onchange="this.form.submit()"
            class="h-11 px-space-md pr-8 bg-surface-container-low rounded-xl font-label-md text-label-md text-on-surface appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/20">
            <option value="">Semua Dompet</option>
            @foreach($wallets as $wallet)
              <option value="{{ $wallet->id }}" @selected(request('wallet_id') == $wallet->id)>{{ $wallet->name }}</option>
            @endforeach
          </select>
          <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
        </div>

        <!-- Filter Kategori (Dikelompokkan Pemasukan & Pengeluaran) -->
        <div class="relative">
          <select 
            name="category_id" 
            onchange="this.form.submit()"
            class="h-11 px-space-md pr-8 bg-surface-container-low rounded-xl font-label-md text-label-md text-on-surface appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/20">
            <option value="">Semua Kategori</option>
            <optgroup label="Pengeluaran">
              @foreach($categories->where('type', 'pengeluaran') as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </optgroup>
            <optgroup label="Pemasukan">
              @foreach($categories->where('type', 'pemasukan') as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </optgroup>
          </select>
          <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
        </div>

        <!-- Tombol Terapkan & Reset -->
        <button type="submit" class="h-11 px-4 bg-primary text-white rounded-xl text-sm font-medium hover:bg-primary-container transition-all flex items-center gap-1">
          <span class="material-symbols-outlined text-[18px]">filter_list</span>
          <span>Filter</span>
        </button>

        @if(request()->hasAny(['search', 'type', 'wallet_id', 'category_id']))
          <a href="{{ route('transactions.index') }}" class="h-11 px-3 bg-surface-container-low text-outline hover:text-error hover:bg-error-container/20 rounded-xl text-sm font-medium transition-all flex items-center gap-1" title="Reset Filter">
            <span class="material-symbols-outlined text-[18px]">restart_alt</span>
            <span>Reset</span>
          </a>
        @endif
      </div>
    </div>
  </form>

  <!-- Main Content Layout (Table Ledger) -->
  <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-surface-container-low text-outline font-label-sm text-label-sm uppercase tracking-wider">
            <th class="py-space-md px-space-md">Tanggal</th>
            <th class="py-space-md px-space-md">Keterangan &amp; Catatan</th>
            <th class="py-space-md px-space-sm">Kategori</th>
            <th class="py-space-md px-space-sm">Dompet / Rekening</th>
            <th class="py-space-md px-space-md text-right">Nominal (IDR)</th>
            <th class="py-space-md px-space-sm text-center w-28">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-surface-container">
          @forelse($transactions as $t)
            <tr class="hover:bg-surface-container-low/50 transition-colors">
              <!-- Tanggal -->
              <td class="py-space-md px-space-md whitespace-nowrap">
                <p class="font-label-md text-label-md text-on-surface font-semibold">
                  {{ date('d M Y', strtotime($t->date)) }}
                </p>
                <p class="font-body-sm text-body-sm text-outline capitalize">
                  {{ $t->type }}
                </p>
              </td>

              <!-- Keterangan & Catatan -->
              <td class="py-space-md px-space-md">
                <div class="flex items-center gap-space-sm">
                  <div class="w-10 h-10 rounded-xl @if($t->type === 'pemasukan') bg-secondary-container/30 text-secondary @else bg-tertiary-fixed text-on-tertiary-fixed @endif flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">{{ $t->category->icon ?? 'category' }}</span>
                  </div>
                  <div class="min-w-0 max-w-xs sm:max-w-md">
                    <p class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $t->description }}</p>
                    <p class="font-body-sm text-body-sm text-outline truncate">{{ $t->note ?: '-' }}</p>
                  </div>
                </div>
              </td>

              <!-- Kategori -->
              <td class="py-space-md px-space-sm whitespace-nowrap">
                <span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full @if($t->type === 'pemasukan') bg-secondary-container text-on-secondary-container @else bg-surface-container-high text-on-surface-variant @endif font-label-sm text-label-sm font-semibold">
                  <span class="material-symbols-outlined text-[13px]">{{ $t->category->icon ?? 'category' }}</span>
                  {{ $t->category->name ?? 'Lainnya' }}
                </span>
              </td>

              <!-- Dompet -->
              <td class="py-space-md px-space-sm whitespace-nowrap">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full @if($t->wallet && $t->wallet->type === 'bank') bg-primary @elseif($t->wallet && $t->wallet->type === 'ewallet') bg-blue-500 @elseif($t->wallet && $t->wallet->type === 'investment') bg-purple-600 @else bg-emerald-600 @endif"></span>
                  <span class="font-label-sm text-label-sm text-on-surface font-medium">{{ $t->wallet->name ?? 'Dompet Utama' }}</span>
                </div>
              </td>

              <!-- Nominal -->
              <td class="py-space-md px-space-md whitespace-nowrap text-right">
                <span class="font-label-lg text-label-lg font-bold @if($t->type === 'pemasukan') text-secondary @else text-tertiary @endif">
                  {{ $t->type === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($t->amount, 0, ',', '.') }}
                </span>
              </td>

              <!-- Tombol Aksi (Edit & Hapus) -->
              <td class="py-space-md px-space-sm text-center">
                <div class="flex items-center justify-center gap-1">
                  <!-- Edit -->
                  <a href="{{ route('transactions.edit', $t) }}" class="w-8 h-8 rounded-lg hover:bg-surface-container flex items-center justify-center text-outline hover:text-primary transition-colors" title="Edit Transaksi">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                  </a>
                  <!-- Hapus -->
                  <form action="{{ route('transactions.destroy', $t) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Saldo dompet akan disesuaikan kembali.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-lg hover:bg-error-container/40 flex items-center justify-center text-outline hover:text-tertiary transition-colors" title="Hapus Transaksi">
                      <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-12 px-4 text-center">
                <div class="flex flex-col items-center justify-center text-outline">
                  <div class="w-14 h-14 rounded-2xl bg-surface-container-low flex items-center justify-center mb-3 text-outline">
                    <span class="material-symbols-outlined text-[32px]">receipt_long</span>
                  </div>
                  <h3 class="font-semibold text-on-surface text-base">Belum Ada Transaksi Ditemukan</h3>
                  <p class="text-sm text-outline mt-1 max-w-sm">
                    @if(request()->hasAny(['search', 'type', 'wallet_id', 'category_id']))
                      Tidak ada transaksi yang cocok dengan filter yang Anda pilih.
                    @else
                      Mulai catat transaksi pertama Anda untuk melacak arus keuangan secara rapi.
                    @endif
                  </p>
                  @if(request()->hasAny(['search', 'type', 'wallet_id', 'category_id']))
                    <a href="{{ route('transactions.index') }}" class="mt-4 px-4 py-2 bg-surface-container-low text-primary text-sm font-medium rounded-xl hover:bg-surface-container transition-all">
                      Reset Filter
                    </a>
                  @else
                    <a href="{{ route('transactions.create') }}" class="mt-4 px-4 py-2 bg-primary text-white text-sm font-medium rounded-xl hover:bg-primary-container shadow transition-all">
                      + Tambah Transaksi
                    </a>
                  @endif
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Table Pagination -->
    @if($transactions->hasPages())
      <div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md border-t border-surface-container-low">
        <p class="font-body-sm text-body-sm text-outline">
          Menampilkan {{ $transactions->firstItem() }} sampai {{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
        </p>
        <div class="flex items-center gap-1">
          {{-- Tombol Previous --}}
          @if ($transactions->onFirstPage())
            <span class="w-9 h-9 rounded-xl bg-surface-container-low text-outline/50 flex items-center justify-center cursor-not-allowed">
              <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </span>
          @else
            <a href="{{ $transactions->previousPageUrl() }}" class="w-9 h-9 rounded-xl bg-surface-container-low text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors">
              <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </a>
          @endif

          {{-- Nomor Halaman Aktif --}}
          <span class="px-3 h-9 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md flex items-center justify-center shadow-sm">
            {{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}
          </span>

          {{-- Tombol Next --}}
          @if ($transactions->hasMorePages())
            <a href="{{ $transactions->nextPageUrl() }}" class="w-9 h-9 rounded-xl bg-surface-container-low text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors">
              <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </a>
          @else
            <span class="w-9 h-9 rounded-xl bg-surface-container-low text-outline/50 flex items-center justify-center cursor-not-allowed">
              <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </span>
          @endif
        </div>
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
  function setTypeFilter(val) {
    document.getElementById('filterTypeInput').value = val;
    document.getElementById('filterTypeInput').form.submit();
  }
</script>
@endpush
