@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HEADER & SEARCH -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Pelacakan</h1>

        <form action="{{ route('tracking.index') }}" method="GET" class="flex items-center gap-2">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari resi / AWB..." 
                    class="pl-9 pr-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-teal-600 font-mono w-48 sm:w-56 shadow-xs">
            </div>
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs shadow-xs transition-colors">
                Lacak
            </button>
            @if(request('q'))
                <a href="{{ route('tracking.index') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- INTERACTIVE TRACKING MAP (MULTIMODAL: UDARA, DARAT & LAUT) -->
    <div class="rounded-xl bg-white border border-slate-200/90 shadow-xs overflow-hidden">
        <!-- MAP TOOLBAR & MODA SELECTOR -->
        <div class="p-3.5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 bg-slate-50/50">
            <!-- Left: Title, Live Indicator & Moda Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-1.5 mr-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Radar Multimoda</h3>
                </div>

                @php
                    $airCount = collect($mapShipmentsData)->where('carrier.transport_type', 'air')->count();
                    $landCount = collect($mapShipmentsData)->where('carrier.transport_type', 'land')->count();
                    $seaCount = collect($mapShipmentsData)->where('carrier.transport_type', 'sea')->count();
                @endphp

                <!-- Transport Mode Buttons: ALL, AIR, LAND, SEA -->
                <div class="inline-flex items-center rounded-lg bg-slate-200/70 p-0.5 text-xs font-semibold">
                    <button type="button" onclick="filterByTransportMode('ALL')" id="tab-mode-ALL"
                        class="mode-tab-btn px-2.5 py-1 rounded-md bg-teal-600 text-white shadow-xs transition-all flex items-center gap-1 cursor-pointer">
                        <i data-lucide="globe" class="w-3.5 h-3.5"></i><span>Semua ({{ count($mapShipmentsData) }})</span>
                    </button>
                    <button type="button" onclick="filterByTransportMode('air')" id="tab-mode-air"
                        class="mode-tab-btn px-2.5 py-1 rounded-md text-slate-700 hover:text-slate-900 transition-all flex items-center gap-1 cursor-pointer">
                        <i data-lucide="plane" class="w-3.5 h-3.5"></i><span>Udara ({{ $airCount }})</span>
                    </button>
                    <button type="button" onclick="filterByTransportMode('land')" id="tab-mode-land"
                        class="mode-tab-btn px-2.5 py-1 rounded-md text-slate-700 hover:text-slate-900 transition-all flex items-center gap-1 cursor-pointer">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i><span>Darat ({{ $landCount }})</span>
                    </button>
                    <button type="button" onclick="filterByTransportMode('sea')" id="tab-mode-sea"
                        class="mode-tab-btn px-2.5 py-1 rounded-md text-slate-700 hover:text-slate-900 transition-all flex items-center gap-1 cursor-pointer">
                        <i data-lucide="ship" class="w-3.5 h-3.5"></i><span>Laut ({{ $seaCount }})</span>
                    </button>
                </div>
            </div>

            <!-- Right Controls: Status filter, Focus dropdown & Reset Map -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Status Filter Pills -->
                <div class="flex items-center bg-slate-100 p-0.5 rounded-lg text-xs font-medium text-slate-600">
                    <a href="{{ route('tracking.index') }}" class="px-2 py-1 rounded-md {{ !request('status') || request('status') === 'ALL' ? 'bg-white text-slate-900 font-bold shadow-2xs' : 'hover:text-slate-900' }}">Semua Status</a>
                    <a href="{{ route('tracking.index', ['status' => 'ACTIVE']) }}" class="px-2 py-1 rounded-md {{ request('status') === 'ACTIVE' ? 'bg-white text-teal-800 font-bold shadow-2xs' : 'hover:text-slate-900' }}">Aktif</a>
                    <a href="{{ route('tracking.index', ['status' => 'DELIVERED']) }}" class="px-2 py-1 rounded-md {{ request('status') === 'DELIVERED' ? 'bg-white text-emerald-800 font-bold shadow-2xs' : 'hover:text-slate-900' }}">Terkirim</a>
                </div>

                <!-- Quick Focus Dropdown -->
                <select id="shipment-focus-selector" onchange="focusRoute(this.value)" class="pl-2.5 pr-7 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 focus:outline-none focus:border-teal-600 cursor-pointer shadow-2xs">
                    <option value="ALL">Pilih Resi...</option>
                    @foreach($mapShipmentsData as $s)
                        <option value="{{ $s['id'] }}">
                            [{{ strtoupper($s['carrier']['transport_type'] ?? 'air') }}]
                            {{ $s['shipment_number'] }} • {{ $s['destination']['city'] ?? '' }}
                        </option>
                    @endforeach
                </select>

                <!-- Reset Map View Button -->
                <button type="button" onclick="resetMapView()" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors flex items-center gap-1 shadow-2xs" title="Pusatkan Peta dan Tampilkan Semua Rute">
                    <i data-lucide="maximize" class="w-3.5 h-3.5 text-teal-600"></i>
                    <span>Pusatkan</span>
                </button>
            </div>
        </div>

        <!-- QUICK CHIPS BAR FOR EACH ROUTE (WITH MODA ICONS) -->
        <div class="px-3 py-2 bg-slate-50 border-b border-slate-100 flex items-center gap-2 overflow-x-auto text-xs">
            <button type="button" onclick="focusRoute('ALL')" id="chip-all" 
                class="px-2.5 py-1 rounded-lg font-bold text-xs bg-teal-600 text-white shadow-2xs border border-teal-700 flex items-center gap-1 shrink-0 transition-all cursor-pointer">
                <i data-lucide="globe" class="w-3.5 h-3.5"></i><span>Semua</span>
            </button>
            @foreach($mapShipmentsData as $idx => $s)
                @php
                    $sMode = $s['carrier']['transport_type'] ?? 'air';
                    $modeColor = $sMode === 'air' ? '#0284c7' : ($sMode === 'sea' ? '#0d9488' : '#d97706');
                    $modeLucide = $sMode === 'air' ? 'plane' : ($sMode === 'sea' ? 'ship' : 'truck');
                @endphp
                <button type="button" onclick="focusRoute({{ $s['id'] }})" id="chip-{{ $s['id'] }}" data-mode="{{ $sMode }}"
                    class="route-chip px-2.5 py-1 rounded-lg font-medium text-xs bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 shadow-2xs flex items-center gap-1.5 shrink-0 transition-all cursor-pointer">
                    <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $modeColor }}"></span>
                    <i data-lucide="{{ $modeLucide }}" class="w-3 h-3 shrink-0"></i>
                    <span>{{ $s['shipment_number'] }} <span class="text-slate-400 font-normal">({{ $s['destination']['city'] ?? '' }})</span></span>
                </button>
            @endforeach
        </div>

        <!-- MAP CANVAS (3D EARTH GLOBE & DIVERSE MAP FORMS) -->
        <div class="relative w-full h-[540px] overflow-hidden earth-space-backdrop">
            <div id="full-tracking-map" class="w-full h-full z-0"></div>

            <x-earth-map-hud map-id="full-tracking-map" pan-function="panTrackingMap" reset-function="resetTrackingMapCenter" />
        </div>
    </div>

    <!-- MONITORED SHIPMENTS LIST -->
    <div class="rounded-xl bg-white border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Daftar Pengiriman</h3>
            <span class="text-xs text-slate-400 font-mono">{{ $allShipments->total() }} Total</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-medium">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Resi</th>
                        <th class="py-3 px-4 font-semibold">Kurir</th>
                        <th class="py-3 px-4 font-semibold">Barang Medis</th>
                        <th class="py-3 px-4 font-semibold">Rute</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($allShipments as $shipment)
                    @php
                        $tType = $shipment->carrier?->transport_type ?? 'air';
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors cursor-pointer group" onclick="focusShipmentOnMap({{ $shipment->id }})" id="shipment-row-{{ $shipment->id }}" data-mode="{{ $tType }}">
                        <td class="py-3.5 px-4 font-mono font-semibold text-slate-900">
                            <div class="flex items-center gap-1.5">
                                @if($tType === 'land')
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 inline-flex items-center gap-1" title="Kargo Darat"><i data-lucide="truck" class="w-3 h-3"></i> Darat</span>
                                @elseif($tType === 'sea')
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200 inline-flex items-center gap-1" title="Kargo Laut"><i data-lucide="ship" class="w-3 h-3"></i> Laut</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-sky-50 text-sky-800 border border-sky-200 inline-flex items-center gap-1" title="Kargo Udara"><i data-lucide="plane" class="w-3 h-3"></i> Udara</span>
                                @endif
                                <span class="group-hover:text-teal-700 transition-colors">{{ $shipment->shipment_number }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-800 font-medium">
                            {{ $shipment->carrier?->name }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-medium text-slate-900 block">{{ $shipment->items->first()?->product_name ?? $shipment->cargo_type }}</span>
                            @if($shipment->items->first())
                                <span class="text-[10px] text-teal-700 font-mono">
                                    {{ number_format($shipment->items->first()->quantity_vials) }} botol / kemasan
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">
                            <span class="flex items-center gap-1">
                                <span>{{ $shipment->origin->city }}</span>
                                <span class="text-teal-600">&rarr;</span>
                                <span>{{ $shipment->destination->city }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($shipment->is_delayed)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-600 text-white shadow-2xs">TERTUNDA</span>
                            @elseif($shipment->current_status === 'DELIVERED')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-600 text-white shadow-2xs">TERKIRIM</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-600 text-white shadow-2xs">DALAM PERJALANAN</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" onclick="event.stopPropagation(); focusShipmentOnMap({{ $shipment->id }})" title="Lihat di Peta" class="p-1.5 rounded-lg text-slate-400 hover:text-teal-700 hover:bg-slate-100 transition-colors">
                                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                                </button>
                                <a href="{{ route('shipments.show', $shipment->id) }}" title="Detail" class="p-1.5 rounded-lg text-slate-400 hover:text-teal-700 hover:bg-slate-100 transition-colors">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 font-mono">
                            Tidak ada data pengiriman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $allShipments->links() }}
        </div>
    </div>

</div>

<!-- CLEAN CUSTOM POPUP STYLING -->
<style>
    .cargopharma-popup .maplibregl-popup-content {
        padding: 0;
        overflow: hidden;
        border-radius: 10px;
        background: #071d1b;
        color: #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5), 0 0 18px rgba(20, 184, 166, 0.2);
        border: 1px solid rgba(45, 212, 191, 0.35);
        width: 280px !important;
    }
    .cargopharma-popup .maplibregl-popup-tip {
        border-top-color: #071d1b;
    }
</style>

@push('scripts')
<script>
    const mapShipmentsData = @json($mapShipmentsData);
    let map;
    const shipmentMarkers = {};
    const shipmentBounds = {};
    const allMapBounds = [];
    const routeFeaturesSolid = [];
    const routeFeaturesDashed = [];
    const trackingPopups = [];

    function getBearing(lat1, lon1, lat2, lon2) {
        const toRad = deg => deg * Math.PI / 180;
        const toDeg = rad => rad * 180 / Math.PI;
        const dLon = toRad(lon2 - lon1);
        const y = Math.sin(dLon) * Math.cos(toRad(lat2));
        const x = Math.cos(toRad(lat1)) * Math.sin(toRad(lat2)) -
                  Math.sin(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.cos(dLon);
        const brng = toDeg(Math.atan2(y, x));
        return (brng + 360) % 360;
    }

    function buildCargoPopupHtml(shipment, nodeType, nodeData) {
        const item = shipment.primary_item || {
            product_name: shipment.cargo_type,
            batch_number: 'N/A',
            quantity_vials: 0
        };

        const mode = shipment.carrier.transport_type;
        const svgPlane = '<svg class="w-3.5 h-3.5 inline-block text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>';
        const svgTruck = '<svg class="w-3.5 h-3.5 inline-block text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>';
        const svgShip = '<svg class="w-3.5 h-3.5 inline-block text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10v4"/><path d="M12 2v3"/></svg>';
        const modeIcon = mode === 'air' ? svgPlane : (mode === 'land' ? svgTruck : svgShip);

        const statusBadge = shipment.is_delayed ?
            `<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-600 text-white">TERTUNDA</span>` :
            `<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-600 text-white">${shipment.current_status}</span>`;

        let locName = nodeType === 'ORIGIN' ? `${nodeData.city || nodeData.name}` :
                      nodeType === 'DESTINATION' ? `${nodeData.city || nodeData.name}` :
                      nodeType === 'CHECKPOINT' ? `${nodeData.city || nodeData.name}` :
                      `${shipment.origin.city} &rarr; ${shipment.destination.city}`;

        const containerTemp = (nodeData && nodeData.container_temp !== undefined && nodeData.container_temp !== null) ?
            nodeData.container_temp : (shipment.latest_event ? shipment.latest_event.container_temp : null);

        return `
            <div class="font-sans text-slate-800 text-xs p-2.5 space-y-2 min-w-[210px]">
                <div class="flex items-center justify-between gap-2 pb-1.5 border-b border-slate-100">
                    <span class="font-mono font-bold text-slate-900 text-xs flex items-center gap-1.5">
                        <span>${modeIcon}</span>
                        <span>${shipment.shipment_number}</span>
                    </span>
                    ${statusBadge}
                </div>

                <div class="flex items-center justify-between text-[11px] text-slate-600">
                    <span class="font-semibold text-slate-800">${locName}</span>
                    <span class="text-slate-400 font-mono text-[10px]">${shipment.carrier.name}</span>
                </div>

                <div class="p-2 rounded-lg bg-teal-50/80 border border-teal-200/80 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="font-bold text-slate-900 text-[11px] truncate">${item.product_name}</div>
                        <div class="text-[10px] text-teal-800 font-mono">${Number(item.quantity_vials).toLocaleString()} botol/kemasan</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="font-mono font-bold text-xs text-teal-950">
                            ${containerTemp !== null ? containerTemp + '&deg;C' : 'N/A'}
                        </div>
                        <div class="text-[9px] text-slate-500 font-mono">${shipment.target_temp_min}&deg;~${shipment.target_temp_max}&deg;C</div>
                    </div>
                </div>

                <div class="pt-0.5 text-right">
                    <a href="${shipment.show_url}" class="px-2.5 py-1 rounded bg-teal-600 hover:bg-teal-700 text-white font-semibold text-[10px] inline-flex items-center gap-1 shadow-2xs">
                        <span>Detail</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        `;
    }

    function setMarkerOpacity(marker, opacity) {
        if (!marker) return;
        const el = marker.getElement();
        if (el) {
            el.style.opacity = String(opacity);
            el.style.pointerEvents = opacity < 0.2 ? 'none' : 'auto';
        }
    }

    function closeAllTrackingPopups() {
        trackingPopups.forEach(p => {
            if (p && p.isOpen()) p.remove();
        });
    }

    function openMarkerPopup(marker) {
        if (!marker || !map) return;
        const popup = marker.getPopup();
        if (!popup) return;
        closeAllTrackingPopups();
        if (!popup.isOpen()) {
            marker.togglePopup();
        }
    }

    function syncTrackingRouteLayers() {
        if (!map) return;
        const solidSrc = map.getSource('tracking-routes-solid');
        const dashedSrc = map.getSource('tracking-routes-dashed');
        if (solidSrc) {
            solidSrc.setData({ type: 'FeatureCollection', features: routeFeaturesSolid });
        }
        if (dashedSrc) {
            dashedSrc.setData({ type: 'FeatureCollection', features: routeFeaturesDashed });
        }
    }

    function updateAllRouteFeatures(matcherFn) {
        const updateFeature = (feat) => {
            const state = matcherFn(feat.properties);
            feat.properties.opacity = state.opacity;
            feat.properties.width = state.width;
            feat.properties.sortOrder = state.sortOrder;
        };
        routeFeaturesSolid.forEach(updateFeature);
        routeFeaturesDashed.forEach(updateFeature);
        syncTrackingRouteLayers();
    }

    window.currentTransportMode = 'ALL';
    window.filterByTransportMode = function(mode) {
        window.currentTransportMode = mode;
        closeAllTrackingPopups();

        document.querySelectorAll('.mode-tab-btn').forEach(btn => {
            btn.classList.remove('bg-teal-600', 'text-white', 'shadow-xs');
            btn.classList.add('text-slate-700');
        });
        const activeBtn = document.getElementById('tab-mode-' + mode);
        if (activeBtn) {
            activeBtn.classList.remove('text-slate-700');
            activeBtn.classList.add('bg-teal-600', 'text-white', 'shadow-xs');
        }

        const filteredBounds = [];

        mapShipmentsData.forEach(s => {
            const sMode = s.carrier.transport_type;
            const matches = (mode === 'ALL' || sMode === mode);

            const chip = document.getElementById('chip-' + s.id);
            if (chip) chip.style.display = matches ? 'inline-flex' : 'none';

            const row = document.getElementById('shipment-row-' + s.id);
            if (row) row.style.display = matches ? '' : 'none';

            const m = shipmentMarkers[s.id];
            if (m) {
                const op = matches ? 1.0 : 0.08;
                setMarkerOpacity(m.origin, op);
                setMarkerOpacity(m.destination, op);
                setMarkerOpacity(m.vehicle, op);
                if (m.waypoints) m.waypoints.forEach(w => setMarkerOpacity(w, op));
            }

            if (matches && shipmentBounds[s.id]) {
                shipmentBounds[s.id].forEach(pt => filteredBounds.push(pt));
            }
        });

        updateAllRouteFeatures((props) => {
            const matches = (mode === 'ALL' || props.mode === mode);
            return {
                opacity: matches ? 0.88 : 0.06,
                width: matches ? (props.mode === 'air' ? 3.5 : 4.5) : 1.2,
                sortOrder: matches ? 10 : 1
            };
        });

        if (filteredBounds.length > 0 && map) {
            window.CargoEarthMap.fitSmartBounds('full-tracking-map', filteredBounds, {
                padding: 55,
                maxZoom: (mode === 'land' ? 8.5 : (mode === 'sea' ? 5.5 : 4.8)),
                globeZoom: 1.65
            });
        }
    };

    window.resetMapView = function() {
        focusRoute('ALL');
        filterByTransportMode('ALL');
    };

    window.focusRoute = function(shipmentId) {
        const selector = document.getElementById('shipment-focus-selector');
        closeAllTrackingPopups();

        document.querySelectorAll('.route-chip').forEach(el => {
            el.classList.remove('bg-teal-600', 'text-white', 'font-bold', 'border-teal-700');
            el.classList.add('bg-white', 'text-slate-700', 'font-medium', 'border-slate-200');
        });
        const chipAll = document.getElementById('chip-all');
        if (chipAll) {
            chipAll.classList.remove('bg-teal-600', 'text-white', 'font-bold', 'border-teal-700');
            chipAll.classList.add('bg-white', 'text-slate-700', 'font-medium', 'border-slate-200');
        }

        if (shipmentId === 'ALL') {
            if (selector) selector.value = 'ALL';
            if (chipAll) {
                chipAll.classList.remove('bg-white', 'text-slate-700', 'font-medium', 'border-slate-200');
                chipAll.classList.add('bg-teal-600', 'text-white', 'font-bold', 'border-teal-700');
            }

            mapShipmentsData.forEach(s => {
                const m = shipmentMarkers[s.id];
                if (m) {
                    setMarkerOpacity(m.origin, 1.0);
                    setMarkerOpacity(m.destination, 1.0);
                    setMarkerOpacity(m.vehicle, 1.0);
                    if (m.waypoints) m.waypoints.forEach(w => setMarkerOpacity(w, 1.0));
                }
            });

            updateAllRouteFeatures((props) => ({
                opacity: 0.88,
                width: props.mode === 'air' ? 3.5 : 4.5,
                sortOrder: 5
            }));

            if (allMapBounds.length > 0 && map) {
                window.CargoEarthMap.fitSmartBounds('full-tracking-map', allMapBounds, {
                    padding: 55,
                    maxZoom: 5.5,
                    globeZoom: 1.65
                });
            }
            return;
        }

        const sId = parseInt(shipmentId, 10);
        if (selector) selector.value = sId;

        const activeChip = document.getElementById('chip-' + sId);
        if (activeChip) {
            activeChip.classList.remove('bg-white', 'text-slate-700', 'font-medium', 'border-slate-200');
            activeChip.classList.add('bg-teal-600', 'text-white', 'font-bold', 'border-teal-700');
        }

        mapShipmentsData.forEach(s => {
            const isTarget = (s.id === sId);
            const m = shipmentMarkers[s.id];
            if (m) {
                const targetOpacity = isTarget ? 1.0 : 0.14;
                setMarkerOpacity(m.origin, targetOpacity);
                setMarkerOpacity(m.destination, targetOpacity);
                setMarkerOpacity(m.vehicle, targetOpacity);
                if (m.waypoints) m.waypoints.forEach(w => setMarkerOpacity(w, targetOpacity));
            }
        });

        updateAllRouteFeatures((props) => {
            const isTarget = Number(props.shipmentId) === sId;
            return {
                opacity: isTarget ? 1.0 : 0.12,
                width: isTarget ? 6 : 1.5,
                sortOrder: isTarget ? 20 : 1
            };
        });

        if (shipmentBounds[sId] && shipmentBounds[sId].length > 0 && map) {
            window.CargoEarthMap.fitSmartBounds('full-tracking-map', shipmentBounds[sId], {
                padding: 75,
                maxZoom: 7.5,
                globeZoom: 2.2
            });
        }

        setTimeout(() => {
            const m = shipmentMarkers[sId];
            if (m && m.vehicle) {
                openMarkerPopup(m.vehicle);
            } else if (m && m.destination) {
                openMarkerPopup(m.destination);
            }
        }, 700);
    };

    window.focusShipmentOnMap = function(shipmentId) {
        focusRoute(shipmentId);
        const mapEl = document.getElementById('full-tracking-map');
        if (mapEl) {
            mapEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    };

    window.panTrackingMap = function(dx, dy) {
        window.CargoEarthMap.panBy('full-tracking-map', dx, dy);
    };

    window.resetTrackingMapCenter = function() {
        window.CargoEarthMap.resetView('full-tracking-map', [55.0, 15.0], 1.65);
    };

    function renderTrackingShipments() {
        if (!map) return;
        const hoverTooltip = window.CargoEarthMap.ensureHoverTooltip('full-tracking-map');

        mapShipmentsData.forEach((shipment) => {
            const mode = shipment.carrier.transport_type;
            let routeColor = mode === 'air' ? '#0284c7' : (mode === 'sea' ? '#0d9488' : '#d97706');
            if (shipment.is_delayed) {
                routeColor = '#e11d48';
            }

            shipmentMarkers[shipment.id] = { waypoints: [], color: routeColor };
            const thisShipmentBounds = [];
            const routeCoords = [];

            const makeMarkerEl = (html) => {
                const wrap = document.createElement('div');
                wrap.className = 'cargopharma-marker-root';
                wrap.innerHTML = html.trim();
                return wrap;
            };

            const attachPopup = (marker, html) => {
                const popup = new maplibregl.Popup({
                    offset: 18,
                    closeOnClick: true,
                    className: 'cargopharma-popup',
                    maxWidth: '290px'
                }).setHTML(html);
                trackingPopups.push(popup);
                marker.setPopup(popup);
            };

            // 1. ORIGIN MARKER
            if (shipment.origin && shipment.origin.lat && shipment.origin.lng) {
                const originLngLat = [Number(shipment.origin.lng), Number(shipment.origin.lat)];
                routeCoords.push([Number(shipment.origin.lat), Number(shipment.origin.lng)]);
                thisShipmentBounds.push(originLngLat);
                allMapBounds.push(originLngLat);

                const originSvg = mode === 'air'
                    ? '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22h20"/><path d="M6.36 17.4 4 17l-2-4 1.1-.55a2 2 0 0 1 1.8 0l.17.1a2 2 0 0 0 1.8 0L8 12 5 6l.9-.45a2 2 0 0 1 2.09.2l4.02 3a2 2 0 0 0 2.1.2l4.19-2.06a2.41 2.41 0 0 1 1.73-.17L21 7a1.4 1.4 0 0 1 .87 1.99l-.38.76c-.23.46-.6.84-1.07 1.08L7.58 17.2a2 2 0 0 1-1.22.18Z"/></svg>'
                    : (mode === 'sea'
                        ? '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/><circle cx="12" cy="5" r="3"/></svg>'
                        : '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/></svg>');

                const originEl = makeMarkerEl(`
                    <div class="relative group cursor-pointer flex items-center justify-center w-7 h-7 rounded-full bg-slate-900 border-2 shadow-md text-white font-bold text-xs hover:scale-110 transition-transform" style="border-color: ${routeColor};">
                        ${originSvg}
                    </div>
                `);

                const originMarker = new maplibregl.Marker({ element: originEl, anchor: 'center' })
                    .setLngLat(originLngLat)
                    .addTo(map);
                attachPopup(originMarker, buildCargoPopupHtml(shipment, 'ORIGIN', shipment.origin));
                shipmentMarkers[shipment.id].origin = originMarker;
            }

            // 2. INTERMEDIATE CHECKPOINTS
            const checkpointList = shipment.waypoints.filter(w => w.type === 'CHECKPOINT');
            checkpointList.forEach(cp => {
                const cpLngLat = [Number(cp.lng), Number(cp.lat)];
                routeCoords.push([Number(cp.lat), Number(cp.lng)]);
                thisShipmentBounds.push(cpLngLat);
                allMapBounds.push(cpLngLat);

                const cpSvg = mode === 'sea'
                    ? '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/><circle cx="12" cy="5" r="3"/></svg>'
                    : '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/></svg>';

                const cpEl = makeMarkerEl(`
                    <div class="relative group cursor-pointer flex items-center justify-center w-6 h-6 rounded-full bg-slate-900 border-2 shadow-sm text-white text-[9px] hover:scale-110 transition-transform" style="border-color: ${routeColor};">
                        ${cpSvg}
                    </div>
                `);

                const cpMarker = new maplibregl.Marker({ element: cpEl, anchor: 'center' })
                    .setLngLat(cpLngLat)
                    .addTo(map);
                attachPopup(cpMarker, buildCargoPopupHtml(shipment, 'CHECKPOINT', cp));
                shipmentMarkers[shipment.id].waypoints.push(cpMarker);
            });

            // 3. DESTINATION MARKER
            if (shipment.destination && shipment.destination.lat && shipment.destination.lng) {
                const destLngLat = [Number(shipment.destination.lng), Number(shipment.destination.lat)];
                routeCoords.push([Number(shipment.destination.lat), Number(shipment.destination.lng)]);
                thisShipmentBounds.push(destLngLat);
                allMapBounds.push(destLngLat);

                const destSvg = mode === 'sea'
                    ? '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/><circle cx="12" cy="5" r="3"/></svg>'
                    : '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';

                const destEl = makeMarkerEl(`
                    <div class="relative group cursor-pointer flex items-center justify-center w-7 h-7 rounded-full bg-slate-900 border-2 shadow-md text-white font-bold text-xs hover:scale-110 transition-transform" style="border-color: ${routeColor};">
                        ${destSvg}
                    </div>
                `);

                const destMarker = new maplibregl.Marker({ element: destEl, anchor: 'center' })
                    .setLngLat(destLngLat)
                    .addTo(map);
                attachPopup(destMarker, buildCargoPopupHtml(shipment, 'DESTINATION', shipment.destination));
                shipmentMarkers[shipment.id].destination = destMarker;
            }

            // 4. SPHERICAL ROUTE POLYLINE
            const rawLatLngs = (shipment.route_geometry && shipment.route_geometry.length >= 2)
                ? shipment.route_geometry
                : routeCoords;

            if (rawLatLngs.length >= 2) {
                const sphericalLngLats = window.CargoEarthMap.interpolateGreatCircle(rawLatLngs);
                const modeLabel = mode === 'air' ? 'Kargo Udara (Jalur Pesawat)' : (mode === 'sea' ? 'Kargo Laut (Jalur Kapal)' : 'Kargo Darat (Jalur Tol)');
                const tooltipHtml = `
                    <div class="text-xs font-semibold">
                        <span class="font-mono text-teal-300 font-bold">${shipment.shipment_number}</span><br>
                        <span class="text-[10px] text-slate-200">${modeLabel}</span><br>
                        ${shipment.origin.city} &rarr; ${shipment.destination.city}<br>
                        ${shipment.distance_km ? '<span class="text-[10px] text-teal-200 font-mono">Jarak: ' + Number(shipment.distance_km).toLocaleString('id-ID') + ' km</span><br>' : ''}
                        <span class="text-[10px] text-slate-300">Klik untuk fokus rute ini</span>
                    </div>
                `;

                const feature = {
                    type: 'Feature',
                    properties: {
                        shipmentId: shipment.id,
                        mode: mode,
                        color: routeColor,
                        opacity: 0.88,
                        width: mode === 'air' ? 3.5 : 4.5,
                        sortOrder: 5,
                        tooltipHtml: tooltipHtml
                    },
                    geometry: {
                        type: 'LineString',
                        coordinates: sphericalLngLats
                    }
                };

                if (mode === 'air') {
                    routeFeaturesDashed.push(feature);
                } else {
                    routeFeaturesSolid.push(feature);
                }
            }

            // 5. ACTIVE VEHICLE MARKER
            const vPos = shipment.current_vehicle_position;
            if (vPos && vPos.lat && vPos.lng) {
                const vehicleLngLat = [Number(vPos.lng), Number(vPos.lat)];
                thisShipmentBounds.push(vehicleLngLat);

                const bearing = getBearing(vPos.lat, vPos.lng, vPos.target_lat, vPos.target_lng);
                let vehicleHtml = '';
                if (mode === 'air') {
                    vehicleHtml = `
                        <div class="relative group cursor-pointer">
                            <div class="absolute -inset-2 rounded-full opacity-40 animate-ping bg-sky-400"></div>
                            <div class="relative flex items-center justify-center w-9 h-9 rounded-full bg-slate-900 border-2 shadow-xl text-white transform hover:scale-110 transition-transform" style="border-color: #38bdf8;">
                                <svg style="transform: rotate(${bearing}deg); transform-origin: center; color: #38bdf8;" class="w-5 h-5 drop-shadow" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                                </svg>
                            </div>
                            <div class="absolute -bottom-4.5 left-1/2 -translate-x-1/2 whitespace-nowrap px-1.5 py-0.2 rounded-full bg-slate-900/90 text-[9px] font-mono font-bold text-sky-300 border border-sky-400/50 shadow">
                                ${shipment.carrier.name}
                            </div>
                        </div>
                    `;
                } else if (mode === 'land') {
                    vehicleHtml = `
                        <div class="relative group cursor-pointer">
                            <div class="absolute -inset-2 rounded-full opacity-40 animate-ping bg-amber-400"></div>
                            <div class="relative flex items-center justify-center w-9 h-9 rounded-full bg-slate-900 border-2 shadow-xl text-white transform hover:scale-110 transition-transform" style="border-color: #f59e0b;">
                                <svg class="w-5 h-5 drop-shadow text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18 18.5a1.5 1.5 0 0 1-1.5-1.5 1.5 1.5 0 0 1 1.5-1.5 1.5 1.5 0 0 1 1.5 1.5 1.5 1.5 0 0 1-1.5 1.5m1.5-9H17V12h4.5M6 18.5A1.5 1.5 0 0 1 4.5 17 1.5 1.5 0 0 1 6 15.5 1.5 1.5 0 0 1 7.5 17 1.5 1.5 0 0 1 6 18.5M20 8h-3V4H1v13h2a3 3 0 0 0 6 0h6a3 3 0 0 0 6 0h2v-6l-3-3z"/>
                                </svg>
                            </div>
                            <div class="absolute -bottom-4.5 left-1/2 -translate-x-1/2 whitespace-nowrap px-1.5 py-0.2 rounded-full bg-slate-900/90 text-[9px] font-mono font-bold text-amber-300 border border-amber-400/50 shadow">
                                ${shipment.carrier.name}
                            </div>
                        </div>
                    `;
                } else {
                    vehicleHtml = `
                        <div class="relative group cursor-pointer">
                            <div class="absolute -inset-2 rounded-full opacity-40 animate-ping bg-teal-400"></div>
                            <div class="relative flex items-center justify-center w-9 h-9 rounded-full bg-slate-900 border-2 shadow-xl text-white transform hover:scale-110 transition-transform" style="border-color: #2dd4bf;">
                                <svg class="w-5 h-5 drop-shadow text-teal-300" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20 21c-1.39 0-2.78-.47-4-1.32-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.38 0 2.74-.35 4-.99 2.52 1.29 5.48 1.29 8 0 1.26.64 2.62.99 4 .99h2v-2h-2M3.95 19H4c1.6 0 3.02-.88 4-2 .98 1.12 2.4 2 4 2s3.02-.88 4-2c.98 1.12 2.4 2 4 2h.05l1.89-6.68c.08-.26.06-.54-.06-.78s-.32-.42-.58-.49L20 10.7V6c0-1.11-.89-2-2-2h-3V1h-2v3h-2V1H9v3H6c-1.11 0-2 .89-2 2v4.7l-1.3.35c-.26.07-.46.25-.58.49s-.14.52-.06.78L3.95 19z"/>
                                </svg>
                            </div>
                            <div class="absolute -bottom-4.5 left-1/2 -translate-x-1/2 whitespace-nowrap px-1.5 py-0.2 rounded-full bg-slate-900/90 text-[9px] font-mono font-bold text-teal-300 border border-teal-400/50 shadow">
                                ${shipment.carrier.name}
                            </div>
                        </div>
                    `;
                }

                const vehicleEl = makeMarkerEl(vehicleHtml);
                const vehicleMarker = new maplibregl.Marker({ element: vehicleEl, anchor: 'center' })
                    .setLngLat(vehicleLngLat)
                    .addTo(map);
                vehicleMarker.getElement().style.zIndex = '20';
                attachPopup(vehicleMarker, buildCargoPopupHtml(shipment, 'VEHICLE', {
                    container_temp: shipment.latest_event ? shipment.latest_event.container_temp : null
                }));
                shipmentMarkers[shipment.id].vehicle = vehicleMarker;
            }

            shipmentBounds[shipment.id] = thisShipmentBounds;
        });

        // Add GeoJSON layers for solid (sea/land) & dashed (air) spherical corridors
        map.addSource('tracking-routes-solid', {
            type: 'geojson',
            data: { type: 'FeatureCollection', features: routeFeaturesSolid }
        });
        map.addLayer({
            id: 'tracking-routes-solid-glow',
            type: 'line',
            source: 'tracking-routes-solid',
            layout: { 'line-cap': 'round', 'line-join': 'round', 'line-sort-key': ['get', 'sortOrder'] },
            paint: {
                'line-color': ['get', 'color'],
                'line-width': ['+', ['get', 'width'], 5],
                'line-opacity': ['*', ['get', 'opacity'], 0.22],
                'line-blur': 3
            }
        });
        map.addLayer({
            id: 'tracking-routes-solid-layer',
            type: 'line',
            source: 'tracking-routes-solid',
            layout: { 'line-cap': 'round', 'line-join': 'round', 'line-sort-key': ['get', 'sortOrder'] },
            paint: {
                'line-color': ['get', 'color'],
                'line-width': ['get', 'width'],
                'line-opacity': ['get', 'opacity']
            }
        });

        map.addSource('tracking-routes-dashed', {
            type: 'geojson',
            data: { type: 'FeatureCollection', features: routeFeaturesDashed }
        });
        map.addLayer({
            id: 'tracking-routes-dashed-glow',
            type: 'line',
            source: 'tracking-routes-dashed',
            layout: { 'line-cap': 'round', 'line-join': 'round', 'line-sort-key': ['get', 'sortOrder'] },
            paint: {
                'line-color': ['get', 'color'],
                'line-width': ['+', ['get', 'width'], 4],
                'line-opacity': ['*', ['get', 'opacity'], 0.20],
                'line-blur': 3
            }
        });
        map.addLayer({
            id: 'tracking-routes-dashed-layer',
            type: 'line',
            source: 'tracking-routes-dashed',
            layout: { 'line-cap': 'round', 'line-join': 'round', 'line-sort-key': ['get', 'sortOrder'] },
            paint: {
                'line-color': ['get', 'color'],
                'line-width': ['get', 'width'],
                'line-opacity': ['get', 'opacity'],
                'line-dasharray': [2.4, 2.0]
            }
        });

        ['tracking-routes-solid-layer', 'tracking-routes-dashed-layer'].forEach(layerId => {
            map.on('mouseenter', layerId, () => {
                map.getCanvas().style.cursor = 'pointer';
            });
            map.on('mousemove', layerId, (e) => {
                if (hoverTooltip && e.features && e.features.length > 0) {
                    hoverTooltip.show(e.point, e.features[0].properties.tooltipHtml);
                }
            });
            map.on('mouseleave', layerId, () => {
                map.getCanvas().style.cursor = '';
                if (hoverTooltip) hoverTooltip.hide();
            });
            map.on('click', layerId, (e) => {
                if (e.features && e.features.length > 0) {
                    const sId = e.features[0].properties.shipmentId;
                    if (sId) focusRoute(sId);
                }
            });
        });

        if (allMapBounds.length > 0) {
            window.CargoEarthMap.fitSmartBounds('full-tracking-map', allMapBounds, {
                padding: 55,
                maxZoom: 5.5,
                globeZoom: 1.65
            });
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        const earthCtx = window.CargoEarthMap.create('full-tracking-map', {
            center: [55.0, 15.0],
            zoom: 1.65,
            minZoom: 0.6,
            initialShape: 'globe',
            initialBasemap: 'satellite-hybrid',
            onReady: (m) => {
                map = m;
                renderTrackingShipments();
            }
        });

        if (earthCtx && earthCtx.map) {
            map = earthCtx.map;
        }

        const focusSelector = document.getElementById('shipment-focus-selector');
        if (focusSelector) {
            focusSelector.addEventListener('change', function () {
                focusRoute(this.value);
            });
        }
    });
</script>
@endpush
@endsection
