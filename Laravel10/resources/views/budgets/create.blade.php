@extends('layouts.app')

@section('title', 'Buat Anggaran Baru - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl max-w-2xl mx-auto">
  <!-- Back Button & Header -->
  <div class="mb-space-lg">
    <a href="{{ route('budgets.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-outline hover:text-primary transition-colors mb-space-sm">
      <span class="material-symbols-outlined text-[18px]">arrow_back</span>
      <span>Kembali ke Pos Anggaran</span>
    </a>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Buat Pos Anggaran Baru</h1>
    <p class="font-body-md text-body-md text-outline mt-1">
      Tetapkan batas pagu pengeluaran per kategori agar kondisi finansial bulanan Anda tetap sehat dan terencana.
    </p>
  </div>

  <!-- Form Card -->
  <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-surface-container-low">
    <form action="{{ route('budgets.store') }}" method="POST" class="space-y-6">
      @csrf

      <!-- Pilihan Kategori Pengeluaran -->
      <div>
        <label for="category_id" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Kategori Pengeluaran <span class="text-error">*</span>
        </label>
        <div class="relative">
          <select 
            name="category_id" 
            id="category_id" 
            required 
            class="w-full px-4 py-2.5 bg-surface-container-low border @error('category_id') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all cursor-pointer"
          >
            <option value="">-- Pilih Kategori Pengeluaran --</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
        </div>
        @error('category_id')
          <p class="text-xs text-error mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Periode Bulan dan Tahun -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Bulan -->
        <div>
          <label for="month" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
            Bulan <span class="text-error">*</span>
          </label>
          <div class="relative">
            <select 
              name="month" 
              id="month" 
              required 
              class="w-full px-4 py-2.5 bg-surface-container-low border @error('month') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all cursor-pointer"
            >
              @foreach($monthNames as $mNum => $mName)
                <option value="{{ $mNum }}" @selected(old('month', now()->month) == $mNum)>
                  {{ $mName }}
                </option>
              @endforeach
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
          </div>
          @error('month')
            <p class="text-xs text-error mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">info</span>
              {{ $message }}
            </p>
          @enderror
        </div>

        <!-- Tahun -->
        <div>
          <label for="year" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
            Tahun <span class="text-error">*</span>
          </label>
          <input 
            type="number" 
            name="year" 
            id="year" 
            value="{{ old('year', now()->year) }}" 
            required 
            min="2020" 
            max="2099" 
            class="w-full px-4 py-2.5 bg-surface-container-low border @error('year') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
          />
          @error('year')
            <p class="text-xs text-error mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">info</span>
              {{ $message }}
            </p>
          @enderror
        </div>
      </div>

      <!-- Batas Pagu Anggaran (Nominal Rupiah) -->
      <div>
        <label for="limit_amount" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Batas Anggaran (IDR) <span class="text-error">*</span>
        </label>
        <div class="relative">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-sm text-outline">Rp</span>
          <input 
            type="number" 
            name="limit_amount" 
            id="limit_amount" 
            value="{{ old('limit_amount') }}" 
            required 
            min="1" 
            step="any"
            placeholder="Contoh: 1500000"
            class="w-full pl-11 pr-4 py-2.5 bg-surface-container-low border @error('limit_amount') border-error @else border-outline-variant/50 @enderror rounded-xl font-semibold text-on-surface text-base focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
          />
        </div>
        <p class="text-xs text-outline mt-1">Tentukan batas maksimal yang ingin Anda belanjakan untuk kategori ini.</p>
        @error('limit_amount')
          <p class="text-xs text-error mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-container-low">
        <a href="{{ route('budgets.index') }}" class="px-5 py-2.5 bg-surface-container-low hover:bg-surface-container text-on-surface font-semibold rounded-xl text-sm transition-all">
          Batal
        </a>
        <button 
          type="submit" 
          class="px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2"
        >
          <span class="material-symbols-outlined text-[18px]">save</span>
          <span>Simpan Pos Anggaran</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

