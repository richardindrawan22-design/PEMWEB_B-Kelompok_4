<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="web_dashboard" name="shell-type" />
  <title>@yield('title', 'Bara Finance - Smart Personal Finance')</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600;1,700&display=swap" rel="stylesheet" />
  <!-- Google Material Symbols Outlined -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

  <style>
    @layer base {
      html, body {
        margin: 0;
        padding: 0;
      }
      body {
        overscroll-behavior: none;
      }
      main > :first-child {
        margin-top: 0 !important;
      }
      main > :last-child {
        margin-bottom: 0 !important;
      }
    }
    ::-webkit-scrollbar {
      display: none;
    }
    /* Transisi CSS halus untuk seluruh interaksi */
    * {
      transition-property: color, background-color, border-color, box-shadow, transform, opacity;
      transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
      transition-duration: 150ms;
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
          },
          spacing: {
            "space-xl": "24px",
            "space-sm": "8px",
            "space-xs": "4px",
            "space-md": "16px",
            "space-2xl": "32px",
            "space-lg": "20px"
          },
          fontFamily: {
            "label-sm": ["Plus Jakarta Sans"],
            "headline-md": ["Plus Jakarta Sans"],
            "label-lg": ["Plus Jakarta Sans"],
            "headline-sm": ["Plus Jakarta Sans"],
            "body-sm": ["Plus Jakarta Sans"],
            "label-md": ["Plus Jakarta Sans"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "body-md": ["Plus Jakarta Sans"],
            "currency-stat": ["Plus Jakarta Sans"],
            "body-lg": ["Plus Jakarta Sans"],
            "display-hero": ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"]
          },
          fontSize: {
            "label-sm": ["11px", { lineHeight: "14px", letterSpacing: "0.04em", fontWeight: "600" }],
            "headline-md": ["22px", { lineHeight: "30px", letterSpacing: "-0.01em", fontWeight: "600" }],
            "label-lg": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "600" }],
            "headline-sm": ["18px", { lineHeight: "26px", letterSpacing: "-0.005em", fontWeight: "600" }],
            "body-sm": ["12px", { lineHeight: "18px", fontWeight: "400" }],
            "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "600" }],
            "headline-lg-mobile": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "700" }],
            "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
            "currency-stat": ["28px", { lineHeight: "34px", letterSpacing: "-0.02em", fontWeight: "700" }],
            "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
            "display-hero": ["40px", { lineHeight: "48px", letterSpacing: "-0.02em", fontWeight: "700" }],
            "headline-lg": ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen selection:bg-primary-container selection:text-on-primary-container">

  <!-- Overlay Backdrop untuk Layar Mobile -->
  <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>

  <!-- Sidebar Navigasi -->
  @include('layouts.sidebar')

  <!-- Konten Utama Halaman (Responsif: pl-0 di mobile, pl-72 di desktop) -->
  <div class="pl-0 lg:pl-72 transition-all">
    <!-- Topbar -->
    @include('layouts.topbar')

    <!-- Konten Spesifik Halaman -->
    <main class="w-full pt-20 bg-surface min-h-screen px-4 sm:px-space-xl pb-space-2xl">
      @yield('content')
    </main>
  </div>

  <!-- Script Drawer Navigasi Mobile -->
  <script>
    function toggleMobileSidebar() {
      const sidebar = document.getElementById('sidebarDrawer');
      const backdrop = document.getElementById('mobileSidebarBackdrop');
      if (sidebar && backdrop) {
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
      }
    }
  </script>

  @stack('scripts')
</body>
</html>
