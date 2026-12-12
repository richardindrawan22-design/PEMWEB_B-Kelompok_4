@extends('layouts.app')

@section('title', 'Anggaran & Perencanaan - Bara Finance')

@section('content')
<div class="flex flex-col w-full pb-space-2xl">
  <!-- Top Section: Overview & Action Header -->
  <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-xl">
    <div class="flex flex-col gap-space-xs">
      <div class="flex items-center gap-space-sm flex-wrap">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm">
          <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
          Periode: {{ $monthNames[$month] }} {{ $year }}
        </span>
      </div>
      <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Perencanaan &amp; Alokasi Anggaran</h1>
      <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Pantau batas pengeluaran kategori bulanan dan sisa anggaran di Bara Finance.
      </p>
    </div>

    <!-- Actions & Filter Group -->
    <div class="flex items-center gap-space-sm flex-wrap self-start lg:self-center">
      <!-- Form Filter Bulan/Tahun -->
      <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-1.5 bg-surface-container-lowest p-1.5 rounded-xl border border-surface-container-low shadow-sm">
        <div class="relative">
          <select name="month" class="h-9 pl-2.5 pr-7 bg-surface-container-low rounded-lg text-xs font-semibold text-on-surface appearance-none focus:outline-none cursor-pointer">
            @foreach($monthNames as $mNum => $mName)
              <option value="{{ $mNum }}" @selected($month == $mNum)>{{ $mName }}</option>
            @endforeach
          </select>
          <span class="material-symbols-outlined absolute right-1.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[15px]">expand_more</span>
        </div>

        <div class="relative">
          <select name="year" class="h-9 pl-2.5 pr-7 bg-surface-container-low rounded-lg text-xs font-semibold text-on-surface appearance-none focus:outline-none cursor-pointer">
            @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
              <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
            @endfor
          </select>
          <span class="material-symbols-outlined absolute right-1.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[15px]">expand_more</span>
        </div>

        <button type="submit" class="h-9 px-2.5 bg-surface-container-low hover:bg-surface-container text-primary rounded-lg text-xs font-semibold transition-colors flex items-center gap-1">
          <span class="material-symbols-outlined text-[15px]">filter_alt</span>
        </button>
      </form>

      <!-- Tombol Buat Anggaran -->
      <a href="{{ route('budgets.create') }}" class="h-11 px-space-lg rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md flex items-center gap-2 transition-all">
        <span class="material-symbols-outlined text-[18px]">add_circle</span>
        <span>+ Buat Anggaran Baru</span>
      </a>
    </div>
  </section>

  <!-- Notifikasi Flash Sukses -->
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

  <!-- Health Summary: Top Bento Stats Cards -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-space-lg mb-space-xl">
    <!-- Card 1: Total Batas Anggaran -->
    <div class="relative overflow-hidden bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Total Batas Anggaran</span>
          <div class="flex items-baseline gap-1 mt-1">
            <span class="font-currency-stat text-currency-stat text-on-surface">
              Rp {{ number_format($totalLimit, 0, ',', '.') }}
            </span>
          </div>
        </div>
        <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
          <span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
        </div>
      </div>
      <div class="mt-space-md flex flex-col gap-1.5">
        <div class="flex items-center justify-between font-label-sm text-label-sm">
          <span class="text-tertiary font-semibold">{{ $totalUsagePct }}% Terpakai (Rp {{ number_format($totalSpent, 0, ',', '.') }})</span>
          <span class="text-secondary font-semibold">Sisa: Rp {{ number_format($totalRemaining, 0, ',', '.') }}</span>
        </div>
        <div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
          <div class="h-full bg-primary-container rounded-full transition-all" style="width: {{ min(100, $totalUsagePct) }}%;"></div>
        </div>
      </div>
    </div>

    <!-- Card 2: Pengeluaran Terbesar -->
    <div class="relative overflow-hidden bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Pos Pengeluaran Terbesar</span>
          <div class="flex items-baseline gap-1 mt-1">
            <span class="font-currency-stat text-currency-stat text-on-surface">
              {{ $maxSpentBudget ? $maxSpentBudget->category->name : 'Belum Ada' }}
            </span>
          </div>
        </div>
        <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-on-secondary-container">
          <span class="material-symbols-outlined text-[22px]">{{ $maxSpentBudget ? ($maxSpentBudget->category->icon ?? 'shopping_cart') : 'category' }}</span>
        </div>
      </div>
      <div class="mt-space-md flex flex-col gap-1.5">
        @if($maxSpentBudget)
          <div class="flex items-center justify-between font-label-sm text-label-sm">
            <span class="text-on-surface-variant">Rp {{ number_format($maxSpentBudget->spent, 0, ',', '.') }} / Rp {{ number_format($maxSpentBudget->limit_amount, 0, ',', '.') }}</span>
            <span class="@if($maxSpentBudget->is_over) text-tertiary @else text-secondary @endif font-semibold">{{ $maxSpentBudget->usage_pct }}%</span>
          </div>
          <div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
            <div class="h-full @if($maxSpentBudget->is_over) bg-tertiary @else bg-secondary @endif rounded-full transition-all" style="width: {{ min(100, $maxSpentBudget->usage_pct) }}%;"></div>
          </div>
        @else
          <p class="text-xs text-outline">Belum ada pos anggaran tercatat pada bulan ini.</p>
        @endif
      </div>
    </div>

    <!-- Card 3: Status Anggaran Keseluruhan -->
    <div class="relative overflow-hidden bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div>
          <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Status Anggaran</span>
          <p class="font-headline-sm text-headline-sm @if($hasOverbudget) text-tertiary @else text-secondary @endif mt-1 font-bold">
            {{ $hasOverbudget ? 'Perlu Perhatian' : 'Aman Terkendali' }}
          </p>
        </div>
        <div class="w-10 h-10 rounded-xl @if($hasOverbudget) bg-error-container/40 text-tertiary @else bg-secondary-container/40 text-secondary @endif flex items-center justify-center">
          <span class="material-symbols-outlined text-[22px]">{{ $hasOverbudget ? 'warning' : 'check_circle' }}</span>
        </div>
      </div>
      <div class="mt-space-md">
        <p class="font-body-sm text-body-sm text-outline">
          @if($hasOverbudget)
            Terdapat pos kategori yang melebihi batas anggaran yang Anda tetapkan.
          @else
            Semua pos kategori belanja masih berada di bawah pagu anggaran bulan ini.
          @endif
        </p>
      </div>
    </div>
  </section>

  <!-- Detailed Budget Categories (Pos Anggaran) -->
  <section class="flex flex-col gap-space-md mb-space-xl">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Pos Anggaran per Kategori</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Pantau batas alokasi dan realisasi pengeluaran tiap kategori.</p>
      </div>
      <span class="text-xs font-semibold text-outline">{{ $budgets->count() }} Kategori Terdaftar</span>
    </div>

    <!-- Category Grid Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
      @forelse($budgets as $b)
        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between transition-all hover:shadow-md border border-surface-container-low">
          <div>
            <div class="flex items-start justify-between">
              <div class="flex items-center gap-space-sm">
                <div class="w-11 h-11 rounded-xl bg-surface-container-low text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[24px]">{{ $b->category->icon ?? 'category' }}</span>
                </div>
                <div>
                  <h4 class="font-headline-sm text-headline-sm text-on-surface leading-tight font-semibold">
                    {{ $b->category->name }}
                  </h4>
                  <span class="font-body-sm text-body-sm text-outline">Pengeluaran Pokok</span>
                </div>
              </div>
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full @if($b->is_over) bg-error-container text-tertiary @else bg-secondary-container text-on-secondary-container @endif font-label-sm text-label-sm font-semibold">
                {{ $b->usage_pct }}%
              </span>
            </div>

            <div class="mt-space-md flex flex-col gap-1">
              <div class="flex items-baseline justify-between">
                <span class="font-label-sm text-label-sm text-outline">Terpakai:</span>
                <div class="flex items-baseline gap-1">
                  <span class="font-label-md text-label-md font-bold @if($b->is_over) text-tertiary @else text-on-surface @endif">
                    Rp {{ number_format($b->spent, 0, ',', '.') }}
                  </span>
                  <span class="font-body-sm text-body-sm text-outline">/ Rp {{ number_format($b->limit_amount, 0, ',', '.') }}</span>
                </div>
              </div>

              <!-- Progress Bar -->
              <div class="w-full h-3 rounded-full bg-surface-container-high overflow-hidden my-1">
                <div class="h-full @if($b->is_over) bg-tertiary @else bg-secondary @endif rounded-full transition-all" style="width: {{ min(100, $b->usage_pct) }}%;"></div>
              </div>

              <div class="flex items-center justify-between font-label-sm text-label-sm pt-1">
                <span class="@if($b->is_over) text-tertiary font-bold @else text-secondary font-semibold @endif">
                  @if($b->is_over)
                    Melebihi: Rp {{ number_format(abs($b->remaining), 0, ',', '.') }}
                  @else
                    Sisa: Rp {{ number_format($b->remaining, 0, ',', '.') }}
                  @endif
                </span>
                <span class="@if($b->is_over) text-tertiary font-bold @else text-outline @endif">
                  {{ $b->is_over ? 'Pagu Terlampaui' : 'Aman' }}
                </span>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-space-lg pt-space-sm flex items-center gap-space-xs border-t border-surface-container-low">
            <a href="{{ route('transactions.index', ['category_id' => $b->category_id]) }}" class="flex-1 h-9 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-sm text-label-sm flex items-center justify-center gap-1 transition-all" title="Lihat Transaksi Kategori Ini">
              <span class="material-symbols-outlined text-[16px]">visibility</span>
              <span>Lihat Transaksi</span>
            </a>
            <a href="{{ route('budgets.edit', $b) }}" class="h-9 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-primary font-label-sm text-label-sm flex items-center justify-center transition-all" title="Edit Anggaran">
              <span class="material-symbols-outlined text-[16px]">edit</span>
            </a>
            <form action="{{ route('budgets.destroy', $b) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pos anggaran {{ $b->category->name }} ini?');" class="inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="h-9 px-3 rounded-lg bg-surface-container-low hover:bg-error-container/40 text-on-surface-variant hover:text-tertiary font-label-sm text-label-sm flex items-center justify-center transition-all" title="Hapus Anggaran">
                <span class="material-symbols-outlined text-[16px]">delete</span>
              </button>
            </form>
          </div>
        </div>
      @empty
        <div class="col-span-full py-12 px-4 bg-surface-container-lowest rounded-2xl shadow-sm text-center">
          <div class="w-14 h-14 rounded-2xl bg-surface-container-low flex items-center justify-center mx-auto mb-3 text-outline">
            <span class="material-symbols-outlined text-[32px]">tune</span>
          </div>
          <h3 class="font-semibold text-on-surface text-base">Belum Ada Pos Anggaran</h3>
          <p class="text-sm text-outline mt-1 max-w-sm mx-auto">
            Buat pagu anggaran bulanan untuk mengontrol pengeluaran Anda pada periode {{ $monthNames[$month] }} {{ $year }}.
          </p>
          <a href="{{ route('budgets.create') }}" class="mt-4 inline-block px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-xl hover:bg-primary-container shadow transition-all">
            + Buat Pos Anggaran Pertama
          </a>
        </div>
      @endforelse
    </div>
  </section>
</div>
@endsection
