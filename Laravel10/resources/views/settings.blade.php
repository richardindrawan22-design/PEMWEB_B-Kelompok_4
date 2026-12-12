@extends('layouts.app')

@section('title', 'Pengaturan Akun - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl max-w-2xl mx-auto">
  <!-- Header -->
  <div class="mb-space-lg">
    <div class="flex items-center gap-space-xs text-primary font-label-md text-label-md uppercase tracking-wider mb-1">
      <span class="material-symbols-outlined text-[18px]">settings</span>
      <span>Manajemen Pengguna</span>
    </div>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Pengaturan Akun</h1>
    <p class="font-body-md text-body-md text-outline mt-1">
      Informasi profil pengguna aktif di aplikasi Bara Finance.
    </p>
  </div>

  <!-- Profile Card -->
  <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-surface-container-low space-y-6">
    <div class="flex items-center gap-5">
      <!-- Inisial Avatar Besar -->
      <div class="w-16 h-16 rounded-2xl bg-primary text-white flex items-center justify-center font-bold text-2xl shadow-md ring-4 ring-primary-fixed">
        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
      </div>
      <div>
        <h2 class="text-xl font-bold text-on-surface">{{ Auth::user()->name }}</h2>
        <p class="text-sm text-outline">{{ Auth::user()->email }}</p>
        <span class="inline-flex items-center gap-1 mt-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-xs font-semibold">
          <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
          Akun Terverifikasi
        </span>
      </div>
    </div>

    <!-- Info Detail -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-surface-container-low">
      <div class="p-3.5 bg-surface-container-low/50 rounded-xl">
        <span class="text-xs text-outline block">Nama Lengkap</span>
        <span class="text-sm font-semibold text-on-surface mt-0.5 block">{{ Auth::user()->name }}</span>
      </div>
      <div class="p-3.5 bg-surface-container-low/50 rounded-xl">
        <span class="text-xs text-outline block">Alamat Email</span>
        <span class="text-sm font-semibold text-on-surface mt-0.5 block">{{ Auth::user()->email }}</span>
      </div>
      <div class="p-3.5 bg-surface-container-low/50 rounded-xl">
        <span class="text-xs text-outline block">Bergabung Sejak</span>
        <span class="text-sm font-semibold text-on-surface mt-0.5 block">{{ Auth::user()->created_at ? Auth::user()->created_at->locale('id')->translatedFormat('d F Y') : '-' }}</span>
      </div>
      <div class="p-3.5 bg-surface-container-low/50 rounded-xl flex items-center justify-between">
        <div>
          <span class="text-xs text-outline block">Total Dompet Aktif</span>
          <span class="text-sm font-semibold text-on-surface mt-0.5 block">{{ Auth::user()->wallets ? Auth::user()->wallets->count() : 0 }} Dompet</span>
        </div>
        <a href="{{ route('wallets.index') }}" class="text-xs font-semibold text-primary hover:underline flex items-center gap-0.5">
          <span>Kelola</span>
          <span class="material-symbols-outlined text-[15px]">chevron_right</span>
        </a>
      </div>
    </div>

    <!-- Tombol Logout -->
    <div class="pt-4 border-t border-surface-container-low flex items-center justify-between">
      <p class="text-xs text-outline">Keluar dari sesi akun ini di perangkat ini.</p>
      <form action="{{ route('logout') }}" method="POST" class="inline">
        @csrf
        <button 
          type="submit" 
          class="px-5 py-2.5 bg-error-container/40 hover:bg-error-container text-tertiary font-semibold rounded-xl text-sm transition-all flex items-center gap-2"
        >
          <span class="material-symbols-outlined text-[18px]">logout</span>
          <span>Keluar Akun</span>
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

