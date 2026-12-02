@extends('layouts.app')

@section('title', 'Peta Sebaran Spasial | Konsol Dewan Kurator')

@push('styles')
<style>
    .pin-admin {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        border: 2px solid #FFFFFF;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.35);
    }
    .pin-admin i {
        transform: rotate(45deg);
        color: #FFFFFF;
        font-size: 14px;
    }
    .pin-status-disetujui { background-color: #115E38; }
    .pin-status-otentik { background-color: #B88928; }
    .pin-status-menunggu { background-color: #8B1E2D; }
    .pin-status-ditolak { background-color: #7A1624; }
</style>
@endpush

@section('content')
<div class="container py-4">
    @include('partials.admin-nav')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-0">Peta Sebaran &amp; Kurasi Spasial Kaldera Toba</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge-otentik">Otentik: {{ $rekapStatus['otentik'] }}</span>
            <span class="badge-halal-murni">Disetujui: {{ $rekapStatus['disetujui'] }}</span>
            <span class="badge-halal-ramah">Menunggu: {{ $rekapStatus['menunggu'] }}</span>
            <span class="badge-non-halal">Ditolak: {{ $rekapStatus['ditolak'] }}</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-3">
            <div class="surface-flat p-3 h-100">
                <h2 class="h6 mb-3">Filter Kurasi Spasial</h2>
                <div class="mb-3">
                    <label for="adminFilterStatus" class="form-label">Status Verifikasi</label>
                    <select id="adminFilterStatus" class="form-select">
                        <option value="">Semua Status ({{ count($destinasis) }})</option>
                        <option value="disetujui">Disetujui ({{ $rekapStatus['disetujui'] }})</option>
                        <option value="menunggu">Menunggu ({{ $rekapStatus['menunggu'] }})</option>
                        <option value="ditolak">Ditolak ({{ $rekapStatus['ditolak'] }})</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="adminFilterWilayah" class="form-label">Wilayah Kecamatan</label>
                    <select id="adminFilterWilayah" class="form-select">
                        <option value="">Semua Wilayah</option>
                        @foreach($wilayahs as $w)
                            <option value="{{ $w->id }}">{{ $w->nama_kecamatan }}, {{ $w->kabupaten }} ({{ $w->destinasi_count }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-check form-switch mb-3 small">
                    <input class="form-check-input" type="checkbox" id="adminOnlyOtentik">
                    <label class="form-check-label fw-semibold" for="adminOnlyOtentik">Hanya Otentik Batak</label>
                </div>

                <div id="adminMapEmptyNotice" class="alert alert-warning small py-2 px-3 d-none mb-3" role="status">
                    Tidak ada titik kedai yang cocok dengan filter saat ini.
                </div>

                <hr>
                <h3 class="h6 mb-2">Kepadatan per Kecamatan</h3>
                <div class="d-flex flex-column gap-2 overflow-auto" style="max-height: 290px;">
                    @forelse($wilayahs as $w)
                        <div class="surface-warm p-2 rounded-3 d-flex justify-content-between align-items-center small">
                            <div>
                                <strong class="d-block">{{ $w->nama_kecamatan }}</strong>
                                <span class="text-muted-toba">{{ $w->kabupaten }}</span>
                            </div>
                            <span class="badge-otentik">{{ $w->destinasi_count }}</span>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada data wilayah.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="surface-flat p-2">
                <div id="adminMap" class="map-canvas-box" aria-label="Peta sebaran kedai Kaldera Toba"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const allDestinasi = @json($destinasis);
    const wisataAlams = @json($wisataAlams);
    const emptyNoticeEl = document.getElementById('adminMapEmptyNotice');

    const map = L.map('adminMap').setView([2.6845, 98.8756], 10);
    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
    const clusterLayer = L.markerClusterGroup({ maxClusterRadius: 38 }).addTo(map);
    const alamLayer = L.layerGroup().addTo(map);

    L.control.layers(
        { "Peta Jalan (OSM)": osm },
        { "Cluster Kedai Komunitas": clusterLayer, "Titik Wisata Alam": alamLayer }
    ).addTo(map);

    wisataAlams.forEach(wa => {
        L.circleMarker([parseFloat(wa.latitude), parseFloat(wa.longitude)], {
            radius: 6, fillColor: '#115E38', color: '#fff', weight: 2, fillOpacity: 0.9
        }).bindPopup(`<strong>${wa.nama}</strong><br><small>Wisata Alam</small>`).addTo(alamLayer);
    });

    function createAdminPin(item) {
        let cls = 'pin-status-disetujui';
        let ic = 'bi-check-lg';
        if (item.status_verifikasi === 'menunggu') { cls = 'pin-status-menunggu'; ic = 'bi-hourglass-split'; }
        else if (item.status_verifikasi === 'ditolak') { cls = 'pin-status-ditolak'; ic = 'bi-x-lg'; }
        else if (item.is_otentik_batak) { cls = 'pin-status-otentik'; ic = 'bi-award-fill'; }

        return L.divIcon({
            className: '',
            html: `<div class="pin-admin ${cls}"><i class="bi ${ic}"></i></div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 34],
            popupAnchor: [0, -34]
        });
    }

    function renderAdminPins() {
        clusterLayer.clearLayers();
        const st = document.getElementById('adminFilterStatus').value;
        const wil = document.getElementById('adminFilterWilayah').value;
        const onlyOt = document.getElementById('adminOnlyOtentik').checked;
        const bounds = [];

        allDestinasi.forEach(d => {
            if (st && d.status_verifikasi !== st) return;
            if (wil && String(d.wilayah_id) !== String(wil)) return;
            if (onlyOt && !d.is_otentik_batak) return;

            const lat = parseFloat(d.latitude);
            const lng = parseFloat(d.longitude);
            bounds.push([lat, lng]);

            const marker = L.marker([lat, lng], { icon: createAdminPin(d) }).bindPopup(`
                <div class="p-2">
                    <span class="badge-otentik mb-1">${d.status_verifikasi.toUpperCase()}</span>
                    <h6 class="fw-bold mb-1">${d.nama}</h6>
                    <small class="d-block mb-2">${d.alamat || ''}</small>
                    <div class="d-flex gap-1">
                        <a href="/destinasi/${d.id}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-subtle flex-grow-1">Publik</a>
                        <a href="/admin/verifikasi/${d.id}" class="btn btn-sm btn-maroon flex-grow-1">Kurasi</a>
                    </div>
                </div>
            `);
            clusterLayer.addLayer(marker);
        });

        if (bounds.length > 0) {
            emptyNoticeEl?.classList.add('d-none');
            map.fitBounds(bounds, { padding: [40, 40] });
        } else {
            emptyNoticeEl?.classList.remove('d-none');
        }
    }

    document.getElementById('adminFilterStatus').addEventListener('change', renderAdminPins);
    document.getElementById('adminFilterWilayah').addEventListener('change', renderAdminPins);
    document.getElementById('adminOnlyOtentik').addEventListener('change', renderAdminPins);

    renderAdminPins();
});
</script>
@endpush
