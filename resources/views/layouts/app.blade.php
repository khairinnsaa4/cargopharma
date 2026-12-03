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
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        },
                        brand: {
                            50: '#f0fdfa',
                            500: '#0d9488',
                            600: '#0f766e',
                            700: '#115e59',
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

        /* ── Animated background: teal gradient + particle network ── */
        @keyframes bgShift {
            0%   { background-position: 0% 50%, 100% 50%, 50% 0%, 0 0, 0 0; }
            50%  { background-position: 100% 50%, 0% 50%, 50% 100%, 0 0, 0 0; }
            100% { background-position: 0% 50%, 100% 50%, 50% 0%, 0 0, 0 0; }
        }

        .main-bg {
            position: relative;
            background-color: #04070d;
            background-image:
                radial-gradient(ellipse 70% 55% at 10% 8%,  rgba(14, 165, 233, 0.16) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 90%, rgba(245, 158, 11, 0.11) 0%, transparent 58%),
                radial-gradient(ellipse 48% 42% at 50% 45%, rgba(37, 99, 235, 0.10) 0%, transparent 66%),
                linear-gradient(rgba(56, 189, 248, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.045) 1px, transparent 1px);
            background-size: 200% 200%, 200% 200%, 160% 160%, 48px 48px, 48px 48px;
            background-attachment: fixed;
            animation: bgShift 16s ease-in-out infinite;
        }

        /* Canvas particle network — fixed behind everything */
        #bg-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        /* Konten di atas canvas tanpa menjebak modal z-50 di dalam stacking context <main> */
        header.topbar {
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .app-shell-content {
            position: relative;
        }
        main [id] {
            scroll-margin-top: 5.5rem;
        }

        /* ── Scrollbar: orbital cyan/amber ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #04070d; }
        ::-webkit-scrollbar-thumb { background: rgba(56, 189, 248, 0.42); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(245, 158, 11, 0.72); }

        /* ── MapLibre 3D Globe / Space backdrop & orbital controls/popups ── */
        .earth-space-backdrop {
            background-color: #020409 !important;
            background-image:
                radial-gradient(1.5px 1.5px at 8% 16%, rgba(224, 242, 254, 0.85) 50%, transparent 100%),
                radial-gradient(1px 1px at 18% 68%, rgba(148, 163, 184, 0.55) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 26% 24%, rgba(56, 189, 248, 0.72) 50%, transparent 100%),
                radial-gradient(1px 1px at 38% 84%, rgba(251, 191, 36, 0.65) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 54% 12%, rgba(186, 230, 253, 0.78) 50%, transparent 100%),
                radial-gradient(1px 1px at 66% 76%, rgba(148, 163, 184, 0.50) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 78% 22%, rgba(56, 189, 248, 0.75) 50%, transparent 100%),
                radial-gradient(1px 1px at 88% 58%, rgba(253, 230, 138, 0.58) 50%, transparent 100%),
                radial-gradient(1.5px 1.5px at 93% 14%, rgba(224, 242, 254, 0.75) 50%, transparent 100%),
                radial-gradient(circle at 50% 50%, rgba(14, 165, 233, 0.16) 0%, rgba(6, 13, 28, 0.78) 55%, #020409 100%) !important;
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
            background: rgba(5, 9, 18, 0.92) !important;
            border: 1px solid rgba(56, 189, 248, 0.30) !important;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.55) !important;
        }
        .maplibregl-ctrl-group button + button {
            border-top: 1px solid rgba(56, 189, 248, 0.24) !important;
        }
        .maplibregl-ctrl-group button .maplibregl-ctrl-icon {
            filter: brightness(0) saturate(100%) invert(78%) sepia(42%) saturate(1200%) hue-rotate(174deg) brightness(102%);
        }
        .maplibregl-ctrl-attrib {
            background: rgba(4, 7, 15, 0.78) !important;
            color: #94a3b8 !important;
            font-size: 10px !important;
            border-radius: 6px 0 0 0;
        }
        .maplibregl-ctrl-attrib a {
            color: #38bdf8 !important;
        }
        .maplibregl-popup {
            z-index: 450 !important;
        }
        .maplibregl-popup-content {
            background: #070c17 !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(56, 189, 248, 0.38) !important;
            border-radius: 10px !important;
            padding: 0 !important;
            box-shadow: 0 12px 30px -5px rgba(0, 0, 0, 0.72), 0 0 20px rgba(14, 165, 233, 0.22) !important;
            overflow: hidden;
        }
        .maplibregl-popup-anchor-bottom .maplibregl-popup-tip { border-top-color: #070c17 !important; }
        .maplibregl-popup-anchor-top .maplibregl-popup-tip { border-bottom-color: #070c17 !important; }
        .maplibregl-popup-anchor-left .maplibregl-popup-tip { border-right-color: #070c17 !important; }
        .maplibregl-popup-anchor-right .maplibregl-popup-tip { border-left-color: #070c17 !important; }
        .maplibregl-popup-close-button {
            color: #7dd3fc !important;
            font-size: 16px !important;
            line-height: 1 !important;
            padding: 4px 8px !important;
            right: 2px !important;
            top: 2px !important;
            z-index: 10;
        }
        .maplibregl-popup-close-button:hover {
            background: rgba(56, 189, 248, 0.22) !important;
            color: #ffffff !important;
            border-radius: 6px;
        }
        .cargopharma-hover-tooltip {
            position: absolute;
            z-index: 430;
            pointer-events: none;
            background: rgba(5, 9, 18, 0.95);
            color: #e0f2fe;
            border: 1px solid rgba(56, 189, 248, 0.44);
            border-radius: 8px;
            padding: 6px 9px;
            font-size: 11px;
            line-height: 1.35;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(8px);
            max-width: 240px;
            display: none;
        }
        .earth-hud-panel {
            background: rgba(5, 9, 18, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(56, 189, 248, 0.30);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.65), 0 0 18px rgba(14, 165, 233, 0.14);
        }
        .earth-hud-btn {
            background: rgba(56, 189, 248, 0.10);
            color: #e0f2fe;
            border: 1px solid rgba(56, 189, 248, 0.20);
            transition: all 0.15s ease;
        }
        .earth-hud-btn:hover {
            background: rgba(14, 165, 233, 0.30);
            color: #ffffff;
            border-color: rgba(56, 189, 248, 0.60);
        }
        .earth-hud-btn-active {
            background: linear-gradient(135deg, #0284c7, #06b6d4) !important;
            color: #ffffff !important;
            border-color: rgba(125, 211, 252, 0.78) !important;
            box-shadow: 0 0 14px rgba(14, 165, 233, 0.45);
        }
        .earth-hud-btn-accent {
            background: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.42);
            transition: all 0.15s ease;
        }
        .earth-hud-btn-accent:hover {
            background: #d97706;
            color: #ffffff;
        }
        .earth-hud-select {
            background: rgba(4, 7, 15, 0.94) !important;
            color: #e0f2fe !important;
            border: 1px solid rgba(56, 189, 248, 0.32) !important;
        }
        .earth-hud-divider {
            width: 1px;
            height: 16px;
            background: rgba(56, 189, 248, 0.26);
            margin: 0 2px;
        }

        /* ══════════════════════════════════════════════
           ORBITAL MISSION CONTROL THEME — AEROSPACE TELEMETRY
           Palet obsidian angkasa + orbital cyan + mission amber
        ══════════════════════════════════════════════ */

        html, body { color: #e2e8f0; }

        /* ── Topbar: aerospace command glass ── */
        header.topbar {
            background: rgba(5, 8, 16, 0.90);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(56, 189, 248, 0.25);
            box-shadow: 0 6px 28px rgba(0, 0, 0, 0.58), 0 1px 0 rgba(245, 158, 11, 0.14);
        }

        /* ── Override latar putih & terang → aerospace carbon glass ── */
        .bg-white,
        .bg-white\/95,
        .bg-white\/90,
        .bg-white\/80 {
            background: rgba(9, 14, 24, 0.92) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: rgba(56, 189, 248, 0.22) !important;
        }
        .bg-slate-50,
        .bg-slate-50\/50,
        .bg-slate-50\/60,
        .bg-slate-50\/80,
        .bg-gray-50 {
            background: rgba(6, 10, 19, 0.90) !important;
        }
        .bg-slate-100,
        .bg-gray-100 {
            background: rgba(56, 189, 248, 0.12) !important;
        }
        .bg-slate-200,
        .bg-slate-200\/70,
        .bg-gray-200 {
            background: rgba(11, 18, 32, 0.88) !important;
        }
        .bg-teal-50\/20,
        .bg-teal-50\/40,
        .bg-teal-50\/60,
        .bg-teal-50\/70,
        .bg-teal-50\/80,
        .bg-emerald-50\/40,
        .bg-emerald-50\/50 {
            background: rgba(10, 18, 32, 0.92) !important;
        }

        /* ── Light Gradient Boxes → Orbital Cyan / Amber Telemetry Gradient ── */
        [class*="from-teal-50"],
        [class*="from-slate-50"],
        [class*="from-emerald-50"],
        [class*="from-cyan-50"] {
            background-image: linear-gradient(135deg, rgba(14, 165, 233, 0.18), rgba(245, 158, 11, 0.10)) !important;
            background-color: rgba(9, 14, 24, 0.92) !important;
            border-color: rgba(56, 189, 248, 0.28) !important;
        }

        /* ── Hover, focus & active states ── */
        .hover\:bg-white:hover,
        .hover\:bg-slate-50:hover,
        .hover\:bg-slate-50\/60:hover,
        .hover\:bg-slate-50\/80:hover,
        .hover\:bg-slate-100:hover,
        .hover\:bg-slate-200:hover,
        .hover\:bg-teal-50:hover,
        .hover\:bg-teal-50\/20:hover,
        .hover\:bg-teal-50\/80:hover,
        .hover\:bg-teal-100:hover,
        .hover\:bg-slate-850:hover {
            background: rgba(14, 165, 233, 0.20) !important;
        }
        .active\:bg-gray-100:active,
        .active\:bg-white:active,
        .focus\:bg-white:focus {
            background: rgba(14, 165, 233, 0.24) !important;
        }
        .hover\:bg-rose-50:hover {
            background: rgba(244, 63, 94, 0.22) !important;
        }
        .hover\:bg-rose-100:hover {
            background: rgba(244, 63, 94, 0.28) !important;
        }
        .hover\:text-teal-700:hover,
        .hover\:text-teal-900:hover {
            color: #38bdf8 !important;
        }
        .hover\:text-slate-900:hover,
        .hover\:text-slate-800:hover,
        .hover\:text-slate-600:hover,
        .hover\:text-gray-500:hover,
        .hover\:text-gray-400:hover,
        .active\:text-gray-700:active {
            color: #f8fafc !important;
        }

        /* ── Border & Divider overrides ── */
        .border-slate-100,
        .border-slate-200,
        .border-slate-200\/60,
        .border-slate-200\/80,
        .border-slate-200\/90,
        .border-slate-300,
        .border-gray-200,
        .border-gray-300 {
            border-color: rgba(56, 189, 248, 0.20) !important;
        }
        .divide-slate-100 > * + *,
        .divide-slate-200 > * + * {
            border-color: rgba(56, 189, 248, 0.14) !important;
        }

        /* ── Text overrides (crisp telemetry typography) ── */
        .text-slate-900, .text-gray-900 { color: #f8fafc !important; }
        .text-slate-800, .text-gray-800 { color: #e2e8f0 !important; }
        .text-slate-700, .text-gray-700 { color: #cbd5e1 !important; }
        .text-slate-600, .text-gray-600 { color: #94a3b8 !important; }
        .text-slate-500, .text-gray-500 { color: #94a3b8 !important; }
        .text-slate-400, .text-gray-400 { color: #64748b !important; }
        .text-slate-300 { color: #e2e8f0 !important; }
        .text-teal-950, .text-teal-900, .text-teal-800, .text-teal-700, .text-teal-600,
        .text-teal-400, .text-teal-300, .text-teal-200 { color: #38bdf8 !important; }
        .text-indigo-900, .text-indigo-800, .text-indigo-700 { color: #a5b4fc !important; }
        .text-blue-900, .text-blue-800, .text-blue-700 { color: #7dd3fc !important; }
        .text-sky-800, .text-sky-700 { color: #38bdf8 !important; }
        .text-orange-600, .text-orange-700 { color: #fb923c !important; }

        /* ── Tables: aerospace telemetry matrix ── */
        table { border-collapse: separate; border-spacing: 0; width: 100%; }
        thead tr { background: rgba(4, 7, 15, 0.94) !important; }
        thead th {
            background: transparent !important;
            color: #38bdf8 !important;
            font-size: 0.68rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 1px solid rgba(56, 189, 248, 0.25) !important;
            padding: 10px 12px;
        }
        tbody tr { background: rgba(9, 14, 24, 0.72) !important; transition: background 0.15s; }
        tbody tr:hover,
        tbody tr:focus,
        tbody tr:active,
        tbody tr:focus-within { background: rgba(14, 165, 233, 0.16) !important; }
        tbody td {
            border-bottom: 1px solid rgba(56, 189, 248, 0.11) !important;
            color: #e2e8f0 !important;
            padding: 10px 12px;
        }

        /* ── Pagination links ── */
        nav[role="navigation"] a,
        nav[role="navigation"] span[aria-current="page"] > span,
        nav[role="navigation"] span[aria-disabled="true"] > span {
            background: rgba(7, 11, 20, 0.92) !important;
            border-color: rgba(56, 189, 248, 0.26) !important;
            color: #e0f2fe !important;
        }
        nav[role="navigation"] a:hover,
        nav[role="navigation"] a:active,
        nav[role="navigation"] a:focus {
            background: rgba(14, 165, 233, 0.26) !important;
            color: #ffffff !important;
        }
        nav[role="navigation"] span[aria-current="page"] > span {
            background: rgba(2, 132, 199, 0.58) !important;
            border-color: rgba(56, 189, 248, 0.72) !important;
            color: #ffffff !important;
            font-weight: 700;
        }

        /* ── Form inputs: aerospace telemetry console ── */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="search"],
        input[type="date"],
        input[type="datetime-local"],
        select,
        textarea {
            background: rgba(5, 8, 16, 0.92) !important;
            border-color: rgba(56, 189, 248, 0.26) !important;
            color: #f8fafc !important;
            border-radius: 0.5rem;
        }
        input::placeholder, textarea::placeholder { color: rgba(148, 163, 184, 0.55) !important; }
        input:focus, select:focus, textarea:focus {
            border-color: rgba(56, 189, 248, 0.80) !important;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.22) !important;
            outline: none !important;
            background: rgba(6, 11, 22, 0.98) !important;
        }
        select option { background: #070b15; color: #f8fafc; }
        label { color: #7dd3fc !important; }

        /* ── Cards & panels: carbon telemetry glass ── */
        .rounded-xl, .rounded-2xl {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.50),
                        0 0 0 1px rgba(56, 189, 248, 0.16),
                        inset 0 1px 0 rgba(186, 230, 253, 0.08);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .rounded-xl:hover, .rounded-2xl:hover {
            box-shadow: 0 10px 34px rgba(0, 0, 0, 0.60),
                        0 0 0 1px rgba(56, 189, 248, 0.34),
                        0 0 22px rgba(14, 165, 233, 0.12),
                        inset 0 1px 0 rgba(186, 230, 253, 0.14);
        }

        /* ── Stat card & tinted icon containers ── */
        .bg-teal-50   { background: rgba(14, 165, 233, 0.16) !important; }
        .bg-emerald-50 { background: rgba(16, 185, 129, 0.18) !important; }
        .bg-cyan-50    { background: rgba(6, 182, 212, 0.18) !important; }
        .bg-sky-50     { background: rgba(14, 165, 233, 0.20) !important; }
        .bg-rose-50, .bg-rose-50\/50, .bg-rose-50\/60 { background: rgba(244, 63, 94, 0.18) !important; }
        .bg-amber-50   { background: rgba(245, 158, 11, 0.20) !important; }
        .bg-orange-50  { background: rgba(249, 115, 22, 0.20) !important; }
        .bg-indigo-50  { background: rgba(99, 102, 241, 0.20) !important; }
        .bg-violet-50  { background: rgba(139, 92, 246, 0.20) !important; }
        .bg-blue-50    { background: rgba(59, 130, 246, 0.20) !important; }

        /* ── Badges ── */
        .bg-emerald-100 { background: rgba(16, 185, 129, 0.20) !important; }
        .text-emerald-600, .text-emerald-700, .text-emerald-800 { color: #34d399 !important; }
        .bg-rose-100   { background: rgba(244, 63, 94, 0.22) !important; }
        .text-rose-600, .text-rose-700, .text-rose-800, .text-rose-900 { color: #fda4af !important; }
        .bg-amber-100  { background: rgba(245, 158, 11, 0.22) !important; }
        .text-amber-600, .text-amber-700, .text-amber-800 { color: #fbbf24 !important; }
        .bg-cyan-100   { background: rgba(6, 182, 212, 0.22) !important; }
        .text-cyan-600, .text-cyan-700, .text-cyan-800 { color: #38bdf8 !important; }
        .bg-blue-100   { background: rgba(59, 130, 246, 0.22) !important; }
        .bg-indigo-100 { background: rgba(99, 102, 241, 0.22) !important; }
        .bg-teal-100, .bg-teal-100\/70 { background: rgba(14, 165, 233, 0.20) !important; }

        .border-emerald-100, .border-emerald-200, .border-emerald-300 { border-color: rgba(16, 185, 129, 0.35) !important; }
        .border-rose-100, .border-rose-200, .border-rose-200\/60 { border-color: rgba(244, 63, 94, 0.35) !important; }
        .border-amber-100, .border-amber-200 { border-color: rgba(245, 158, 11, 0.38) !important; }
        .border-orange-100, .border-orange-200 { border-color: rgba(249, 115, 22, 0.35) !important; }
        .border-teal-100, .border-teal-200, .border-teal-200\/80, .border-teal-200\/90, .border-teal-300,
        .border-teal-500\/20, .border-teal-500\/30, .border-teal-700 { border-color: rgba(56, 189, 248, 0.34) !important; }
        .border-cyan-100, .border-cyan-200 { border-color: rgba(6, 182, 212, 0.35) !important; }
        .border-sky-100, .border-sky-200 { border-color: rgba(56, 189, 248, 0.38) !important; }
        .border-indigo-100, .border-indigo-200, .border-indigo-300 { border-color: rgba(99, 102, 241, 0.35) !important; }
        .border-blue-100, .border-blue-200, .border-blue-300 { border-color: rgba(59, 130, 246, 0.35) !important; }

        /* ── Buttons: electric orbital cyan glow ── */
        .bg-teal-600 {
            background: linear-gradient(135deg, #0284c7, #0ea5e9) !important;
            box-shadow: 0 2px 16px rgba(14, 165, 233, 0.34);
        }
        .bg-teal-600:hover, .bg-teal-500:hover {
            box-shadow: 0 0 24px rgba(56, 189, 248, 0.58);
            transform: translateY(-1px);
        }
        .bg-rose-500:hover, .bg-red-500:hover {
            box-shadow: 0 0 18px rgba(244, 63, 94, 0.48);
        }

        /* ── Page headings ── */
        h1, h2, h3, h4 { color: #f8fafc !important; }
        p { color: #cbd5e1; }

        /* ── Flash notifications ── */
        .flash-success {
            background: rgba(16, 185, 129, 0.16) !important;
            border-color: rgba(16, 185, 129, 0.40) !important;
            color: #6ee7b7 !important;
        }
        .flash-warning {
            background: rgba(245, 158, 11, 0.16) !important;
            border-color: rgba(245, 158, 11, 0.45) !important;
            color: #fcd34d !important;
        }
        .flash-error {
            background: rgba(244, 63, 94, 0.16) !important;
            border-color: rgba(244, 63, 94, 0.40) !important;
            color: #fda4af !important;
        }

        /* ── Live badge: Mission Control Telemetry Amber ── */
        .live-badge {
            background: rgba(245, 158, 11, 0.14);
            border: 1px solid rgba(245, 158, 11, 0.45);
            color: #fcd34d;
            box-shadow: 0 0 14px rgba(245, 158, 11, 0.20);
        }

        /* ── Topbar search ── */
        .search-topbar {
            background: rgba(4, 7, 15, 0.85) !important;
            border: 1px solid rgba(56, 189, 248, 0.28) !important;
            color: #f8fafc !important;
        }
        .search-topbar::placeholder { color: rgba(148, 163, 184, 0.55) !important; }
        .search-topbar:focus {
            background: rgba(6, 11, 22, 0.98) !important;
            border-color: rgba(56, 189, 248, 0.72) !important;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.20) !important;
        }

        /* ── Top Navigation Links & Dropdown Glass ── */
        .topnav-link {
            color: #cbd5e1;
            border: 1px solid transparent;
        }
        .topnav-link:hover {
            color: #f8fafc;
            background: rgba(14, 165, 233, 0.14);
            border-color: rgba(56, 189, 248, 0.24);
        }
        .topnav-link-active {
            background: linear-gradient(135deg, rgba(2, 132, 199, 0.94), rgba(6, 182, 212, 0.85)) !important;
            color: #ffffff !important;
            border: 1px solid rgba(125, 211, 252, 0.48);
            box-shadow: 0 2px 16px rgba(14, 165, 233, 0.34), inset 0 1px 0 rgba(255, 255, 255, 0.20);
        }
        .topnav-dropdown {
            background: rgba(6, 10, 20, 0.97) !important;
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(56, 189, 248, 0.30) !important;
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.75), 0 0 24px rgba(14, 165, 233, 0.14) !important;
        }
        .topnav-dropdown-item {
            color: #cbd5e1;
            border: 1px solid transparent;
        }
        .topnav-dropdown-item:hover {
            color: #ffffff;
            background: rgba(14, 165, 233, 0.16);
            border-color: rgba(56, 189, 248, 0.24);
        }
        .topnav-dropdown-item-active {
            color: #ffffff;
            background: rgba(14, 165, 233, 0.24);
            border: 1px solid rgba(56, 189, 248, 0.40);
        }
        .topnav-dropdown-logout {
            color: #cbd5e1;
        }
        .topnav-dropdown-logout:hover {
            color: #fda4af;
            background: rgba(244, 63, 94, 0.16);
        }
        .topbar-icon-btn {
            color: #cbd5e1;
            background: rgba(7, 11, 20, 0.86);
            border: 1px solid rgba(56, 189, 248, 0.26);
        }
        .topbar-icon-btn:hover {
            color: #ffffff;
            background: rgba(14, 165, 233, 0.20);
            border-color: rgba(56, 189, 248, 0.55);
        }
        .topbar-icon-btn-active {
            color: #7dd3fc;
            background: rgba(14, 165, 233, 0.24);
            border: 1px solid rgba(56, 189, 248, 0.58);
        }

        /* ── Smooth card entry animation ── */
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .rounded-xl, .rounded-2xl { animation: cardIn 0.4s ease both; }
    </style>
</head>
<body class="min-h-screen flex flex-col overflow-x-clip main-bg">

    <!-- PARTICLE NETWORK CANVAS BACKGROUND -->
    <canvas id="bg-canvas"></canvas>
    <script>
    (function() {
        const canvas = document.getElementById('bg-canvas');
        const ctx    = canvas.getContext('2d');

        const CFG = {
            count:       62,
            connectDist: 165,
            speed:       0.38,
            dotR:        2.1,
            lineAlpha:   0.16,
            dotAlpha:    0.50,
            colors:      ['#38bdf8','#22d3ee','#f59e0b','#60a5fa','#fbbf24','#e2e8f0'],
        };

        let W, H, particles = [];

        function resize() {
            W = canvas.width  = window.innerWidth;
            H = canvas.height = window.innerHeight;
        }

        function rand(min, max) { return Math.random() * (max - min) + min; }

        function spawn() {
            return {
                x:  rand(0, W), y:  rand(0, H),
                vx: rand(-CFG.speed, CFG.speed) || 0.1,
                vy: rand(-CFG.speed, CFG.speed) || 0.1,
                r:  rand(1.4, CFG.dotR),
                color: CFG.colors[Math.floor(Math.random() * CFG.colors.length)],
                pulse: rand(0, Math.PI * 2),
            };
        }

        function init() {
            resize();
            particles = Array.from({ length: CFG.count }, spawn);
        }

        function draw() {
            ctx.clearRect(0, 0, W, H);

            // Update & draw particles
            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx; p.y += p.vy;
                p.pulse += 0.025;

                // Bounce off edges
                if (p.x < 0 || p.x > W) p.vx *= -1;
                if (p.y < 0 || p.y > H) p.vy *= -1;

                // Draw node with pulse glow
                const glow = 1 + 0.3 * Math.sin(p.pulse);
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r * glow, 0, Math.PI * 2);
                ctx.fillStyle = p.color;
                ctx.globalAlpha = CFG.dotAlpha * glow;
                ctx.fill();

                // Draw connections
                for (let j = i + 1; j < particles.length; j++) {
                    const q   = particles[j];
                    const dx  = p.x - q.x, dy = p.y - q.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < CFG.connectDist) {
                        const alpha = CFG.lineAlpha * (1 - dist / CFG.connectDist);
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.strokeStyle = p.color;
                        ctx.globalAlpha = alpha;
                        ctx.lineWidth   = 0.8;
                        ctx.stroke();
                    }
                }
            }

            ctx.globalAlpha = 1;
            requestAnimationFrame(draw);
        }

        window.addEventListener('resize', init);
        init();
        draw();
    })();
    </script>

    @php
        $authUser = Auth::user();
        $unreadNotificationsCount = $authUser ? $authUser->notifications()->where('is_read', false)->count() : 0;
        $isShipmentsActive = request()->routeIs('shipments.index', 'shipments.show', 'shipments.create');
        $isOperationsActive = request()->routeIs('carriers.index', 'locations.index', 'reports.index');
        $isSystemActive = request()->routeIs('users.index', 'audit-logs.index');
    @endphp

    <!-- TOP NAVIGATION HEADER (Glowing Dark-Teal Glass Navbar) -->
    <header class="topbar w-full" id="app-topbar">
        <div class="w-full px-3 sm:px-6 h-16 flex items-center justify-between gap-2 xl:gap-3">
            <!-- Left: Brand + Horizontal Primary Menus -->
            <div class="flex items-center gap-2.5 2xl:gap-3.5 min-w-0">
                <!-- Brand -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 sm:gap-2.5 shrink-0 group">
                    <div class="w-8 h-8 rounded-lg bg-teal-600 flex items-center justify-center text-white shadow-xs transition-transform group-hover:scale-105">
                        <i data-lucide="shield-plus" class="w-5 h-5"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="font-bold text-white text-sm sm:text-base tracking-tight block">CargoPharma</span>
                        <span class="block text-[9px] sm:text-[10px] text-amber-400 font-mono tracking-wider uppercase font-semibold">Cold-Chain &bull; Orbital</span>
                    </div>
                </a>

                <div class="hidden xl:block h-6 w-px bg-sky-500/20 shrink-0"></div>

                <!-- Desktop Navigation -->
                <nav aria-label="Menu Utama" class="hidden lg:flex items-center gap-0.5 xl:gap-1 min-w-0">
                    <!-- 1. Dasbor -->
                    <a href="{{ route('dashboard') }}"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ request()->routeIs('dashboard') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="activity" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Dasbor</span>
                    </a>

                    <!-- 2. Pengiriman -->
                    <a href="{{ route('shipments.index') }}"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ $isShipmentsActive ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="package" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Pengiriman</span>
                    </a>

                    <!-- 3. Pelacakan -->
                    <a href="{{ route('tracking.index') }}"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ request()->routeIs('tracking.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Pelacakan</span>
                    </a>

                    <!-- 4. Insiden -->
                    <a href="{{ route('exceptions.index') }}"
                        class="px-2 2xl:px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5 whitespace-nowrap {{ request()->routeIs('exceptions.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5 hidden xl:block shrink-0"></i>
                        <span>Insiden</span>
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
                            <div class="px-3 py-1.5 text-[10px] uppercase font-mono tracking-wider text-teal-400/80 font-semibold">Operasional</div>

                            <a href="{{ route('carriers.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('carriers.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-teal-500/15 text-teal-300 border border-teal-500/25 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Armada</span>
                                    <span class="block text-[11px] text-slate-400 leading-snug mt-0.5">Mitra udara, darat &amp; laut</span>
                                </span>
                            </a>

                            <a href="{{ route('locations.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('locations.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-teal-500/15 text-teal-300 border border-teal-500/25 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="navigation" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Lokasi</span>
                                    <span class="block text-[11px] text-slate-400 leading-snug mt-0.5">Hub transit &amp; gudang dingin</span>
                                </span>
                            </a>

                            <a href="{{ route('reports.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('reports.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-teal-500/15 text-teal-300 border border-teal-500/25 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Laporan</span>
                                    <span class="block text-[11px] text-slate-400 leading-snug mt-0.5">Analitik kinerja &amp; ekspor CSV</span>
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
                            <div class="px-3 py-1.5 text-[10px] uppercase font-mono tracking-wider text-teal-400/80 font-semibold">Sistem</div>

                            <a href="{{ route('users.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('users.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-teal-500/15 text-teal-300 border border-teal-500/25 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Pengguna</span>
                                    <span class="block text-[11px] text-slate-400 leading-snug mt-0.5">Akun &amp; hak akses peran</span>
                                </span>
                            </a>

                            <a href="{{ route('audit-logs.index') }}"
                                class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg transition-all {{ request()->routeIs('audit-logs.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                                <span class="w-7 h-7 rounded-md bg-teal-500/15 text-teal-300 border border-teal-500/25 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold leading-tight">Audit Log</span>
                                    <span class="block text-[11px] text-slate-400 leading-snug mt-0.5">Jejak aktivitas sistem</span>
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
                    <i data-lucide="search" class="w-3.5 h-3.5 text-teal-400/80 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, kurir, rute..."
                        class="search-topbar w-full pl-8 pr-3 py-1.5 rounded-lg text-xs transition-all">
                </form>

                <!-- Search Popover Trigger (< 1680px) -->
                <button type="button" id="topbar-search-toggle" aria-expanded="false" aria-controls="topbar-search-panel" title="Cari resi, kurir, rute..."
                    class="min-[1680px]:hidden w-8 h-8 rounded-lg topbar-icon-btn transition-all flex items-center justify-center text-xs cursor-pointer shrink-0">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-teal-400"></i>
                </button>

                <!-- Live Monitoring Status -->
                <div class="live-badge hidden sm:flex items-center gap-1.5 px-2 xl:px-2.5 py-1 rounded-full text-xs font-semibold shrink-0 font-mono">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span class="min-[1680px]:hidden">Live</span>
                    <span class="hidden min-[1680px]:inline">Telemetry Live</span>
                </div>

                <!-- Notifications -->
                <a href="{{ route('notifications.index') }}" title="Notifikasi"
                    class="relative w-8 h-8 rounded-lg flex items-center justify-center transition-all shrink-0 {{ request()->routeIs('notifications.index') ? 'topbar-icon-btn-active' : 'topbar-icon-btn' }}">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    @if($unreadNotificationsCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 rounded-full bg-rose-500 text-white text-[9px] font-bold flex items-center justify-center shadow-xs">
                            {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                <!-- User Profile Dropdown -->
                <div class="relative pl-1.5 sm:pl-2 border-l border-teal-700/40" data-dropdown>
                    <button type="button" data-dropdown-toggle="nav-dropdown-user" aria-expanded="false" aria-haspopup="true"
                        class="flex items-center gap-1.5 sm:gap-2 py-1 px-1 sm:px-1.5 rounded-lg hover:bg-teal-500/15 border border-transparent hover:border-teal-500/25 transition-all cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-teal-500/20 text-teal-300 font-bold flex items-center justify-center text-xs border border-teal-500/40 shadow-sm shrink-0">
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        </div>
                        <div class="hidden xl:block text-left min-w-0">
                            <div class="text-xs font-semibold text-slate-200 leading-tight max-w-[96px] 2xl:max-w-[128px] truncate">{{ $authUser->name }}</div>
                            <div class="text-[10px] text-teal-400 font-bold uppercase leading-tight">{{ $authUser->role }}</div>
                        </div>
                        <i data-lucide="chevron-down" data-dropdown-chevron class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 shrink-0"></i>
                    </button>

                    <div id="nav-dropdown-user" data-dropdown-menu class="hidden topnav-dropdown absolute right-0 top-full mt-2 w-64 rounded-xl p-1.5 z-50">
                        <div class="px-3 py-2.5 border-b border-teal-500/20 mb-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-white truncate">{{ $authUser->name }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold uppercase bg-teal-500/20 text-teal-300 border border-teal-400/30 shrink-0">{{ $authUser->role }}</span>
                            </div>
                            <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $authUser->email }}</div>
                        </div>

                        <a href="{{ route('notifications.index') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('notifications.index') ? 'topnav-dropdown-item-active' : 'topnav-dropdown-item' }}">
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="bell" class="w-4 h-4 text-teal-400"></i>
                                <span>Notifikasi</span>
                            </span>
                            @if($unreadNotificationsCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">{{ $unreadNotificationsCount }}</span>
                            @endif
                        </a>

                        <div class="my-1 border-t border-teal-500/15"></div>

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
                    class="lg:hidden w-9 h-9 rounded-lg border border-sky-500/30 bg-[#050912]/90 text-sky-200 hover:text-white hover:bg-sky-500/20 flex items-center justify-center transition-all cursor-pointer shrink-0">
                    <i data-lucide="menu" id="mobile-menu-icon-open" class="w-5 h-5"></i>
                    <i data-lucide="x" id="mobile-menu-icon-close" class="w-5 h-5 hidden"></i>
                </button>
            </div>
        </div>

        <!-- Expandable Topbar Search Panel (< 1680px) -->
        <div id="topbar-search-panel" class="hidden min-[1680px]:hidden border-t border-sky-500/20 bg-[#04070f]/95 backdrop-blur-xl px-4 sm:px-6 py-3">
            <form action="{{ route('shipments.index') }}" method="GET" class="max-w-2xl mx-auto flex items-center gap-2">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-teal-400/80 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" id="topbar-search-input" name="search" value="{{ request('search') }}" placeholder="Cari resi, kurir, rute..."
                        class="search-topbar w-full pl-9 pr-4 py-2 rounded-lg text-xs transition-all">
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-500 transition-all cursor-pointer shrink-0">
                    Cari
                </button>
                <button type="button" id="topbar-search-close" aria-label="Tutup pencarian"
                    class="w-8 h-8 rounded-lg border border-teal-500/25 text-slate-400 hover:text-white hover:bg-teal-500/15 flex items-center justify-center transition-all cursor-pointer shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <!-- Mobile / Tablet Navigation Drawer (< lg) -->
        <div id="mobile-nav-drawer" class="hidden lg:hidden border-t border-sky-500/20 bg-[#050811]/98 backdrop-blur-xl max-h-[calc(100vh-4rem)] overflow-y-auto">
            <div class="px-4 py-4 space-y-4">
                <!-- Mobile Search -->
                <form action="{{ route('shipments.index') }}" method="GET" class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-teal-400/80 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, kurir, rute..."
                        class="search-topbar w-full pl-9 pr-4 py-2 rounded-lg text-xs transition-all">
                </form>

                <!-- Primary Menu -->
                <div class="space-y-1">
                    <div class="px-2 pb-1 text-[10px] uppercase font-mono tracking-wider text-teal-400/80 font-semibold">Menu Utama</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('dashboard') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="activity" class="w-4 h-4"></i>
                            <span>Dasbor</span>
                        </a>
                        <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ $isShipmentsActive ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="package" class="w-4 h-4"></i>
                            <span>Pengiriman</span>
                        </a>
                        <a href="{{ route('tracking.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('tracking.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                            <span>Pelacakan</span>
                        </a>
                        <a href="{{ route('exceptions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('exceptions.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                            <span>Insiden</span>
                        </a>
                        <a href="{{ route('global-radar.index') }}" class="sm:col-span-2 flex items-center justify-between px-3 py-2.5 rounded-lg text-xs font-medium transition-all {{ request()->routeIs('global-radar.index') ? 'topnav-link-active font-semibold' : 'topnav-link' }}">
                            <span class="flex items-center gap-3">
                                <i data-lucide="globe-2" class="w-4 h-4"></i>
                                <span>Radar Global</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-teal-900/80 text-teal-200 border border-teal-700/50">Cuaca &amp; Valas</span>
                        </a>
                    </div>
                </div>

                @if(!$authUser->isCustomer())
                <!-- Operations -->
                <div class="space-y-1 pt-2 border-t border-teal-500/15">
                    <div class="px-2 pb-1 text-[10px] uppercase font-mono tracking-wider text-teal-400/80 font-semibold">Operasional</div>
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
                <div class="space-y-1 pt-2 border-t border-teal-500/15">
                    <div class="px-2 pb-1 text-[10px] uppercase font-mono tracking-wider text-teal-400/80 font-semibold">Sistem</div>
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
                <div class="pt-3 border-t border-teal-500/20 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-teal-500/20 text-teal-300 font-bold flex items-center justify-center text-xs border border-teal-500/40 shrink-0">
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white truncate">{{ $authUser->name }}</div>
                            <div class="text-[10px] text-teal-400 font-bold uppercase">{{ $authUser->role }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-lg border border-rose-500/30 bg-rose-500/10 text-rose-300 hover:bg-rose-500/20 text-xs font-semibold flex items-center gap-1.5 transition-all cursor-pointer">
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
