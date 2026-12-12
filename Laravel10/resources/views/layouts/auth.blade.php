<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>@yield('title', 'Autentikasi - Bara Finance')</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet" />
  <!-- Google Material Symbols Outlined -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
  </style>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface-tint": "#1451de",
            "primary-container": "#1e56e3",
            "inverse-surface": "#213145",
            "primary": "#003fba",
            "on-tertiary-fixed": "#410004",
            "primary-fixed": "#dce1ff",
            "secondary-fixed": "#6ffbbe",
            "on-primary-container": "#d9dfff",
            "tertiary": "#9b0015",
            "tertiary-fixed": "#ffdad7",
            "on-error": "#ffffff",
            "on-tertiary-container": "#ffd6d3",
            "surface-dim": "#cbdbf5",
            "outline-variant": "#c3c5d7",
            "on-primary": "#ffffff",
            "on-surface": "#0b1c30",
            "error-container": "#ffdad6",
            "on-secondary-container": "#00714d",
            "on-secondary-fixed": "#002113",
            "on-tertiary-fixed-variant": "#930013",
            "secondary-fixed-dim": "#4edea3",
            "secondary-container": "#6cf8bb",
            "surface-variant": "#d3e4fe",
            "error": "#ba1a1a",
            "surface-container-lowest": "#ffffff",
            "surface-bright": "#f8f9ff",
            "on-surface-variant": "#434655",
            "on-secondary-fixed-variant": "#005236",
            "surface-container-highest": "#d6e3f8",
            "inverse-primary": "#b6c4ff",
            "surface-container-high": "#e0eaf9",
            "outline": "#737686",
            "surface": "#f8f9ff",
            "secondary": "#006c49",
            "surface-container-low": "#edf3fd",
            "surface-container": "#e7effb",
            "on-error-container": "#93000a",
            "on-secondary": "#ffffff",
            "inverse-on-surface": "#ecf1fa"
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface text-on-surface min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md">
    <!-- Header Brand -->
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-primary text-white shadow-lg mb-3">
        <span class="material-symbols-outlined text-[32px]">account_balance_wallet</span>
      </div>
      <h1 class="text-2xl font-bold tracking-tight text-on-surface">Bara Finance</h1>
      <p class="text-sm text-on-surface-variant mt-1">Aplikasi Pencatat & Perencana Keuangan Pribadi</p>
    </div>

    <!-- Alert Notifikasi Flash -->
    @if(session('success'))
      <div class="mb-5 p-4 rounded-xl bg-secondary-container/40 border border-secondary/20 flex items-center gap-3 text-on-secondary-container text-sm">
        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if(session('error'))
      <div class="mb-5 p-4 rounded-xl bg-error-container/40 border border-error/20 flex items-center gap-3 text-error text-sm">
        <span class="material-symbols-outlined text-error text-[20px]">error</span>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <!-- Card Form -->
    <div class="bg-surface-container-lowest rounded-2xl shadow-xl border border-surface-container-low p-7 sm:p-8">
      @yield('content')
    </div>

    <!-- Footer Copyright -->
    <div class="text-center mt-6 text-xs text-on-surface-variant">
      &copy; {{ date('Y') }} Bara Finance &bull; Proyek Pemrograman Web
    </div>
  </div>
</body>
</html>

