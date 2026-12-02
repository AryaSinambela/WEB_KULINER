@extends('layouts.app')

@section('title', 'Peta Budaya & Rute Kuliner Kaldera Toba | Toba Kuliner')

@push('styles')
<style>
    .custom-pin {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        border: 2.5px solid #FFFFFF;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.32);
    }
    .custom-pin i {
        transform: rotate(45deg);
        color: #FFFFFF;
        font-size: 15px;
    }
    .pin-otentik { background-color: #B88928; }
    .pin-umum { background-color: #8B1E2D; }
    .pin-alam { background-color: #115E38; }

    .pin-ab {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        color: #fff;
        font-weight: 800;
        font-size: 14px;
        border: 3px solid #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    }
    .pin-origin-a { background-color: #8B1E2D; }
    .pin-dest-b { background-color: #231815; }

    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        padding: 0;
        overflow: hidden;
    }
    .leaflet-popup-content {
        margin: 0;
        width: 280px !important;
    }
    .dest-list-item {
        background-color: var(--toba-surface);
        border: 1px solid var(--toba-border);
        border-radius: var(--radius-md);
        padding: 0.75rem;
    }
    .dest-list-item.active {
        border-color: var(--toba-primary);
        background-color: var(--toba-primary-soft);
    }
    .nominatim-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1060;
        max-height: 220px;
        overflow-y: auto;
        background: var(--toba-surface);
        border: 1px solid var(--toba-border);
        border-radius: var(--radius-sm);
        box-shadow: var(--shadow-float);
        display: none;
    }
    .nominatim-item {
        min-height: 44px;
        padding: 0.5rem 0.75rem;
        border-bottom: 1px solid var(--toba-border);
        font-size: 0.85rem;
        color: var(--toba-on-surface);
    }
    .nominatim-item:hover {
        background-color: var(--toba-surface-container);
    }
    .marker-cluster-small, .marker-cluster-medium, .marker-cluster-large {
        background-color: rgba(139, 30, 45, 0.25) !important;
    }
    .marker-cluster-small div, .marker-cluster-medium div, .marker-cluster-large div {
        background-color: #8B1E2D !important;
        color: #fff !important;
        font-weight: 700;
    }
    @media (min-width: 992px) {
        .peta-sidebar-card {
            height: calc(100dvh - 150px);
            min-height: 540px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-lg-4 py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-0">Peta Budaya &amp; Rute Kuliner Kaldera Toba</h1>
            <p class="small text-muted-toba mb-0">Telusuri kedai, titik panorama kaldera, dan hitung jarak rute antar lokasi.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" id="btnMyLocation" class="btn btn-subtle btn-sm">
                <i class="bi bi-crosshair text-maroon" aria-hidden="true"></i> GPS Saya (Titik A)
            </button>
            <button type="button" id="btnPickOriginMode" class="btn btn-subtle btn-sm">
                Pilih Titik A di Peta
            </button>
            <button type="button" id="btnPickDestMode" class="btn btn-subtle btn-sm">
                Pilih Titik B di Peta
            </button>
        </div>
    </div>

    <div class="row g-3">
        {{-- Sidebar Kiri --}}
        <div class="col-lg-4 col-xl-3 order-2 order-lg-1">
            <div class="surface-flat peta-sidebar-card p-3 d-flex flex-column">
                <div class="mb-2 position-relative">
                    <label for="mapSearchInput" class="visually-hidden">Cari kedai, hidangan, atau lokasi di peta</label>
                    <div class="d-flex gap-1">
                        <input type="text" id="mapSearchInput" value="{{ request('q') }}" class="form-control" placeholder="Cari kedai, hidangan, atau kecamatan...">
                        <button class="btn btn-subtle btn-icon-tap" type="button" id="btnClearSearch" aria-label="Bersihkan pencarian peta">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div id="nominatimResults" class="nominatim-dropdown mt-1" role="listbox" aria-label="Saran lokasi"></div>
                </div>

                <ul class="nav nav-pills nav-fill surface-warm p-1 mb-3 gap-1" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba active w-100" id="tab-daftar-btn" data-bs-toggle="pill" data-bs-target="#pane-daftar" type="button" role="tab" aria-controls="pane-daftar" aria-selected="true" style="min-height: 44px;">
                            Kedai (<span id="countDaftar">0</span>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba w-100" id="tab-rute-btn" data-bs-toggle="pill" data-bs-target="#pane-rute" type="button" role="tab" aria-controls="pane-rute" aria-selected="false" style="min-height: 44px;">
                            Rute A-B
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba w-100" id="tab-filter-btn" data-bs-toggle="pill" data-bs-target="#pane-filter" type="button" role="tab" aria-controls="pane-filter" aria-selected="false" style="min-height: 44px;">
                            Filter
                        </button>
                    </li>
                </ul>

                <div class="tab-content flex-grow-1 overflow-auto pe-1">
                    {{-- Pane 1: Daftar Kedai --}}
                    <div class="tab-pane fade show active" id="pane-daftar" role="tabpanel" aria-labelledby="tab-daftar-btn">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold" id="badgeTotalPin">Memuat data...</span>
                            <button type="button" id="btnFitAllPins" class="btn btn-subtle btn-sm">Lihat Semua</button>
                        </div>
                        <div id="sidebarDestList" class="d-flex flex-column gap-2"></div>
                    </div>

                    {{-- Pane 2: Rute A -> B --}}
                    <div class="tab-pane fade" id="pane-rute" role="tabpanel" aria-labelledby="tab-rute-btn">
                        <div class="surface-warm p-3 rounded-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-bold text-maroon">Pencari Rute A ke B</span>
                                <button type="button" id="btnSwapAB" class="btn btn-subtle btn-sm">Tukar A/B</button>
                            </div>

                            <div class="mb-2 position-relative">
                                <label for="inputOriginText" class="form-label">Titik Awal (A)</label>
                                <div class="d-flex gap-1">
                                    <input type="text" id="inputOriginText" class="form-control" placeholder="Alamat awal atau klik peta...">
                                    <button type="button" id="btnOriginGps" class="btn btn-subtle btn-icon-tap" aria-label="Gunakan GPS untuk titik awal">
                                        <i class="bi bi-crosshair" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" id="btnOriginPickMap" class="btn btn-subtle btn-icon-tap" aria-label="Pilih titik awal di peta">
                                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div id="originAutocomplete" class="nominatim-dropdown mt-1" role="listbox" aria-label="Saran titik awal"></div>
                            </div>

                            <div class="mb-3 position-relative">
                                <label for="inputDestText" class="form-label">Titik Tujuan (B)</label>
                                <div class="d-flex gap-1">
                                    <input type="text" id="inputDestText" class="form-control" placeholder="Nama kedai atau klik peta...">
                                    <button type="button" id="btnDestPickMap" class="btn btn-subtle btn-icon-tap" aria-label="Pilih titik tujuan di peta">
                                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div id="destAutocomplete" class="nominatim-dropdown mt-1" role="listbox" aria-label="Saran titik tujuan"></div>
                            </div>

                            <div class="mb-2">
                                <label for="routeProfileMode" class="form-label">Moda Kendaraan</label>
                                <select id="routeProfileMode" class="form-select">
                                    <option value="Mobil" data-osrm="driving">Mobil</option>
                                    <option value="Motor" data-osrm="driving">Motor</option>
                                    <option value="Kapal Feri & Darat" data-osrm="driving">Kapal Feri &amp; Darat</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" id="btnCalculateRouteAB" class="btn btn-maroon">Tampilkan Rute</button>
                                <button type="button" id="btnClearRouteAB" class="btn btn-subtle btn-sm">Bersihkan Rute</button>
                            </div>
                        </div>

                        <div id="routeFeedbackAlert" class="alert alert-warning py-2 px-3 small rounded-3 d-none" role="status"></div>

                        <div id="routeResultBox" class="d-none">
                            <div class="surface-flat p-3 mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge-halal-murni">Rute Ditemukan</span>
                                    <a href="https://www.google.com/maps" id="linkOpenGoogleMapsAB" target="_blank" rel="noopener" class="small fw-bold">
                                        Buka Google Maps
                                    </a>
                                </div>
                                <div class="row g-2 text-center">
                                    <div class="col-6">
                                        <div class="surface-warm p-2 rounded-3">
                                            <span class="small text-muted-toba d-block">Jarak</span>
                                            <strong id="resDistanceKm">-</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="surface-warm p-2 rounded-3">
                                            <span class="small text-muted-toba d-block">Waktu</span>
                                            <strong id="resDurationMin">-</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h2 class="h6 mb-2">Petunjuk Arah Jalan</h2>
                            <div id="routeStepsContainer" class="surface-flat overflow-auto" style="max-height: 220px;"></div>
                        </div>
                    </div>

                    {{-- Pane 3: Filter --}}
                    <div class="tab-pane fade" id="pane-filter" role="tabpanel" aria-labelledby="tab-filter-btn">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold">Kriteria Tampilan Peta</span>
                            <button type="button" id="btnResetMap" class="btn btn-subtle btn-sm">Reset</button>
                        </div>

                        <div class="surface-warm p-3 rounded-3 mb-3 d-flex flex-column gap-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="mapOtentik" {{ request()->boolean('otentik') ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="mapOtentik">Hanya Otentik Batak</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="mapBuka">
                                <label class="form-check-label small fw-semibold" for="mapBuka">Sedang Buka Sekarang</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="mapShowAlam" checked>
                                <label class="form-check-label small fw-semibold" for="mapShowAlam">Tampilkan Wisata Alam</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="mapHalal" class="form-label">Klasifikasi Halal</label>
                            <select id="mapHalal" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="halal" {{ request('status_halal') === 'halal' ? 'selected' : '' }}>100% Halal</option>
                                <option value="halal_friendly" {{ request('status_halal') === 'halal_friendly' ? 'selected' : '' }}>Halal-Friendly</option>
                                <option value="non_halal" {{ request('status_halal') === 'non_halal' ? 'selected' : '' }}>Non-Halal (Adat)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="mapWilayah" class="form-label">Wilayah / Kecamatan</label>
                            <select id="mapWilayah" class="form-select">
                                <option value="">Semua Wilayah Danau Toba</option>
                                @foreach($wilayahs as $w)
                                    <option value="{{ $w->id }}">{{ $w->nama_kecamatan }} ({{ $w->kabupaten }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <span class="form-label d-block">Kategori Kuliner</span>
                            <div class="d-flex flex-column gap-1" style="max-height: 140px; overflow-y: auto;">
                                @foreach($kategoris as $kat)
                                    <div class="form-check small">
                                        <input class="form-check-input map-kategori" type="checkbox" value="{{ $kat->id }}" id="kat_{{ $kat->id }}"
                                               {{ request('kategori_id') == $kat->id ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kat_{{ $kat->id }}">{{ $kat->nama }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <label for="mapRadius">Radius dari Titik A</label>
                                <span id="radiusLabel">Semua</span>
                            </div>
                            <input type="range" class="form-range" id="mapRadius" min="0" max="30" step="5" value="0">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <label for="mapHarga">Harga Maksimal</label>
                                <span id="hargaLabel">Rp 150.000</span>
                            </div>
                            <input type="range" class="form-range" id="mapHarga" min="15000" max="150000" step="5000" value="150000">
                        </div>

                        <button type="button" id="btnTerapkanFilter" class="btn btn-maroon w-100">Terapkan Filter</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Area Peta Kanan (Tanpa Floating Overlay Menumpuk di Layar Ponsel) --}}
        <div class="col-lg-8 col-xl-9 order-1 order-lg-2">
            <div id="routeInfoPanel" class="surface-flat p-3 mb-2 d-none" role="region" aria-label="Ringkasan rute aktif">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small">
                        <strong>Rute Aktif:</strong>
                        <span id="floatOriginName">-</span> menuju <strong id="routeTargetName">-</strong>
                        | Jarak: <strong id="routeDist">-</strong> | Estimasi: <strong id="routeTime">-</strong>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" id="btnOpenStepsTab" class="btn btn-maroon btn-sm">Panduan Jalan</button>
                        <a href="https://www.google.com/maps" id="routeExternalGmaps" target="_blank" rel="noopener" class="btn btn-outline-maroon btn-sm">Google Maps</a>
                        <button type="button" id="btnCloseRoute" class="btn btn-subtle btn-icon-tap" aria-label="Tutup panel rute">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="mapToba" class="map-canvas-box" aria-label="Peta interaktif kuliner Danau Toba"></div>

            <div class="surface-flat p-2 px-3 mt-2 d-flex flex-wrap align-items-center gap-3 small">
                <span><i class="bi bi-circle-fill" aria-hidden="true" style="color: #B88928;"></i> Kedai Otentik Batak</span>
                <span><i class="bi bi-circle-fill" aria-hidden="true" style="color: #8B1E2D;"></i> Kedai Kuliner</span>
                <span><i class="bi bi-circle-fill" aria-hidden="true" style="color: #115E38;"></i> Wisata Alam Kaldera</span>
                <span><strong>Pin A:</strong> Titik Awal</span>
                <span><strong>Pin B:</strong> Titik Tujuan</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const defaultCenter = [2.4800, 98.9000];
    const map = L.map('mapToba', { zoomControl: true }).setView(defaultCenter, 10);

    const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    });
    const openTopo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        maxZoom: 17,
        attribution: '&copy; OpenTopoMap'
    });
    const esriHybridGroup = L.layerGroup([
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 18 }),
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', { maxZoom: 19, pane: 'shadowPane' })
    ]);

    const clusterGroup = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 42 });
    const alamLayer = L.layerGroup();
    const routeLayer = L.layerGroup().addTo(map);
    let radiusCircle = null;

    osmStandard.addTo(map);
    clusterGroup.addTo(map);
    alamLayer.addTo(map);

    L.control.layers(
        {
            "Peta Jalan (OSM)": osmStandard,
            "Satelit + Nama Jalan": esriHybridGroup,
            "Topografi Kaldera": openTopo
        },
        {
            "Pin Kedai Kuliner": clusterGroup,
            "Wisata Alam Kaldera": alamLayer
        },
        { position: 'topright', collapsed: true }
    ).addTo(map);

    let originPoint = null;
    let destPoint = null;
    let originMarker = null;
    let destMarker = null;
    let pickMode = null;
    let cachedLocalPlaces = [];
    let currentBounds = [];

    function createABIcon(letter, cls) {
        return L.divIcon({
            className: '',
            html: `<div class="pin-ab ${cls}">${letter}</div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -17]
        });
    }

    function createCustomIcon(type) {
        let cls = 'pin-umum';
        let icon = 'bi-shop';
        if (type === 'otentik') { cls = 'pin-otentik'; icon = 'bi-award-fill'; }
        if (type === 'alam') { cls = 'pin-alam'; icon = 'bi-tree-fill'; }
        return L.divIcon({
            className: '',
            html: `<div class="custom-pin ${cls}"><i class="bi ${icon}" aria-hidden="true"></i></div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -36]
        });
    }

    function updateRadiusCircle() {
        if (radiusCircle) map.removeLayer(radiusCircle);
        const radKm = parseFloat(document.getElementById('mapRadius').value);
        if (radKm > 0 && originPoint) {
            radiusCircle = L.circle([originPoint.lat, originPoint.lng], {
                radius: radKm * 1000,
                color: '#8B1E2D',
                weight: 1.5,
                dashArray: '6, 6',
                fillColor: '#8B1E2D',
                fillOpacity: 0.08
            }).addTo(map);
        }
    }

    window.setOriginPoint = function (lat, lng, labelName = null, autoRoute = true) {
        originPoint = { lat: parseFloat(lat), lng: parseFloat(lng), name: labelName || `${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}` };
        document.getElementById('inputOriginText').value = originPoint.name;

        if (originMarker) map.removeLayer(originMarker);
        originMarker = L.marker([originPoint.lat, originPoint.lng], { icon: createABIcon('A', 'pin-origin-a'), draggable: true }).addTo(map);
        originMarker.on('dragend', e => window.setOriginPoint(e.target.getLatLng().lat, e.target.getLatLng().lng, null, true));
        originMarker.bindPopup(`<div class="p-2"><strong>Titik Awal (A): ${originPoint.name}</strong></div>`);

        updateRadiusCircle();
        loadMarkers();
        if (autoRoute && destPoint) calculateAndDrawRoute();
    };

    window.setDestinationPoint = function (lat, lng, labelName = null, autoRoute = true) {
        destPoint = { lat: parseFloat(lat), lng: parseFloat(lng), name: labelName || `${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}` };
        document.getElementById('inputDestText').value = destPoint.name;

        if (destMarker) map.removeLayer(destMarker);
        destMarker = L.marker([destPoint.lat, destPoint.lng], { icon: createABIcon('B', 'pin-dest-b'), draggable: true }).addTo(map);
        destMarker.on('dragend', e => window.setDestinationPoint(e.target.getLatLng().lat, e.target.getLatLng().lng, null, true));
        destMarker.bindPopup(`<div class="p-2"><strong>Tujuan (B): ${destPoint.name}</strong></div>`);

        if (autoRoute && originPoint) calculateAndDrawRoute();
    };

    const btnPickOrigin = document.getElementById('btnPickOriginMode');
    const btnPickDest = document.getElementById('btnPickDestMode');

    function setMapPickMode(mode) {
        pickMode = (pickMode === mode) ? null : mode;
        btnPickOrigin.classList.remove('btn-maroon');
        btnPickOrigin.classList.add('btn-subtle');
        btnPickDest.classList.remove('btn-maroon');
        btnPickDest.classList.add('btn-subtle');
        document.getElementById('mapToba').style.cursor = '';

        if (pickMode === 'origin') {
            btnPickOrigin.classList.remove('btn-subtle');
            btnPickOrigin.classList.add('btn-maroon');
            document.getElementById('mapToba').style.cursor = 'crosshair';
        } else if (pickMode === 'dest') {
            btnPickDest.classList.remove('btn-subtle');
            btnPickDest.classList.add('btn-maroon');
            document.getElementById('mapToba').style.cursor = 'crosshair';
        }
    }

    btnPickOrigin.addEventListener('click', () => setMapPickMode('origin'));
    btnPickDest.addEventListener('click', () => setMapPickMode('dest'));
    document.getElementById('btnOriginPickMap').addEventListener('click', () => setMapPickMode('origin'));
    document.getElementById('btnDestPickMap').addEventListener('click', () => setMapPickMode('dest'));

    map.on('click', function (e) {
        if (pickMode === 'origin') {
            setMapPickMode(null);
            window.setOriginPoint(e.latlng.lat, e.latlng.lng, null, true);
        } else if (pickMode === 'dest') {
            setMapPickMode(null);
            window.setDestinationPoint(e.latlng.lat, e.latlng.lng, null, true);
        }
    });

    function useGpsAsOrigin() {
        if (!navigator.geolocation) {
            showRouteFeedback('Browser tidak mendukung geolokasi. Klik langsung di peta atau ketik titik awal.', 'warning');
            return;
        }
        navigator.geolocation.getCurrentPosition(pos => {
            map.flyTo([pos.coords.latitude, pos.coords.longitude], 13);
            window.setOriginPoint(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Saya', true);
        }, () => {
            showRouteFeedback('Izin GPS tidak aktif. Silakan klik tombol Pilih Titik A lalu klik peta.', 'warning');
        });
    }

    document.getElementById('btnMyLocation').addEventListener('click', useGpsAsOrigin);
    document.getElementById('btnOriginGps').addEventListener('click', useGpsAsOrigin);

    document.getElementById('btnSwapAB').addEventListener('click', function () {
        if (!originPoint && !destPoint) return;
        const tempOrigin = originPoint ? { ...originPoint } : null;
        const tempDest = destPoint ? { ...destPoint } : null;
        if (tempDest) window.setOriginPoint(tempDest.lat, tempDest.lng, tempDest.name, false);
        if (tempOrigin) window.setDestinationPoint(tempOrigin.lat, tempOrigin.lng, tempOrigin.name, false);
        if (originPoint && destPoint) calculateAndDrawRoute();
    });

    const routeFeedbackEl = document.getElementById('routeFeedbackAlert');
    function showRouteFeedback(message, type = 'warning') {
        if (!routeFeedbackEl) return;
        if (!message) {
            routeFeedbackEl.classList.add('d-none');
            routeFeedbackEl.textContent = '';
            return;
        }
        routeFeedbackEl.className = `alert alert-${type} py-2 px-3 small rounded-3`;
        routeFeedbackEl.textContent = message;
    }

    function calculateAndDrawRoute() {
        bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-rute-btn')).show();
        if (!originPoint) window.setOriginPoint(2.3338, 99.0664, 'Pusat Kota Balige', false);
        if (!destPoint) {
            showRouteFeedback('Pilih titik tujuan (B) dari daftar kedai atau peta.', 'warning');
            return;
        }

        const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${originPoint.lng},${originPoint.lat};${destPoint.lng},${destPoint.lat}?overview=full&geometries=geojson&steps=true`;
        const gmapsDirUrl = `https://www.google.com/maps/dir/?api=1&origin=${originPoint.lat},${originPoint.lng}&destination=${destPoint.lat},${destPoint.lng}`;
        showRouteFeedback('Menghitung rute perjalanan...', 'info');

        fetch(osrmUrl)
            .then(r => { if (!r.ok) throw new Error(); return r.json(); })
            .then(res => {
                routeLayer.clearLayers();
                if (res.routes && res.routes.length > 0) {
                    showRouteFeedback('');
                    const route = res.routes[0];
                    const distKm = (route.distance / 1000).toFixed(1) + ' km';
                    const durMin = Math.max(1, Math.round(route.duration / 60)) + ' menit';

                    L.geoJSON(route.geometry, { style: { color: '#ffffff', weight: 8, opacity: 0.9 } }).addTo(routeLayer);
                    const geoLine = L.geoJSON(route.geometry, { style: { color: '#8B1E2D', weight: 5, opacity: 0.95 } }).addTo(routeLayer);
                    map.fitBounds(geoLine.getBounds(), { padding: [45, 45] });

                    document.getElementById('floatOriginName').textContent = originPoint.name;
                    document.getElementById('routeTargetName').textContent = destPoint.name;
                    document.getElementById('routeDist').textContent = distKm;
                    document.getElementById('routeTime').textContent = durMin;
                    document.getElementById('routeExternalGmaps').href = gmapsDirUrl;
                    document.getElementById('routeInfoPanel').classList.remove('d-none');

                    document.getElementById('resDistanceKm').textContent = distKm;
                    document.getElementById('resDurationMin').textContent = durMin;
                    document.getElementById('linkOpenGoogleMapsAB').href = gmapsDirUrl;
                    document.getElementById('routeResultBox').classList.remove('d-none');

                    const stepsBox = document.getElementById('routeStepsContainer');
                    const steps = route.legs?.[0]?.steps || [];
                    stepsBox.innerHTML = steps.length
                        ? steps.map((st, idx) => {
                            const dText = st.distance >= 1000 ? (st.distance / 1000).toFixed(1) + ' km' : Math.round(st.distance) + ' m';
                            const loc = st.maneuver?.location || [originPoint.lng, originPoint.lat];
                            return `<button type="button" class="btn btn-subtle btn-sm w-100 justify-content-between text-start border-0 border-bottom rounded-0 step-item" data-lat="${loc[1]}" data-lng="${loc[0]}"><span>${idx + 1}. Ikuti jalur ${st.name ? 'ke ' + st.name : ''}</span><span>${dText}</span></button>`;
                        }).join('')
                        : '<div class="p-2 small">Ikuti jalur biru pada peta.</div>';

                    stepsBox.querySelectorAll('.step-item').forEach(el => {
                        el.addEventListener('click', function () {
                            map.flyTo([parseFloat(this.dataset.lat), parseFloat(this.dataset.lng)], 16);
                        });
                    });
                } else {
                    showRouteFeedback('Rute jalan darat tidak ditemukan antara dua titik tersebut.', 'danger');
                }
            })
            .catch(() => {
                routeLayer.clearLayers();
                const fallbackLine = L.polyline([[originPoint.lat, originPoint.lng], [destPoint.lat, destPoint.lng]], { color: '#8B1E2D', weight: 4, dashArray: '8, 8' }).addTo(routeLayer);
                map.fitBounds(fallbackLine.getBounds(), { padding: [45, 45] });
                showRouteFeedback('Layanan OSRM tidak terjangkau saat ini. Garis estimasi ditampilkan; buka Google Maps untuk navigasi penuh.', 'warning');
            });
    }

    window.drawRouteTo = function (destLat, destLng, destName) {
        window.setDestinationPoint(destLat, destLng, destName, false);
        calculateAndDrawRoute();
    };

    window.setAsOriginFromPopup = function (origLat, origLng, origName) {
        window.setOriginPoint(origLat, origLng, origName, true);
        bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-rute-btn')).show();
    };

    function clearRouteAll() {
        routeLayer.clearLayers();
        if (originMarker) { map.removeLayer(originMarker); originMarker = null; }
        if (destMarker) { map.removeLayer(destMarker); destMarker = null; }
        originPoint = null;
        destPoint = null;
        document.getElementById('inputOriginText').value = '';
        document.getElementById('inputDestText').value = '';
        document.getElementById('routeInfoPanel').classList.add('d-none');
        document.getElementById('routeResultBox').classList.add('d-none');
        showRouteFeedback('');
        updateRadiusCircle();
    }

    document.getElementById('btnCalculateRouteAB').addEventListener('click', calculateAndDrawRoute);
    document.getElementById('btnCloseRoute').addEventListener('click', clearRouteAll);
    document.getElementById('btnClearRouteAB').addEventListener('click', clearRouteAll);
    document.getElementById('btnOpenStepsTab').addEventListener('click', () => {
        bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-rute-btn')).show();
    });

    function attachAutocomplete(inputEl, dropdownEl, onSelect) {
        let timer = null;
        inputEl.addEventListener('input', function () {
            clearTimeout(timer);
            const q = this.value.trim();
            if (q.length < 2) { dropdownEl.style.display = 'none'; return; }
            timer = setTimeout(() => {
                const qLower = q.toLowerCase();
                const localMatches = cachedLocalPlaces.filter(i => i.name.toLowerCase().includes(qLower) || (i.sub && i.sub.toLowerCase().includes(qLower))).slice(0, 5);
                if (localMatches.length > 0) {
                    dropdownEl.innerHTML = localMatches.map(i => `<button type="button" class="nominatim-item w-100 text-start border-0 bg-transparent" role="option" data-lat="${i.lat}" data-lng="${i.lng}" data-name="${i.name}"><strong>${i.name}</strong> <span class="text-muted-toba">(${i.sub})</span></button>`).join('');
                    dropdownEl.style.display = 'block';
                    dropdownEl.querySelectorAll('.nominatim-item').forEach(btn => {
                        btn.addEventListener('click', function () {
                            dropdownEl.style.display = 'none';
                            onSelect(parseFloat(this.dataset.lat), parseFloat(this.dataset.lng), this.dataset.name);
                        });
                    });
                } else {
                    dropdownEl.style.display = 'none';
                }
            }, 220);
        });
        document.addEventListener('click', e => {
            if (!inputEl.contains(e.target) && !dropdownEl.contains(e.target)) dropdownEl.style.display = 'none';
        });
    }

    attachAutocomplete(document.getElementById('inputOriginText'), document.getElementById('originAutocomplete'), (lat, lng, name) => {
        map.flyTo([lat, lng], 14);
        window.setOriginPoint(lat, lng, name, true);
    });
    attachAutocomplete(document.getElementById('inputDestText'), document.getElementById('destAutocomplete'), (lat, lng, name) => {
        map.flyTo([lat, lng], 14);
        window.setDestinationPoint(lat, lng, name, true);
    });

    const searchInput = document.getElementById('mapSearchInput');
    let searchTimer = null;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadMarkers, 300);
    });
    document.getElementById('btnClearSearch').addEventListener('click', function () {
        searchInput.value = '';
        loadMarkers();
    });

    const radiusSlider = document.getElementById('mapRadius');
    const radiusLabel = document.getElementById('radiusLabel');
    radiusSlider.addEventListener('input', () => {
        radiusLabel.textContent = radiusSlider.value == 0 ? 'Semua' : radiusSlider.value + ' km';
        updateRadiusCircle();
    });

    const hargaSlider = document.getElementById('mapHarga');
    const hargaLabel = document.getElementById('hargaLabel');
    hargaSlider.addEventListener('input', () => {
        hargaLabel.textContent = 'Rp ' + Number(hargaSlider.value).toLocaleString('id-ID');
    });

    function loadMarkers() {
        const params = new URLSearchParams();
        const q = searchInput.value.trim();
        if (q) params.append('q', q);
        if (document.getElementById('mapOtentik').checked) params.append('otentik', '1');
        if (document.getElementById('mapBuka').checked) params.append('buka_sekarang', '1');
        const halal = document.getElementById('mapHalal').value;
        if (halal) params.append('status_halal', halal);
        const wil = document.getElementById('mapWilayah').value;
        if (wil) params.append('wilayah_id', wil);
        const kats = Array.from(document.querySelectorAll('.map-kategori:checked')).map(el => el.value);
        if (kats.length) params.append('kategori', kats.join(','));
        params.append('harga_max', hargaSlider.value);
        if (originPoint) {
            params.append('lat', originPoint.lat);
            params.append('lng', originPoint.lng);
            if (radiusSlider.value > 0) params.append('radius', radiusSlider.value);
        }

        const listContainer = document.getElementById('sidebarDestList');
        document.getElementById('badgeTotalPin').textContent = 'Memuat kedai...';
        listContainer.innerHTML = '<div class="text-center py-4 small text-muted-toba">Memuat daftar kedai Danau Toba...</div>';

        fetch(`{{ route('peta.data') }}?${params.toString()}`)
            .then(r => { if (!r.ok) throw new Error(); return r.json(); })
            .then(res => {
                clusterGroup.clearLayers();
                alamLayer.clearLayers();
                currentBounds = [];
                cachedLocalPlaces = [];
                document.getElementById('badgeTotalPin').textContent = `${res.total} kedai`;
                document.getElementById('countDaftar').textContent = res.total;
                listContainer.innerHTML = '';

                if (res.data.length === 0) {
                    listContainer.innerHTML = '<div class="surface-warm p-3 text-center small">Tidak ada kedai sesuai filter.<br><button type="button" class="btn btn-maroon btn-sm mt-2" onclick="document.getElementById(\'btnResetMap\').click()">Reset Filter</button></div>';
                }

                const escapeHtml = (str) => String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');

                res.data.forEach(item => {
                    currentBounds.push([item.latitude, item.longitude]);
                    cachedLocalPlaces.push({ name: item.nama, sub: item.kabupaten, lat: item.latitude, lng: item.longitude });

                    const turisStr = item.rating_wisatawan !== null ? `${item.rating_wisatawan}/5` : 'Belum diulas';
                    const lokalStr = item.rating_lokal !== null ? `${item.rating_lokal}/5` : 'Belum diulas';
                    const cardSkor = item.skor_berbobot !== null ? `${item.skor_berbobot}/5` : 'Baru';

                    const popupNode = document.createElement('div');
                    popupNode.className = 'p-3';
                    popupNode.innerHTML = `
                        <div class="d-flex flex-wrap gap-1 mb-1">
                            ${item.is_otentik_batak ? '<span class="badge-otentik">Otentik Batak</span>' : ''}
                            <span class="${escapeHtml(item.badge_halal_class)}">${escapeHtml(item.badge_halal_short)}</span>
                        </div>
                        <h2 class="h6 mb-1">${escapeHtml(item.nama)}</h2>
                        <p class="small mb-1">${escapeHtml(item.alamat)} (${escapeHtml(item.kecamatan)})</p>
                        ${item.kabar_lapangan ? `<p class="small fw-semibold mb-1">Kabar: ${escapeHtml(item.kabar_lapangan)}</p>` : ''}
                        <p class="small mb-2">Lokal: <strong>${lokalStr}</strong> | Wisatawan: <strong>${turisStr}</strong></p>
                        <div class="d-flex gap-1 mb-1">
                            <button type="button" class="btn btn-maroon btn-sm flex-grow-1 js-popup-route">Rute ke Sini</button>
                            <button type="button" class="btn btn-subtle btn-sm js-popup-origin">Titik A</button>
                        </div>
                        <a href="${escapeHtml(item.url_detail)}" class="btn btn-outline-maroon btn-sm w-100">Detail Kedai &amp; Menu</a>`;

                    popupNode.querySelector('.js-popup-route').addEventListener('click', () => {
                        window.drawRouteTo(item.latitude, item.longitude, item.nama);
                    });
                    popupNode.querySelector('.js-popup-origin').addEventListener('click', () => {
                        window.setAsOriginFromPopup(item.latitude, item.longitude, item.nama);
                    });

                    const marker = L.marker([item.latitude, item.longitude], {
                        icon: createCustomIcon(item.is_otentik_batak ? 'otentik' : 'umum')
                    }).bindPopup(popupNode);
                    clusterGroup.addLayer(marker);

                    const cardEl = document.createElement('div');
                    cardEl.className = 'dest-list-item';
                    cardEl.innerHTML = `
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <span class="${escapeHtml(item.badge_halal_class)}">${escapeHtml(item.badge_halal_short)}</span>
                            <span class="badge-otentik">${cardSkor}</span>
                        </div>
                        <button type="button" class="btn btn-link p-0 text-start fw-bold text-decoration-none w-100 js-focus-pin" style="color: var(--toba-on-surface); min-height: 44px; justify-content: flex-start;">
                            ${escapeHtml(item.nama)}
                        </button>
                        <p class="small text-muted-toba mb-2">${escapeHtml(item.alamat)}, ${escapeHtml(item.kabupaten)}</p>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-subtle btn-sm flex-grow-1 js-rute-item">Rute</button>
                            <a href="${escapeHtml(item.url_detail)}" class="btn btn-maroon btn-sm flex-grow-1">Detail</a>
                        </div>`;

                    cardEl.querySelector('.js-focus-pin').addEventListener('click', () => {
                        document.querySelectorAll('.dest-list-item').forEach(e => e.classList.remove('active'));
                        cardEl.classList.add('active');
                        clusterGroup.zoomToShowLayer(marker, () => {
                            map.flyTo([item.latitude, item.longitude], 15);
                            marker.openPopup();
                        });
                    });
                    cardEl.querySelector('.js-rute-item').addEventListener('click', () => {
                        window.drawRouteTo(item.latitude, item.longitude, item.nama);
                    });

                    listContainer.appendChild(cardEl);
                });

                if (document.getElementById('mapShowAlam').checked && res.wisata_alam) {
                    res.wisata_alam.forEach(wa => {
                        cachedLocalPlaces.push({ name: wa.nama, sub: 'Wisata Alam', lat: wa.latitude, lng: wa.longitude });
                        const waPopup = document.createElement('div');
                        waPopup.className = 'p-3';
                        waPopup.innerHTML = `<h2 class="h6 mb-1">${escapeHtml(wa.nama)}</h2><p class="small mb-2">${escapeHtml(wa.deskripsi || 'Panorama Danau Toba')}</p><button type="button" class="btn btn-maroon btn-sm w-100 js-wa-route">Rute ke Sini</button>`;
                        waPopup.querySelector('.js-wa-route').addEventListener('click', () => {
                            window.drawRouteTo(wa.latitude, wa.longitude, wa.nama);
                        });
                        L.marker([wa.latitude, wa.longitude], { icon: createCustomIcon('alam') }).bindPopup(waPopup).addTo(alamLayer);
                    });
                }
            })
            .catch(() => {
                document.getElementById('badgeTotalPin').textContent = 'Gagal memuat';
                listContainer.innerHTML = '<div class="surface-warm p-3 text-center small text-danger">Gagal memuat data peta.<br><button type="button" class="btn btn-maroon btn-sm mt-2" id="btnRetryPins">Coba Lagi</button></div>';
                document.getElementById('btnRetryPins')?.addEventListener('click', loadMarkers);
            });
    }

    document.getElementById('btnFitAllPins').addEventListener('click', () => {
        if (currentBounds.length) map.fitBounds(currentBounds, { padding: [40, 40] });
        else map.setView(defaultCenter, 10);
    });
    document.getElementById('mapShowAlam').addEventListener('change', loadMarkers);
    document.getElementById('btnTerapkanFilter').addEventListener('click', () => {
        loadMarkers();
        bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-daftar-btn')).show();
    });
    document.getElementById('btnResetMap').addEventListener('click', () => {
        document.getElementById('mapOtentik').checked = false;
        document.getElementById('mapBuka').checked = false;
        document.getElementById('mapShowAlam').checked = true;
        document.getElementById('mapHalal').value = '';
        document.getElementById('mapWilayah').value = '';
        searchInput.value = '';
        document.querySelectorAll('.map-kategori').forEach(c => c.checked = false);
        radiusSlider.value = 0; radiusLabel.textContent = 'Semua';
        hargaSlider.value = 150000; hargaLabel.textContent = 'Rp 150.000';
        clearRouteAll();
        map.setView(defaultCenter, 10);
        loadMarkers();
    });

    loadMarkers();
});
</script>
@endpush