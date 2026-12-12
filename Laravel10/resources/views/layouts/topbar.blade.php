<!-- Topbar Header Bara Finance -->
<header class="fixed top-0 left-0 lg:left-72 right-0 h-20 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-4 sm:px-space-xl gap-2 sm:gap-space-lg transition-all">
  <div class="flex items-center gap-2 sm:gap-space-md flex-1 max-w-xl">
    <!-- Tombol Hamburger Mobile -->
    <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden p-2 rounded-xl text-on-surface hover:bg-surface-container-low transition-colors" title="Buka Menu">
      <span class="material-symbols-outlined text-[24px]">menu</span>
    </button>

    <!-- Kotak Cari Cepat -->
    <div class="relative w-full hidden sm:block">
      <span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
      <form action="{{ route('transactions.index') }}" method="GET">
        <input 
          class="w-full h-11 pl-11 pr-space-md bg-surface-container-lowest rounded-xl font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all border border-surface-container-low"
          placeholder="Cari transaksi, keterangan, atau nominal..." 
          name="search"
          type="text" 
        />
      </form>
    </div>
  </div>

  <div class="flex items-center gap-2 sm:gap-space-md">
    <!-- Indikator Periode -->
    <div class="relative hidden md:block">
      <div class="h-11 px-space-md bg-surface-container-lowest rounded-xl flex items-center gap-space-sm text-on-surface font-label-md text-label-md border border-surface-container-low">
        <span class="material-symbols-outlined text-outline text-[18px]">calendar_today</span>
        <span>{{ now()->locale('id')->translatedFormat('F Y') }}</span>
      </div>
    </div>

    <!-- Tombol Aksi Cepat: Catat Transaksi -->
    <a href="{{ route('transactions.create') }}"
      class="h-10 sm:h-11 px-3 sm:px-space-lg bg-primary hover:bg-primary-container text-on-primary rounded-xl font-label-md text-label-md flex items-center gap-1 sm:gap-space-sm transition-all shadow-[0_4px_12px_rgba(30,86,227,0.18)]">
      <span class="material-symbols-outlined text-[18px]">add</span>
      <span class="hidden sm:inline">Catat Transaksi</span>
    </a>

    <!-- Avatar User -->
    <a href="{{ route('settings') }}" class="flex items-center pl-1 sm:pl-space-xs" title="Pengaturan Profil">
      <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs ring-2 ring-primary-fixed shadow-sm hover:scale-105 transition-transform">
        {{ strtoupper(substr(Auth::user()->name ?? 'Siti Rahmawati', 0, 2)) }}
      </div>
    </a>
  </div>
</header>
