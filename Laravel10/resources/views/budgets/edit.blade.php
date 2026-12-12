@extends('layouts.app')

@section('title', 'Edit Pos Anggaran - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl max-w-2xl mx-auto">
  <!-- Back Button & Header -->
  <div class="mb-space-lg">
    <a href="{{ route('budgets.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-outline hover:text-primary transition-colors mb-space-sm">
      <span class="material-symbols-outlined text-[18px]">arrow_back</span>
      <span>Kembali ke Pos Anggaran</span>
    </a>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Edit Pos Anggaran</h1>
    <p class="font-body-md text-body-md text-outline mt-1">
      Sesuaikan kembali batas pagu pengeluaran untuk kategori <strong>{{ $budget->category->name }}</strong>.
    </p>
  </div>

  <!-- Form Card -->
  <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-surface-container-low">
    <form action="{{ route('budgets.update', $budget) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Info Kategori & Periode (Read-only) -->
      <div class="p-4 rounded-xl bg-surface-container-low flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[22px]">{{ $budget->category->icon ?? 'category' }}</span>
          </div>
          <div>
            <h4 class="font-semibold text-on-surface text-sm">{{ $budget->category->name }}</h4>
            <span class="text-xs text-outline">Kategori Pengeluaran</span>
          </div>
        </div>
        <div class="text-right">
          <span class="text-xs font-bold text-primary px-2.5 py-1 rounded-full bg-primary-fixed">
            {{ $monthNames[$budget->month] }} {{ $budget->year }}
          </span>
        </div>
      </div>

      <!-- Batas Pagu Anggaran (Nominal Rupiah) -->
      <div>
        <label for="limit_amount" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Batas Pagu Anggaran Baru (IDR) <span class="text-error">*</span>
        </label>
        <div class="relative">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-sm text-outline">Rp</span>
          @php
            $displayLimit = rtrim(rtrim((string) old('limit_amount', $budget->limit_amount), '0'), '.');
            if ($displayLimit === '') $displayLimit = '0';
          @endphp
          <input 
            type="number" 
            name="limit_amount" 
            id="limit_amount" 
            value="{{ $displayLimit }}" 
            required 
            min="1" 
            step="any"
            placeholder="0"
            class="w-full pl-11 pr-4 py-2.5 bg-surface-container-low border @error('limit_amount') border-error @else border-outline-variant/50 @enderror rounded-xl font-semibold text-on-surface text-base focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
          />
        </div>
        <p class="text-xs text-outline mt-1">Ubah nilai batas pengeluaran yang diizinkan untuk kategori ini.</p>
        @error('limit_amount')
          <p class="text-xs text-error mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-container-low">
        <a href="{{ route('budgets.index', ['month' => $budget->month, 'year' => $budget->year]) }}" class="px-5 py-2.5 bg-surface-container-low hover:bg-surface-container text-on-surface font-semibold rounded-xl text-sm transition-all">
          Batal
        </a>
        <button 
          type="submit" 
          class="px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2"
        >
          <span class="material-symbols-outlined text-[18px]">save</span>
          <span>Perbarui Anggaran</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

