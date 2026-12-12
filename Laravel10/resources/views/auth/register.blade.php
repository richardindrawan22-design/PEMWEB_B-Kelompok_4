@extends('layouts.auth')

@section('title', 'Daftar Akun - Bara Finance')

@section('content')
  <div class="mb-6">
    <h2 class="text-xl font-bold text-on-surface">Buat Akun Baru</h2>
    <p class="text-sm text-on-surface-variant mt-0.5">Mulai kelola keuangan Anda secara cerdas</p>
  </div>

  <form action="{{ route('register') }}" method="POST" class="space-y-4">
    @csrf

    <!-- Input Nama Lengkap -->
    <div>
      <label for="name" class="block text-xs font-semibold text-on-surface mb-1.5">Nama Lengkap</label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">person</span>
        <input 
          type="text" 
          name="name" 
          id="name" 
          value="{{ old('name') }}" 
          required 
          autofocus 
          placeholder="Contoh: Siti Rahmawati"
          class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border @error('name') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        />
      </div>
      @error('name')
        <p class="text-xs text-error mt-1 flex items-center gap-1">
          <span class="material-symbols-outlined text-[14px]">info</span>
          {{ $message }}
        </p>
      @enderror
    </div>

    <!-- Input Email -->
    <div>
      <label for="email" class="block text-xs font-semibold text-on-surface mb-1.5">Alamat Email</label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
        <input 
          type="email" 
          name="email" 
          id="email" 
          value="{{ old('email') }}" 
          required 
          placeholder="nama@email.com"
          class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border @error('email') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        />
      </div>
      @error('email')
        <p class="text-xs text-error mt-1 flex items-center gap-1">
          <span class="material-symbols-outlined text-[14px]">info</span>
          {{ $message }}
        </p>
      @enderror
    </div>

    <!-- Input Password -->
    <div>
      <label for="password" class="block text-xs font-semibold text-on-surface mb-1.5">Kata Sandi (min. 6 karakter)</label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock</span>
        <input 
          type="password" 
          name="password" 
          id="password" 
          required 
          placeholder="Minimal 6 karakter"
          class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border @error('password') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        />
      </div>
      @error('password')
        <p class="text-xs text-error mt-1 flex items-center gap-1">
          <span class="material-symbols-outlined text-[14px]">info</span>
          {{ $message }}
        </p>
      @enderror
    </div>

    <!-- Input Konfirmasi Password -->
    <div>
      <label for="password_confirmation" class="block text-xs font-semibold text-on-surface mb-1.5">Ulangi Kata Sandi</label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock_reset</span>
        <input 
          type="password" 
          name="password_confirmation" 
          id="password_confirmation" 
          required 
          placeholder="Ketik ulang kata sandi"
          class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant/50 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        />
      </div>
    </div>

    <!-- Tombol Submit -->
    <button 
      type="submit" 
      class="w-full py-3 px-4 mt-2 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2"
    >
      <span>Daftar Sekarang</span>
      <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
    </button>
  </form>

  <!-- Navigasi ke Login -->
  <div class="mt-6 pt-5 border-t border-surface-container-low text-center text-xs text-on-surface-variant">
    Sudah memiliki akun?
    <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline ml-1">Masuk di sini</a>
  </div>
@endsection

