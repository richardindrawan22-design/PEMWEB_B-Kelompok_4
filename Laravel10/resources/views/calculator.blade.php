@extends('layouts.app')

@section('title', 'Kalkulator Finansial & Financial Freedom - Bara Finance')

@section('content')
<div class="flex flex-col w-full gap-space-xl pb-space-2xl">
  <!-- Page Header & Global Calculation Actions -->
  <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm border border-surface-container-low">
    <div class="flex flex-col gap-space-xs max-w-2xl">
      <div class="flex items-center gap-space-xs text-primary font-label-sm uppercase tracking-wider">
        <span class="material-symbols-outlined text-[16px]">calculate</span>
        <span>Simulasi Portofolio &amp; Target Finansial</span>
      </div>
      <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Kalkulator &amp; Simulasi Finansial</h1>
      <p class="font-body-md text-body-md text-on-surface-variant">
        Hitung proyeksi investasi bunga majemuk, target financial freedom (FIRE 4% Rule), alokasi anggaran 50/30/20, dan dana darurat secara akurat dan transparan.
      </p>
    </div>
    <div class="flex items-center gap-space-md">
      <button class="h-11 px-space-md bg-surface-container-low hover:bg-surface-container text-primary font-label-md text-label-md rounded-xl flex items-center gap-space-xs transition-colors" type="button" onclick="resetAllCalculators()">
        <span class="material-symbols-outlined text-[18px]">restart_alt</span>
        <span>Reset Semua Hitungan</span>
      </button>
    </div>
  </div>

  <!-- Primary Calculator Navigation Tabs -->
  <div class="flex items-center gap-space-xs p-1.5 bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-low overflow-x-auto">
    <a href="#calculator-investasi" class="flex items-center gap-space-xs px-space-lg py-3 rounded-lg font-label-lg text-label-lg bg-primary-container text-on-primary shadow-sm whitespace-nowrap">
      <span class="material-symbols-outlined text-[18px]">trending_up</span>
      <span>Investasi &amp; Compound Interest</span>
    </a>
    <a href="#calculator-fire" class="flex items-center gap-space-xs px-space-lg py-3 rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors whitespace-nowrap">
      <span class="material-symbols-outlined text-[18px]">flag</span>
      <span>Target Financial Freedom (FIRE)</span>
    </a>
    <a href="#calculator-503020" class="flex items-center gap-space-xs px-space-lg py-3 rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors whitespace-nowrap">
      <span class="material-symbols-outlined text-[18px]">pie_chart</span>
      <span>Aturan Anggaran 50/30/20</span>
    </a>
    <a href="#calculator-danadarurat" class="flex items-center gap-space-xs px-space-lg py-3 rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors whitespace-nowrap">
      <span class="material-symbols-outlined text-[18px]">shield</span>
      <span>Dana Darurat Ideal</span>
    </a>
  </div>

  <!-- SECTION 1: Investasi & Bunga Majemuk (Compound Interest) -->
  <div id="calculator-investasi" class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl">
    <!-- LEFT COLUMN: Input Controls & Parameter Sliders (5 Cols) -->
    <div class="xl:col-span-5 flex flex-col gap-space-lg bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm border border-surface-container-low">
      <div class="flex items-center justify-between">
        <div class="flex flex-col">
          <h2 class="font-headline-sm text-headline-sm text-on-surface">Parameter Investasi</h2>
          <span class="font-body-sm text-body-sm text-outline">Ubah slider untuk kalkulasi real-time</span>
        </div>
        <span class="px-space-sm py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-full">IDR (Rupiah)</span>
      </div>

      <div class="flex flex-col gap-space-lg">
        <!-- Input 1: Setoran Awal -->
        <div class="flex flex-col gap-space-xs">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface" for="initialDepositInput">Setoran Awal (Modal Awal)</label>
            <span class="font-label-sm text-label-sm text-outline">Min. Rp 0</span>
          </div>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 font-label-md text-label-md text-outline">Rp</span>
            <input class="w-full h-11 pl-10 pr-space-md bg-surface-container-low rounded-xl font-label-lg text-label-lg text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all font-semibold"
              id="initialDepositInput" type="text" value="10.000.000" oninput="handleInitialInput(this.value)" />
          </div>
          <input class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-primary-container"
            id="initialDepositRange" max="100000000" min="0" step="1000000" type="range" value="10000000" oninput="handleInitialRange(this.value)" />
          <div class="flex justify-between text-outline font-label-sm text-[10px]">
            <span>Rp 0</span>
            <span>Rp 50 Jt</span>
            <span>Rp 100 Jt</span>
          </div>
        </div>

        <!-- Input 2: Investasi Rutin Bulanan -->
        <div class="flex flex-col gap-space-xs">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface" for="monthlyDepositInput">Investasi Rutin Bulanan (DCA)</label>
            <span class="font-label-sm text-label-sm text-secondary font-semibold">Rekomendasi 20% Gaji</span>
          </div>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 font-label-md text-label-md text-outline">Rp</span>
            <input class="w-full h-11 pl-10 pr-space-md bg-surface-container-low rounded-xl font-label-lg text-label-lg text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all font-semibold"
              id="monthlyDepositInput" type="text" value="1.500.000" oninput="handleMonthlyInput(this.value)" />
          </div>
          <input class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-primary-container"
            id="monthlyDepositRange" max="20000000" min="100000" step="100000" type="range" value="1500000" oninput="handleMonthlyRange(this.value)" />
          <div class="flex justify-between text-outline font-label-sm text-[10px]">
            <span>Rp 100 Rb</span>
            <span>Rp 10 Jt</span>
            <span>Rp 20 Jt</span>
          </div>
        </div>

        <!-- Input 3: Estimasi Imbal Hasil (%) & Benchmarks -->
        <div class="flex flex-col gap-space-xs">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface">Estimasi Imbal Hasil (Return p.a.)</label>
            <span class="font-label-lg text-label-lg text-primary font-bold" id="returnRateDisplay">8.5% per tahun</span>
          </div>
          <input class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-primary-container"
            id="returnRateRange" max="25" min="1" step="0.5" type="range" value="8.5" oninput="handleReturnRange(this.value)" />
          <!-- Asset Class Presets -->
          <div class="grid grid-cols-4 gap-1.5 mt-1" id="benchmarkButtons">
            <button class="benchmark-btn flex flex-col items-center p-2 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors text-center group"
              onclick="setBenchmark(4.0, this)" type="button">
              <span class="font-label-sm text-[10px] text-outline group-hover:text-on-surface">Deposito</span>
              <span class="font-label-md text-label-md text-on-surface">4.0%</span>
            </button>
            <button class="benchmark-btn flex flex-col items-center p-2 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors text-center group"
              onclick="setBenchmark(6.5, this)" type="button">
              <span class="font-label-sm text-[10px] text-outline group-hover:text-on-surface">SBN / Sukuk</span>
              <span class="font-label-md text-label-md text-on-surface">6.5%</span>
            </button>
            <button class="benchmark-btn flex flex-col items-center p-2 rounded-lg bg-primary-fixed text-on-primary-fixed transition-colors text-center"
              onclick="setBenchmark(8.5, this)" type="button">
              <span class="font-label-sm text-[10px] text-on-primary-fixed-variant">Reksadana</span>
              <span class="font-label-md text-label-md font-bold">8.5%</span>
            </button>
            <button class="benchmark-btn flex flex-col items-center p-2 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors text-center group"
              onclick="setBenchmark(12.0, this)" type="button">
              <span class="font-label-sm text-[10px] text-outline group-hover:text-on-surface">IHSG/Saham</span>
              <span class="font-label-md text-label-md text-on-surface">12.0%</span>
            </button>
          </div>
        </div>

        <!-- Input 4: Jangka Waktu Investasi (Tenor) -->
        <div class="flex flex-col gap-space-xs">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface">Durasi Waktu Simpan (Tenor)</label>
            <span class="font-label-lg text-label-lg text-on-surface font-bold" id="tenorDisplay">10 Tahun</span>
          </div>
          <input class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-primary-container"
            id="tenorRange" max="30" min="1" step="1" type="range" value="10" oninput="handleTenorRange(this.value)" />
          <div class="flex justify-between text-outline font-label-sm text-[10px]">
            <span>1 Tahun</span>
            <span>15 Tahun</span>
            <span>30 Tahun</span>
          </div>
        </div>

        <!-- Input 5 & 6: Frekuensi Majemuk & Laju Inflasi Tahunan -->
        <div class="grid grid-cols-2 gap-space-md pt-2">
          <div class="flex flex-col gap-space-xs">
            <label class="font-label-sm text-label-sm text-outline">Frekuensi Majemuk</label>
            <div class="grid grid-cols-2 p-1 bg-surface-container-low rounded-xl">
              <button id="freqMonthlyBtn" onclick="setFrequency('monthly')" class="py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md shadow-xs text-center font-semibold" type="button">Bulanan</button>
              <button id="freqYearlyBtn" onclick="setFrequency('yearly')" class="py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-md text-label-md text-center transition-colors" type="button">Tahunan</button>
            </div>
          </div>
          <div class="flex flex-col gap-space-xs">
            <label class="font-label-sm text-label-sm text-outline">Laju Inflasi Tahunan</label>
            <div class="flex items-center h-10 px-3 bg-surface-container-low rounded-xl">
              <input id="inflationInput" class="w-12 bg-transparent font-label-md text-label-md text-on-surface font-semibold focus:outline-none" type="number" step="0.1" value="3.5" oninput="calculateInvestment()" />
              <span class="font-label-md text-label-md text-outline ml-auto">% p.a.</span>
            </div>
          </div>
        </div>

        <!-- Calculation CTA Row -->
        <div class="flex items-center gap-space-md pt-space-xs">
          <button onclick="calculateInvestment()" class="flex-1 h-12 bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg rounded-xl flex items-center justify-center gap-space-xs transition-colors shadow-sm font-semibold" type="button">
            <span class="material-symbols-outlined text-[18px]">sync</span>
            <span>Hitung Proyeksi Ulang</span>
          </button>
          <button class="h-12 px-space-md bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md rounded-xl flex items-center justify-center gap-space-xs transition-colors"
            onclick="resetCalculator()" type="button">
            <span class="material-symbols-outlined text-[18px]">restart_alt</span>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </div>

    <!-- RIGHT COLUMN: Result Dashboard, Visual Graph & Amortization Table (7 Cols) -->
    <div class="xl:col-span-7 flex flex-col gap-space-xl">
      <!-- KPI Metric Cards Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
        <!-- Big Hero KPI: Total Nilai Akhir -->
        <div class="sm:col-span-2 p-space-lg rounded-2xl bg-gradient-to-br from-primary-container to-primary text-on-primary flex flex-col justify-between shadow-md relative overflow-hidden">
          <div class="absolute right-0 bottom-0 translate-x-4 translate-y-4 opacity-10 pointer-events-none">
            <span class="material-symbols-outlined text-[160px]">savings</span>
          </div>
          <div class="flex items-center justify-between relative z-10">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary-fixed-dim text-[20px]">account_balance</span>
              <span id="heroTenorTitle" class="font-label-sm text-label-sm text-primary-fixed uppercase tracking-wider">Estimasi Nilai Akumulasi Akhir (10 Tahun)</span>
            </div>
            <span class="px-space-sm py-0.5 bg-surface-container-lowest/20 rounded-full font-label-sm text-label-sm text-on-primary backdrop-blur-xs">Bunga Berbunga</span>
          </div>
          <div class="mt-space-md relative z-10">
            <h3 class="font-display-hero text-display-hero font-bold tracking-tight" id="resultTotalAmount">Rp 315.820.500</h3>
            <p class="font-body-sm text-body-sm text-primary-fixed-dim mt-1">
              Pertumbuhan portofolio bersih diproyeksikan dengan frekuensi bunga majemuk bulanan.
            </p>
          </div>
        </div>

        <!-- Metric 2: Total Modal Disetor -->
        <div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm border border-surface-container-low flex flex-col justify-between">
          <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Total Modal Pokok</span>
            <div class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
              <span class="material-symbols-outlined text-[18px]">payments</span>
            </div>
          </div>
          <div class="mt-space-sm">
            <div class="font-currency-stat text-currency-stat text-on-surface font-bold" id="resultPrincipalAmount">Rp 190.000.000</div>
            <div class="flex items-center gap-space-xs mt-1">
              <span id="resultPrincipalDesc" class="font-body-sm text-body-sm text-on-surface-variant">Setoran awal + 120 bln rutin</span>
            </div>
          </div>
        </div>

        <!-- Metric 3: Total Keuntungan Bunga Majemuk -->
        <div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm border border-surface-container-low flex flex-col justify-between">
          <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Total Imbal Hasil / Bunga</span>
            <div class="w-8 h-8 rounded-lg bg-secondary-container/30 flex items-center justify-center text-secondary">
              <span class="material-symbols-outlined text-[18px]">auto_graph</span>
            </div>
          </div>
          <div class="mt-space-sm">
            <div class="font-currency-stat text-currency-stat text-secondary font-bold" id="resultInterestAmount">+Rp 125.820.500</div>
            <div class="flex items-center gap-space-xs mt-1">
              <span id="resultReturnBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-secondary-container/40 text-on-secondary-container">+66.2% Return</span>
              <span class="font-body-sm text-body-sm text-outline">dari modal</span>
            </div>
          </div>
        </div>

        <!-- Metric 4: Real Value After Inflation -->
        <div class="sm:col-span-2 p-space-md rounded-xl bg-surface-container-low flex items-center justify-between border border-surface-container">
          <div class="flex items-center gap-space-sm">
            <div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-tertiary">
              <span class="material-symbols-outlined text-[20px]">price_change</span>
            </div>
            <div>
              <p class="font-label-md text-label-md text-on-surface font-semibold" id="inflationLabel">Daya Beli Riil (Disesuaikan Inflasi 3.5% p.a.)</p>
              <p class="font-body-sm text-body-sm text-outline">Nilai equivalen dengan daya beli mata uang hari ini</p>
            </div>
          </div>
          <div class="text-right">
            <span class="font-headline-sm text-headline-sm text-on-surface font-bold" id="resultRealValue">Rp 223.750.000</span>
            <span class="block font-label-sm text-label-sm text-outline">Proyeksi net daya beli</span>
          </div>
        </div>
      </div>

      <!-- Growth Visual Projection Chart: DIPERBAIKI SECARA PENUH AGAR LEBIH UI & DINAMIS (BEBAS GLITCH) -->
      <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
          <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Grafik Proyeksi Akumulasi Aset</h3>
            <p class="font-body-sm text-body-sm text-outline">Perbandingan pertumbuhan modal disetor vs akumulasi laba</p>
          </div>
          <div class="flex items-center gap-space-md">
            <div class="flex items-center gap-1.5">
              <span class="w-3 h-3 rounded-full bg-primary-container"></span>
              <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Modal Pokok</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="w-3 h-3 rounded-full bg-secondary"></span>
              <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Bunga Majemuk</span>
            </div>
          </div>
        </div>

        <!-- Live Inspection Header Bar (100% Bebas Glitch, Jelas, & Nyaman Dibaca) -->
        <div id="chartInspectionBar" class="flex flex-wrap items-center justify-between p-3 rounded-xl bg-surface-container-low/70 border border-surface-container-low">
          <div class="flex items-center gap-2">
            <span id="inspectYearBadge" class="px-2.5 py-1 rounded-lg bg-primary text-white font-bold text-xs tracking-wide shadow-xs">Tahun 10 (Target)</span>
            <span id="inspectPeriodDesc" class="text-xs text-outline font-medium">Geser kursor pada grafik untuk inspeksi detail</span>
          </div>
          <div class="flex flex-wrap items-center gap-3 sm:gap-5 text-xs font-semibold">
            <div class="flex items-center gap-1.5">
              <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
              <span class="text-outline">Modal:</span>
              <span id="inspectPrincipalVal" class="text-on-surface font-bold">Rp 190.000.000</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
              <span class="text-outline">Bunga:</span>
              <span id="inspectInterestVal" class="text-secondary font-bold">+Rp 125.820.500</span>
            </div>
            <div class="flex items-center gap-1.5 pl-2 border-l border-surface-container">
              <span class="text-outline">Total Aset:</span>
              <span id="inspectTotalVal" class="text-primary font-extrabold text-sm sm:text-base">Rp 315.820.500</span>
            </div>
          </div>
        </div>

        <!-- Chart Container with Interactive Tracking -->
        <div class="relative w-full pt-1">
          <!-- Dynamic SVG Chart Canvas -->
          <div class="w-full h-64 relative select-none">
            <svg id="projectionSvg" class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 540 200">
              <defs>
                <linearGradient id="interestGradientDynamic" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0%" stop-color="#006c49" stop-opacity="0.35"></stop>
                  <stop offset="60%" stop-color="#006c49" stop-opacity="0.12"></stop>
                  <stop offset="100%" stop-color="#006c49" stop-opacity="0.0"></stop>
                </linearGradient>
                <linearGradient id="principalGradientDynamic" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0%" stop-color="#1e56e3" stop-opacity="0.25"></stop>
                  <stop offset="100%" stop-color="#1e56e3" stop-opacity="0.02"></stop>
                </linearGradient>
                <filter id="glowEffect" x="-20%" y="-20%" width="140%" height="140%">
                  <feGaussianBlur stdDeviation="3" result="blur"></feGaussianBlur>
                  <feComposite in="SourceGraphic" in2="blur" operator="over"></feComposite>
                </filter>
              </defs>

              <!-- Grid Horizontal Lines & Y-Axis Reference Text -->
              <line stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1" x1="10" x2="530" y1="24" y2="24"></line>
              <text x="14" y="20" fill="#747686" font-size="10" font-weight="600" id="svgYMaxLabel">Maks</text>

              <line stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1" x1="10" x2="530" y1="73" y2="73"></line>
              <text x="14" y="69" fill="#94A3B8" font-size="9" font-weight="500" id="svgYMidLabel">66%</text>

              <line stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1" x1="10" x2="530" y1="121" y2="121"></line>
              <text x="14" y="117" fill="#94A3B8" font-size="9" font-weight="500">33%</text>

              <line stroke="#CBD5E1" stroke-width="1.5" x1="10" x2="530" y1="170" y2="170"></line>
              <text x="14" y="166" fill="#94A3B8" font-size="9" font-weight="500">Rp 0</text>

              <!-- Dynamic Area Polygons -->
              <polygon id="svgInterestPolygon" fill="url(#interestGradientDynamic)" points=""></polygon>
              <polygon id="svgPrincipalPolygon" fill="url(#principalGradientDynamic)" points=""></polygon>

              <!-- Dynamic Polyline Curves -->
              <polyline id="svgPrincipalLine" fill="none" points="" stroke="#1e56e3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></polyline>
              <polyline id="svgInterestLine" fill="none" points="" stroke="#006c49" stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" filter="url(#glowEffect)"></polyline>

              <!-- Static Milestone Dots (NO glitch scale) -->
              <g id="svgMilestonePoints" class="pointer-events-none"></g>

              <!-- Scrubber Guide Line & Snapping Dots (Glitch-Free Pointer Events None) -->
              <line id="svgScrubberLine" x1="0" y1="20" x2="0" y2="170" stroke="#003fba" stroke-dasharray="3 3" stroke-width="1.5" style="opacity: 0; transition: opacity 0.15s ease;" class="pointer-events-none"></line>
              <circle id="svgActivePrincipalDot" cx="0" cy="0" r="5" fill="#1e56e3" stroke="#ffffff" stroke-width="2" style="opacity: 0; transition: opacity 0.15s ease;" class="pointer-events-none"></circle>
              <circle id="svgActiveCompoundDot" cx="0" cy="0" r="6.5" fill="#006c49" stroke="#ffffff" stroke-width="2.5" filter="url(#glowEffect)" style="opacity: 0; transition: opacity 0.15s ease;" class="pointer-events-none"></circle>

              <!-- Single Transparent Mouse Tracking Overlay (Eliminates Glitching 100%) -->
              <rect id="svgTrackingOverlay" x="15" y="10" width="510" height="175" fill="transparent" class="cursor-crosshair" onmousemove="handleChartHover(event)" onmouseleave="handleChartLeave()"></rect>
            </svg>
          </div>

          <!-- Dynamic Sumbu X (Tahun) - Otomatis sinkron dengan Tenor -->
          <div id="chartXAxisLabels" class="flex justify-between items-center text-outline font-label-sm text-[11px] pt-2 px-3 border-t border-surface-container-low mt-1">
            <!-- Dynamically populated via JS -->
          </div>
        </div>
      </div>

      <!-- Amortization & Growth Breakdown Table -->
      <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-md">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Tabel Pertumbuhan Tahunan</h3>
            <p class="font-body-sm text-body-sm text-outline">Rincian modal, dividen reinvestasi, dan nilai saldo kumulatif</p>
          </div>
          <span id="tablePeriodBadge" class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-space-sm py-1 rounded-lg">10 Periode</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead>
              <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider rounded-lg">
                <th class="py-3 px-space-md rounded-l-lg">Tahun</th>
                <th class="py-3 px-space-md">Total Setoran</th>
                <th class="py-3 px-space-md">Bunga Tahunan</th>
                <th class="py-3 px-space-md text-right rounded-r-lg">Saldo Akhir</th>
              </tr>
            </thead>
            <tbody id="growthTableBody" class="font-body-md text-body-md divide-y-0">
              <!-- Dynamically populated via JS calculateInvestment() -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 2: Target Financial Freedom (FIRE / 4% Rule) - SESUAI PERMINTAAN USER DI FOTO -->
  <div id="calculator-fire" class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-xl">
    <!-- Header FIRE -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md border-b border-surface-container-low pb-space-lg">
      <div class="flex flex-col gap-1 max-w-3xl">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-xs font-semibold w-fit">
          <span class="material-symbols-outlined text-[16px]">stars</span>
          <span>Metode 4% Rule &bull; Trinity Study (Financial Freedom)</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">
          Target Dana Financial Freedom (FIRE)
        </h2>
        <p class="font-body-md text-body-md text-outline leading-relaxed">
          Target dana pensiun dini / kebebasan finansial dihitung menggunakan <strong>4% Rule</strong> (<em>Pengeluaran Tahunan × 25</em> atau <em>(Pengeluaran Bulanan × 12) ÷ 4%</em>). Dana diinvestasikan dengan target imbal hasil <strong>7%–7.5% per tahun</strong> agar aset tidak pernah habis tergerus inflasi saat ditarik 4% per tahun untuk biaya hidup.
        </p>
      </div>

      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-sm bg-surface-container-low p-space-md rounded-2xl">
        <div class="flex flex-col">
          <span class="font-label-sm text-xs text-outline">Aturan Penarikan Standar</span>
          <span class="font-headline-sm text-lg font-bold text-primary">4% per tahun</span>
          <span class="text-[11px] text-secondary font-medium">25× Pengeluaran Tahunan</span>
        </div>
      </div>
    </div>

    <!-- Parameter & Hasil FIRE: 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
      <!-- Kolom Kiri: Input Pengeluaran Bulanan & Kemampuan Investasi (5 Cols) -->
      <div class="lg:col-span-5 flex flex-col gap-space-lg bg-surface-container-low/50 p-space-lg rounded-2xl border border-surface-container-low">
        <h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[22px]">tune</span>
          <span>Parameter Kebutuhan Hidup</span>
        </h3>

        <!-- Input Pengeluaran Bulanan -->
        <div class="flex flex-col gap-space-xs">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface font-semibold" for="fireMonthlyExpenseInput">Pengeluaran Bulanan Saat Ini</label>
            <span class="font-label-sm text-xs text-primary font-bold" id="fireAnnualExpenseDisplay">Rp 120.000.000 / thn</span>
          </div>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 font-label-md text-label-md text-outline font-bold">Rp</span>
            <input class="w-full h-11 pl-10 pr-space-md bg-surface-container-lowest rounded-xl font-label-lg text-label-lg text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all font-semibold border border-surface-container"
              id="fireMonthlyExpenseInput" type="text" value="10.000.000" oninput="handleFireExpenseInput(this.value)" />
          </div>
          <input class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-primary-container"
            id="fireMonthlyExpenseRange" max="50000000" min="2000000" step="500000" type="range" value="10000000" oninput="handleFireExpenseRange(this.value)" />
          <div class="flex justify-between text-outline font-label-sm text-[10px]">
            <span>Rp 2 Jt/bln</span>
            <span>Rp 25 Jt/bln</span>
            <span>Rp 50 Jt/bln</span>
          </div>
        </div>

        <!-- Input Tabungan / Investasi Rutin Bulanan untuk Estimasi Waktu -->
        <div class="flex flex-col gap-space-xs pt-2 border-t border-surface-container">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface font-semibold" for="fireMonthlySavingInput">Investasi Bulanan Saat Ini (DCA)</label>
            <span class="font-label-sm text-xs text-secondary font-bold">Menuju FIRE</span>
          </div>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 font-label-md text-label-md text-outline font-bold">Rp</span>
            <input class="w-full h-11 pl-10 pr-space-md bg-surface-container-lowest rounded-xl font-label-lg text-label-lg text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all font-semibold border border-surface-container"
              id="fireMonthlySavingInput" type="text" value="3.500.000" oninput="handleFireSavingInput(this.value)" />
          </div>
          <input class="w-full h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer accent-secondary"
            id="fireMonthlySavingRange" max="30000000" min="500000" step="500000" type="range" value="3500000" oninput="handleFireSavingRange(this.value)" />
        </div>

        <!-- Input Modal/Portofolio Saat Ini -->
        <div class="flex flex-col gap-space-xs">
          <label class="font-label-md text-label-md text-on-surface font-semibold" for="fireCurrentAssetInput">Aset / Modal Investasi Terkumpul Saat Ini</label>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 font-label-md text-label-md text-outline font-bold">Rp</span>
            <input class="w-full h-11 pl-10 pr-space-md bg-surface-container-lowest rounded-xl font-label-lg text-label-lg text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all font-semibold border border-surface-container"
              id="fireCurrentAssetInput" type="text" value="50.000.000" oninput="handleFireAssetInput(this.value)" />
          </div>
        </div>

        <!-- Catatan Rumus & Edukasi Singkat -->
        <div class="p-3.5 bg-primary-fixed/30 rounded-xl flex items-start gap-2.5 text-xs text-on-surface-variant leading-relaxed">
          <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">info</span>
          <div>
            <strong>Prinsip 4% Rule:</strong> Bila portofolio Anda mencapai 25× pengeluaran setahun, Anda dapat menarik 4% setiap tahunnya untuk hidup selamanya tanpa mengurangi nilai pokok uang Anda.
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Hasil Target Dana & Bar Chart Perbandingan (7 Cols) -->
      <div class="lg:col-span-7 flex flex-col gap-space-lg">
        <!-- Hero Card Target 4% Rule -->
        <div class="p-space-lg rounded-2xl bg-gradient-to-r from-primary to-primary-container text-on-primary shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-md relative overflow-hidden">
          <div class="relative z-10 flex flex-col">
            <span class="font-label-sm text-xs text-primary-fixed uppercase tracking-wider font-semibold">Target Dana Financial Freedom (4% Rule)</span>
            <h3 class="font-display-hero text-display-hero font-bold tracking-tight text-white mt-1" id="fireTargetPrimary">Rp 3.000.000.000</h3>
            <p class="font-body-sm text-xs text-primary-fixed-dim mt-1">
              Menghasilkan pasif income <strong id="firePassiveIncomeMonthly">Rp 10.000.000 / bulan</strong> tanpa menghabiskan modal.
            </p>
          </div>
          <div class="relative z-10 bg-white/10 backdrop-blur-md p-4 rounded-xl flex flex-col items-center justify-center min-w-[140px] text-center border border-white/10">
            <span class="text-xs text-primary-fixed">Estimasi Waktu</span>
            <span class="text-2xl font-bold text-white mt-0.5" id="fireTimeToReach">~18.5 Tahun</span>
            <span class="text-[10px] text-secondary-fixed">dengan DCA rutin</span>
          </div>
        </div>

        <!-- Bar Chart Komparasi Aturan Penarikan (Persis Seperti di Foto User) -->
        <div class="bg-surface-container-low/40 p-space-lg rounded-2xl border border-surface-container-low flex flex-col gap-space-md">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
              <h4 class="font-headline-sm text-headline-sm text-on-surface">Target Berdasarkan Aturan Penarikan (Withdrawal Rule)</h4>
              <p class="font-body-sm text-xs text-outline">Perbandingan antara 3% (Konservatif), 4% (Standar), dan 5% (Fleksibel)</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-surface-container rounded-lg text-on-surface-variant">Skenario FIRE</span>
          </div>

          <!-- Bar Chart Container -->
          <div class="w-full bg-surface-container-lowest p-space-md rounded-xl border border-surface-container flex flex-col gap-space-sm">
            <!-- Bars Row -->
            <div class="grid grid-cols-3 gap-3 sm:gap-6 h-52 items-end pt-8 pb-3 px-2 sm:px-6">
              <!-- Bar 1: 3% Rule (Konservatif) -->
              <div class="flex flex-col items-center h-full justify-end group">
                <span id="fireBarVal3" class="text-xs sm:text-sm font-bold text-on-surface mb-2 transition-transform group-hover:-translate-y-1">Rp 4B</span>
                <div class="w-full max-w-[90px] bg-primary/70 hover:bg-primary rounded-t-xl transition-all shadow-sm"
                  id="fireBarElement3" style="height: 100%;"></div>
              </div>

              <!-- Bar 2: 4% Rule (Standar - Highlighted) -->
              <div class="flex flex-col items-center h-full justify-end group">
                <div class="flex items-center gap-1 mb-1">
                  <span class="w-2 h-2 rounded-full bg-secondary inline-block animate-pulse"></span>
                  <span class="text-[10px] font-bold text-secondary uppercase">Rekomendasi</span>
                </div>
                <span id="fireBarVal4" class="text-xs sm:text-sm font-bold text-primary mb-2 transition-transform group-hover:-translate-y-1">Rp 3B</span>
                <div class="w-full max-w-[90px] bg-primary-container hover:bg-primary rounded-t-xl transition-all shadow-md ring-4 ring-primary/20"
                  id="fireBarElement4" style="height: 75%;"></div>
              </div>

              <!-- Bar 3: 5% Rule (Agresif / Fleksibel) -->
              <div class="flex flex-col items-center h-full justify-end group">
                <span id="fireBarVal5" class="text-xs sm:text-sm font-bold text-on-surface mb-2 transition-transform group-hover:-translate-y-1">Rp 2.4B</span>
                <div class="w-full max-w-[90px] bg-primary-fixed hover:bg-primary-fixed-dim rounded-t-xl transition-all shadow-sm"
                  id="fireBarElement5" style="height: 60%;"></div>
              </div>
            </div>

            <!-- Labels X-Axis Bar Chart -->
            <div class="grid grid-cols-3 gap-3 sm:gap-6 text-center border-t border-surface-container-low pt-2 px-2 sm:px-6">
              <div>
                <span class="font-label-md text-xs sm:text-sm font-bold text-on-surface block">3% Rule</span>
                <span class="text-[11px] text-outline block">Konservatif (33.3×)</span>
              </div>
              <div class="bg-secondary-container/20 py-0.5 rounded-lg">
                <span class="font-label-md text-xs sm:text-sm font-bold text-primary block">4% Rule</span>
                <span class="text-[11px] text-secondary font-semibold block">Standar FIRE (25×)</span>
              </div>
              <div>
                <span class="font-label-md text-xs sm:text-sm font-bold text-on-surface block">5% Rule</span>
                <span class="text-[11px] text-outline block">Agresif (20×)</span>
              </div>
            </div>
          </div>

          <!-- Rincian Penjelasan Tabel Komparasi -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm mt-1">
            <div class="p-3 bg-surface-container-lowest rounded-xl border border-surface-container">
              <span class="text-[11px] text-outline block">3% Rule (Aman Ekstra)</span>
              <span class="text-sm font-bold text-on-surface mt-0.5 block" id="fireNominal3">Rp 4.000.000.000</span>
              <span class="text-[10px] text-outline mt-1 block">Cocok untuk pensiun sangat dini (usia &lt; 35 thn).</span>
            </div>
            <div class="p-3 bg-primary-fixed/20 rounded-xl border border-primary/20">
              <span class="text-[11px] text-primary font-semibold block">4% Rule (Baku)</span>
              <span class="text-sm font-bold text-primary mt-0.5 block" id="fireNominal4">Rp 3.000.000.000</span>
              <span class="text-[10px] text-on-surface-variant mt-1 block">Teruji dalam sejarah 100 tahun pasar modal.</span>
            </div>
            <div class="p-3 bg-surface-container-lowest rounded-xl border border-surface-container">
              <span class="text-[11px] text-outline block">5% Rule (Cepat Capai)</span>
              <span class="text-sm font-bold text-on-surface mt-0.5 block" id="fireNominal5">Rp 2.400.000.000</span>
              <span class="text-[10px] text-outline mt-1 block">Target lebih cepat, butuh penyesuaian gaya hidup.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 3: Bottom Quick Specialized Simulator Widgets (50/30/20 & Dana Darurat) -->
  <div class="flex flex-col gap-space-lg">
    <div>
      <h2 class="font-headline-md text-headline-md text-on-surface">Kalkulator Kilat Spesifik</h2>
      <p class="font-body-md text-body-md text-outline">Simulasi terarah untuk alokasi gaji bulanan dan proteksi safety net darurat</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
      <!-- Widget 1: Rule 50/30/20 -->
      <div id="calculator-503020" class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col justify-between hover:shadow-md transition-shadow">
        <div class="flex flex-col gap-space-sm">
          <div class="flex items-center justify-between">
            <span class="w-10 h-10 rounded-xl bg-primary-container/10 text-primary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">pie_chart</span>
            </span>
            <span class="px-space-xs py-0.5 bg-surface-container-low text-on-surface font-label-sm text-[11px] rounded-full">Metode Klasik</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-on-surface">Aturan Anggaran 50/30/20</h3>
          <p class="font-body-sm text-body-sm text-outline">Alokasi otomatis dari total penghasilan bersih bulanan Anda.</p>
          <div class="mt-space-xs">
            <label class="font-label-sm text-label-sm text-outline" for="salary503020Input">Gaji Bersih Bulanan</label>
            <div class="relative flex items-center mt-1">
              <span class="absolute left-3 text-outline font-label-sm font-bold">Rp</span>
              <input id="salary503020Input" class="w-full h-10 pl-9 pr-3 bg-surface-container-low rounded-lg font-label-md text-on-surface font-semibold focus:outline-none focus:ring-1 focus:ring-primary/20"
                type="text" value="8.000.000" oninput="calculate503020(this.value)" />
            </div>
          </div>
          <div class="flex flex-col gap-2 mt-2 pt-2">
            <div class="flex justify-between items-center text-body-sm">
              <span class="text-on-surface-variant font-medium">50% Kebutuhan Pokok</span>
              <span id="amount50Needs" class="font-bold text-on-surface">Rp 4.000.000</span>
            </div>
            <div class="w-full h-1.5 bg-surface-container-low rounded-full overflow-hidden">
              <div class="bg-primary h-full rounded-full" style="width: 50%"></div>
            </div>
            <div class="flex justify-between items-center text-body-sm mt-1">
              <span class="text-on-surface-variant font-medium">30% Keinginan / Lifestyle</span>
              <span id="amount30Wants" class="font-bold text-on-surface">Rp 2.400.000</span>
            </div>
            <div class="w-full h-1.5 bg-surface-container-low rounded-full overflow-hidden">
              <div class="bg-surface-tint h-full rounded-full" style="width: 30%"></div>
            </div>
            <div class="flex justify-between items-center text-body-sm mt-1">
              <span class="text-secondary font-semibold">20% Tabungan &amp; Investasi</span>
              <span id="amount20Savings" class="font-bold text-secondary">Rp 1.600.000</span>
            </div>
            <div class="w-full h-1.5 bg-surface-container-low rounded-full overflow-hidden">
              <div class="bg-secondary h-full rounded-full" style="width: 20%"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Widget 2: Emergency Fund Ideal Calculator -->
      <div id="calculator-danadarurat" class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col justify-between hover:shadow-md transition-shadow">
        <div class="flex flex-col gap-space-sm">
          <div class="flex items-center justify-between">
            <span class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">health_and_safety</span>
            </span>
            <span class="px-space-xs py-0.5 bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[11px] rounded-full">Safety Net</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-on-surface">Dana Darurat Ideal</h3>
          <p class="font-body-sm text-body-sm text-outline">Berdasarkan profil tanggungan dan pengeluaran bulanan.</p>
          <div class="flex flex-col gap-2 mt-space-xs">
            <!-- Profil Status Dropdown -->
            <div class="flex flex-col gap-1">
              <label class="font-label-sm text-label-sm text-outline">Status Profil Tanggungan</label>
              <select id="emergencyProfileSelect" onchange="calculateEmergencyFund()" class="h-10 px-3 bg-surface-container-low rounded-lg font-label-md text-on-surface font-semibold focus:outline-none cursor-pointer">
                <option value="3">Lajang / Tanpa Tanggungan (3x Pengeluaran)</option>
                <option value="6">Menikah Tanpa Anak (6x Pengeluaran)</option>
                <option value="9" selected>Menikah (1-2 Anak) (9x Pengeluaran)</option>
                <option value="12">Wiraswasta / Pekerja Lepas (12x Pengeluaran)</option>
              </select>
            </div>
            <!-- Pengeluaran Bulanan Input -->
            <div class="flex flex-col gap-1">
              <label class="font-label-sm text-label-sm text-outline">Rata-rata Pengeluaran Bulanan</label>
              <div class="relative flex items-center">
                <span class="absolute left-3 text-outline font-label-sm font-bold">Rp</span>
                <input id="emergencyExpenseInput" class="w-full h-10 pl-9 pr-3 bg-surface-container-low rounded-lg font-label-md text-on-surface font-semibold focus:outline-none focus:ring-1 focus:ring-primary/20"
                  type="text" value="6.500.000" oninput="calculateEmergencyFund()" />
              </div>
            </div>
            <div class="p-3 bg-secondary-container/20 rounded-xl mt-1 flex items-center justify-between">
              <div>
                <span class="font-label-sm text-[11px] text-on-secondary-container block">Target Ideal Terkumpul:</span>
                <span id="emergencyTargetResult" class="font-headline-sm text-headline-sm text-secondary font-bold">Rp 58.500.000</span>
              </div>
              <span class="material-symbols-outlined text-secondary text-[24px]">verified</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let currentFrequency = 'monthly';

  function formatIDR(num) {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
  }

  function formatCompactIDR(num) {
    if (num >= 1000000000) {
      const val = (num / 1000000000).toFixed(1).replace('.0', '');
      return 'Rp ' + val + 'B';
    }
    if (num >= 1000000) {
      const val = (num / 1000000).toFixed(1).replace('.0', '');
      return 'Rp ' + val + 'Jt';
    }
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
  }

  function parseFormattedNumber(str) {
    if (!str) return 0;
    const clean = str.toString().replace(/[^0-9]/g, '');
    return parseInt(clean) || 0;
  }

  /* -------------------------------------------------------------
   * 1. INVESTASI & COMPOUND INTEREST CALCULATION + DYNAMIC SVG CHART
   * ------------------------------------------------------------- */
  function setFrequency(freq) {
    currentFrequency = freq;
    const mBtn = document.getElementById('freqMonthlyBtn');
    const yBtn = document.getElementById('freqYearlyBtn');
    if (freq === 'monthly') {
      mBtn.className = 'py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md shadow-xs text-center font-semibold';
      yBtn.className = 'py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-md text-label-md text-center transition-colors';
    } else {
      yBtn.className = 'py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md shadow-xs text-center font-semibold';
      mBtn.className = 'py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-md text-label-md text-center transition-colors';
    }
    calculateInvestment();
  }

  function setBenchmark(rate, btn) {
    const rateRange = document.getElementById('returnRateRange');
    const rateDisplay = document.getElementById('returnRateDisplay');
    if (rateRange && rateDisplay) {
      rateRange.value = rate;
      rateDisplay.innerText = rate.toFixed(1) + '% per tahun';
    }
    document.querySelectorAll('.benchmark-btn').forEach(b => {
      b.className = 'benchmark-btn flex flex-col items-center p-2 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors text-center group';
      const label = b.querySelector('span:first-child');
      const val = b.querySelector('span:last-child');
      if (label) label.className = 'font-label-sm text-[10px] text-outline group-hover:text-on-surface';
      if (val) val.className = 'font-label-md text-label-md text-on-surface';
    });
    if (btn) {
      btn.className = 'benchmark-btn flex flex-col items-center p-2 rounded-lg bg-primary-fixed text-on-primary-fixed transition-colors text-center';
      const label = btn.querySelector('span:first-child');
      const val = btn.querySelector('span:last-child');
      if (label) label.className = 'font-label-sm text-[10px] text-on-primary-fixed-variant';
      if (val) val.className = 'font-label-md text-label-md font-bold';
    }
    calculateInvestment();
  }

  function handleInitialInput(val) {
    const num = parseFormattedNumber(val);
    document.getElementById('initialDepositInput').value = num.toLocaleString('id-ID');
    document.getElementById('initialDepositRange').value = Math.min(100000000, num);
    calculateInvestment();
  }

  function handleInitialRange(val) {
    const num = parseInt(val);
    document.getElementById('initialDepositInput').value = num.toLocaleString('id-ID');
    calculateInvestment();
  }

  function handleMonthlyInput(val) {
    const num = parseFormattedNumber(val);
    document.getElementById('monthlyDepositInput').value = num.toLocaleString('id-ID');
    document.getElementById('monthlyDepositRange').value = Math.min(20000000, num);
    calculateInvestment();
  }

  function handleMonthlyRange(val) {
    const num = parseInt(val);
    document.getElementById('monthlyDepositInput').value = num.toLocaleString('id-ID');
    calculateInvestment();
  }

  function handleReturnRange(val) {
    const rate = parseFloat(val);
    document.getElementById('returnRateDisplay').innerText = rate.toFixed(1) + '% per tahun';
    calculateInvestment();
  }

  function handleTenorRange(val) {
    const tenor = parseInt(val);
    document.getElementById('tenorDisplay').innerText = tenor + ' Tahun';
    document.getElementById('heroTenorTitle').innerText = `Estimasi Nilai Akumulasi Akhir (${tenor} Tahun)`;
    document.getElementById('tablePeriodBadge').innerText = `${tenor} Periode`;
    calculateInvestment();
  }

  function calculateInvestment() {
    const initial = parseFormattedNumber(document.getElementById('initialDepositInput').value);
    const monthly = parseFormattedNumber(document.getElementById('monthlyDepositInput').value);
    const returnRate = parseFloat(document.getElementById('returnRateRange').value) || 8.5;
    const tenor = parseInt(document.getElementById('tenorRange').value) || 10;
    const inflation = parseFloat(document.getElementById('inflationInput').value) || 3.5;

    let totalPrincipal = initial + (monthly * 12 * tenor);
    let finalAmount = 0;

    if (currentFrequency === 'monthly') {
      const r = (returnRate / 100) / 12;
      const n = tenor * 12;
      const fvInitial = initial * Math.pow(1 + r, n);
      const fvMonthly = r > 0 ? monthly * ((Math.pow(1 + r, n) - 1) / r) : monthly * n;
      finalAmount = fvInitial + fvMonthly;
    } else {
      const r = returnRate / 100;
      const n = tenor;
      const fvInitial = initial * Math.pow(1 + r, n);
      const fvMonthly = r > 0 ? (monthly * 12) * ((Math.pow(1 + r, n) - 1) / r) : (monthly * 12) * n;
      finalAmount = fvInitial + fvMonthly;
    }

    const interestAmount = Math.max(0, finalAmount - totalPrincipal);
    const returnPct = totalPrincipal > 0 ? ((interestAmount / totalPrincipal) * 100).toFixed(1) : 0;
    const realValue = finalAmount / Math.pow(1 + (inflation / 100), tenor);

    // Update DOM KPIs
    document.getElementById('resultTotalAmount').innerText = formatIDR(finalAmount);
    document.getElementById('resultPrincipalAmount').innerText = formatIDR(totalPrincipal);
    document.getElementById('resultPrincipalDesc').innerText = `Setoran awal + ${tenor * 12} bln rutin`;
    document.getElementById('resultInterestAmount').innerText = '+' + formatIDR(interestAmount);
    document.getElementById('resultReturnBadge').innerText = `+${returnPct}% Return`;
    document.getElementById('resultRealValue').innerText = formatIDR(realValue);
    document.getElementById('inflationLabel').innerText = `Daya Beli Riil (Disesuaikan Inflasi ${inflation}% p.a.)`;

    // Render Table Breakdown
    renderGrowthTable(initial, monthly, returnRate, tenor);

    // RENDER GRAFIK SVG SECARA DINAMIS & PRESISI (LEBIH UI)
    renderDynamicChart(initial, monthly, returnRate, tenor, finalAmount);
  }

  let cachedChartPoints = [];
  let cachedTenor = 10;

  function renderDynamicChart(initial, monthly, returnRate, tenor, maxFinal) {
    const svgInterestPoly = document.getElementById('svgInterestPolygon');
    const svgPrincipalPoly = document.getElementById('svgPrincipalPolygon');
    const svgInterestLine = document.getElementById('svgInterestLine');
    const svgPrincipalLine = document.getElementById('svgPrincipalLine');
    const milestoneContainer = document.getElementById('svgMilestonePoints');
    const xAxisContainer = document.getElementById('chartXAxisLabels');

    if (!svgInterestPoly || !xAxisContainer) return;

    // Viewport SVG dimensions: viewBox="0 0 540 200"
    const svgW = 540;
    const svgH = 200;
    const padL = 25;
    const padR = 25;
    const padT = 24;
    const padB = 30; // base y = 170

    const usableW = svgW - padL - padR; // 490
    const usableH = (svgH - padB) - padT; // 146
    const baseY = svgH - padB; // 170

    // Scale calculation: max value with 12% breathing room
    const scaleMax = Math.max(100000, maxFinal * 1.12);

    // Update Y-Axis reference text labels
    const yMaxLbl = document.getElementById('svgYMaxLabel');
    const yMidLbl = document.getElementById('svgYMidLabel');
    if (yMaxLbl) yMaxLbl.textContent = formatCompactIDR(scaleMax);
    if (yMidLbl) yMidLbl.textContent = formatCompactIDR(scaleMax * 0.66);

    // Calculate dynamic data points for each year from 0 to tenor
    const pointsData = [];
    const r = (returnRate / 100) / 12;

    for (let yr = 0; yr <= tenor; yr++) {
      const n = yr * 12;
      const principal = initial + (monthly * n);
      const fvInit = initial * Math.pow(1 + r, n);
      const fvMonth = r > 0 ? monthly * ((Math.pow(1 + r, n) - 1) / r) : monthly * n;
      const totalCompound = fvInit + fvMonth;
      const interest = Math.max(0, totalCompound - principal);

      const x = padL + (yr / tenor) * usableW;
      const yPrincipal = baseY - ((principal / scaleMax) * usableH);
      const yCompound = baseY - ((totalCompound / scaleMax) * usableH);

      pointsData.push({
        year: yr,
        x: x,
        yPrincipal: Math.max(padT, yPrincipal),
        yCompound: Math.max(padT, yCompound),
        principal: principal,
        compound: totalCompound,
        interest: interest
      });
    }

    // Cache globally for smooth, glitch-free hover tracking
    cachedChartPoints = pointsData;
    cachedTenor = tenor;

    // Build SVG Polylines and Polygons
    let interestPointsStr = '';
    let principalPointsStr = '';

    pointsData.forEach((pt) => {
      const pStr = `${pt.x.toFixed(1)},${pt.yCompound.toFixed(1)} `;
      interestPointsStr += pStr;
      const prStr = `${pt.x.toFixed(1)},${pt.yPrincipal.toFixed(1)} `;
      principalPointsStr += prStr;
    });

    // Update polylines
    svgInterestLine.setAttribute('points', interestPointsStr.trim());
    svgPrincipalLine.setAttribute('points', principalPointsStr.trim());

    // Polygon for interest area (closes down to baseline)
    const firstPt = pointsData[0];
    const lastPt = pointsData[pointsData.length - 1];
    const interestPolyStr = `${interestPointsStr} ${lastPt.x.toFixed(1)},${baseY} ${firstPt.x.toFixed(1)},${baseY}`;
    svgInterestPoly.setAttribute('points', interestPolyStr);

    // Polygon for principal area
    const principalPolyStr = `${principalPointsStr} ${lastPt.x.toFixed(1)},${baseY} ${firstPt.x.toFixed(1)},${baseY}`;
    svgPrincipalPoly.setAttribute('points', principalPolyStr);

    // Build static milestone dots (NO glitchy transform:scale)
    let dotsHtml = '';
    const highlightYears = new Set([0, tenor]);
    if (tenor >= 4) highlightYears.add(Math.round(tenor / 2));
    if (tenor >= 10) {
      highlightYears.add(Math.round(tenor * 0.25));
      highlightYears.add(Math.round(tenor * 0.75));
    }

    pointsData.forEach(pt => {
      const isKey = highlightYears.has(pt.year);
      const rSize = isKey ? 5 : 3;
      const strokeW = isKey ? 2 : 1.5;

      dotsHtml += `
        <circle 
          cx="${pt.x.toFixed(1)}" 
          cy="${pt.yCompound.toFixed(1)}" 
          r="${rSize}" 
          fill="#006c49" 
          stroke="#ffffff" 
          stroke-width="${strokeW}"
        />
      `;
    });
    milestoneContainer.innerHTML = dotsHtml;

    // RENDER SUMBU X (TAHUN) SECARA DINAMIS
    let xLabels = [];
    if (tenor <= 5) {
      for (let y = 0; y <= tenor; y++) xLabels.push(y);
    } else if (tenor <= 10) {
      xLabels = [0, 2, 4, 6, 8, tenor];
      xLabels = [...new Set(xLabels)].sort((a,b) => a - b);
    } else if (tenor <= 20) {
      xLabels = [0, 5, 10, 15, tenor];
      xLabels = [...new Set(xLabels)].sort((a,b) => a - b);
    } else {
      xLabels = [0, 5, 10, 20, tenor];
      xLabels = [...new Set(xLabels)].sort((a,b) => a - b);
    }

    let xAxisHtml = '';
    xLabels.forEach((yr) => {
      const isStart = (yr === 0);
      const isEnd = (yr === tenor);
      let text = `Tahun ${yr}`;
      if (isStart) text = 'Thn 0 (Mulai)';
      if (isEnd) text = `Tahun ${yr} (Target)`;

      const textClass = isEnd ? 'text-primary font-bold text-xs' : (isStart ? 'text-on-surface font-semibold' : 'text-outline');
      xAxisHtml += `<span class="${textClass}">${text}</span>`;
    });
    xAxisContainer.innerHTML = xAxisHtml;

    // Initialize inspection bar with target year stats
    handleChartLeave();
  }

  /* -------------------------------------------------------------
   * SMOOTH, GLITCH-FREE TRACKING SCRUBBER (ROBINHOOD / TRADINGVIEW STYLE)
   * ------------------------------------------------------------- */
  function handleChartHover(e) {
    if (!cachedChartPoints || cachedChartPoints.length === 0) return;

    const overlay = document.getElementById('svgTrackingOverlay');
    if (!overlay) return;

    const rect = overlay.getBoundingClientRect();
    const mouseX = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
    const pct = mouseX / rect.width;
    const hoveredYear = Math.round(pct * cachedTenor);

    // Find the closest point in cachedChartPoints
    const pt = cachedChartPoints.find(p => p.year === hoveredYear) || cachedChartPoints[cachedChartPoints.length - 1];
    if (!pt) return;

    // Update Live Inspection Header
    const badge = document.getElementById('inspectYearBadge');
    const desc = document.getElementById('inspectPeriodDesc');
    const princVal = document.getElementById('inspectPrincipalVal');
    const intVal = document.getElementById('inspectInterestVal');
    const totVal = document.getElementById('inspectTotalVal');

    if (badge) {
      if (pt.year === 0) {
        badge.innerText = 'Tahun 0 (Mulai)';
        badge.className = 'px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-bold text-xs tracking-wide shadow-xs';
      } else if (pt.year === cachedTenor) {
        badge.innerText = `Tahun ${pt.year} (Target)`;
        badge.className = 'px-2.5 py-1 rounded-lg bg-primary text-white font-bold text-xs tracking-wide shadow-xs';
      } else {
        badge.innerText = `Tahun ${pt.year}`;
        badge.className = 'px-2.5 py-1 rounded-lg bg-secondary text-white font-bold text-xs tracking-wide shadow-xs';
      }
    }

    if (desc) {
      if (pt.year === 0) {
        desc.innerText = 'Modal Pokok Awal Disetor';
      } else if (pt.year === cachedTenor) {
        desc.innerText = 'Target Akhir Portofolio Investasi';
      } else {
        desc.innerText = `Proyeksi setelah ${pt.year * 12} bulan investasi rutin`;
      }
    }

    if (princVal) princVal.innerText = formatIDR(pt.principal);
    if (intVal) intVal.innerText = '+' + formatIDR(pt.interest);
    if (totVal) totVal.innerText = formatIDR(pt.compound);

    // Update SVG Scrubber & Active Dots smoothly (NO GLITCHING)
    const line = document.getElementById('svgScrubberLine');
    const dotP = document.getElementById('svgActivePrincipalDot');
    const dotC = document.getElementById('svgActiveCompoundDot');

    if (line) {
      line.setAttribute('x1', pt.x.toFixed(1));
      line.setAttribute('x2', pt.x.toFixed(1));
      line.style.opacity = '1';
    }
    if (dotP) {
      dotP.setAttribute('cx', pt.x.toFixed(1));
      dotP.setAttribute('cy', pt.yPrincipal.toFixed(1));
      dotP.style.opacity = '1';
    }
    if (dotC) {
      dotC.setAttribute('cx', pt.x.toFixed(1));
      dotC.setAttribute('cy', pt.yCompound.toFixed(1));
      dotC.style.opacity = '1';
    }
  }

  function handleChartLeave() {
    // Hide scrubber line & active dots
    const line = document.getElementById('svgScrubberLine');
    const dotP = document.getElementById('svgActivePrincipalDot');
    const dotC = document.getElementById('svgActiveCompoundDot');

    if (line) line.style.opacity = '0';
    if (dotP) dotP.style.opacity = '0';
    if (dotC) dotC.style.opacity = '0';

    // Reset Inspection Header to target year values
    if (cachedChartPoints && cachedChartPoints.length > 0) {
      const targetPt = cachedChartPoints[cachedChartPoints.length - 1];
      const badge = document.getElementById('inspectYearBadge');
      const desc = document.getElementById('inspectPeriodDesc');
      const princVal = document.getElementById('inspectPrincipalVal');
      const intVal = document.getElementById('inspectInterestVal');
      const totVal = document.getElementById('inspectTotalVal');

      if (badge) {
        badge.innerText = `Tahun ${targetPt.year} (Target)`;
        badge.className = 'px-2.5 py-1 rounded-lg bg-primary text-white font-bold text-xs tracking-wide shadow-xs';
      }
      if (desc) desc.innerText = 'Arahkan kursor pada grafik untuk inspeksi detail';
      if (princVal) princVal.innerText = formatIDR(targetPt.principal);
      if (intVal) intVal.innerText = '+' + formatIDR(targetPt.interest);
      if (totVal) totVal.innerText = formatIDR(targetPt.compound);
    }
  }

  function renderGrowthTable(initial, monthly, returnRate, tenor) {
    const tbody = document.getElementById('growthTableBody');
    if (!tbody) return;

    let html = '';
    const r = (returnRate / 100) / 12;

    const targetYears = [];
    if (tenor <= 5) {
      for (let y = 1; y <= tenor; y++) targetYears.push(y);
    } else {
      targetYears.push(1);
      if (tenor >= 2) targetYears.push(2);
      if (tenor >= 3) targetYears.push(3);
      if (tenor >= 5 && !targetYears.includes(5)) targetYears.push(5);
      if (!targetYears.includes(tenor)) targetYears.push(tenor);
    }

    targetYears.forEach(y => {
      const n = y * 12;
      const depositY = initial + (monthly * n);
      const fvInit = initial * Math.pow(1 + r, n);
      const fvMonth = r > 0 ? monthly * ((Math.pow(1 + r, n) - 1) / r) : monthly * n;
      const totalY = fvInit + fvMonth;
      const interestY = Math.max(0, totalY - depositY);

      const isLast = (y === tenor);
      html += `
        <tr class="hover:bg-surface-container-low/60 transition-colors ${isLast ? 'bg-secondary-container/10 font-bold' : ''}">
          <td class="py-2.5 px-space-md ${isLast ? 'text-secondary' : 'font-semibold text-on-surface'}">Tahun ${y}</td>
          <td class="py-2.5 px-space-md text-on-surface-variant">${formatIDR(depositY)}</td>
          <td class="py-2.5 px-space-md text-secondary font-semibold">+${formatIDR(interestY)}</td>
          <td class="py-2.5 px-space-md text-right ${isLast ? 'text-primary font-bold' : 'font-bold text-on-surface'}">${formatIDR(totalY)}</td>
        </tr>
      `;
    });

    tbody.innerHTML = html;
  }

  /* -------------------------------------------------------------
   * 2. TARGET FINANCIAL FREEDOM (FIRE / 4% RULE) CALCULATION
   * ------------------------------------------------------------- */
  function handleFireExpenseInput(val) {
    const num = parseFormattedNumber(val);
    document.getElementById('fireMonthlyExpenseInput').value = num.toLocaleString('id-ID');
    document.getElementById('fireMonthlyExpenseRange').value = Math.min(50000000, num);
    calculateFire();
  }

  function handleFireExpenseRange(val) {
    const num = parseInt(val);
    document.getElementById('fireMonthlyExpenseInput').value = num.toLocaleString('id-ID');
    calculateFire();
  }

  function handleFireSavingInput(val) {
    const num = parseFormattedNumber(val);
    document.getElementById('fireMonthlySavingInput').value = num.toLocaleString('id-ID');
    document.getElementById('fireMonthlySavingRange').value = Math.min(30000000, num);
    calculateFire();
  }

  function handleFireSavingRange(val) {
    const num = parseInt(val);
    document.getElementById('fireMonthlySavingInput').value = num.toLocaleString('id-ID');
    calculateFire();
  }

  function handleFireAssetInput(val) {
    const num = parseFormattedNumber(val);
    document.getElementById('fireCurrentAssetInput').value = num.toLocaleString('id-ID');
    calculateFire();
  }

  function calculateFire() {
    const monthlyExp = parseFormattedNumber(document.getElementById('fireMonthlyExpenseInput').value);
    const annualExp = monthlyExp * 12;

    const monthlySave = parseFormattedNumber(document.getElementById('fireMonthlySavingInput').value);
    const currentAsset = parseFormattedNumber(document.getElementById('fireCurrentAssetInput').value);

    // 1. Target Dana Berdasarkan Rule Penarikan
    // 3% Rule (Konservatif / 33.3x)
    const target3 = annualExp / 0.03;
    // 4% Rule (Standar FIRE / 25x)
    const target4 = annualExp / 0.04;
    // 5% Rule (Agresif / 20x)
    const target5 = annualExp / 0.05;

    // Update Teks Display
    document.getElementById('fireAnnualExpenseDisplay').innerText = formatIDR(annualExp) + ' / thn';
    document.getElementById('fireTargetPrimary').innerText = formatIDR(target4);
    document.getElementById('firePassiveIncomeMonthly').innerText = formatIDR(monthlyExp) + ' / bulan';

    // Nominal cards
    document.getElementById('fireNominal3').innerText = formatIDR(target3);
    document.getElementById('fireNominal4').innerText = formatIDR(target4);
    document.getElementById('fireNominal5').innerText = formatIDR(target5);

    // Update Bar Labels Compact
    document.getElementById('fireBarVal3').innerText = formatCompactIDR(target3);
    document.getElementById('fireBarVal4').innerText = formatCompactIDR(target4);
    document.getElementById('fireBarVal5').innerText = formatCompactIDR(target5);

    // Update Bar Heights (scaled to target3 as max 100%)
    const el3 = document.getElementById('fireBarElement3');
    const el4 = document.getElementById('fireBarElement4');
    const el5 = document.getElementById('fireBarElement5');

    if (el3 && el4 && el5 && target3 > 0) {
      el3.style.height = '100%';
      el4.style.height = `${Math.round((target4 / target3) * 100)}%`; // 75%
      el5.style.height = `${Math.round((target5 / target3) * 100)}%`; // 60%
    }

    // Estimasi Waktu Mencapai 4% Rule
    // Formula Future Value dengan return 7.25% p.a. (r = 0.0725/12)
    const timeDisplay = document.getElementById('fireTimeToReach');
    if (timeDisplay) {
      if (currentAsset >= target4) {
        timeDisplay.innerText = 'Tercapai! 🎉';
      } else if (monthlySave <= 0) {
        timeDisplay.innerText = 'Membutuhkan DCA';
      } else {
        const rMonth = 0.0725 / 12; // asumsi rata-rata 7.25% imbal hasil investasi
        let months = 0;
        let runningTotal = currentAsset;

        while (runningTotal < target4 && months < 600) { // max 50 tahun
          runningTotal = (runningTotal * (1 + rMonth)) + monthlySave;
          months++;
        }

        const years = (months / 12).toFixed(1);
        if (months >= 600) {
          timeDisplay.innerText = '> 50 Tahun';
        } else {
          timeDisplay.innerText = `~${years} Tahun`;
        }
      }
    }
  }

  /* -------------------------------------------------------------
   * 3. QUICK SIMULATORS: 50/30/20 & DANA DARURAT
   * ------------------------------------------------------------- */
  function calculate503020(val) {
    const salary = parseFormattedNumber(val);
    document.getElementById('salary503020Input').value = salary.toLocaleString('id-ID');
    document.getElementById('amount50Needs').innerText = formatIDR(salary * 0.5);
    document.getElementById('amount30Wants').innerText = formatIDR(salary * 0.3);
    document.getElementById('amount20Savings').innerText = formatIDR(salary * 0.2);
  }

  function calculateEmergencyFund() {
    const mult = parseInt(document.getElementById('emergencyProfileSelect').value) || 9;
    const exp = parseFormattedNumber(document.getElementById('emergencyExpenseInput').value);
    document.getElementById('emergencyExpenseInput').value = exp.toLocaleString('id-ID');
    const target = exp * mult;
    document.getElementById('emergencyTargetResult').innerText = formatIDR(target);
  }

  function resetCalculator() {
    document.getElementById('initialDepositRange').value = 10000000;
    document.getElementById('initialDepositInput').value = '10.000.000';
    document.getElementById('monthlyDepositRange').value = 1500000;
    document.getElementById('monthlyDepositInput').value = '1.500.000';
    document.getElementById('tenorRange').value = 10;
    document.getElementById('tenorDisplay').innerText = '10 Tahun';
    document.getElementById('heroTenorTitle').innerText = 'Estimasi Nilai Akumulasi Akhir (10 Tahun)';
    document.getElementById('tablePeriodBadge').innerText = '10 Periode';
    document.getElementById('inflationInput').value = 3.5;

    const defaultBenchBtn = document.querySelectorAll('.benchmark-btn')[2];
    setBenchmark(8.5, defaultBenchBtn);
    setFrequency('monthly');
  }

  function resetAllCalculators() {
    resetCalculator();

    // Reset FIRE
    document.getElementById('fireMonthlyExpenseInput').value = '10.000.000';
    document.getElementById('fireMonthlyExpenseRange').value = 10000000;
    document.getElementById('fireMonthlySavingInput').value = '3.500.000';
    document.getElementById('fireMonthlySavingRange').value = 3500000;
    document.getElementById('fireCurrentAssetInput').value = '50.000.000';
    calculateFire();

    // Reset 50/30/20 & Dana Darurat
    calculate503020('8000000');
    document.getElementById('emergencyProfileSelect').value = '9';
    document.getElementById('emergencyExpenseInput').value = '6.500.000';
    calculateEmergencyFund();
  }

  // Run on load
  document.addEventListener('DOMContentLoaded', () => {
    calculateInvestment();
    calculateFire();
    calculate503020('8000000');
    calculateEmergencyFund();
  });
</script>
@endpush
