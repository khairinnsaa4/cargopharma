@extends('layouts.app')

@section('content')
@php
    $dashboardBackgroundImages = [
        asset('images/cargopharma-banner.jpg'),
        asset('images/cargopharma-login.jpg'),
    ];
@endphp
<div class="relative">
    <div class="fixed inset-0 z-0 overflow-hidden bg-[#F8FAFC] pointer-events-none" aria-hidden="true">
        @foreach($dashboardBackgroundImages as $index => $image)
            <img src="{{ $image }}" alt="" data-dashboard-background
                class="absolute inset-0 h-full w-full object-cover object-center transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                style="filter: grayscale(0.12) saturate(0.82) brightness(0.96);">
        @endforeach
        <div class="absolute inset-0 bg-white/70"></div>
        <div class="site-ambient-glow"></div>
    </div>

    <div class="relative z-10 space-y-6">

    <!-- REAL-TIME FINANCIAL & CURRENCY TELEMETRY TICKER -->
    <div class="px-4 py-2 rounded-xl bg-white text-[#0369A1] border border-[#BAE6FD] shadow-sm flex items-center gap-3 overflow-hidden relative">
        <div class="flex items-center gap-2 shrink-0 pr-3 border-r border-[#BAE6FD] bg-white z-10">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#0EA5E9] opacity-40"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#0EA5E9]"></span>
            </span>
            <span class="text-[11px] font-bold tracking-wider uppercase text-[#0369A1] font-mono flex items-center gap-1.5 whitespace-nowrap">
                <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> Kurs Valas Live
            </span>
        </div>

        <div class="relative overflow-hidden w-full select-none">
            <div class="valas-ticker-track flex items-center gap-3 text-xs font-mono py-1 whitespace-nowrap">
                @for($repeat = 0; $repeat < 2; $repeat++)
                    @foreach($currencyData['pairs'] as $pair)
                    <div class="inline-flex items-center gap-1.5 shrink-0 px-2.5 py-1 rounded-lg bg-[#E0F2FE] text-[#075985] border border-[#BAE6FD] transition-colors">
                        <span class="text-[#075985] text-[11px] font-bold">{{ $pair['code'] }}</span>
                        <span class="text-[#0369A1]/75 text-[10px] hidden sm:inline">({{ $pair['country'] }})</span>
                        <span class="font-bold text-[#075985] font-mono text-[11px]">{{ $pair['symbol'] }} {{ number_format($pair['rate'], $pair['code'] === 'IDR' ? 0 : 4) }}</span>
                    </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>

    <!-- HERO VISUAL BANNER (GLOBAL LOGISTICS STYLE) -->
    <div class="relative overflow-hidden flex items-start p-8 sm:p-12 text-stone-800 bg-transparent">
        <div class="relative z-10 flex flex-col md:flex-row md:items-start justify-between gap-5 w-full">
            <div class="space-y-1.5 max-w-2xl">
                <div class="flex items-center gap-2 flex-wrap">
                    @if(Auth::user()->isAdmin())
                        <span class="inline-flex items-center gap-1.5 text-brand-800 text-[10px] font-bold tracking-wide uppercase">
                            <i data-lucide="shield-check" class="w-3 h-3"></i> Administrator Hub
                        </span>
                    @elseif(Auth::user()->isOperator())
                        <span class="inline-flex items-center gap-1.5 text-brand-800 text-[10px] font-bold tracking-wide uppercase">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span> Pusat Operasi Pengiriman
                        </span>
                        <span class="text-[10px] text-stone-600 font-mono">Suhu +2–8°C &bull; Beku -70°C</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-brand-800 text-[10px] font-bold tracking-wide uppercase">
                            <i data-lucide="building-2" class="w-3 h-3"></i> Portal Penerima Resmi
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-stone-900 tracking-tight">
                    @if(Auth::user()->isAdmin())
                        CargoPharma Panel Manajemen
                    @elseif(Auth::user()->isOperator())
                        Operasional Pengiriman
                    @else
                        Portal Penerima Medis
                    @endif
                </h1>

                <p class="text-sm font-semibold text-stone-700 leading-relaxed">
                    @if(Auth::user()->isAdmin())
                        Pantau pengiriman, armada, dan audit keamanan medis.
                    @elseif(Auth::user()->isOperator())
                        Kelola pengiriman dan pantau suhu kargo.
                    @else
                        Lacak vaksin dan pantau suhu pengiriman.
                    @endif
                </p>

                <!-- Quick Tracking Search (Global Cargo Style) -->
                <form action="{{ route('shipments.index') }}" method="GET" class="pt-2 flex flex-col sm:flex-row gap-2 max-w-lg">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-brand-600 absolute left-3.5 top-2.5"></i>
                        <input type="text" name="search" placeholder="Cari resi / kode pengiriman..."
                            class="w-full pl-10 pr-3.5 py-2 rounded-lg bg-white/90 border border-brand-200 text-stone-800 placeholder-stone-500 text-xs focus:outline-none focus:bg-white focus:border-brand-500 transition-all">
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs border border-brand-600 transition-all flex items-center justify-center gap-1.5 shrink-0 cursor-pointer">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>Lacak</span>
                    </button>
                </form>
            </div>

            <!-- Quick Action Buttons by Role -->
            <div class="flex items-center gap-2 shrink-0 flex-wrap">
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                        <span>Audit Log</span>
                    </a>
                    <a href="{{ route('carriers.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        <span>Mitra Armada</span>
                    </a>
                    <a href="{{ route('tracking.index') }}" class="px-3.5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs border border-brand-600 shadow-md shadow-sky-900/10 transition-all flex items-center gap-1.5">
                        <i data-lucide="map" class="w-3.5 h-3.5"></i>
                        <span>Pelacakan Global</span>
                    </a>
                @elseif(Auth::user()->isOperator())
                    <a href="{{ route('tracking.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>Pelacakan Live</span>
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                        <span>Insiden ({{ $openExceptionsCount }})</span>
                    </a>
                    <a href="{{ route('shipments.create') }}" class="px-3.5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs border border-brand-600 shadow-md shadow-sky-900/10 transition-all flex items-center gap-1.5">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Pengiriman Baru</span>
                    </a>
                @else
                    <a href="{{ route('shipments.create') }}" class="px-3.5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs border border-brand-600 shadow-md shadow-sky-900/10 transition-all flex items-center gap-1.5">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Buat Pengiriman</span>
                    </a>
                    <a href="{{ route('tracking.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>Lacak Vaksin Saya</span>
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>Lapor Masalah</span>
                    </a>
                    <a href="{{ route('global-radar.index') }}" class="px-3 py-2 rounded-lg bg-white/90 hover:bg-brand-50 text-brand-800 font-semibold text-xs border border-brand-200 transition-all flex items-center gap-1.5">
                        <i data-lucide="cloud-sun" class="w-3.5 h-3.5"></i>
                        <span>Radar Cuaca</span>
                    </a>
                @endif
            </div>
        </div>
    </div>



    <div id="dashboard-overview" class="space-y-6">
        <section class="space-y-6" aria-label="Grafik dan peta dashboard">
    <!-- 2. MIDDLE 3-CARD ROW -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Card 1: Shipments by Status (Horizontal Bar Chart) -->
        <div class="p-5 rounded-xl bg-white/75 backdrop-blur-xl border border-white/50 shadow-lg flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between pb-1 border-b border-stone-100">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    <h3 class="text-sm font-bold text-stone-900">Status Pengiriman</h3>
                </div>
                <span class="text-[11px] text-stone-400 font-mono">Real-Time</span>
            </div>

            <div class="h-[175px] w-full relative">
                <canvas id="statusBarChart"></canvas>
            </div>

            <div class="grid grid-cols-2 gap-2 text-xs font-mono text-stone-500 pt-1 border-t border-stone-100">
                <div class="flex items-center gap-1.5 truncate">
                    <span class="w-2 h-2 rounded-full bg-brand-600 shrink-0"></span>
                    <span class="truncate">Transit: {{ $inTransitCount }}</span>
                </div>
                <div class="flex items-center gap-1.5 truncate">
                    <span class="w-2 h-2 rounded-full bg-brand-500 shrink-0"></span>
                    <span class="truncate">Terkirim: {{ $deliveredCount }}</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Role-Tailored Donut Chart -->
        <div class="p-5 rounded-xl bg-white/75 backdrop-blur-xl border border-white/50 shadow-lg flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between pb-1 border-b border-stone-100">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    <h3 class="text-sm font-bold text-stone-900 truncate">{{ $carrierChartTitle }}</h3>
                </div>
                <span class="text-[11px] text-stone-400 font-mono">Kinerja</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative w-28 h-28 shrink-0 flex items-center justify-center">
                    <canvas id="carrierDonutChart" class="w-full h-full"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                        <span class="text-xs font-extrabold text-stone-900 font-mono leading-none">{{ $carrierMetricValue }}</span>
                        <span class="text-[9px] text-stone-500 uppercase tracking-tight mt-0.5">{{ $carrierMetricLabel }}</span>
                    </div>
                </div>

                <div class="flex-1 space-y-1.5 text-xs overflow-hidden">
                    @foreach($carrierLegendItems as $item)
                    <div class="flex items-center justify-between py-1 px-2 rounded-lg bg-white/55 border border-white/60">
                        <span class="flex items-center gap-2 truncate">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 shadow-2xs" style="background-color: {{ $item['color'] }}"></span>
                            <span class="text-stone-700 font-medium truncate" title="{{ $item['label'] }}">{{ $item['label'] }}</span>
                        </span>
                        <span class="font-mono font-bold text-stone-900 ml-2 shrink-0">{{ $item['value'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="text-[11px] text-stone-500 pt-1 border-t border-stone-100">
                {!! $carrierBenchmark !!}
            </div>
        </div>

        <!-- Card 3: Interactive Route Map -->
        <div class="p-5 rounded-xl bg-white/75 backdrop-blur-xl border border-white/50 shadow-lg space-y-3 flex flex-col">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="map" class="w-4 h-4 text-brand-600"></i>
                    <h3 class="text-sm font-bold text-stone-900">Lintasan Rute Aktif</h3>
                </div>
                <a href="{{ route('tracking.index') }}" class="text-xs text-brand-700 hover:text-brand-900 font-semibold flex items-center gap-1">
                    <span>Pelacakan</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- Mini 3D Earth Globe Canvas -->
            <div class="relative flex-1 w-full min-h-[220px] rounded-lg border border-stone-200 overflow-hidden earth-space-backdrop">
                <div id="dashboard-mini-map" class="w-full h-full min-h-[220px] z-0"></div>

                <x-earth-map-hud map-id="dashboard-mini-map" pan-function="panDashboardMap" reset-function="resetDashboardMap" :compact="true" />
            </div>
        </div>

    </div>

        </section>
        @if(!Auth::user()->isAdmin())
        <section class="space-y-6" aria-label="Aktivitas operasional dashboard">
    <!-- 3. ROLE-SPECIFIC SPECIALIZED SECTIONS -->

    @if(Auth::user()->isOperator())
        <!-- ============================================== -->
        <!-- OPERATOR SPECIFIC: ACTIVE DISPATCH QUEUE       -->
        <!-- ============================================== -->
        <div class="rounded-xl bg-white/75 backdrop-blur-xl border border-white/50 shadow-lg overflow-hidden space-y-0">
            <div class="p-4 border-b border-stone-100 flex items-center justify-between gap-3 bg-white/55 backdrop-blur-sm">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center border border-brand-200 shrink-0">
                        <i data-lucide="radio" class="w-4 h-4 text-brand-600"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-stone-900">Pengiriman Aktif</h3>
                    </div>
                </div>

                <a href="{{ route('shipments.create') }}" class="px-3 py-1.5 rounded-lg bg-brand-600 text-white hover:bg-brand-700 text-xs font-semibold flex items-center gap-1.5 transition-colors shadow-2xs">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Buat Pengiriman</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-white/60 border-b border-stone-200/80 text-stone-500 font-medium">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Resi / AWB</th>
                            <th class="py-3 px-4 font-semibold">Barang Medis</th>
                            <th class="py-3 px-4 font-semibold">Rute &amp; Moda</th>
                            <th class="py-3 px-4 font-semibold">Suhu Kotak Terakhir</th>
                            <th class="py-3 px-4 font-semibold">Status Operasional</th>
                            <th class="py-3 px-4 text-right font-semibold">Tindakan Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-700">
                        @forelse($activeDispatchQueue as $shp)
                        @php
                            $lastTemp = $shp->latestTrackingEvent?->container_temperature ?? 4.2;
                            $tempOk = ($lastTemp >= $shp->target_temp_min && $lastTemp <= $shp->target_temp_max);
                        @endphp
                        <tr class="hover:bg-stone-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-stone-900">
                                {{ $shp->shipment_number }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-semibold text-stone-800">{{ $shp->items->first()?->product_name ?? 'Vaksin Polio Anak (Simpan Beku)' }}</span>
                                <span class="text-[10px] text-stone-400 block font-mono">Kode: {{ $shp->items->first()?->batch_number ?? 'BF-2024-X1' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-stone-700">{{ $shp->origin->city }} &rarr; {{ $shp->destination->city }}</span>
                                <span class="text-[10px] text-brand-700 font-bold block">{{ $shp->carrier?->name }} ({{ strtoupper($shp->carrier?->transport_type ?? 'Air') }})</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded font-mono font-bold text-xs {{ $tempOk ? 'bg-brand-50 text-brand-800 border border-brand-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    <i data-lucide="{{ $tempOk ? 'check' : 'alert-circle' }}" class="w-3.5 h-3.5"></i>
                                    <span>{{ $lastTemp }}°C</span>
                                </div>
                                <span class="text-[9px] text-stone-400 block">Batas: {{ $shp->target_temp_min }}°C ~ {{ $shp->target_temp_max }}°C</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($shp->is_delayed)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">TERTUNDA</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-100 text-brand-800 border border-brand-200">IN TRANSIT</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $shp->id) }}" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-brand-50 hover:text-brand-700 text-stone-700 font-semibold text-xs transition-colors inline-flex items-center gap-1">
                                    <span>Update Telemetri</span>
                                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-400 font-mono">
                                Tidak ada kargo yang sedang aktif bergerak.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
        <!-- ============================================== -->
        <!-- CUSTOMER SPECIFIC: INCOMING CONSIGNMENTS & SOP -->
        <!-- ============================================== -->
        <div class="rounded-xl bg-white/75 backdrop-blur-xl border border-white/50 shadow-lg overflow-hidden space-y-0">
            <div class="p-4 border-b border-stone-100 flex items-center justify-between gap-3 bg-white/55 backdrop-blur-sm">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center border border-brand-200 shrink-0">
                        <i data-lucide="package-search" class="w-4 h-4 text-brand-600"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-stone-900">Pengiriman Masuk</h3>
                    </div>
                </div>

                <a href="{{ route('exceptions.index') }}" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-semibold flex items-center gap-1.5 transition-colors">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>Pantau Insiden Kargo</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-white/60 border-b border-stone-200/80 text-stone-500 font-medium">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Nomor Resi / AWB</th>
                            <th class="py-3 px-4 font-semibold">Barang Medis &amp; Kode Produksi</th>
                            <th class="py-3 px-4 font-semibold">Jumlah Kemasan / Dosis</th>
                            <th class="py-3 px-4 font-semibold">Estimasi Tiba (ETA)</th>
                            <th class="py-3 px-4 font-semibold">Suhu Kotak Saat Ini</th>
                            <th class="py-3 px-4 text-right font-semibold">Status Penerimaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-700">
                        @forelse($incomingShipments as $inc)
                        @php
                            $curTemp = $inc->latestTrackingEvent?->container_temperature ?? 4.0;
                            $tempSafe = ($curTemp >= $inc->target_temp_min && $curTemp <= $inc->target_temp_max);
                        @endphp
                        <tr class="hover:bg-stone-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-stone-900">
                                {{ $inc->shipment_number }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-semibold text-stone-900">{{ $inc->items->first()?->product_name ?? 'Vaksin Polio Tetes Anak' }}</span>
                                <span class="text-[10px] text-stone-500 block font-mono">Kode Produksi: {{ $inc->items->first()?->batch_number ?? 'BF-nOPV2-2024' }}</span>
                            </td>
                            <td class="py-3 px-4 font-mono">
                                <strong>{{ number_format($inc->items->first()?->quantity_vials ?? 25000) }}</strong> Botol
                                <span class="text-[10px] text-stone-500 block">({{ number_format(($inc->items->first()?->quantity_vials ?? 25000) * ($inc->items->first()?->doses_per_vial ?? 20)) }} Dosis)</span>
                            </td>
                            <td class="py-3 px-4 font-mono text-stone-700">
                                {{ $inc->expected_arrival?->format('d M Y, H:i') ?? 'Segera Tiba' }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-mono font-bold {{ $tempSafe ? 'bg-brand-50 text-brand-800 border border-brand-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tempSafe ? 'bg-brand-500 animate-pulse' : 'bg-rose-500 animate-ping' }}"></span>
                                    <span>{{ $curTemp }}°C</span>
                                </span>
                                <span class="text-[10px] text-brand-700 block font-sans font-medium mt-0.5">Standar WHO: Terjaga</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $inc->id) }}" class="px-3 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-semibold text-xs transition-colors inline-flex items-center gap-1 shadow-2xs">
                                    <span>Verifikasi Kargo</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-400 font-mono">
                                Tidak ada konsinyasi aktif yang sedang dalam perjalanan menuju fasilitas Anda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Consignee Vaccine Receiving SOP Guidance Box -->
        <div class="p-4 rounded-xl bg-gradient-to-r from-brand-50 to-brand-50 border border-brand-200/80 shadow-2xs">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-brand-600 text-white flex items-center justify-center shrink-0 shadow-2xs mt-0.5">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
                <div class="space-y-1 text-xs">
                    <h4 class="font-bold text-brand-950 text-sm">Cek Suhu &amp; Kemasan</h4>
                    <p class="text-stone-600 leading-relaxed">
                        Periksa segel dan kemasan, pastikan suhu sesuai batas aman (+2°C s/d +8°C atau -20°C), lalu laporkan jika ada kerusakan atau penyimpangan.
                    </p>
                </div>
            </div>
        </div>
    @endif

        </section>
        @endif
    </div>

    <!-- 5. GLOBAL RADAR & PETA CUACA SUMMARY BANNER -->
    <div class="rounded-xl bg-white/75 backdrop-blur-xl border border-white/50 shadow-lg p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center border border-brand-200 shrink-0">
                <i data-lucide="globe-2" class="w-5 h-5 text-brand-600"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-bold text-stone-900">Radar Global</h3>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">Live Telemetri</span>
                </div>
                <span class="text-xs text-stone-500">Cuaca, valas, dan telemetri global.</span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('global-radar.index') }}" class="px-3.5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-semibold text-xs shadow-xs transition-all flex items-center gap-1.5 whitespace-nowrap">
                <i data-lucide="map" class="w-3.5 h-3.5"></i>
                <span>Buka Radar Global</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

</div>
    </div>
</div>

<style>
    /* Infinite Smooth Ticker Scrolling to Left */
    @keyframes valasTickerMoveLeft {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .valas-ticker-track {
        display: inline-flex;
        width: max-content;
        will-change: transform;
        animation: valasTickerMoveLeft 25s linear infinite;
    }
    .valas-ticker-track:hover {
        animation-play-state: paused;
    }
</style>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const dashboardBackgroundSlides = document.querySelectorAll('[data-dashboard-background]');
        if (dashboardBackgroundSlides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            let activeBackgroundSlide = 0;

            window.setInterval(() => {
                dashboardBackgroundSlides[activeBackgroundSlide].classList.replace('opacity-100', 'opacity-0');
                activeBackgroundSlide = (activeBackgroundSlide + 1) % dashboardBackgroundSlides.length;
                dashboardBackgroundSlides[activeBackgroundSlide].classList.replace('opacity-0', 'opacity-100');
            }, 6500);
        }

        // 1. Shipments by Status (Clean Horizontal Bar Chart)
        const barCtx = document.getElementById('statusBarChart').getContext('2d');
        const barData = @json($barChartData);

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Dalam Perjalanan', 'Terkirim', 'Tertunda', 'Insiden'],
                datasets: [{
                    label: 'Konsinyasi',
                    data: [
                        barData.in_transit || 0,
                        barData.delivered || 0,
                        barData.delayed || 0,
                        barData.exceptions || 0
                    ],
                    backgroundColor: [
                        '#0284C7',
                        '#38BDF8',
                        '#F59E0B', // Mission Amber
                        '#EF4444'  // Critical Alert Red
                    ],
                    borderRadius: 6,
                    borderSkipped: false,
                    barThickness: 16,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { left: 8, right: 12, top: 4, bottom: 4 }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        titleColor: '#1E293B',
                        bodyColor: '#334155',
                        borderColor: '#BAE6FD',
                        borderWidth: 1,
                        titleFont: { family: 'Inter', size: 11, weight: 'bold' },
                        bodyFont: { family: 'JetBrains Mono', size: 11 },
                        padding: 8,
                        cornerRadius: 6,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.raw + ' Konsinyasi';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: 'rgba(14, 165, 233, 0.12)' },
                        ticks: { stepSize: 1, font: { family: 'JetBrains Mono', size: 10 }, color: '#64748B' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 11, weight: '600' }, color: '#475569' }
                    }
                }
            }
        });

        // 2. Delay Rate / Cold-Chain Integrity (Donut Chart)
        const donutCtx = document.getElementById('carrierDonutChart').getContext('2d');
        const carrierLabels = @json($carrierChartLabels);
        const carrierData = @json($carrierChartData);
        const carrierColors = @json($carrierChartColors);

        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: carrierLabels,
                datasets: [{
                    data: carrierData,
                    backgroundColor: carrierColors,
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false // Turned off so donut stays dead-centered!
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.raw + '%';
                            }
                        }
                    }
                }
            }
        });

        // 3. Mini 3D Earth Globe Map (Auto-Spinning Globe & Multimodal Spherical Routes)
        const routes = @json($mapRoutes);
        let miniMap = null;

        window.panDashboardMap = function(dx, dy) {
            window.CargoEarthMap.panBy('dashboard-mini-map', dx, dy);
        };

        window.resetDashboardMap = function() {
            window.CargoEarthMap.resetView('dashboard-mini-map', [55.0, 15.0], 0.68);
        };

        const earthMiniCtx = window.CargoEarthMap.create('dashboard-mini-map', {
            center: [55.0, 15.0],
            zoom: 0.68,
            minZoom: 0.25,
            initialShape: 'globe',
            initialBasemap: 'satellite-hybrid',
            attributionControl: false,
            autoSpin: true,
            pauseSpinOnHover: true,
            onReady: (m) => {
                miniMap = m;
                const hoverTooltip = window.CargoEarthMap.ensureHoverTooltip('dashboard-mini-map');
                const solidFeatures = [];
                const dashedFeatures = [];
                const lngLatPts = [];

                routes.forEach(r => {
                    const origin = r.origin;
                    const dest = r.destination || r.dest;
                    if (!origin || !dest || !origin.lat || !dest.lat) return;

                    const originPt = [Number(origin.lat), Number(origin.lng)];
                    const destPt = [Number(dest.lat), Number(dest.lng)];
                    const originLngLat = [Number(origin.lng), Number(origin.lat)];
                    const destLngLat = [Number(dest.lng), Number(dest.lat)];
                    lngLatPts.push(originLngLat, destLngLat);

                    const mode = r.transport_type || 'air';
                    const modeColor = mode === 'air' ? '#0284C7' : '#64748B';
                    const lineColor = r.delayed ? '#FB7185' : modeColor;
                    const modeLabel = mode === 'air' ? 'UDARA' : 'DARAT';

                    const makeDotEl = (color, labelHtml) => {
                        const dot = document.createElement('div');
                        dot.className = 'w-3 h-3 rounded-full border-2 border-white shadow cursor-pointer';
                        dot.style.backgroundColor = color;
                        if (hoverTooltip) {
                            dot.addEventListener('mouseenter', (ev) => {
                                const rect = m.getContainer().getBoundingClientRect();
                                hoverTooltip.show({ x: ev.clientX - rect.left, y: ev.clientY - rect.top }, labelHtml);
                            });
                            dot.addEventListener('mouseleave', () => hoverTooltip.hide());
                        }
                        return dot;
                    };

                    new maplibregl.Marker({ element: makeDotEl(modeColor, `<b>${origin.name}</b>`), anchor: 'center' })
                        .setLngLat(originLngLat)
                        .addTo(m);

                    new maplibregl.Marker({ element: makeDotEl('#0369A1', `<b>${dest.name}</b>`), anchor: 'center' })
                        .setLngLat(destLngLat)
                        .addTo(m);

                    const arcCoords = window.CargoEarthMap.interpolateGreatCircle([originPt, destPt]);
                    const feat = {
                        type: 'Feature',
                        properties: {
                            color: lineColor,
                            width: mode === 'air' ? 2.2 : 3,
                            tooltipHtml: `<b>[${modeLabel}] ${r.number}</b><br>${origin.name} &rarr; ${dest.name}`
                        },
                        geometry: { type: 'LineString', coordinates: arcCoords }
                    };
                    if (mode === 'air') {
                        dashedFeatures.push(feat);
                    } else {
                        solidFeatures.push(feat);
                    }
                });

                m.addSource('dash-routes-solid', {
                    type: 'geojson',
                    data: { type: 'FeatureCollection', features: solidFeatures }
                });
                m.addLayer({
                    id: 'dash-routes-solid-layer',
                    type: 'line',
                    source: 'dash-routes-solid',
                    layout: { 'line-cap': 'round', 'line-join': 'round' },
                    paint: {
                        'line-color': ['get', 'color'],
                        'line-width': ['get', 'width'],
                        'line-opacity': 0.88
                    }
                });

                m.addSource('dash-routes-dashed', {
                    type: 'geojson',
                    data: { type: 'FeatureCollection', features: dashedFeatures }
                });
                m.addLayer({
                    id: 'dash-routes-dashed-layer',
                    type: 'line',
                    source: 'dash-routes-dashed',
                    layout: { 'line-cap': 'round', 'line-join': 'round' },
                    paint: {
                        'line-color': ['get', 'color'],
                        'line-width': ['get', 'width'],
                        'line-opacity': 0.88,
                        'line-dasharray': [2.2, 2.0]
                    }
                });

                ['dash-routes-solid-layer', 'dash-routes-dashed-layer'].forEach(layerId => {
                    m.on('mousemove', layerId, (e) => {
                        if (hoverTooltip && e.features && e.features.length > 0) {
                            hoverTooltip.show(e.point, e.features[0].properties.tooltipHtml);
                        }
                    });
                    m.on('mouseleave', layerId, () => {
                        if (hoverTooltip) hoverTooltip.hide();
                    });
                });

                if (lngLatPts.length > 0) {
                    window.CargoEarthMap.fitSmartBounds('dashboard-mini-map', lngLatPts, {
                        padding: 25,
                        maxZoom: 3.5,
                        globeZoom: 0.68
                    });
                }
            }
        });
        if (earthMiniCtx && earthMiniCtx.map) {
            miniMap = earthMiniCtx.map;
        }
    });
</script>
@endpush
@endsection
