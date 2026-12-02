@extends('layouts.app')

@section('title', $itinerary->judul . ' | Rencana Rute & Kalkulator Biaya Toba Kuliner')

@section('content')
@php
    $isOwner = $isOwner ?? (auth()->check() && (int) $itinerary->user_id === (int) auth()->id());
    $kulinerCount = $itinerary->items->whereNotNull('destinasi_id')->count();
    $alamCount = $itinerary->items->whereNotNull('wisata_alam_id')->count();
    $totalHari = max(1, (int) $itinerary->items->max('hari'));
    $orangDefault = max(1, (int) ($itinerary->jumlah_orang ?? 2));
@endphp

<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <a href="{{ route('itinerary.index') }}" class="small fw-semibold text-decoration-none">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Daftar Rencana
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                <h1 class="mb-0">{{ $itinerary->judul }}</h1>
                <span class="badge-otentik text-uppercase">{{ $itinerary->status }}</span>
            </div>
            <p class="small text-muted-toba mt-1 mb-0">
                Disusun oleh <strong>{{ $itinerary->user->nama ?? 'Komunitas' }}</strong>
                | {{ $itinerary->tanggal_kunjungan ? \Carbon\Carbon::parse($itinerary->tanggal_kunjungan)->translatedFormat('d M Y') : 'Fleksibel' }}
                | {{ $itinerary->moda ?? 'Mobil' }} | {{ $totalHari }} Hari | {{ $kulinerCount }} Kedai &amp; {{ $alamCount }} Wisata Alam
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if($isOwner)
                <button type="button" class="btn btn-outline-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditRencana">Edit</button>
                <button type="button" class="btn btn-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKuliner">+ Kedai</button>
                <button type="button" class="btn btn-subtle btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAlam">+ Wisata Alam</button>
            @endif
            @auth
                <form action="{{ route('itinerary.duplicate', $itinerary->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-subtle btn-sm">Salin Rencana</button>
                </form>
            @endauth
            <button type="button" class="btn btn-subtle btn-icon-tap" id="btnCopyDetailUrl" data-url="{{ route('itinerary.show', $itinerary->id) }}" aria-label="Salin tautan rencana">
                <i class="bi bi-share" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    {{-- Kalkulator Estimasi Biaya Makan Rombongan --}}
    <div class="surface-flat p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-5">
                <h2 class="h5 mb-1">Kalkulator Biaya Makan Rombongan</h2>
                <p class="small text-muted-toba mb-0">
                    Berdasarkan kisaran harga menu tiap kedai pada rute ini:
                    Rp {{ number_format($biayaPerOrangMin, 0, ',', '.') }} - Rp {{ number_format($biayaPerOrangMax, 0, ',', '.') }} per orang.
                </p>
            </div>
            <div class="col-sm-5 col-lg-3">
                <label for="calcOrangInput" class="form-label">Jumlah Anggota Rombongan</label>
                <input type="number" id="calcOrangInput" class="form-control" min="1" max="50" value="{{ $orangDefault }}">
            </div>
            <div class="col-sm-7 col-lg-4">
                <div class="surface-warm p-3 rounded-3">
                    <span class="small text-muted-toba d-block">Perkiraan Total Anggaran Kuliner:</span>
                    <strong class="h5 text-maroon mb-0" id="calcTotalDisplay">
                        Rp {{ number_format($biayaPerOrangMin * $orangDefault, 0, ',', '.') }} - Rp {{ number_format($biayaPerOrangMax * $orangDefault, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-5">
            <div class="surface-warm p-3 rounded-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-maroon">Titik Awal (A): <span id="originTitleLabel">{{ $originData['nama'] }}</span></span>
                    <button type="button" id="btnUseLiveGps" class="btn btn-outline-maroon btn-sm">GPS Saya</button>
                </div>
                <div class="d-flex gap-2 mb-2">
                    <label for="originSearchInput" class="visually-hidden">Cari lokasi awal</label>
                    <input type="text" id="originSearchInput" value="{{ $originData['nama'] }}" class="form-control" placeholder="Ketik lokasi awal...">
                    <button type="button" id="btnSearchOriginApi" class="btn btn-maroon">Hitung Rute</button>
                </div>
                <span class="small text-muted-toba">
                    Koordinat A: <strong id="originCoordText">{{ number_format($originData['lat'], 4) }}, {{ number_format($originData['lng'], 4) }}</strong>
                    | <span id="originSaveStatus">Pin A dapat digeser pada peta</span>
                </span>
            </div>

            <div class="surface-flat p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Titik Persinggahan ({{ $itinerary->items->count() }})</h2>
                    @if($isOwner)
                        <div class="d-flex gap-1">
                            @foreach(['draf' => 'Draf', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $stKey => $stText)
                                <form action="{{ route('itinerary.status', $itinerary->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $stKey }}">
                                    <button type="submit" class="btn btn-sm {{ $itinerary->status === $stKey ? 'btn-maroon' : 'btn-subtle' }}">{{ $stText }}</button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>

                @forelse($itinerary->items as $idx => $item)
                    @php
                        $isKuliner = !is_null($item->destinasi_id);
                        $tempat = $isKuliner ? $item->destinasi : $item->wisataAlam;
                    @endphp
                    <div class="surface-warm p-3 rounded-3 mb-2">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge-otentik mb-1">Hari {{ $item->hari }} | {{ $isKuliner ? 'Kuliner' : 'Wisata Alam' }}</span>
                                <h3 class="h6 mb-1">{{ $idx + 1 }}. {{ $tempat->nama ?? 'Lokasi' }}</h3>
                                <p class="small text-muted-toba mb-1">
                                    {{ $tempat->wilayah->nama_kecamatan ?? '' }}, {{ $tempat->wilayah->kabupaten ?? '' }}
                                </p>
                                @if($item->catatan)
                                    <p class="small fst-italic mb-2">"{{ $item->catatan }}"</p>
                                @endif
                                @if($tempat && $tempat->latitude && $tempat->longitude)
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" class="btn btn-subtle btn-sm btn-focus-stop" data-lat="{{ $tempat->latitude }}" data-lng="{{ $tempat->longitude }}" data-idx="{{ $idx }}">Fokus</button>
                                        <button type="button" class="btn btn-outline-maroon btn-sm btn-route-single" data-lat="{{ $tempat->latitude }}" data-lng="{{ $tempat->longitude }}" data-nama="{{ $tempat->nama }}">Rute Langsung</button>
                                    </div>
                                @endif
                            </div>

                            @if($isOwner)
                                <div class="d-flex gap-1">
                                    @if($idx > 0)
                                        <form action="{{ route('itinerary.stop.urutan', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="arah" value="naik">
                                            <button type="submit" class="btn btn-subtle btn-icon-tap" aria-label="Geser naik {{ $tempat->nama ?? '' }}">
                                                <i class="bi bi-chevron-up" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($idx < $itinerary->items->count() - 1)
                                        <form action="{{ route('itinerary.stop.urutan', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="arah" value="turun">
                                            <button type="submit" class="btn btn-subtle btn-icon-tap" aria-label="Geser turun {{ $tempat->nama ?? '' }}">
                                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('itinerary.stop.hapus', $item->id) }}" method="POST" onsubmit="return confirm('Hapus persinggahan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-subtle btn-icon-tap text-danger" aria-label="Hapus {{ $tempat->nama ?? '' }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="small text-muted-toba mb-0">Belum ada titik persinggahan.</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-7">
            <div class="surface-flat p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <h2 class="h5 mb-0">Peta Rute Multi-Persinggahan</h2>
                        <span class="small text-muted-toba" id="routeActiveLabel">Menghitung rute perjalanan...</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span id="itineraryRouteStats" class="badge-otentik d-none">
                            <span id="itinTotalKm">-</span> | <span id="itinTotalMin">-</span>
                        </span>
                        <button type="button" id="btnResetFullRoute" class="btn btn-subtle btn-sm">Semua Stop</button>
                        <a href="#" id="btnExternalGmapsRoute" target="_blank" rel="noopener noreferrer" class="btn btn-maroon btn-sm">Google Maps</a>
                    </div>
                </div>

                <div id="itineraryMap" class="map-canvas-box mb-3" style="height: 430px;" aria-label="Peta rute rencana {{ $itinerary->judul }}"></div>

                <div class="surface-warm p-3 rounded-3">
                    <div id="routeSegmentsList" class="d-flex flex-column gap-2 mb-2 small"></div>
                    <div id="routeTurnSteps" class="surface-flat p-2 px-3 small overflow-auto" style="max-height: 170px;">
                        Memuat petunjuk rute jalan raya...
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Forum Tips & Saran Warga Lokal pada Rencana Kunjungan --}}
    <section class="surface-flat p-3 p-md-4">
        <h2 class="h4 mb-1">Tips &amp; Masukan Komunitas pada Rencana Ini</h2>
        <p class="small text-muted-toba mb-3">Warga lokal dan penjelajah lain dapat memberi saran waktu terbaik, rute alternatif feri, atau rekomendasi menu tambahan.</p>

        @auth
            <form action="{{ route('itinerary.komentar', $itinerary->id) }}" method="POST" class="d-flex flex-column flex-sm-row gap-2 mb-4">
                @csrf
                <label for="itinKomentarInput" class="visually-hidden">Tulis tips perjalanan</label>
                <input type="text" id="itinKomentarInput" name="komentar" class="form-control" required
                       placeholder="Contoh: Jika melintasi Balige pada hari Jumat, singgah ke Pasar Onan sebelum jam 10:00.">
                <button type="submit" class="btn btn-maroon flex-shrink-0">Kirim Tips</button>
            </form>
        @endauth

        <div class="d-flex flex-column gap-2">
            @forelse($itinerary->komentars as $kom)
                <div class="surface-warm p-3 rounded-3 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong>{{ $kom->user->nama ?? 'Anggota Komunitas' }}</strong>
                        <span class="text-muted-toba">{{ $kom->created_at?->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0">{{ $kom->komentar }}</p>
                </div>
            @empty
                <p class="small text-muted-toba mb-0">Belum ada catatan tips dari komunitas pada rencana perjalanan ini.</p>
            @endforelse
        </div>
    </section>
</div>

@if($isOwner)
<div class="modal fade" id="modalEditRencana" tabindex="-1" aria-labelledby="modalEditRencanaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('itinerary.update', $itinerary->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h2 class="modal-title h5" id="modalEditRencanaLabel">Edit Rencana</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editItinJudul" class="form-label">Judul Rencana</label>
                    <input type="text" id="editItinJudul" name="judul" value="{{ $itinerary->judul }}" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="editItinTanggal" class="form-label">Tanggal</label>
                        <input type="date" id="editItinTanggal" name="tanggal_kunjungan" value="{{ $itinerary->tanggal_kunjungan }}" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="editItinOrang" class="form-label">Jumlah Orang</label>
                        <input type="number" id="editItinOrang" name="jumlah_orang" value="{{ $orangDefault }}" min="1" max="50" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="editItinModa" class="form-label">Moda</label>
                        <select id="editItinModa" name="moda" class="form-select">
                            <option value="Mobil" {{ $itinerary->moda === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                            <option value="Motor" {{ $itinerary->moda === 'Motor' ? 'selected' : '' }}>Motor</option>
                            <option value="Kapal Feri & Darat" {{ $itinerary->moda === 'Kapal Feri & Darat' ? 'selected' : '' }}>Kapal Feri &amp; Darat</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="editItinStatus" class="form-label">Status</label>
                        <select id="editItinStatus" name="status" class="form-select">
                            <option value="draf" {{ $itinerary->status === 'draf' ? 'selected' : '' }}>Draf</option>
                            <option value="aktif" {{ $itinerary->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ $itinerary->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="editItinPublik" name="is_publik" value="1" {{ $itinerary->is_publik ? 'checked' : '' }}>
                    <label class="form-check-label small" for="editItinPublik">Tampilkan secara publik agar komunitas dapat berbagi tips</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalTambahKuliner" tabindex="-1" aria-labelledby="modalTambahKulinerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('itinerary.stop', $itinerary->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="modalTambahKulinerLabel">Tambah Persinggahan Kuliner</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="addKulinerSelect" class="form-label">Pilih Kedai</label>
                    <select id="addKulinerSelect" name="destinasi_id" class="form-select" required>
                        @foreach($destinasiList as $d)
                            <option value="{{ $d->id }}">{{ $d->nama }} ({{ $d->wilayah->kabupaten ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="addKulinerHari" class="form-label">Hari Ke-</label>
                        <input type="number" id="addKulinerHari" name="hari" value="1" min="1" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="addKulinerWaktu" class="form-label">Waktu Tiba</label>
                        <input type="time" id="addKulinerWaktu" name="waktu_tiba" value="12:00" class="form-control">
                    </div>
                </div>
                <label for="addKulinerCatatan" class="form-label">Catatan</label>
                <input type="text" id="addKulinerCatatan" name="catatan" class="form-control" placeholder="Contoh: Makan siang Arsik">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Tambahkan Kedai</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalTambahAlam" tabindex="-1" aria-labelledby="modalTambahAlamLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('itinerary.stop', $itinerary->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="modalTambahAlamLabel">Tambah Persinggahan Wisata Alam</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="addAlamSelect" class="form-label">Pilih Wisata Alam</label>
                    <select id="addAlamSelect" name="wisata_alam_id" class="form-select" required>
                        @foreach($wisataAlamList as $wa)
                            <option value="{{ $wa->id }}">{{ $wa->nama }} ({{ $wa->wilayah->kabupaten ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="addAlamHari" class="form-label">Hari Ke-</label>
                        <input type="number" id="addAlamHari" name="hari" value="1" min="1" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="addAlamWaktu" class="form-label">Waktu Singgah</label>
                        <input type="time" id="addAlamWaktu" name="waktu_tiba" value="14:30" class="form-control">
                    </div>
                </div>
                <label for="addAlamCatatan" class="form-label">Catatan</label>
                <input type="text" id="addAlamCatatan" name="catatan" class="form-control" placeholder="Contoh: Singgah foto panorama">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Tambahkan Wisata Alam</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const orangInput = document.getElementById('calcOrangInput');
    const calcDisplay = document.getElementById('calcTotalDisplay');
    const perMin = {{ (int) $biayaPerOrangMin }};
    const perMax = {{ (int) $biayaPerOrangMax }};
    orangInput?.addEventListener('input', function () {
        const n = Math.max(1, parseInt(this.value || '1', 10));
        calcDisplay.textContent = 'Rp ' + (perMin * n).toLocaleString('id-ID') + ' - Rp ' + (perMax * n).toLocaleString('id-ID');
    });

    document.getElementById('btnCopyDetailUrl')?.addEventListener('click', function () {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(this.dataset.url).catch(() => {});
    });

    const isOwner = @json($isOwner);
    const saveOriginUrl = @json(route('itinerary.posisi-awal', $itinerary->id));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let currentOrigin = @json($originData);
    const stops = @json($stopsData);

    const map = L.map('itineraryMap').setView([currentOrigin.lat, currentOrigin.lng], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
    const routeLayerGroup = L.layerGroup().addTo(map);
    const stopMarkers = [];
    let originMarker = null;

    function createCirclePin(label, bgColor, size = 32) {
        return L.divIcon({
            className: '',
            html: `<div style="width:${size}px;height:${size}px;border-radius:50%;background:${bgColor};color:#fff;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;border:3px solid #fff;">${label}</div>`,
            iconSize: [size, size],
            iconAnchor: [size / 2, size / 2]
        });
    }

    stops.forEach((s, idx) => {
        const bgColor = s.tipe === 'Kuliner' ? '#8B1E2D' : '#115E38';
        const marker = L.marker([s.lat, s.lng], { icon: createCirclePin(idx + 1, bgColor, 32) })
            .addTo(map)
            .bindPopup(`<div class="p-2"><strong>#${idx + 1} ${s.nama}</strong><br><small>${s.wilayah}</small></div>`);
        stopMarkers.push(marker);
    });

    function persistOriginToServer(lat, lng, nama) {
        if (!isOwner) return;
        const statusEl = document.getElementById('originSaveStatus');
        fetch(saveOriginUrl, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ asal_nama: nama, asal_lat: lat, asal_lng: lng })
        })
        .then(r => { if (!r.ok) throw new Error(); return r.json(); })
        .then(() => { if (statusEl) statusEl.textContent = 'Posisi awal tersimpan'; })
        .catch(() => { if (statusEl) statusEl.textContent = 'Gagal menyimpan posisi awal'; });
    }

    function updateOriginMarker(lat, lng, label, saveToDb = false) {
        currentOrigin = { lat: parseFloat(lat), lng: parseFloat(lng), nama: label || currentOrigin.nama };
        document.getElementById('originTitleLabel').textContent = currentOrigin.nama;
        document.getElementById('originSearchInput').value = currentOrigin.nama;
        document.getElementById('originCoordText').textContent = `${currentOrigin.lat.toFixed(4)}, ${currentOrigin.lng.toFixed(4)}`;

        if (originMarker) map.removeLayer(originMarker);
        originMarker = L.marker([currentOrigin.lat, currentOrigin.lng], { icon: createCirclePin('A', '#231815', 34), draggable: true }).addTo(map);
        originMarker.on('dragend', e => {
            const p = e.target.getLatLng();
            updateOriginMarker(p.lat, p.lng, `Titik (${p.lat.toFixed(4)}, ${p.lng.toFixed(4)})`, true);
            calculateAndDrawOsrmRoute();
        });
        if (saveToDb) persistOriginToServer(currentOrigin.lat, currentOrigin.lng, currentOrigin.nama);
    }

    function calculateAndDrawOsrmRoute(customStops = null) {
        const activeStops = customStops || stops;
        routeLayerGroup.clearLayers();
        const routeLabelEl = document.getElementById('routeActiveLabel');
        const segmentsEl = document.getElementById('routeSegmentsList');
        const stepsEl = document.getElementById('routeTurnSteps');
        const gmapsBtn = document.getElementById('btnExternalGmapsRoute');

        if (!activeStops.length) {
            map.setView([currentOrigin.lat, currentOrigin.lng], 12);
            if (routeLabelEl) routeLabelEl.textContent = 'Tambahkan kedai untuk melihat rute.';
            if (stepsEl) stepsEl.textContent = 'Belum ada titik persinggahan.';
            return;
        }

        const lastStop = activeStops[activeStops.length - 1];
        if (gmapsBtn) {
            gmapsBtn.href = `https://www.google.com/maps/dir/?api=1&origin=${currentOrigin.lat},${currentOrigin.lng}&destination=${lastStop.lat},${lastStop.lng}`;
        }

        const allWaypoints = [{ nama: currentOrigin.nama, lat: currentOrigin.lat, lng: currentOrigin.lng }, ...activeStops];
        const coordStr = allWaypoints.map(pt => `${pt.lng},${pt.lat}`).join(';');
        if (routeLabelEl) routeLabelEl.textContent = `Rute: ${currentOrigin.nama} -> ${activeStops.map(s => s.nama).join(' -> ')}`;

        fetch(`https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson&steps=true`)
            .then(r => { if (!r.ok) throw new Error(); return r.json(); })
            .then(res => {
                if (res.routes && res.routes.length > 0) {
                    const route = res.routes[0];
                    const roadLine = L.geoJSON(route.geometry, { style: { color: '#8B1E2D', weight: 5, opacity: 0.92 } }).addTo(routeLayerGroup);
                    map.fitBounds(roadLine.getBounds(), { padding: [40, 40] });
                    document.getElementById('itinTotalKm').textContent = (route.distance / 1000).toFixed(1) + ' km';
                    document.getElementById('itinTotalMin').textContent = Math.max(1, Math.round(route.duration / 60)) + ' menit';
                    document.getElementById('itineraryRouteStats').classList.remove('d-none');

                    const legs = route.legs || [];
                    segmentsEl.innerHTML = legs.map((leg, i) => {
                        const fromName = i === 0 ? currentOrigin.nama : activeStops[i - 1].nama;
                        const toName = activeStops[i].nama;
                        return `<div class="surface-flat p-2">${fromName} -> ${toName}: <strong>${(leg.distance / 1000).toFixed(1)} km</strong> (${Math.max(1, Math.round(leg.duration / 60))} menit)</div>`;
                    }).join('');

                    const allSteps = [];
                    legs.forEach((leg, lIdx) => {
                        allSteps.push(`<div class="fw-bold text-maroon mt-1">Menuju #${lIdx + 1}: ${activeStops[lIdx]?.nama || ''}</div>`);
                        (leg.steps || []).forEach((s, sIdx) => {
                            allSteps.push(`<div class="py-1 border-bottom">${sIdx + 1}. Ikuti jalur ${s.name ? 'melalui ' + s.name : ''} (${Math.round(s.distance)} m)</div>`);
                        });
                    });
                    stepsEl.innerHTML = allSteps.join('');
                } else {
                    throw new Error();
                }
            })
            .catch(() => {
                const polyline = L.polyline(allWaypoints.map(pt => [pt.lat, pt.lng]), { color: '#8B1E2D', weight: 4, dashArray: '8, 8' }).addTo(routeLayerGroup);
                map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
                stepsEl.textContent = 'Layanan OSRM tidak dapat dijangkau. Ditampilkan garis estimasi; buka Google Maps untuk navigasi penuh.';
            });
    }

    updateOriginMarker(currentOrigin.lat, currentOrigin.lng, currentOrigin.nama, false);
    calculateAndDrawOsrmRoute();

    map.on('click', e => {
        updateOriginMarker(e.latlng.lat, e.latlng.lng, `Titik (${e.latlng.lat.toFixed(4)}, ${e.latlng.lng.toFixed(4)})`, true);
        calculateAndDrawOsrmRoute();
    });

    document.getElementById('btnUseLiveGps')?.addEventListener('click', () => {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(pos => {
            updateOriginMarker(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Saya', true);
            calculateAndDrawOsrmRoute();
        });
    });

    document.getElementById('btnSearchOriginApi')?.addEventListener('click', () => {
        const q = document.getElementById('originSearchInput')?.value?.trim();
        if (!q) { calculateAndDrawOsrmRoute(); return; }
        fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(q + ' Sumatera Utara')}&limit=1`)
            .then(r => r.json())
            .then(res => {
                if (res && res.length) {
                    updateOriginMarker(parseFloat(res[0].lat), parseFloat(res[0].lon), res[0].display_name.split(',').slice(0, 2).join(','), true);
                    calculateAndDrawOsrmRoute();
                }
            });
    });

    document.querySelectorAll('.btn-focus-stop').forEach(btn => {
        btn.addEventListener('click', function () {
            map.setView([parseFloat(this.dataset.lat), parseFloat(this.dataset.lng)], 15);
            stopMarkers[parseInt(this.dataset.idx, 10)]?.openPopup();
        });
    });

    document.querySelectorAll('.btn-route-single').forEach(btn => {
        btn.addEventListener('click', function () {
            calculateAndDrawOsrmRoute([{ nama: this.dataset.nama, lat: parseFloat(this.dataset.lat), lng: parseFloat(this.dataset.lng) }]);
        });
    });

    document.getElementById('btnResetFullRoute')?.addEventListener('click', () => calculateAndDrawOsrmRoute(stops));
});
</script>
@endpush