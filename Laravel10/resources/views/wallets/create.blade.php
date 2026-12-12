@extends('layouts.app')

@section('title', 'Tambah Dompet Baru - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl max-w-2xl mx-auto">
  <!-- Back Button & Header -->
  <div class="mb-space-lg">
    <a href="{{ route('wallets.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-outline hover:text-primary transition-colors mb-space-sm">
      <span class="material-symbols-outlined text-[18px]">arrow_back</span>
      <span>Kembali ke Daftar Dompet</span>
    </a>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Tambah Dompet / Rekening Baru</h1>
    <p class="font-body-md text-body-md text-outline mt-1">
      Tambahkan rekening bank, dompet digital (e-wallet), kas tunai, atau akun investasi untuk memisahkan pencatatan saldo Anda.
    </p>
  </div>

  <!-- Form Card -->
  <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-surface-container-low">
    <form action="{{ route('wallets.store') }}" method="POST" class="space-y-6">
      @csrf
      @if(request('redirect_to'))
        <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
      @endif

      <!-- Jenis Dompet -->
      <div>
        <label class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-2">
          Jenis Dompet / Rekening <span class="text-error">*</span>
        </label>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <label class="relative flex flex-col items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/30 border-surface-container-high hover:border-outline-variant text-center">
            <input type="radio" name="type" value="bank" class="sr-only" @checked(old('type', 'bank') === 'bank')>
            <span class="material-symbols-outlined text-primary text-[24px] mb-1">account_balance</span>
            <span class="font-semibold text-xs text-on-surface">Rekening Bank</span>
          </label>

          <label class="relative flex flex-col items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/30 border-surface-container-high hover:border-outline-variant text-center">
            <input type="radio" name="type" value="ewallet" class="sr-only" @checked(old('type') === 'ewallet')>
            <span class="material-symbols-outlined text-blue-600 text-[24px] mb-1">smartphone</span>
            <span class="font-semibold text-xs text-on-surface">E-Wallet</span>
          </label>

          <label class="relative flex flex-col items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/30 border-surface-container-high hover:border-outline-variant text-center">
            <input type="radio" name="type" value="cash" class="sr-only" @checked(old('type') === 'cash')>
            <span class="material-symbols-outlined text-secondary text-[24px] mb-1">payments</span>
            <span class="font-semibold text-xs text-on-surface">Uang Tunai</span>
          </label>

          <label class="relative flex flex-col items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/30 border-surface-container-high hover:border-outline-variant text-center">
            <input type="radio" name="type" value="investment" class="sr-only" @checked(old('type') === 'investment')>
            <span class="material-symbols-outlined text-purple-600 text-[24px] mb-1">trending_up</span>
            <span class="font-semibold text-xs text-on-surface">Investasi / RDN</span>
          </label>
        </div>
        @error('type')
          <p class="text-xs text-error mt-1.5 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Nama Dompet -->
      <div>
        <label for="name" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Nama Dompet / Rekening <span class="text-error">*</span>
        </label>
        <input 
          type="text" 
          name="name" 
          id="name" 
          value="{{ old('name') }}" 
          required 
          placeholder="Contoh: Bank BCA, SeaBank, GoPay, OVO, Dompet Saku"
          class="w-full px-4 py-2.5 bg-surface-container-low border @error('name') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        />
        <!-- Saran Cepat Nama Dompet -->
        <div class="flex flex-wrap gap-1.5 mt-2">
          @foreach(['BCA', 'Mandiri', 'BRI', 'SeaBank', 'GoPay', 'OVO', 'ShopeePay', 'Kas Harian'] as $preset)
            <button type="button" onclick="document.getElementById('name').value='{{ $preset }}'" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-[11px] font-medium text-on-surface-variant transition-colors">
              + {{ $preset }}
            </button>
          @endforeach
        </div>
        @error('name')
          <p class="text-xs text-error mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Saldo Awal -->
      <div>
        <label for="balance" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Saldo Awal (IDR) <span class="text-error">*</span>
        </label>
        <div class="relative">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-sm text-outline">Rp</span>
          <input 
            type="number" 
            name="balance" 
            id="balance" 
            value="{{ old('balance', 0) }}" 
            required 
            min="0" 
            step="any"
            placeholder="0"
            class="w-full pl-11 pr-4 py-2.5 bg-surface-container-low border @error('balance') border-error @else border-outline-variant/50 @enderror rounded-xl font-semibold text-on-surface text-base focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
          />
        </div>
        <p class="text-xs text-outline mt-1">Masukkan jumlah saldo yang tersedia di dompet ini saat ini (isi 0 jika kosong).</p>
        @error('balance')
          <p class="text-xs text-error mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-container-low">
        <a href="{{ route('wallets.index') }}" class="px-5 py-2.5 bg-surface-container-low hover:bg-surface-container text-on-surface font-semibold rounded-xl text-sm transition-all">
          Batal
        </a>
        <button 
          type="submit" 
          class="px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2"
        >
          <span class="material-symbols-outlined text-[18px]">save</span>
          <span>Simpan Dompet</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

