@extends('layouts.app')

@section('title', 'Dompet & Rekening - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl">
  <!-- Header & Tombol Tambah -->
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-xl">
    <div>
      <div class="flex items-center gap-space-xs text-primary font-label-md text-label-md uppercase tracking-wider mb-1">
        <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
        <span>Manajemen Aset Likuid</span>
      </div>
      <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Dompet &amp; Rekening</h1>
      <p class="font-body-md text-body-md text-outline mt-1 max-w-2xl">
        Kelola seluruh sumber dana Anda mulai dari rekening bank, e-wallet, uang tunai, hingga rekening investasi dalam satu tempat.
      </p>
    </div>

    <a href="{{ route('wallets.create') }}" class="h-11 px-space-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md rounded-xl shadow-md flex items-center gap-space-sm transition-all self-start lg:self-auto">
      <span class="material-symbols-outlined text-[18px]">add</span>
      <span>Tambah Dompet Baru</span>
    </a>
  </div>

  <!-- Flash Notifications -->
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

  @if(session('error'))
    <div class="mb-space-lg p-space-md rounded-xl bg-error-container/60 border border-error/30 flex items-center justify-between text-on-error-container text-sm">
      <div class="flex items-center gap-space-sm">
        <span class="material-symbols-outlined text-error text-[22px]">error</span>
        <span class="font-medium">{{ session('error') }}</span>
      </div>
      <button type="button" onclick="this.parentElement.remove()" class="text-on-error-container/70 hover:text-on-error-container">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
  @endif

  <!-- Summary Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg mb-space-xl">
    <div class="bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-2xl p-space-lg shadow-md flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="font-label-sm text-label-sm uppercase tracking-wider text-primary-fixed">Total Saldo Keseluruhan</span>
        <span class="material-symbols-outlined text-[24px] text-primary-fixed">account_balance</span>
      </div>
      <div class="mt-space-md">
        <h2 class="font-currency-stat text-currency-stat font-bold text-white tracking-tight">
          Rp {{ number_format($totalBalance, 0, ',', '.') }}
        </h2>
        <span class="text-xs text-primary-fixed-dim mt-1 block">Gabungan dari {{ $wallets->count() }} dompet aktif</span>
      </div>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm border border-surface-container-low flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Jumlah Dompet Terdaftar</span>
        <div class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-[22px]">wallet</span>
        </div>
      </div>
      <div class="mt-space-md">
        <h3 class="font-currency-stat text-currency-stat text-on-surface font-bold">
          {{ $wallets->count() }} <span class="text-base font-medium text-outline">Dompet</span>
        </h3>
        <span class="text-xs text-secondary font-medium mt-1 block">Siap digunakan untuk pencatatan</span>
      </div>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm border border-surface-container-low flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Saldo Terbesar</span>
        <div class="w-10 h-10 rounded-xl bg-secondary-container/40 text-secondary flex items-center justify-center">
          <span class="material-symbols-outlined text-[22px]">savings</span>
        </div>
      </div>
      <div class="mt-space-md">
        @if($largestWallet)
          <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">{{ $largestWallet->name }}</h3>
          <span class="text-sm font-bold text-secondary mt-1 block">Rp {{ number_format($largestWallet->balance, 0, ',', '.') }}</span>
        @else
          <h3 class="font-headline-sm text-headline-sm text-outline">Belum Ada</h3>
        @endif
      </div>
    </div>
  </div>

  <!-- Grid Daftar Dompet -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
    @forelse($wallets as $wallet)
      @php
        $typeInfo = match($wallet->type) {
            'bank'       => ['label' => 'Rekening Bank', 'icon' => 'account_balance', 'badge' => 'bg-primary-fixed text-primary', 'avatar' => 'bg-primary-fixed text-primary'],
            'ewallet'    => ['label' => 'E-Wallet', 'icon' => 'smartphone', 'badge' => 'bg-blue-100 text-blue-700', 'avatar' => 'bg-blue-100 text-blue-700'],
            'investment' => ['label' => 'Investasi / RDN', 'icon' => 'trending_up', 'badge' => 'bg-purple-100 text-purple-700', 'avatar' => 'bg-purple-100 text-purple-700'],
            default      => ['label' => 'Uang Tunai', 'icon' => 'payments', 'badge' => 'bg-emerald-100 text-secondary', 'avatar' => 'bg-emerald-100 text-secondary'],
        };
      @endphp

      <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm border border-surface-container-low flex flex-col justify-between hover:shadow-md transition-all">
        <div>
          <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-space-sm min-w-0">
              <div class="w-12 h-12 rounded-xl {{ $typeInfo['avatar'] }} flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]">{{ $typeInfo['icon'] }}</span>
              </div>
              <div class="min-w-0">
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">{{ $wallet->name }}</h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $typeInfo['badge'] }} mt-0.5">
                  {{ $typeInfo['label'] }}
                </span>
              </div>
            </div>
            <span class="text-xs text-outline font-medium whitespace-nowrap">{{ $wallet->transactions_count }} mutasi</span>
          </div>

          <div class="mt-space-lg p-3.5 rounded-xl bg-surface-container-low/60">
            <span class="text-xs text-outline block">Saldo Saat Ini</span>
            <p class="font-currency-stat text-2xl font-bold @if($wallet->balance < 0) text-tertiary @else text-on-surface @endif mt-0.5">
              Rp {{ number_format($wallet->balance, 0, ',', '.') }}
            </p>
          </div>
        </div>

        <div class="mt-space-md pt-space-sm flex items-center gap-2 border-t border-surface-container-low">
          <a href="{{ route('transactions.index', ['wallet_id' => $wallet->id]) }}" class="flex-1 h-9 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-sm text-xs flex items-center justify-center gap-1 transition-all">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
            <span>Mutasi</span>
          </a>
          <a href="{{ route('wallets.edit', $wallet) }}" class="h-9 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-primary flex items-center justify-center transition-all" title="Edit Dompet">
            <span class="material-symbols-outlined text-[16px]">edit</span>
          </a>
          <form action="{{ route('wallets.destroy', $wallet) }}" method="POST" onsubmit="return confirm('Hapus dompet {{ $wallet->name }}?');" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="h-9 px-3 rounded-lg bg-surface-container-low hover:bg-error-container/40 text-on-surface-variant hover:text-tertiary flex items-center justify-center transition-all" title="Hapus Dompet">
              <span class="material-symbols-outlined text-[16px]">delete</span>
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="col-span-full py-12 px-4 bg-surface-container-lowest rounded-2xl shadow-sm text-center">
        <div class="w-14 h-14 rounded-2xl bg-surface-container-low flex items-center justify-center mx-auto mb-3 text-outline">
          <span class="material-symbols-outlined text-[32px]">account_balance_wallet</span>
        </div>
        <h3 class="font-semibold text-on-surface text-base">Belum Ada Dompet Terdaftar</h3>
        <p class="text-sm text-outline mt-1 max-w-sm mx-auto">
          Tambahkan dompet atau rekening bank Anda agar bisa mulai mencatat pemasukan dan pengeluaran.
        </p>
        <a href="{{ route('wallets.create') }}" class="mt-4 inline-block px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-xl hover:bg-primary-container shadow transition-all">
          + Tambah Dompet Pertama
        </a>
      </div>
    @endforelse
  </div>
</div>
@endsection

