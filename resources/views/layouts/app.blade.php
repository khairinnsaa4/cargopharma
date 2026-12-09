<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CargoPharma' }} | Pemantauan Pengiriman Barang Medis</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clinical: {
                            50: '#F0F9FF',
                            100: '#E0F2FE',
                            200: '#BAE6FD',
                            300: '#7DD3FC',
                            400: '#38BDF8',
                            500: '#0EA5E9',
                            600: '#0284C7',
                            700: '#0369A1',
                            800: '#075985',
                            900: '#0C4A6E',
                            950: '#082F49',
                        },
                        brand: {
                            50: '#F0F9FF',
                            100: '#E0F2FE',
                            200: '#BAE6FD',
                            300: '#7DD3FC',
                            400: '#38BDF8',
                            500: '#0EA5E9',
                            600: '#0284C7',
                            700: '#0369A1',
                            800: '#075985',
                            900: '#0C4A6E',
                            950: '#082F49',
                        },
                        stone: {
                            50: '#FAFAF9',
                            100: '#F5F5F4',
                            200: '#E7E5E4',
                            300: '#D6D3D1',
                            400: '#A8A29E',
                            500: '#78716C',
                            600: '#57534E',
                            700: '#44403C',
                            800: '#292524',
                            900: '#1C1917',
                            950: '#0C0A09',
                        },
                        amber: {
                            50: '#FFFBEB',
                            100: '#FEF3C7',
                            200: '#FDE68A',
                            300: '#FCD34D',
                            400: '#FBBF24',
                            500: '#F59E0B',
                            600: '#D97706',
                            700: '#B45309',
                            800: '#92400E',
                            900: '#78350F',
                            950: '#451A03',
                        },
                        rose: {
                            50: '#FFF1F2',
                            100: '#FFE4E6',
                            200: '#FECDD3',
                            300: '#FDA4AF',
                            400: '#FB7185',
                            500: '#F43F5E',
                            600: '#E11D48',
                            700: '#BE123C',
                            800: '#9F1239',
                            900: '#881337',
                            950: '#4C0519',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Flag Icons CSS (SVG country flags for Windows compatibility) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css" />

    <!-- MapLibre GL JS v5 (3D Earth Globe & Diverse Map Projections) -->
    <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.8.0/dist/maplibre-gl.css" />
    <script src="https://unpkg.com/maplibre-gl@5.8.0/dist/maplibre-gl.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        @font-face {
            font-family: "Twemoji Country Flags";
            src: url("https://cdn.jsdelivr.net/npm/country-flag-emoji-polyfill@0.1.8/dist/TwemojiCountryFlags.woff2") format("woff2");
            unicode-range: U+1F1E6-1F1FF, U+1F3F4, U+E0062-E007F;
            font-display: swap;
        }
        body { font-family: 'Inter', 'Twemoji Country Flags', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', 'Twemoji Country Flags', monospace; }

        /* ── White and light-blue theme ── */
        :root {
            --bg-main: #F8FAFC;
            --bg-surface: #FFFFFF;
            --border-subtle: #DBEAFE;
            --brand-primary: #0284C7;
            --brand-soft: #F0F9FF;
            --text-primary: #1E293B;
            --text-secondary: #64748B;
            --accent-brand: #38BDF8;
            --accent-crimson: #C83E3B;
        }

        html, body {
            background-color: var(--bg-main);
            color: var(--text-primary);
        }

        .main-bg {
            position: relative;
            background-color: var(--bg-main);
            color: var(--text-primary);
            isolation: isolate;
        }

        #bg-canvas {
            display: none;
        }

        header.topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: #FFFFFF;
            border-bottom: 1px solid #DBEAFE;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }

        .app-shell-content {
            position: relative;
            z-index: 1;
        }

        @keyframes ambientDrift {
            from { transform: translate3d(-1.5%, 0, 0) scale(1); }
            to { transform: translate3d(1.5%, -2%, 0) scale(1.08); }
        }

        .site-ambient-background,
        .site-ambient-glow {
            pointer-events: none;
            background:
                radial-gradient(ellipse at 18% 28%, rgba(56, 189, 248, 0.12), transparent 38%),
                radial-gradient(ellipse at 78% 72%, rgba(147, 197, 253, 0.12), transparent 42%);
            animation: ambientDrift 28s ease-in-out infinite alternate;
        }

        .site-ambient-background {
            position: fixed;
            inset: -8%;
            z-index: 0;
        }

        .site-ambient-glow {
            position: absolute;
            inset: -8%;
        }

        @media (prefers-reduced-motion: reduce) {
            .site-ambient-background,
            .site-ambient-glow {
                animation: none;
            }
        }

        main [id] {
            scroll-margin-top: 5.5rem;
        }

        /* ── Scrollbar: clean clinical blue ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #38BDF8; }

        /* ── MapLibre 3D Globe / Space backdrop & orbital controls/popups ── */
        .earth-space-backdrop {
            background-color: #07182C !important;
            background-image:
                radial-gradient(1.5px 1.5px at 8% 16%, rgba(219, 234, 254, 0.85) 50%, transparent 100%),
                radial-gradient(1px 1px at 18% 68%, rgba(56, 189, 248, 0.55) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 26% 24%, rgba(239, 246, 255, 0.72) 50%, transparent 100%),
                radial-gradient(1px 1px at 38% 84%, rgba(125, 211, 252, 0.65) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 54% 12%, rgba(239, 246, 255, 0.78) 50%, transparent 100%),
                radial-gradient(1px 1px at 66% 76%, rgba(56, 189, 248, 0.50) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 78% 22%, rgba(239, 246, 255, 0.75) 50%, transparent 100%),
                radial-gradient(1px 1px at 88% 58%, rgba(147, 197, 253, 0.58) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 93% 14%, rgba(219, 234, 254, 0.75) 50%, transparent 100%),
                radial-gradient(circle at 50% 50%, rgba(56, 189, 248, 0.12) 0%, rgba(7, 24, 44, 0.88) 55%, #07182C 100%) !important;
        }
        .maplibregl-map {
            font-family: 'Inter', 'Twemoji Country Flags', sans-serif !important;
        }
        .maplibregl-canvas-container.maplibregl-interactive { cursor: grab !important; }
        .maplibregl-canvas-container.maplibregl-interactive:active { cursor: grabbing !important; }
        .maplibregl-marker {
            position: absolute !important;
            transition: opacity 0.22s ease;
        }
        .maplibregl-marker.maplibregl-marker-covered {
            opacity: 0 !important;
            pointer-events: none !important;
            visibility: hidden !important;
        }
        .maplibregl-ctrl-group {
            background: rgba(255, 255, 255, 0.96) !important;
            border: 1px solid rgba(14, 165, 233, 0.25) !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.16) !important;
        }
        .maplibregl-ctrl-group button + button {
            border-top: 1px solid rgba(14, 165, 233, 0.20) !important;
        }
        .maplibregl-ctrl-group button .maplibregl-ctrl-icon {
            filter: none;
        }
        .maplibregl-ctrl-attrib {
            background: rgba(255, 255, 255, 0.92) !important;
            color: #334155 !important;
            font-size: 10px !important;
            border-radius: 6px 0 0 0;
        }
        .maplibregl-ctrl-attrib a {
            color: #0369A1 !important;
        }
        .maplibregl-popup {
            z-index: 450 !important;
        }
        .maplibregl-popup-content {
            background: #FFFFFF !important;
            color: #1E293B !important;
            border: 1px solid rgba(14, 165, 233, 0.32) !important;
            border-radius: 10px !important;
            padding: 0 !important;
            box-shadow: 0 12px 30px -5px rgba(15, 23, 42, 0.24), 0 0 20px rgba(56, 189, 248, 0.12) !important;
            overflow: hidden;
        }
        .maplibregl-popup-anchor-bottom .maplibregl-popup-tip { border-top-color: #FFFFFF !important; }
        .maplibregl-popup-anchor-top .maplibregl-popup-tip { border-bottom-color: #FFFFFF !important; }
        .maplibregl-popup-anchor-left .maplibregl-popup-tip { border-right-color: #FFFFFF !important; }
        .maplibregl-popup-anchor-right .maplibregl-popup-tip { border-left-color: #FFFFFF !important; }
        .maplibregl-popup-close-button {
            color: #334155 !important;
            font-size: 16px !important;
            line-height: 1 !important;
            padding: 4px 8px !important;
            right: 2px !important;
            top: 2px !important;
            z-index: 10;
        }
        .maplibregl-popup-close-button:hover {
            background: rgba(14, 165, 233, 0.10) !important;
            color: #0369A1 !important;
            border-radius: 6px;
        }
        .cargopharma-hover-tooltip {
            position: absolute;
            z-index: 430;
            pointer-events: none;
            background: rgba(255, 255, 255, 0.96);
            color: #1E293B;
            border: 1px solid rgba(14, 165, 233, 0.32);
            border-radius: 8px;
            padding: 6px 9px;
            font-size: 11px;
            line-height: 1.35;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.20);
            backdrop-filter: blur(8px);
            max-width: 240px;
            display: none;
        }
        .earth-hud-panel {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(14, 165, 233, 0.24);
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.18), 0 0 18px rgba(56, 189, 248, 0.10);
        }
        .earth-hud-btn {
            background: rgba(224, 242, 254, 0.88);
            color: #334155;
            border: 1px solid rgba(14, 165, 233, 0.22);
            transition: all 0.15s ease;
        }
        .earth-hud-btn:hover {
            background: rgba(186, 230, 253, 0.95);
            color: #075985;
            border-color: rgba(14, 165, 233, 0.45);
        }
        .earth-hud-btn-active {
            background: linear-gradient(135deg, #38BDF8, #0284C7) !important;
            color: #FFFFFF !important;
            border-color: rgba(255, 255, 255, 0.78) !important;
            box-shadow: 0 0 14px rgba(56, 189, 248, 0.28);
        }
        .earth-hud-btn-accent {
            background: rgba(224, 242, 254, 0.92);
            color: #0369A1;
            border: 1px solid rgba(14, 165, 233, 0.34);
            transition: all 0.15s ease;
        }
        .earth-hud-btn-accent:hover {
            background: #0284C7;
            color: #FFFFFF;
        }
        .earth-hud-select {
            background: rgba(255, 255, 255, 0.98) !important;
            color: #1E293B !important;
            border: 1px solid rgba(14, 165, 233, 0.28) !important;
        }
        .earth-hud-divider {
            width: 1px;
            height: 16px;
            background: rgba(14, 165, 233, 0.20);
            margin: 0 2px;
        }

        /* ── White and light-blue theme ── */

        /* ── Tables: clean readable matrix ── */
        table { border-collapse: separate; border-spacing: 0; width: 100%; }
        thead tr { background-color: #F1F5F9; }
        thead th {
            color: #334155;
            font-size: 0.6875rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 1px solid #DBEAFE;
        }
        tbody tr {
            background-color: #FFFFFF;
            transition: background-color 0.15s ease;
        }
        tbody tr:hover,
        tbody tr.active,
        tbody tr[data-active="true"] {
            background-color: #F0F9FF !important;
        }
        tbody td {
            border-bottom: 1px solid #E2E8F0;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── Pagination links ── */
        nav[role="navigation"] a,
        nav[role="navigation"] span[aria-current="page"] > span,
        nav[role="navigation"] span[aria-disabled="true"] > span {
            background-color: #FFFFFF !important;
            border-color: #DBEAFE !important;
            color: #334155 !important;
        }
        nav[role="navigation"] a:hover,
        nav[role="navigation"] a:focus {
            background-color: #E0F2FE !important;
            color: #0369A1 !important;
        }
        nav[role="navigation"] span[aria-current="page"] > span {
            background-color: #0284C7 !important;
            border-color: #0284C7 !important;
            color: #FFFFFF !important;
            font-weight: 700;
        }

        /* ── Form inputs: crisp light controls ── */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="search"],
        input[type="date"],
        input[type="datetime-local"],
        select,
        textarea {
            border-radius: 0.5rem;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #0284C7 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.20) !important;
            outline: none !important;
        }

        /* ── Flash notifications ── */
        .flash-success {
            background-color: #ECFDF5;
            border-color: #A7F3D0;
            color: #047857;
        }
        .flash-warning {
            background-color: #FFFBEB;
            border-color: #FDE68A;
            color: #92400E;
        }
        .flash-error {
            background-color: #FFF1F2;
            border-color: #FECDD3;
            color: #BE123C;
        }

        /* ── Live badge: crisp clinical brand ── */
        .live-badge {
            background: #F0F9FF;
            border: 1px solid #BAE6FD;
            color: #0369A1;
        }

        /* ── Topbar search ── */
        .search-topbar {
            background: #FFFFFF;
            border: 1px solid #DBEAFE;
            color: #334155;
        }
        .search-topbar::placeholder { color: #94A3B8; }
        .search-topbar:focus {
            background: #F8FAFC;
            border-color: #0284C7 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.20) !important;
        }

        /* ── White and light-blue navigation ── */
        .topnav-link {
            color: #334155;
            border: 1px solid transparent;
        }
        .topnav-link:hover {
            color: #0369A1;
            background: #F0F9FF;
            border-color: #DBEAFE;
        }
        .topnav-link-active {
            background: #0284C7 !important;
            color: #FFFFFF !important;
            border: 1px solid #0284C7 !important;
            box-shadow: 0 2px 6px rgba(14, 165, 233, 0.22);
        }
        .topnav-dropdown {
            background: #FFFFFF;
            border: 1px solid #DBEAFE;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
        }
        .topnav-dropdown-item {
            color: #334155;
            border: 1px solid transparent;
        }
        .topnav-dropdown-item:hover {
            color: #0369A1;
            background: #F0F9FF;
            border-color: #DBEAFE;
        }
        .topnav-dropdown-item-active {
            color: #0369A1;
            background: #E0F2FE;
            border: 1px solid #BAE6FD;
        }
        .topnav-dropdown-logout {
            color: #334155;
        }
        .topnav-dropdown-logout:hover {
            color: #DC2626;
            background: #FEF2F2;
        }
        .topbar-icon-btn {
            color: #334155;
            background: #FFFFFF;
            border: 1px solid #DBEAFE;
        }
        .topbar-icon-btn:hover {
            color: #0369A1;
            background: #F0F9FF;
            border-color: #BAE6FD;
        }
        .topbar-icon-btn-active {
            color: #0369A1;
            background: #E0F2FE;
            border: 1px solid #7DD3FC;
        }

        /* ── Smooth card entry animation ── */
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .rounded-xl, .rounded-2xl { animation: cardIn 0.35s ease both; }
        table tbody tr td,
        table tbody tr td span:not([class*="brand"]):not([class*="rose"]):not([class*="amber"]),
        table tbody tr td div,
        table tbody tr td p,
        table tbody tr td a {
            color: #334155 !important;
        }
        table tbody tr td .text-stone-400,
        table tbody tr td .text-stone-500 {
            color: #64748B !important;
        }
        table tbody tr td code,
        table tbody tr td span.font-mono,
        table tbody tr td .font-mono.rounded {
            background-color: #F0F9FF !important;
            border: 1px solid #DBEAFE !important;
            color: #0369A1 !important;
        }
        [class~="bg-white/40"],
        [class~="bg-white/50"],
        [class~="bg-white/55"],
        [class~="bg-white/60"],
        [class~="bg-white/70"],
        [class~="bg-white/75"],
        [class~="bg-white/80"],
        [class~="bg-white/90"],
        [class~="bg-white/95"] {
            background-color: rgba(255, 255, 255, 0.88) !important;
        }
        [class~="border-white"],
        [class~="border-white/5"],
        [class~="border-white/10"],
        [class~="border-white/20"],
        [class~="border-white/30"],
        [class~="border-white/40"],
        [class~="border-white/50"],
        [class~="border-white/60"] {
            border-color: rgba(14, 165, 233, 0.20) !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col overflow-x-clip main-bg">
    <div class="site-ambient-background" aria-hidden="true"></div>

    @php
        $authUser = Auth::user();
        $isShipmentsActive = request()->routeIs('shipments.index', 'shipments.show', 'shipments.create');
        $isCargoActive = $isShipmentsActive || request()->routeIs('tracking.index');
        $isOperationsActive = request()->routeIs('carriers.index', 'locations.index', 'reports.index');
        $isSystemActive = request()->routeIs('users.index', 'audit-logs.index');
    @endphp

    <!-- TOP NAVIGATION HEADER (White and Light Blue) -->
    <header class="topbar w-full" id="app-topbar">
        <div class="w-full px-3 sm:px-6 h-16 flex items-center justify-between gap-2 xl:gap-3">
            <!-- Left: Brand + Horizontal Primary Menus -->
            <div class="flex items-center gap-2.5 2xl:gap-3.5 min-w-0">
                <!-- Brand -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 sm:gap-2.5 shrink-0 group">
                    <img src="{{ asset('images/cargopharma-route-mark.png') }}" alt="" class="w-10 h-8 object-contain shrink-0 transition-transform group-hover:scale-105">
                    <div class="leading-tight">
                        <span class="font-bold italic text-[#0D4F4A] text-sm sm:text-base tracking-tight block">CargoPharma</span>
                        <span class="block text-[9px] sm:text-[10px] text-[#64748B] font-mono tracking-wider uppercase font-semibold">Logistik Farmasi Multimoda</span>
                    </div>
                </a>

                <div class="hidden xl:block h-6 w-px bg-[#DBEAFE] shrink-0"></div>

                <!-- Desktop Navigation -->
                <nav aria-label="Menu Utama" class="hidden lg:flex items-center gap-0.5 xl:gap-1 min-w-0">
                    <!-- 1. Dasbor -->
                    <a href="{{ route('dashboard') }}"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ request()->routeIs('dashboard') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="activity" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Dasbor</span>
                    </a>

                    <!-- 2. Kargo & Lacak: globe and shipment list -->
                    <a href="{{ route('tracking.index') }}"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ $isCargoActive ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="globe-2" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Kargo &amp; Lacak</span>
                    </a>

                    <!-- 5. Radar Global -->
                    <a href="{{ route('global-radar.index') }}" title="Radar Global: Cuaca & Valas"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ request()->routeIs('global-radar.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="globe-2" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Radar Global</span>
                    </a>

                    @if(!$authUser->isCustomer())
                    <!-- 6. Operasional Dropdown -->
                    <div class="relative" data-dropdown>
                        <button type="button" data-dropdown-toggle="nav-dropdown-operasional" aria-expanded="false" aria-haspopup="true"
                            class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1 2xl:gap-1.5 whitespace-nowrap cursor-pointer {{ $isOperationsActive ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="layers" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                            <span>Operasional</span>
                            <i data-lucide="chevron-down" data-dropdown-chevron class="w-3.5 h-3.5 opacity-80 transition-transform duration-200 shrink-0"></i>
                        </button>

                        <div id="nav-dropdown-operasional" data-dropdown-menu class="hidden topnav-dropdown absolute left-0 top-full mt-2 w-60 rounded-xl p-1.5 z-50">
                            <div class="px-3 py-1.5 text-[10px] uppercase font-mono tracking-wider text-[#0369A1] font-bold">Operasional</div>

                            <a href="{{ route('carriers.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('carriers.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-brand-50 text-brand-700 border border-brand-200 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Armada</span>
                                    <span class="block text-[11px] text-stone-500 leading-snug mt-0.5">Mitra udara, darat &amp; laut</span>
                                </span>
                            </a>

                            <a href="{{ route('locations.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('locations.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-brand-50 text-brand-700 border border-brand-200 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="navigation" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Lokasi</span>
                                    <span class="block text-[11px] text-stone-500 leading-snug mt-0.5">Hub transit &amp; gudang dingin</span>
                                </span>
                            </a>

                            <a href="{{ route('reports.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('reports.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-brand-50 text-brand-700 border border-brand-200 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Laporan</span>
                                    <span class="block text-[11px] text-stone-500 leading-snug mt-0.5">Analitik kinerja &amp; ekspor CSV</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($authUser->isAdmin())
                    <!-- 7. Sistem Dropdown -->
                    <div class="relative" data-dropdown>
                        <button type="button" data-dropdown-toggle="nav-dropdown-sistem" aria-expanded="false" aria-haspopup="true"
                            class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1 2xl:gap-1.5 whitespace-nowrap cursor-pointer {{ $isSystemActive ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="settings" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                            <span>Sistem</span>
                            <i data-lucide="chevron-down" data-dropdown-chevron class="w-3.5 h-3.5 opacity-80 transition-transform duration-200 shrink-0"></i>
                        </button>

                        <div id="nav-dropdown-sistem" data-dropdown-menu class="hidden topnav-dropdown absolute left-0 top-full mt-2 w-60 rounded-xl p-1.5 z-50">
                            <div class="px-3 py-1.5 text-[10px] uppercase font-mono tracking-wider text-[#0369A1] font-bold">Sistem</div>

                            <a href="{{ route('users.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('users.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-brand-50 text-brand-700 border border-brand-200 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Pengguna</span>
                                    <span class="block text-[11px] text-stone-500 leading-snug mt-0.5">Akun &amp; hak akses peran</span>
                                </span>
                            </a>

                            <a href="{{ route('audit-logs.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('audit-logs.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-brand-50 text-brand-700 border border-brand-200 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Audit Log</span>
                                    <span class="block text-[11px] text-stone-500 leading-snug mt-0.5">Jejak aktivitas sistem</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    @endif
                </nav>
            </div>

            <!-- Right: Search, Live Badge, Notifications, User Profile Dropdown & Mobile Toggle -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <!-- Inline Search (very wide viewports >= 1680px) -->
                <form action="{{ route('shipments.index') }}" method="GET" class="hidden min-[1680px]:block w-52 relative">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, kurir, rute..."
                        class="search-topbar w-full pl-8 pr-3 py-1.5 rounded-lg text-xs transition-all">
                </form>

                <!-- Search Popover Trigger (< 1680px) -->
                <button type="button" id="topbar-search-toggle" aria-expanded="false" aria-controls="topbar-search-panel" title="Cari resi, kurir, rute..."
                    class="min-[1680px]:hidden w-8 h-8 rounded-lg topbar-icon-btn transition-all flex items-center justify-center text-xs cursor-pointer shrink-0">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </button>

                <!-- Live Monitoring Status -->
                <div class="live-badge hidden sm:flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold shrink-0 font-mono">
                    <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                    <span class="min-[1680px]:hidden">Live</span>
                    <span class="hidden min-[1680px]:inline">Telemetry Live</span>
                </div>

                <!-- User Profile Dropdown -->
                <div class="relative pl-1.5 sm:pl-2 border-l border-[#DBEAFE]" data-dropdown>
                    <button type="button" data-dropdown-toggle="nav-dropdown-user" aria-expanded="false" aria-haspopup="true"
                        class="flex items-center gap-1.5 sm:gap-2 py-1 px-1 sm:px-1.5 rounded-lg hover:bg-stone-100 border border-transparent hover:border-stone-200 transition-all cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-[#E0F2FE] text-[#0369A1] font-bold flex items-center justify-center text-xs border border-[#BAE6FD] shadow-2xs shrink-0">
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        </div>
                        <div class="hidden xl:block text-left min-w-0">
                            <div class="text-xs font-semibold text-stone-900 leading-tight max-w-[96px] 2xl:max-w-[128px] truncate">{{ $authUser->name }}</div>
                            <div class="text-[10px] text-[#0369A1] font-bold uppercase leading-tight">{{ $authUser->role }}</div>
                        </div>
                        <i data-lucide="chevron-down" data-dropdown-chevron class="w-3.5 h-3.5 text-stone-500 transition-transform duration-200 shrink-0"></i>
                    </button>

                    <div id="nav-dropdown-user" data-dropdown-menu class="hidden topnav-dropdown absolute right-0 top-full mt-2 w-64 rounded-xl p-1.5 z-50">
                        <div class="px-3 py-2.5 border-b border-stone-100 mb-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-stone-900 truncate">{{ $authUser->name }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold uppercase bg-[#E0F2FE] text-[#0369A1] border border-[#BAE6FD] shrink-0">{{ $authUser->role }}</span>
                            </div>
                            <div class="text-[11px] text-stone-500 truncate mt-0.5">{{ $authUser->email }}</div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium topnav-dropdown-logout transition-all cursor-pointer">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile Hamburger Toggle (< lg) -->
                <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-nav-drawer" aria-label="Buka menu navigasi"
                    class="lg:hidden w-9 h-9 rounded-lg topbar-icon-btn flex items-center justify-center transition-all cursor-pointer shrink-0">
                    <i data-lucide="menu" id="mobile-menu-icon-open" class="w-5 h-5"></i>
                    <i data-lucide="x" id="mobile-menu-icon-close" class="w-5 h-5 hidden"></i>
                </button>
            </div>
        </div>

        <!-- Expandable Topbar Search Panel (< 1680px) -->
        <div id="topbar-search-panel" class="hidden min-[1680px]:hidden border-t border-[#DBEAFE] bg-white px-4 sm:px-6 py-3 shadow-sm">
            <form action="{{ route('shipments.index') }}" method="GET" class="max-w-2xl mx-auto flex items-center gap-2">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" id="topbar-search-input" name="search" value="{{ request('search') }}" placeholder="Cari resi, kurir, rute..."
                        class="search-topbar w-full pl-9 pr-4 py-2 rounded-lg text-xs transition-all">
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#0284C7] text-white text-xs font-semibold hover:bg-[#0369A1] transition-all cursor-pointer shrink-0">
                    Cari
                </button>
                <button type="button" id="topbar-search-close" aria-label="Tutup pencarian"
                    class="w-8 h-8 rounded-lg border border-stone-200 text-stone-500 hover:text-stone-900 hover:bg-stone-100 flex items-center justify-center transition-all cursor-pointer shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <!-- Mobile / Tablet Navigation Drawer (< lg) -->
        <div id="mobile-nav-drawer" class="hidden lg:hidden border-t border-[#DBEAFE] bg-white max-h-[calc(100vh-4rem)] overflow-y-auto shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <!-- Mobile Search -->
                <form action="{{ route('shipments.index') }}" method="GET" class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, kurir, rute..."
                        class="search-topbar w-full pl-9 pr-4 py-2 rounded-lg text-xs transition-all">
                </form>

                <!-- Primary Menu -->
                <div class="space-y-1">
                    <div class="px-2 pb-1 text-[10px] uppercase font-mono tracking-wider text-[#0369A1] font-bold">Menu Utama</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('dashboard') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="activity" class="w-4 h-4"></i>
                            <span>Dasbor</span>
                        </a>
                        <a href="{{ route('tracking.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ $isCargoActive ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="globe-2" class="w-4 h-4"></i>
                            <span>Kargo &amp; Lacak</span>
                        </a>
                        <a href="{{ route('global-radar.index') }}" class="sm:col-span-2 flex items-center justify-between px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('global-radar.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <span class="flex items-center gap-3">
                                <i data-lucide="globe-2" class="w-4 h-4"></i>
                                <span>Radar Global</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-[#E0F2FE] text-[#0369A1] border border-[#BAE6FD]">Cuaca &amp; Valas</span>
                        </a>
                    </div>
                </div>

                @if(!$authUser->isCustomer())
                <!-- Operations -->
                <div class="space-y-1 pt-2 border-t border-stone-100">
                    <div class="px-2 pb-1 text-[10px] uppercase font-mono tracking-wider text-[#0369A1] font-bold">Operasional</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <a href="{{ route('carriers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('carriers.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="truck" class="w-4 h-4"></i>
                            <span>Armada</span>
                        </a>
                        <a href="{{ route('locations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('locations.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="navigation" class="w-4 h-4"></i>
                            <span>Lokasi</span>
                        </a>
                        <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('reports.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            <span>Laporan</span>
                        </a>
                    </div>
                </div>
                @endif

                @if($authUser->isAdmin())
                <!-- System -->
                <div class="space-y-1 pt-2 border-t border-stone-100">
                    <div class="px-2 pb-1 text-[10px] uppercase font-mono tracking-wider text-[#0369A1] font-bold">Sistem</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
                        <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('users.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>Pengguna</span>
                        </a>
                        <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('audit-logs.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Audit Log</span>
                        </a>
                    </div>
                </div>
                @endif

                <!-- Mobile Footer: Status & Logout -->
                <div class="pt-3 border-t border-stone-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#E0F2FE] text-[#0369A1] font-bold flex items-center justify-center text-xs border border-[#BAE6FD] shrink-0">
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-stone-900 truncate">{{ $authUser->name }}</div>
                            <div class="text-[10px] text-[#0369A1] font-bold uppercase">{{ $authUser->role }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold flex items-center gap-1.5 transition-all cursor-pointer">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN BODY WRAPPER -->
    <div class="app-shell-content flex-1 flex flex-col min-w-0">
        <!-- FLASH NOTIFICATIONS -->
        @if(session('success') || session('warning') || $errors->any())
        <div class="w-full px-4 sm:px-6 pt-4 space-y-2">
            @if(session('success'))
            <div class="p-3 rounded-lg flash-success border text-xs flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"><i data-lucide="x" class="w-3.5 h-3.5"></i></button>
            </div>
            @endif

            @if(session('warning'))
            <div class="p-3 rounded-lg flash-warning border text-xs flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    <span>{{ session('warning') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"><i data-lucide="x" class="w-3.5 h-3.5"></i></button>
            </div>
            @endif

            @if($errors->any())
            <div class="p-3 rounded-lg flash-error border text-xs">
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        @endif

        <!-- MAIN CONTENT -->
        <main class="flex-1 w-full min-w-0 px-4 sm:px-6 py-6 space-y-6">
            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();

        // Top Navigation Dropdowns, Expandable Search & Mobile Drawer
        (function() {
            const topbar = document.getElementById('app-topbar');
            const dropdownToggles = document.querySelectorAll('[data-dropdown-toggle]');
            const searchToggle = document.getElementById('topbar-search-toggle');
            const searchPanel = document.getElementById('topbar-search-panel');
            const searchInput = document.getElementById('topbar-search-input');
            const searchClose = document.getElementById('topbar-search-close');
            const mobileToggle = document.getElementById('mobile-menu-toggle');
            const mobileDrawer = document.getElementById('mobile-nav-drawer');
            const mobileIconOpen = document.getElementById('mobile-menu-icon-open');
            const mobileIconClose = document.getElementById('mobile-menu-icon-close');

            function closeAllDropdowns(exceptMenuId) {
                dropdownToggles.forEach(function(btn) {
                    const targetId = btn.getAttribute('data-dropdown-toggle');
                    const menu = document.getElementById(targetId);
                    const chevron = btn.querySelector('[data-dropdown-chevron]');
                    const shouldKeep = exceptMenuId && targetId === exceptMenuId;
                    if (!shouldKeep) {
                        if (menu) menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                        if (chevron) chevron.classList.remove('rotate-180');
                    }
                });
            }

            function closeSearchPanel() {
                if (searchPanel) searchPanel.classList.add('hidden');
                if (searchToggle) searchToggle.setAttribute('aria-expanded', 'false');
            }

            function setMobileDrawer(open) {
                if (!mobileDrawer || !mobileToggle) return;
                mobileDrawer.classList.toggle('hidden', !open);
                mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (mobileIconOpen) mobileIconOpen.classList.toggle('hidden', open);
                if (mobileIconClose) mobileIconClose.classList.toggle('hidden', !open);
            }

            dropdownToggles.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const targetId = btn.getAttribute('data-dropdown-toggle');
                    const menu = document.getElementById(targetId);
                    const chevron = btn.querySelector('[data-dropdown-chevron]');
                    if (!menu) return;

                    const isHidden = menu.classList.contains('hidden');
                    closeAllDropdowns(isHidden ? targetId : null);
                    closeSearchPanel();
                    setMobileDrawer(false);

                    menu.classList.toggle('hidden', !isHidden);
                    btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    if (chevron) chevron.classList.toggle('rotate-180', isHidden);
                });
            });

            if (searchToggle && searchPanel) {
                searchToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const willOpen = searchPanel.classList.contains('hidden');
                    closeAllDropdowns(null);
                    setMobileDrawer(false);
                    searchPanel.classList.toggle('hidden', !willOpen);
                    searchToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                    if (willOpen && searchInput) {
                        setTimeout(() => searchInput.focus(), 40);
                    }
                });
            }

            if (searchClose) {
                searchClose.addEventListener('click', closeSearchPanel);
            }

            if (mobileToggle && mobileDrawer) {
                mobileToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const willOpen = mobileDrawer.classList.contains('hidden');
                    closeAllDropdowns(null);
                    closeSearchPanel();
                    setMobileDrawer(willOpen);
                });
            }

            document.addEventListener('click', function(e) {
                if (!e.target.closest('[data-dropdown]')) {
                    closeAllDropdowns(null);
                }
                if (topbar && !topbar.contains(e.target)) {
                    closeSearchPanel();
                    setMobileDrawer(false);
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns(null);
                    closeSearchPanel();
                    setMobileDrawer(false);
                }
            });
        })();

        // Universal Smooth Scroll Handler for Hash Navigation inside <main>
        document.addEventListener('click', function(e) {
            const anchor = e.target.closest('a[href*="#"]');
            if (!anchor) return;
            try {
                const url = new URL(anchor.href, window.location.href);
                if (url.pathname === window.location.pathname && url.hash) {
                    const targetId = url.hash.substring(1);
                    const target = document.getElementById(targetId);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        if (typeof weatherMap !== 'undefined' && weatherMap) {
                            setTimeout(() => {
                                if (typeof weatherMap.resize === 'function') {
                                    weatherMap.resize();
                                }
                            }, 300);
                        }
                    }
                }
            } catch (err) {}
        });

        // Auto-scroll on initial load if hash is present
        if (window.location.hash) {
            setTimeout(function() {
                const target = document.getElementById(window.location.hash.substring(1));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 250);
        }
    </script>
    @include('partials.earth-map-engine')
    @stack('scripts')
</body>
</html>
