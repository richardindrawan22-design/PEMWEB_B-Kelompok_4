@extends('layouts.auth')

@section('title', 'Masuk - Bara Finance')

@section('content')
  <div class="mb-6">
    <h2 class="text-xl font-bold text-on-surface">Masuk ke Akun Anda</h2>
    <p class="text-sm text-on-surface-variant mt-0.5">Kelola arus kas dan rencana finansial Anda</p>
  </div>

  <form action="{{ route('login') }}" method="POST" class="space-y-4">
    @csrf

    <!-- Input Email -->
    <div>
      <label for="email" class="block text-xs font-semibold text-on-surface mb-1.5">Alamat Email</label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
        <input 
          type="email" 
          name="email" 
          id="email" 
          value="{{ old('email', 'demo@bara.com') }}" 
          required 
          autofocus 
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
      <div class="flex items-center justify-between mb-1.5">
        <label for="password" class="block text-xs font-semibold text-on-surface">Kata Sandi</label>
      </div>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock</span>
        <input 
          type="password" 
          name="password" 
          id="password" 
          required 
          placeholder="••••••••"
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

    <!-- Ingat Saya & Info Demo -->
    <div class="flex items-center justify-between pt-1">
      <label class="flex items-center gap-2 cursor-pointer text-xs text-on-surface-variant">
        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-primary border-outline-variant/60 focus:ring-primary focus:ring-offset-0" />
        <span>Ingat saya</span>
      </label>
      <span class="text-xs text-primary font-medium">Demo: demo@bara.com / password</span>
    </div>

    <!-- Tombol Submit -->
    <button 
      type="submit" 
      class="w-full py-3 px-4 mt-2 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2"
    >
      <span>Masuk Sekarang</span>
      <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
    </button>
  </form>

  <!-- Navigasi ke Register -->
  <div class="mt-6 pt-5 border-t border-surface-container-low text-center text-xs text-on-surface-variant">
    Belum memiliki akun Bara Finance?
    <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline ml-1">Daftar Akun Baru</a>
  </div>
@endsection

