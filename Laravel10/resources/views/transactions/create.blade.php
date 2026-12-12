@extends('layouts.app')

@section('title', 'Catat Transaksi Baru - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl max-w-3xl mx-auto">
  <!-- Back Button & Header -->
  <div class="mb-space-lg">
    <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-outline hover:text-primary transition-colors mb-space-sm">
      <span class="material-symbols-outlined text-[18px]">arrow_back</span>
      <span>Kembali ke Daftar Transaksi</span>
    </a>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Catat Transaksi Baru</h1>
    <p class="font-body-md text-body-md text-outline mt-1">
      Masukkan rincian transaksi pemasukan atau pengeluaran ke dalam pembukuan keuangan Anda.
    </p>
  </div>

  <!-- Flash Sukses (misal kembali setelah tambah dompet) -->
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

  <!-- Form Card -->
  <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-surface-container-low">
    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-6">
      @csrf

      <!-- Jenis Transaksi (Pemasukan / Pengeluaran) -->
      <div>
        <label class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-2">
          Jenis Transaksi <span class="text-error">*</span>
        </label>
        <div class="grid grid-cols-2 gap-3">
          <label class="relative flex items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-tertiary has-[:checked]:bg-error-container/30 border-surface-container-high hover:border-outline-variant">
            <input type="radio" name="type" value="pengeluaran" class="sr-only" @checked(old('type', 'pengeluaran') === 'pengeluaran')>
            <div class="flex items-center gap-2 text-on-surface">
              <span class="material-symbols-outlined text-tertiary text-[20px]">arrow_upward_alt</span>
              <span class="font-semibold text-sm">Pengeluaran</span>
            </div>
          </label>
          <label class="relative flex items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-secondary has-[:checked]:bg-secondary-container/25 border-surface-container-high hover:border-outline-variant">
            <input type="radio" name="type" value="pemasukan" class="sr-only" @checked(old('type') === 'pemasukan')>
            <div class="flex items-center gap-2 text-on-surface">
              <span class="material-symbols-outlined text-secondary text-[20px]">arrow_downward_alt</span>
              <span class="font-semibold text-sm">Pemasukan</span>
            </div>
          </label>
        </div>
        @error('type')
          <p class="text-xs text-error mt-1.5 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Nominal & Tanggal -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Nominal Rupiah -->
        <div>
          <label for="amount" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
            Nominal (IDR) <span class="text-error">*</span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-sm text-outline">Rp</span>
            <input 
              type="number" 
              name="amount" 
              id="amount" 
              value="{{ old('amount') }}" 
              required 
              min="1" 
              step="any"
              placeholder="0"
              class="w-full pl-11 pr-4 py-2.5 bg-surface-container-low border @error('amount') border-error @else border-outline-variant/50 @enderror rounded-xl font-semibold text-on-surface text-base focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
            />
          </div>
          @error('amount')
            <p class="text-xs text-error mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">info</span>
              {{ $message }}
            </p>
          @enderror
        </div>

        <!-- Tanggal Transaksi -->
        <div>
          <label for="date" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
            Tanggal <span class="text-error">*</span>
          </label>
          <div class="relative">
            <input 
              type="date" 
              name="date" 
              id="date" 
              value="{{ old('date', date('Y-m-d')) }}" 
              required 
              class="w-full px-4 py-2.5 bg-surface-container-low border @error('date') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
            />
          </div>
          @error('date')
            <p class="text-xs text-error mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">info</span>
              {{ $message }}
            </p>
          @enderror
        </div>
      </div>

      <!-- Dompet / Rekening & Kategori -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Pilihan Dompet -->
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label for="wallet_id" class="block text-xs font-semibold text-on-surface uppercase tracking-wider">
              Dompet / Rekening <span class="text-error">*</span>
            </label>
            <a href="{{ route('wallets.create', ['redirect_to' => 'transactions.create']) }}" class="text-[11px] font-semibold text-primary hover:underline flex items-center gap-0.5">
              <span class="material-symbols-outlined text-[14px]">add</span>
              <span>Tambah Dompet</span>
            </a>
          </div>
          <div class="relative">
            <select 
              name="wallet_id" 
              id="wallet_id" 
              required 
              class="w-full px-4 py-2.5 bg-surface-container-low border @error('wallet_id') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all cursor-pointer"
            >
              <option value="">-- Pilih Dompet --</option>
              @foreach($wallets as $wallet)
                <option value="{{ $wallet->id }}" @selected(old('wallet_id') == $wallet->id)>
                  {{ $wallet->name }} (Saldo: Rp {{ number_format($wallet->balance, 0, ',', '.') }})
                </option>
              @endforeach
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
          </div>
          @error('wallet_id')
            <p class="text-xs text-error mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">info</span>
              {{ $message }}
            </p>
          @enderror
        </div>

        <!-- Pilihan Kategori (Dinamis berdasarkan Jenis Transaksi) -->
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label for="category_id" class="block text-xs font-semibold text-on-surface uppercase tracking-wider">
              Kategori <span class="text-error">*</span>
            </label>
            <span id="categoryTypeBadge" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-error-container/50 text-tertiary">
              Khusus Pengeluaran
            </span>
          </div>
          <div class="relative">
            <select 
              name="category_id" 
              id="category_id" 
              required 
              class="w-full px-4 py-2.5 bg-surface-container-low border @error('category_id') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all cursor-pointer"
            >
              <option value="">-- Pilih Kategori --</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" data-type="{{ $category->type }}" @selected(old('category_id') == $category->id)>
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
      </div>

      <!-- Keterangan Transaksi -->
      <div>
        <label for="description" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Keterangan Transaksi <span class="text-error">*</span>
        </label>
        <input 
          type="text" 
          name="description" 
          id="description" 
          value="{{ old('description') }}" 
          required 
          placeholder="Contoh: Belanja Bulanan di Supermarket, Gaji Pokok"
          class="w-full px-4 py-2.5 bg-surface-container-low border @error('description') border-error @else border-outline-variant/50 @enderror rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        />
        @error('description')
          <p class="text-xs text-error mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">info</span>
            {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Catatan Tambahan (Opsional) -->
      <div>
        <label for="note" class="block text-xs font-semibold text-on-surface uppercase tracking-wider mb-1.5">
          Catatan Tambahan (Opsional)
        </label>
        <textarea 
          name="note" 
          id="note" 
          rows="3" 
          placeholder="Tuliskan detail tambahan atau nomor struk jika diperlukan..."
          class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant/50 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all"
        >{{ old('note') }}</textarea>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-container-low">
        <a href="{{ route('transactions.index') }}" class="px-5 py-2.5 bg-surface-container-low hover:bg-surface-container text-on-surface font-semibold rounded-xl text-sm transition-all">
          Batal
        </a>
        <button 
          type="submit" 
          class="px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2"
        >
          <span class="material-symbols-outlined text-[18px]">save</span>
          <span>Simpan Transaksi</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const allCategories = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'type' => $c->type])->values());
  const initialSelectedCategory = "{{ old('category_id', '') }}";

  function filterCategoriesByType(preserveSelection = false) {
    const selectedTypeEl = document.querySelector('input[name="type"]:checked');
    const selectedType = selectedTypeEl ? selectedTypeEl.value : 'pengeluaran';
    const selectEl = document.getElementById('category_id');
    const badgeEl = document.getElementById('categoryTypeBadge');
    if (!selectEl) return;

    const prevValue = preserveSelection ? initialSelectedCategory : selectEl.value;

    // Bersihkan semua opsi dan isi ulang sesuai tipe transaksi
    selectEl.innerHTML = '';

    const defaultOpt = document.createElement('option');
    defaultOpt.value = '';
    defaultOpt.textContent = selectedType === 'pemasukan'
      ? '-- Pilih Kategori Pemasukan --'
      : '-- Pilih Kategori Pengeluaran --';
    selectEl.appendChild(defaultOpt);

    const filtered = allCategories.filter(c => c.type === selectedType);
    filtered.forEach(cat => {
      const opt = document.createElement('option');
      opt.value = cat.id;
      opt.textContent = cat.name;
      if (String(cat.id) === String(prevValue)) {
        opt.selected = true;
      }
      selectEl.appendChild(opt);
    });

    if (badgeEl) {
      if (selectedType === 'pemasukan') {
        badgeEl.textContent = 'Khusus Pemasukan';
        badgeEl.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container';
      } else {
        badgeEl.textContent = 'Khusus Pengeluaran';
        badgeEl.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-error-container/50 text-tertiary';
      }
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    filterCategoriesByType(true);
    document.querySelectorAll('input[name="type"]').forEach(radio => {
      radio.addEventListener('change', () => filterCategoriesByType(false));
    });
  });
</script>
@endpush
