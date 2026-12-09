@props([
    'mapId',
    'panFunction' => null,
    'resetFunction' => null,
    'compact' => false,
    'defaultShape' => 'globe',
    'defaultStyle' => 'satellite-hybrid',
])

@php
    $panCall = fn (int $dx, int $dy) => $panFunction
        ? "{$panFunction}({$dx}, {$dy})"
        : "window.CargoEarthMap && window.CargoEarthMap.panBy('{$mapId}', {$dx}, {$dy})";

    $resetCall = $resetFunction
        ? "{$resetFunction}()"
        : "window.CargoEarthMap && window.CargoEarthMap.resetView('{$mapId}')";
@endphp

@if($compact)
    <!-- Top-Left Compact Shape, Spin & Map Style Controls -->
    <div {{ $attributes->merge(['class' => 'earth-hud-panel absolute top-2 left-2 z-[400] flex flex-wrap items-center gap-1 rounded-lg p-1 max-w-[calc(100%-1rem)]']) }}>
        <div class="inline-flex items-center gap-0.5">
            <button type="button" data-earth-shape-btn="{{ $mapId }}" data-shape="globe"
                onclick="window.CargoEarthMap.setShape('{{ $mapId }}', 'globe')"
                title="Globe 3D (Bumi Bulat)"
                class="earth-hud-btn {{ $defaultShape === 'globe' ? 'earth-hud-btn-active' : '' }} px-1.5 h-6 rounded text-[10px] font-semibold flex items-center gap-1 cursor-pointer">
                <i data-lucide="globe" class="w-3 h-3"></i>
                <span>Globe</span>
            </button>
            <button type="button" data-earth-shape-btn="{{ $mapId }}" data-shape="horizon"
                onclick="window.CargoEarthMap.setShape('{{ $mapId }}', 'horizon')"
                title="3D Horizon (Perspektif Miring)"
                class="earth-hud-btn {{ $defaultShape === 'horizon' ? 'earth-hud-btn-active' : '' }} px-1.5 h-6 rounded text-[10px] font-semibold flex items-center gap-1 cursor-pointer">
                <i data-lucide="compass" class="w-3 h-3"></i>
                <span>3D</span>
            </button>
            <button type="button" data-earth-shape-btn="{{ $mapId }}" data-shape="flat"
                onclick="window.CargoEarthMap.setShape('{{ $mapId }}', 'flat')"
                title="Peta Datar 2D (Mercator)"
                class="earth-hud-btn {{ $defaultShape === 'flat' ? 'earth-hud-btn-active' : '' }} px-1.5 h-6 rounded text-[10px] font-semibold flex items-center gap-1 cursor-pointer">
                <i data-lucide="map" class="w-3 h-3"></i>
                <span>Datar</span>
            </button>
        </div>

        <button type="button" data-earth-spin-btn="{{ $mapId }}"
            onclick="window.CargoEarthMap.toggleSpin('{{ $mapId }}')"
            title="Putar Bumi Otomatis"
            class="earth-hud-btn px-1.5 h-6 rounded text-[10px] font-semibold flex items-center gap-1 cursor-pointer">
            <i data-lucide="rotate-cw" class="w-3 h-3"></i>
        </button>

        <select data-earth-style-select="{{ $mapId }}"
            onchange="window.CargoEarthMap.setBasemap('{{ $mapId }}', this.value)"
            aria-label="Pilih Gaya Peta"
            class="earth-hud-select h-6 pl-1.5 pr-5 rounded text-[10px] font-semibold cursor-pointer">
            <option value="satellite-hybrid" @selected($defaultStyle === 'satellite-hybrid')>Satelit</option>
            <option value="satellite-pure" @selected($defaultStyle === 'satellite-pure')>Bumi Murni</option>
            <option value="dark-cyber" @selected($defaultStyle === 'dark-cyber')>Malam</option>
            <option value="ocean-maritime" @selected($defaultStyle === 'ocean-maritime')>Samudra</option>
            <option value="topo-relief" @selected($defaultStyle === 'topo-relief')>Topografi</option>
            <option value="street-atlas" @selected($defaultStyle === 'street-atlas')>Jalan OSM</option>
        </select>
    </div>

    <!-- Bottom-Right Compact Pan, Zoom & Center Controls -->
    <div class="earth-hud-panel absolute bottom-2 right-2 z-[400] flex items-center gap-0.5 rounded-lg p-1">
        <button type="button" onclick="{{ $panCall(0, -120) }}" title="Geser ke Atas" class="earth-hud-btn w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="arrow-up" class="w-3 h-3"></i>
        </button>
        <button type="button" onclick="{{ $panCall(0, 120) }}" title="Geser ke Bawah" class="earth-hud-btn w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="arrow-down" class="w-3 h-3"></i>
        </button>
        <button type="button" onclick="{{ $panCall(-120, 0) }}" title="Geser ke Kiri" class="earth-hud-btn w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="arrow-left" class="w-3 h-3"></i>
        </button>
        <button type="button" onclick="{{ $panCall(120, 0) }}" title="Geser ke Kanan" class="earth-hud-btn w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </button>
        <div class="earth-hud-divider"></div>
        <button type="button" onclick="window.CargoEarthMap.zoomIn('{{ $mapId }}')" title="Perbesar" class="earth-hud-btn w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="plus" class="w-3 h-3"></i>
        </button>
        <button type="button" onclick="window.CargoEarthMap.zoomOut('{{ $mapId }}')" title="Perkecil" class="earth-hud-btn w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="minus" class="w-3 h-3"></i>
        </button>
        <button type="button" onclick="{{ $resetCall }}" title="Pusatkan Globe" class="earth-hud-btn-accent w-6 h-6 rounded flex items-center justify-center cursor-pointer">
            <i data-lucide="crosshair" class="w-3 h-3"></i>
        </button>
    </div>
