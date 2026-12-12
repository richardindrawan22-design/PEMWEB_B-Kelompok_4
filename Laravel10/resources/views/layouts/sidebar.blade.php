<!-- Sidebar Navigasi Bara Finance -->
<aside id="sidebarDrawer" class="fixed left-0 top-0 bottom-0 w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)] transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
  <div class="flex flex-col">
    <!-- Logo & Nama Aplikasi -->
    <div class="h-20 px-space-lg flex items-center justify-between">
      <div class="flex items-center gap-space-sm">
        <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">
          <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-none font-bold">Bara Finance</span>
          <span class="font-label-sm text-[10px] text-outline tracking-normal mt-0.5">Smart Personal Finance</span>
        </div>
      </div>
      <!-- Tombol Tutup Sidebar di Layar Mobile -->
      <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container-low transition-colors" title="Tutup Menu">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Menu Utama -->
    <div class="px-space-md py-space-xs">
      <div class="px-space-sm py-space-xs">
        <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">Menu Utama</span>
      </div>
      <nav class="flex flex-col gap-space-xs mt-space-xs">
        <!-- Beranda -->
        <a href="{{ route('dashboard') }}"
          class="flex items-center gap-3 px-space-md py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-low hover:text-on-surface' }}">
          <span class="material-symbols-outlined text-[20px]">dashboard</span>
          <span>Beranda</span>
        </a>

        <!-- History & Analisis -->
        <a href="{{ route('history') }}"
          class="flex items-center gap-3 px-space-md py-3 rounded-xl transition-all {{ request()->routeIs('history') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-low hover:text-on-surface' }}">
          <span class="material-symbols-outlined text-[20px]">analytics</span>
          <span>History &amp; Analisis</span>
        </a>

        <!-- Transaksi -->
        <a href="{{ route('transactions.index') }}"
          class="flex items-center gap-3 px-space-md py-3 rounded-xl transition-all {{ request()->routeIs('transactions.*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-low hover:text-on-surface' }}">
          <span class="material-symbols-outlined text-[20px]">receipt_long</span>
          <span>Kelola Transaksi</span>
        </a>

        <!-- Anggaran -->
        <a href="{{ route('budgets.index') }}"
          class="flex items-center gap-3 px-space-md py-3 rounded-xl transition-all {{ request()->routeIs('budgets.*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-low hover:text-on-surface' }}">
          <span class="material-symbols-outlined text-[20px]">tune</span>
          <span>Anggaran</span>
        </a>

        <!-- Dompet & Rekening -->
        <a href="{{ route('wallets.index') }}"
          class="flex items-center gap-3 px-space-md py-3 rounded-xl transition-all {{ request()->routeIs('wallets.*') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-low hover:text-on-surface' }}">
          <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
          <span>Dompet &amp; Rekening</span>
        </a>

        <!-- Kalkulator Finansial -->
        <a href="{{ route('calculator') }}"
          class="flex items-center gap-3 px-space-md py-3 rounded-xl transition-all {{ request()->routeIs('calculator') ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-low hover:text-on-surface' }}">
          <span class="material-symbols-outlined text-[20px]">calculate</span>
          <span>Kalkulator Finansial</span>
        </a>
      </nav>
    </div>
  </div>

  <!-- Profil User & Aksi Bawah -->
  <div class="p-space-md m-space-md rounded-xl bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] border border-surface-container-low">
    <div class="flex items-center gap-space-sm">
      <!-- Inisial Avatar (Pengganti URL Google) -->
      <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm tracking-wide shadow-sm ring-2 ring-primary-fixed">
        {{ strtoupper(substr(Auth::user()->name ?? 'Siti Rahmawati', 0, 2)) }}
      </div>
      <div class="flex-1 min-w-0">
        <h4 class="font-label-md text-label-md text-on-surface truncate font-semibold">{{ Auth::user()->name ?? 'Siti Rahmawati' }}</h4>
        <span class="inline-flex items-center text-on-secondary-fixed-variant font-label-sm text-[11px] font-medium">Bara Akun Aktif</span>
      </div>
    </div>

    <!-- Tombol Setelan & Keluar -->
    <div class="mt-space-md pt-space-sm flex items-center justify-between border-t border-surface-container-low">
      <a class="flex items-center gap-space-xs {{ request()->routeIs('settings') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} font-label-sm text-label-sm transition-colors" href="{{ route('settings') }}">
        <span class="material-symbols-outlined text-[16px]">settings</span>
        <span>Setelan</span>
      </a>
      <form action="{{ route('logout') }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="flex items-center gap-space-xs text-tertiary hover:text-tertiary-container font-label-sm text-label-sm transition-colors">
          <span class="material-symbols-outlined text-[16px]">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </div>
</aside>
