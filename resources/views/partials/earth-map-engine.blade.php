<script>
(function () {
    const BASEMAPS = {
        'satellite-hybrid': {
            label: 'Satelit Hybrid',
            layerIds: ['bm-satellite-pure', 'bm-esri-labels'],
            sky: {
                'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 6, 0],
                'sky-color': '#DCEEFF',
                'horizon-color': '#EAF6FF',
                'sky-horizon-blend': 0.55
            }
        },
        'satellite-pure': {
            label: 'Bumi Murni',
            layerIds: ['bm-satellite-pure'],
            sky: {
                'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 6, 0],
                'sky-color': '#DCEEFF',
                'horizon-color': '#EAF6FF',
                'sky-horizon-blend': 0.55
            }
        },
        'dark-cyber': {
            label: 'Bumi Malam',
            layerIds: ['bm-dark-base', 'bm-dark-ref'],
            sky: {
                'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 6, 0],
                'sky-color': '#07182C',
                'horizon-color': '#7DD3FC',
                'sky-horizon-blend': 0.48
            }
        },
        'ocean-maritime': {
            label: 'Samudra Maritim',
            layerIds: ['bm-ocean-base', 'bm-ocean-ref'],
            sky: {
                'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 6, 0],
                'sky-color': '#DCEEFF',
                'horizon-color': '#EAF6FF',
                'sky-horizon-blend': 0.50
            }
        },
        'topo-relief': {
            label: 'Topografi',
            layerIds: ['bm-topo-relief'],
            sky: {
                'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 6, 0],
                'sky-color': '#DCEEFF',
                'horizon-color': '#EAF6FF',
                'sky-horizon-blend': 0.50
            }
        },
        'street-atlas': {
            label: 'Peta Jalan (OSM)',
            layerIds: ['bm-street-atlas'],
            sky: {
                'atmosphere-blend': ['interpolate', ['linear'], ['zoom'], 0, 1, 6, 0],
                'sky-color': '#DCEEFF',
                'horizon-color': '#EAF6FF',
                'sky-horizon-blend': 0.50
            }
        }
    };

    const ALL_BASEMAP_LAYER_IDS = [
        'bm-satellite-pure',
        'bm-esri-labels',
        'bm-dark-base',
        'bm-dark-ref',
        'bm-ocean-base',
        'bm-ocean-ref',
        'bm-topo-relief',
        'bm-street-atlas'
    ];

    function buildInitialStyle(initialStyleKey, initialShape) {
        const activeConfig = BASEMAPS[initialStyleKey] || BASEMAPS['satellite-hybrid'];
        const activeSet = new Set(activeConfig.layerIds);
        const isGlobeShape = initialShape !== 'flat';

        return {
            version: 8,
            projection: { type: isGlobeShape ? 'globe' : 'mercator' },
            brand: isGlobeShape ? activeConfig.brand : undefined,
            sources: {
                'src-esri-imagery': {
                    type: 'raster',
                    tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 18,
                    attribution: 'Tiles &copy; Esri'
                },
                'src-esri-labels': {
                    type: 'raster',
                    tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 18,
                    attribution: 'Labels &copy; Esri'
                },
                'src-esri-dark-base': {
                    type: 'raster',
                    tiles: ['https://services.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 16,
                    attribution: 'Dark Canvas &copy; Esri'
                },
                'src-esri-dark-ref': {
                    type: 'raster',
                    tiles: ['https://services.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Reference/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 16,
                    attribution: 'Labels &copy; Esri'
                },
                'src-esri-ocean-base': {
                    type: 'raster',
                    tiles: ['https://services.arcgisonline.com/arcgis/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 13,
                    attribution: 'Ocean &copy; Esri'
                },
                'src-esri-ocean-ref': {
                    type: 'raster',
                    tiles: ['https://services.arcgisonline.com/arcgis/rest/services/Ocean/World_Ocean_Reference/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 13,
                    attribution: 'Labels &copy; Esri'
                },
                'src-esri-topo': {
                    type: 'raster',
                    tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}'],
                    tileSize: 256,
                    maxzoom: 18,
                    attribution: 'Topo &copy; Esri'
                },
                'src-osm-street': {
                    type: 'raster',
                    tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                    tileSize: 256,
                    maxzoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }
            },
            layers: [
                { id: 'bm-satellite-pure', type: 'raster', source: 'src-esri-imagery', layout: { visibility: activeSet.has('bm-satellite-pure') ? 'visible' : 'none' } },
                { id: 'bm-esri-labels', type: 'raster', source: 'src-esri-labels', layout: { visibility: activeSet.has('bm-esri-labels') ? 'visible' : 'none' } },
                { id: 'bm-dark-base', type: 'raster', source: 'src-esri-dark-base', layout: { visibility: activeSet.has('bm-dark-base') ? 'visible' : 'none' } },
                { id: 'bm-dark-ref', type: 'raster', source: 'src-esri-dark-ref', layout: { visibility: activeSet.has('bm-dark-ref') ? 'visible' : 'none' } },
                { id: 'bm-ocean-base', type: 'raster', source: 'src-esri-ocean-base', layout: { visibility: activeSet.has('bm-ocean-base') ? 'visible' : 'none' } },
                { id: 'bm-ocean-ref', type: 'raster', source: 'src-esri-ocean-ref', layout: { visibility: activeSet.has('bm-ocean-ref') ? 'visible' : 'none' } },
                { id: 'bm-topo-relief', type: 'raster', source: 'src-esri-topo', layout: { visibility: activeSet.has('bm-topo-relief') ? 'visible' : 'none' } },
                { id: 'bm-street-atlas', type: 'raster', source: 'src-osm-street', layout: { visibility: activeSet.has('bm-street-atlas') ? 'visible' : 'none' } }
            ]
        };
    }

    function syncHudUi(containerId) {
        const ctx = window.CargoEarthMap.instances[containerId];
        if (!ctx) return;

        document.querySelectorAll(`[data-earth-shape-btn="${containerId}"]`).forEach(btn => {
            const shape = btn.getAttribute('data-shape');
            const active = shape === ctx.shape;
            btn.classList.toggle('earth-hud-btn-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        const styleSel = document.querySelector(`[data-earth-style-select="${containerId}"]`);
        if (styleSel && styleSel.value !== ctx.basemap) {
            styleSel.value = ctx.basemap;
        }

        const spinBtn = document.querySelector(`[data-earth-spin-btn="${containerId}"]`);
        if (spinBtn) {
            spinBtn.classList.toggle('earth-hud-btn-active', !!ctx.spinEnabled);
            spinBtn.setAttribute('aria-pressed', ctx.spinEnabled ? 'true' : 'false');
            const spinIcon = spinBtn.querySelector('svg, i');
            if (spinIcon) {
                spinIcon.classList.toggle('animate-spin', !!ctx.spinEnabled);
                if (spinIcon.style) {
                    spinIcon.style.animationDuration = '8s';
                }
            }
        }
    }

    function applySkyForContext(ctx) {
        if (!ctx || !ctx.map) return;
        try {
            if (ctx.shape === 'flat') {
                ctx.map.setSky(undefined);
            } else {
                const bm = BASEMAPS[ctx.basemap] || BASEMAPS['satellite-hybrid'];
                ctx.map.setSky(bm.sky);
            }
        } catch (e) {}
    }

    function ensureSpinLoop(containerId) {
        const ctx = window.CargoEarthMap.instances[containerId];
        if (!ctx || !ctx.map || ctx.spinRafId) return;

        let lastTime = performance.now();
        function step(now) {
            const currentCtx = window.CargoEarthMap.instances[containerId];
            if (!currentCtx || !currentCtx.spinEnabled || currentCtx.shape === 'flat') {
                if (currentCtx) currentCtx.spinRafId = null;
                return;
            }

            const dt = Math.min(80, now - lastTime);
            lastTime = now;

            const isInteracting = currentCtx.userInteracting || currentCtx.hoverPaused || currentCtx.map.isMoving();
            if (!isInteracting && dt > 0) {
                const center = currentCtx.map.getCenter();
                const zoom = currentCtx.map.getZoom();
                const speedFactor = zoom > 4 ? 0.0012 : 0.0036;
                currentCtx.map.jumpTo({
                    center: [center.lng + dt * speedFactor, center.lat]
                });
            }

            currentCtx.spinRafId = requestAnimationFrame(step);
        }

        ctx.spinRafId = requestAnimationFrame(step);
    }

    window.CargoEarthMap = {
        BASEMAPS: BASEMAPS,
        instances: {},

        create(containerId, options = {}) {
            const container = document.getElementById(containerId);
            if (!container) return null;

            container.classList.add('earth-space-backdrop');

            if (typeof maplibregl === 'undefined') {
                container.innerHTML = '<div class="w-full h-full flex items-center justify-center text-xs font-mono text-brand-300 p-4 text-center">Peta 3D tidak dapat dimuat (library peta belum tersedia).</div>';
                return null;
            }

            const initialShape = options.initialShape || 'globe';
            const initialBasemap = options.initialBasemap || 'satellite-hybrid';
            const initialCenter = options.center || [55.0, 15.0];
            const initialZoom = typeof options.zoom === 'number' ? options.zoom : 1.65;
            const initialPitch = initialShape === 'horizon' ? 42 : (options.pitch || 0);
            const initialBearing = initialShape === 'horizon' ? -16 : (options.bearing || 0);

            let map;
            try {
                map = new maplibregl.Map({
                    container: containerId,
                    style: buildInitialStyle(initialBasemap, initialShape),
                    center: initialCenter,
                    zoom: initialZoom,
                    minZoom: typeof options.minZoom === 'number' ? options.minZoom : 0.5,
                    maxZoom: typeof options.maxZoom === 'number' ? options.maxZoom : 18,
                    pitch: initialPitch,
                    bearing: initialBearing,
                    attributionControl: options.attributionControl === false ? false : { compact: true },
                    dragRotate: true,
                    touchPitch: true
                });
            } catch (err) {
                container.innerHTML = '<div class="w-full h-full flex items-center justify-center text-xs font-mono text-brand-300 p-4 text-center">WebGL tidak aktif di browser ini untuk menampilkan Bumi 3D.</div>';
                return null;
            }

            const ctx = {
                containerId: containerId,
                map: map,
                shape: initialShape,
                basemap: initialBasemap,
                defaultCenter: initialCenter,
                defaultZoom: initialZoom,
                spinEnabled: !!options.autoSpin,
                spinRafId: null,
                userInteracting: false,
                hoverPaused: false,
                resumeTimer: null
            };
            this.instances[containerId] = ctx;

            const pauseTemporarily = () => {
                ctx.userInteracting = true;
                if (ctx.resumeTimer) clearTimeout(ctx.resumeTimer);
                ctx.resumeTimer = setTimeout(() => {
                    ctx.userInteracting = false;
                }, 2600);
            };

            map.on('mousedown', pauseTemporarily);
            map.on('touchstart', pauseTemporarily);
            map.on('wheel', pauseTemporarily);
            map.on('dragstart', () => {
                ctx.userInteracting = true;
                if (ctx.resumeTimer) clearTimeout(ctx.resumeTimer);
            });
            map.on('dragend', () => {
                if (ctx.resumeTimer) clearTimeout(ctx.resumeTimer);
                ctx.resumeTimer = setTimeout(() => {
                    ctx.userInteracting = false;
                }, 2200);
            });

            if (options.pauseSpinOnHover) {
                container.addEventListener('mouseenter', () => { ctx.hoverPaused = true; });
                container.addEventListener('mouseleave', () => { ctx.hoverPaused = false; });
            }

            map.on('style.load', () => {
                applySkyForContext(ctx);
            });

            map.on('load', () => {
                applySkyForContext(ctx);
                syncHudUi(containerId);
                if (ctx.spinEnabled) {
                    ensureSpinLoop(containerId);
                }
                if (typeof options.onReady === 'function') {
                    options.onReady(map, ctx);
                }
            });

            if (typeof ResizeObserver !== 'undefined') {
                const ro = new ResizeObserver(() => {
                    if (ctx.map) ctx.map.resize();
                });
                ro.observe(container);
            }
            window.addEventListener('resize', () => {
                if (ctx.map) ctx.map.resize();
            });

            syncHudUi(containerId);
            return ctx;
        },

        setShape(containerId, shape) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;

            ctx.shape = shape;
            try {
                if (shape === 'flat') {
                    ctx.spinEnabled = false;
                    ctx.map.setProjection({ type: 'mercator' });
                    ctx.map.setSky(undefined);
                    ctx.map.easeTo({ pitch: 0, bearing: 0, duration: 700 });
                } else if (shape === 'horizon') {
                    ctx.map.setProjection({ type: 'globe' });
                    applySkyForContext(ctx);
                    ctx.map.easeTo({ pitch: 42, bearing: -14, duration: 850 });
                } else {
                    ctx.map.setProjection({ type: 'globe' });
                    applySkyForContext(ctx);
                    ctx.map.easeTo({ pitch: 0, bearing: 0, duration: 700 });
                }
            } catch (e) {}

            syncHudUi(containerId);
            if (ctx.spinEnabled && shape !== 'flat') {
                ensureSpinLoop(containerId);
            }
        },

        setBasemap(containerId, styleKey) {
            const ctx = this.instances[containerId];
            const config = BASEMAPS[styleKey];
            if (!ctx || !ctx.map || !config) return;

            ctx.basemap = styleKey;
            const activeSet = new Set(config.layerIds);

            ALL_BASEMAP_LAYER_IDS.forEach(layerId => {
                if (ctx.map.getLayer(layerId)) {
                    ctx.map.setLayoutProperty(layerId, 'visibility', activeSet.has(layerId) ? 'visible' : 'none');
                }
            });

            applySkyForContext(ctx);
            syncHudUi(containerId);
        },

        toggleSpin(containerId, forceState) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;

            const nextState = typeof forceState === 'boolean' ? forceState : !ctx.spinEnabled;
            ctx.spinEnabled = nextState;

            if (nextState && ctx.shape === 'flat') {
                this.setShape(containerId, 'globe');
            }
            if (nextState) {
                ctx.userInteracting = false;
                ensureSpinLoop(containerId);
            }

            syncHudUi(containerId);
        },

        panBy(containerId, dx, dy) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;
            ctx.userInteracting = true;
            ctx.map.panBy([dx, dy], { duration: 350 });
            if (ctx.resumeTimer) clearTimeout(ctx.resumeTimer);
            ctx.resumeTimer = setTimeout(() => { ctx.userInteracting = false; }, 2200);
        },

        zoomIn(containerId) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;
            ctx.map.zoomIn({ duration: 300 });
        },

        zoomOut(containerId) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;
            ctx.map.zoomOut({ duration: 300 });
        },

        resetView(containerId, overrideCenter, overrideZoom) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;
            const targetCenter = overrideCenter || ctx.defaultCenter;
            const targetZoom = typeof overrideZoom === 'number' ? overrideZoom : ctx.defaultZoom;
            const targetPitch = ctx.shape === 'horizon' ? 42 : 0;
            const targetBearing = ctx.shape === 'horizon' ? -14 : 0;

            ctx.map.flyTo({
                center: targetCenter,
                zoom: targetZoom,
                pitch: targetPitch,
                bearing: targetBearing,
                duration: 950
            });
        },

        flyTo(containerId, lngLat, zoom, extra = {}) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;
            ctx.map.flyTo(Object.assign({
                center: lngLat,
                zoom: zoom,
                pitch: ctx.shape === 'horizon' ? 42 : 0,
                duration: 1050,
                essential: true
            }, extra));
        },

        fitSmartBounds(containerId, lngLatPoints, opts = {}) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return;
            if (!Array.isArray(lngLatPoints) || lngLatPoints.length === 0) {
                this.resetView(containerId);
                return;
            }

            if (lngLatPoints.length === 1) {
                this.flyTo(containerId, lngLatPoints[0], opts.singleZoom || 5);
                return;
            }

            let minLng = Infinity, maxLng = -Infinity, minLat = Infinity, maxLat = -Infinity;
            let sumSin = 0, sumCos = 0, sumLat = 0;

            lngLatPoints.forEach(pt => {
                const lng = Number(pt[0]);
                const lat = Number(pt[1]);
                if (!Number.isFinite(lng) || !Number.isFinite(lat)) return;
                if (lng < minLng) minLng = lng;
                if (lng > maxLng) maxLng = lng;
                if (lat < minLat) minLat = lat;
                if (lat > maxLat) maxLat = lat;
                const rad = lng * Math.PI / 180;
                sumSin += Math.sin(rad);
                sumCos += Math.cos(rad);
                sumLat += lat;
            });

            if (!Number.isFinite(minLng)) {
                this.resetView(containerId);
                return;
            }

            const lngSpan = maxLng - minLng;
            const latSpan = maxLat - minLat;

            // Global or cross-hemisphere span: keep whole round Earth globe clearly framed
            if (ctx.shape !== 'flat' && (lngSpan > 95 || latSpan > 60)) {
                const avgLng = Math.atan2(sumSin, sumCos) * 180 / Math.PI;
                const avgLat = Math.max(-45, Math.min(45, sumLat / lngLatPoints.length));
                this.flyTo(containerId, [avgLng, avgLat], opts.globeZoom || ctx.defaultZoom || 1.65);
                return;
            }

            const container = ctx.map.getContainer();
            const maxPad = Math.max(16, Math.floor(Math.min(container.clientWidth || 300, container.clientHeight || 200) * 0.28));
            const padding = Math.min(opts.padding || 50, maxPad);

            const bounds = new maplibregl.LngLatBounds();
            lngLatPoints.forEach(pt => bounds.extend(pt));

            ctx.map.fitBounds(bounds, {
                padding: padding,
                maxZoom: opts.maxZoom || 6.5,
                duration: typeof opts.duration === 'number' ? opts.duration : 900
            });
        },

        toLngLatArray(latLngPoints) {
            if (!Array.isArray(latLngPoints)) return [];
            return latLngPoints
                .filter(pt => Array.isArray(pt) && pt.length >= 2 && pt[0] !== null && pt[1] !== null)
                .map(pt => [Number(pt[1]), Number(pt[0])]);
        },

        interpolateGreatCircle(latLngPoints) {
            const rawLngLat = this.toLngLatArray(latLngPoints);
            if (rawLngLat.length < 2) return rawLngLat;

            const toRad = d => d * Math.PI / 180;
            const toDeg = r => r * 180 / Math.PI;
            const output = [];

            for (let i = 0; i < rawLngLat.length - 1; i++) {
                const [lng1, lat1] = rawLngLat[i];
                const [lng2, lat2] = rawLngLat[i + 1];

                const p1Lat = toRad(lat1), p1Lng = toRad(lng1);
                const p2Lat = toRad(lat2), p2Lng = toRad(lng2);

                const x1 = Math.cos(p1Lat) * Math.cos(p1Lng);
                const y1 = Math.cos(p1Lat) * Math.sin(p1Lng);
                const z1 = Math.sin(p1Lat);

                const x2 = Math.cos(p2Lat) * Math.cos(p2Lng);
                const y2 = Math.cos(p2Lat) * Math.sin(p2Lng);
                const z2 = Math.sin(p2Lat);

                const dot = Math.max(-1, Math.min(1, x1 * x2 + y1 * y2 + z1 * z2));
                const omega = Math.acos(dot);
                const degDist = toDeg(omega);

                if (degDist < 1.2 || omega < 1e-6) {
                    if (output.length === 0) output.push([lng1, lat1]);
                    output.push([lng2, lat2]);
                    continue;
                }

                const steps = Math.min(48, Math.max(10, Math.ceil(degDist * 1.1)));
                const sinOmega = Math.sin(omega);

                for (let s = (output.length === 0 ? 0 : 1); s <= steps; s++) {
                    const t = s / steps;
                    const a = Math.sin((1 - t) * omega) / sinOmega;
                    const b = Math.sin(t * omega) / sinOmega;
                    const x = a * x1 + b * x2;
                    const y = a * y1 + b * y2;
                    const z = a * z1 + b * z2;

                    const lat = toDeg(Math.atan2(z, Math.sqrt(x * x + y * y)));
                    let lng = toDeg(Math.atan2(y, x));

                    if (output.length > 0) {
                        const prevLng = output[output.length - 1][0];
                        while (lng - prevLng > 180) lng -= 360;
                        while (lng - prevLng < -180) lng += 360;
                    }
                    output.push([lng, lat]);
                }
            }

            return output;
        },

        ensureHoverTooltip(containerId) {
            const ctx = this.instances[containerId];
            if (!ctx || !ctx.map) return null;
            const parent = ctx.map.getContainer().parentElement || ctx.map.getContainer();
            let el = parent.querySelector(`[data-earth-tooltip="${containerId}"]`);
            if (!el) {
                el = document.createElement('div');
                el.setAttribute('data-earth-tooltip', containerId);
                el.className = 'cargopharma-hover-tooltip';
                parent.appendChild(el);
            }
            return {
                show(point, html) {
                    el.innerHTML = html;
                    el.style.display = 'block';
                    const maxX = Math.max(20, (parent.clientWidth || 400) - el.offsetWidth - 12);
                    const left = Math.min(maxX, Math.max(10, point.x + 14));
                    const top = Math.max(10, point.y - el.offsetHeight - 10);
                    el.style.left = left + 'px';
                    el.style.top = top + 'px';
                },
                hide() {
                    el.style.display = 'none';
                }
            };
        }
    };
})();
</script>