@else
    <!-- Top-Left Full Map Form, Style, Pan & Zoom HUD -->
    <div {{ $attributes->merge(['class' => 'earth-hud-panel absolute top-3 left-3 z-[400] flex flex-wrap items-center gap-1.5 rounded-xl p-1.5 max-w-[calc(100%-1.5rem)]']) }}>
        <!-- Map Form / Shape Selector -->
        <div class="inline-flex items-center gap-0.5">
            <span class="text-[10px] font-bold text-brand-300/80 uppercase px-1.5 hidden md:inline tracking-wider">Bentuk:</span>
            <button type="button" data-earth-shape-btn="{{ $mapId }}" data-shape="globe"
                onclick="window.CargoEarthMap.setShape('{{ $mapId }}', 'globe')"
                title="Globe 3D (Bola Bumi)"
                class="earth-hud-btn {{ $defaultShape === 'globe' ? 'earth-hud-btn-active' : '' }} px-2 h-7 rounded-lg text-[11px] font-semibold flex items-center gap-1 cursor-pointer">
                <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                <span>Globe 3D</span>
            </button>
            <button type="button" data-earth-shape-btn="{{ $mapId }}" data-shape="horizon"
                onclick="window.CargoEarthMap.setShape('{{ $mapId }}', 'horizon')"
                title="Horizon 3D (Miring Perspektif)"
                class="earth-hud-btn {{ $defaultShape === 'horizon' ? 'earth-hud-btn-active' : '' }} px-2 h-7 rounded-lg text-[11px] font-semibold flex items-center gap-1 cursor-pointer">
                <i data-lucide="compass" class="w-3.5 h-3.5"></i>
                <span>3D Miring</span>
            </button>
            <button type="button" data-earth-shape-btn="{{ $mapId }}" data-shape="flat"
                onclick="window.CargoEarthMap.setShape('{{ $mapId }}', 'flat')"
                title="Peta Datar 2D (Mercator)"
                class="earth-hud-btn {{ $defaultShape === 'flat' ? 'earth-hud-btn-active' : '' }} px-2 h-7 rounded-lg text-[11px] font-semibold flex items-center gap-1 cursor-pointer">
                <i data-lucide="map" class="w-3.5 h-3.5"></i>
                <span>Datar 2D</span>
            </button>
        </div>

        <button type="button" data-earth-spin-btn="{{ $mapId }}"
            onclick="window.CargoEarthMap.toggleSpin('{{ $mapId }}')"
            title="Putar Bola Bumi Otomatis"
            class="earth-hud-btn px-2 h-7 rounded-lg text-[11px] font-semibold flex items-center gap-1 cursor-pointer">
            <i data-lucide="rotate-cw" class="w-3.5 h-3.5"></i>
            <span class="hidden sm:inline">Putar</span>
        </button>

        <div class="earth-hud-divider"></div>

        <!-- Earth Map Style Selector -->
        <div class="inline-flex items-center gap-1">
            <i data-lucide="layers" class="w-3.5 h-3.5 text-brand-400 ml-1 shrink-0 hidden sm:block"></i>
            <select data-earth-style-select="{{ $mapId }}"
                onchange="window.CargoEarthMap.setBasemap('{{ $mapId }}', this.value)"
                aria-label="Pilih Gaya Peta Bumi"
                class="earth-hud-select h-7 pl-2 pr-6 rounded-lg text-[11px] font-semibold cursor-pointer">
                <option value="satellite-hybrid" @selected($defaultStyle === 'satellite-hybrid')>Satelit Hybrid</option>
                <option value="satellite-pure" @selected($defaultStyle === 'satellite-pure')>Bumi Murni</option>
                <option value="dark-cyber" @selected($defaultStyle === 'dark-cyber')>Bumi Malam</option>
                <option value="ocean-maritime" @selected($defaultStyle === 'ocean-maritime')>Samudra Maritim</option>
                <option value="topo-relief" @selected($defaultStyle === 'topo-relief')>Topografi</option>
                <option value="street-atlas" @selected($defaultStyle === 'street-atlas')>Peta Jalan (OSM)</option>
            </select>
        </div>

        <div class="earth-hud-divider"></div>

        <!-- Pan & Zoom Controls -->
        <div class="inline-flex items-center gap-1">
            <button type="button" onclick="{{ $panCall(0, -180) }}" title="Geser ke Atas" class="earth-hud-btn w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer">
                <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" onclick="{{ $panCall(0, 180) }}" title="Geser ke Bawah" class="earth-hud-btn w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer">
                <i data-lucide="arrow-down" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" onclick="{{ $panCall(-180, 0) }}" title="Geser ke Kiri" class="earth-hud-btn w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" onclick="{{ $panCall(180, 0) }}" title="Geser ke Kanan" class="earth-hud-btn w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer">
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </button>
            <div class="earth-hud-divider"></div>
            <button type="button" onclick="window.CargoEarthMap.zoomIn('{{ $mapId }}')" title="Perbesar Peta" class="earth-hud-btn w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" onclick="window.CargoEarthMap.zoomOut('{{ $mapId }}')" title="Perkecil Peta" class="earth-hud-btn w-7 h-7 rounded-lg flex items-center justify-center cursor-pointer">
                <i data-lucide="minus" class="w-3.5 h-3.5"></i>
            </button>
            <button type="button" onclick="{{ $resetCall }}" title="Pusatkan Peta / Globe Penuh" class="earth-hud-btn-accent px-2 h-7 rounded-lg flex items-center gap-1 cursor-pointer text-[11px] font-semibold">
                <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                <span class="hidden sm:inline">Pusat</span>
            </button>
        </div>
    </div>
@endif
