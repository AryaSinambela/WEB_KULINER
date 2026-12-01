@extends('layouts.app')

@section('title', $itinerary->judul . ' — Navigasi Rute Rasa Toba')

@section('content')
@php
    $isOwner = $isOwner ?? (auth()->check() && (int) $itinerary->user_id === (int) auth()->id());
    $statusClass = match($itinerary->status) {
        'aktif'   => 'bg-success text-white',
        'draf'    => 'bg-warning text-dark',
        'selesai' => 'bg-secondary text-white',
        default   => 'bg-success text-white',
    };
    $kulinerCount = $itinerary->items->whereNotNull('destinasi_id')->count();
    $alamCount    = $itinerary->items->whereNotNull('wisata_alam_id')->count();
    $totalHari    = max(1, (int) $itinerary->items->max('hari'));

    if (!isset($originData)) {
        $originData = [
            'nama' => $itinerary->asal_nama ?: 'Pusat Kota & Pasar Onan Balige',
            'lat'  => (float) ($itinerary->asal_lat ?: 2.3338000),
            'lng'  => (float) ($itinerary->asal_lng ?: 99.0664000),
        ];
    }

    if (!isset($stopsData)) {
        $stopsData = [];
        foreach ($itinerary->items as $it) {
            $t = $it->destinasi ?? $it->wisataAlam;
            if ($t && $t->latitude && $t->longitude) {
                $stopsData[] = [
                    'id'      => $it->id,
                    'nama'    => $t->nama,
                    'lat'     => (float) $t->latitude,
                    'lng'     => (float) $t->longitude,
                    'tipe'    => $it->destinasi_id ? 'Kuliner' : 'Wisata Alam',
                    'wilayah' => ($t->wilayah->nama_kecamatan ?? '') . ', ' . ($t->wilayah->kabupaten ?? ''),
                    'hari'    => (int) $it->hari,
                    'waktu'   => $it->waktu_tiba ? substr($it->waktu_tiba, 0, 5) . ' WIB' : 'Fleksibel',
                    'catatan' => $it->catatan ?? '',
                ];
            }
        }
    }
@endphp
<div class="container py-4">
    <!-- Header Rencana Kunjungan -->
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
        <div>
            <a href="{{ route('itinerary.index') }}" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Rencana Kunjungan
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <h1 class="h3 fw-bold mb-0">{{ $itinerary->judul }}</h1>
                <span class="badge {{ $statusClass }} text-uppercase">{{ $itinerary->status }}</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mt-1">
                <span><i class="bi bi-calendar-event me-1"></i> {{ $itinerary->tanggal_kunjungan ? \Carbon\Carbon::parse($itinerary->tanggal_kunjungan)->translatedFormat('d M Y') : 'Tanggal fleksibel' }}</span>
                <span>•</span>
                <span><i class="bi bi-truck-front me-1"></i> Moda: <strong>{{ $itinerary->moda ?? 'Mobil' }}</strong></span>
                <span>•</span>
                <span><i class="bi bi-clock-history me-1"></i> Durasi: <strong>{{ $totalHari }} Hari</strong></span>
                <span>•</span>
                <span><strong class="text-danger">{{ $kulinerCount }} Kuliner</strong> &amp; <strong class="text-success">{{ $alamCount }} Wisata Alam</strong></span>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if($isOwner)
                <button class="btn btn-toba-outlined btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalEditRencana">
                    <i class="bi bi-pencil-square me-1"></i> Edit Rencana
                </button>
                <button class="btn btn-toba-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahKuliner">
                    <i class="bi bi-shop me-1"></i> + Toko Kuliner
                </button>
                <button class="btn btn-toba-secondary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahAlam">
                    <i class="bi bi-tree-fill text-success me-1"></i> + Wisata Alam
                </button>
            @endif

            @auth
                <form action="{{ route('itinerary.duplicate', $itinerary) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-toba-secondary btn-sm px-3">
                        <i class="bi bi-copy me-1"></i> {{ $isOwner ? 'Duplikat' : 'Salin ke Rencana Saya' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-toba-primary btn-sm px-3">
                    <i class="bi bi-copy me-1"></i> Masuk &amp; Gunakan Rencana Ini
                </a>
            @endauth

            <button type="button" class="btn btn-light border btn-sm px-3" onclick="window.print()" title="Cetak Rencana Kunjungan">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
            <button type="button" class="btn btn-light border btn-sm px-3" id="btnCopyDetailUrl" data-url="{{ route('itinerary.show', $itinerary) }}" title="Bagikan Tautan">
                <i class="bi bi-share"></i>
            </button>
        </div>
    </div>

    @if($isOwner)
    <!-- Modal Edit Rencana Kunjungan -->
    <div class="modal fade" id="modalEditRencana" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('itinerary.update', $itinerary) }}" method="POST" class="modal-content rounded-4 border-0">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Rencana Kunjungan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Rencana Perjalanan *</label>
                        <input type="text" name="judul" value="{{ $itinerary->judul }}" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tanggal Kunjungan</label>
                            <input type="date" name="tanggal_kunjungan" value="{{ $itinerary->tanggal_kunjungan }}" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Moda Kendaraan</label>
                            <select name="moda" class="form-select">
                                <option value="Mobil" {{ $itinerary->moda === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="Motor" {{ $itinerary->moda === 'Motor' ? 'selected' : '' }}>Motor</option>
                                <option value="Kapal Feri & Darat" {{ $itinerary->moda === 'Kapal Feri & Darat' ? 'selected' : '' }}>Kapal Feri &amp; Darat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Status Rencana</label>
                        <select name="status" class="form-select">
                            <option value="draf" {{ $itinerary->status === 'draf' ? 'selected' : '' }}>Draf</option>
                            <option value="aktif" {{ $itinerary->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ $itinerary->status === 'selesai' ? 'selected' : '' }}>Selesai Dikunjungi</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-toba-primary w-100">Simpan Perubahan Rencana</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="row g-4">
        <!-- Kolom Kiri: Posisi Sekarang (A) & Urutan Tempat Persinggahan (B) -->
        <div class="col-lg-5">
            <!-- KARTU POSISI SEKARANG / TITIK KEBERANGKATAN (TITIK AWAL A) -->
            <div class="card-toba p-3 mb-3 border" style="background-color: #f4f8ff; border-color: #b6d4fe !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-circle bg-primary d-inline-flex align-items-center justify-content-center"
                              style="width: 30px; height: 30px; font-size: 13px;">
                            A
                        </span>
                        <div>
                            <small class="fw-bold text-uppercase text-primary d-block" style="font-size: 10px;">POSISI SEKARANG / TITIK AWAL (A)</small>
                            <strong class="small text-dark" id="originTitleLabel">{{ $originData['nama'] }}</strong>
                        </div>
                    </div>
                    <button type="button" id="btnUseLiveGps" class="btn btn-primary btn-sm rounded-pill py-1 px-3" style="font-size: 11.5px;">
                        <i class="bi bi-crosshair me-1"></i> Posisi GPS Sekarang
                    </button>
                </div>

                <!-- Cari Lokasi API -->
                <div class="mb-2">
                    <div class="input-group input-group-sm">
                        <input type="text" id="originSearchInput" value="{{ $originData['nama'] }}" class="form-control" placeholder="Ketik lokasi Anda sekarang lalu klik Rute API...">
                        <button type="button" id="btnSearchOriginApi" class="btn btn-toba-primary">
                            <i class="bi bi-sign-turn-right-fill me-1"></i> Buka Rute API
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center small text-muted" style="font-size: 11px;">
                    <span><i class="bi bi-geo-fill text-primary me-1"></i> Koordinat A: <strong id="originCoordText">{{ number_format($originData['lat'], 4) }}, {{ number_format($originData['lng'], 4) }}</strong></span>
                    <span class="text-primary" id="originSaveStatus"><i class="bi bi-hand-index-thumb me-1"></i> Pin biru (A) bisa digeser di peta</span>
                </div>
            </div>

            <!-- KARTU DAFTAR TEMPAT PERSINGGAHAN TUJUAN (B) -->
            <div class="card-toba p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Tujuan Tempat Persinggahan ({{ $itinerary->items->count() }} Titik)</h6>
                    @if($isOwner)
                        <div class="btn-group btn-group-sm">
                            @foreach(['draf' => 'Draf', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $stKey => $stText)
                                <form action="{{ route('itinerary.status', $itinerary) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $stKey }}">
                                    <button type="submit" class="btn btn-sm {{ $itinerary->status === $stKey ? 'btn-toba-primary' : 'btn-toba-secondary' }} py-1 px-2" style="font-size: 11px;">
                                        {{ $stText }}
                                    </button>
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
                    <div class="p-3 rounded-4 border mb-3" style="background-color: var(--toba-neutral);">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="d-flex gap-3">
                                <span class="badge rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                                      style="width: 32px; height: 32px; background-color: {{ $isKuliner ? 'var(--toba-primary)' : '#198754' }};">
                                    {{ $idx + 1 }}
                                </span>
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge {{ $isKuliner ? 'bg-danger' : 'bg-success' }}" style="font-size: 10px;">
                                            <i class="bi {{ $isKuliner ? 'bi-shop' : 'bi-tree-fill' }} me-1"></i>
                                            {{ $isKuliner ? 'TOKO KULINER' : 'WISATA ALAM' }}
                                        </span>
                                        <small class="text-muted fw-semibold">
                                            Hari {{ $item->hari }} • {{ $item->waktu_tiba ? substr($item->waktu_tiba, 0, 5) . ' WIB' : 'Waktu Fleksibel' }}
                                        </small>
                                    </div>

                                    <h6 class="fw-bold mb-1">
                                        @if($isKuliner && $tempat)
                                            <a href="{{ route('destinasi.show', $tempat) }}" class="text-decoration-none text-dark">
                                                {{ $tempat->nama }} <i class="bi bi-box-arrow-up-right small text-muted" style="font-size: 11px;"></i>
                                            </a>
                                        @else
                                            {{ $tempat->nama ?? 'Lokasi' }}
                                        @endif
                                    </h6>

                                    <small class="text-muted d-block">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                        {{ $tempat->wilayah->nama_kecamatan ?? '' }}, {{ $tempat->wilayah->kabupaten ?? '' }}
                                    </small>

                                    @if($item->catatan)
                                        <small class="text-dark fst-italic d-block mt-1 p-1 px-2 bg-white rounded-2 border">
                                            <i class="bi bi-chat-left-quote text-maroon me-1"></i> "{{ $item->catatan }}"
                                        </small>
                                    @endif

                                    @if($tempat && $tempat->latitude && $tempat->longitude)
                                        <div class="mt-2 d-flex flex-wrap gap-1">
                                            <button type="button" class="btn btn-sm btn-light border py-0 px-2 btn-focus-stop"
                                                    data-lat="{{ $tempat->latitude }}"
                                                    data-lng="{{ $tempat->longitude }}"
                                                    data-idx="{{ $idx }}"
                                                    style="font-size: 11px;">
                                                <i class="bi bi-crosshair2 text-danger me-1"></i> Fokus Pin
                                            </button>
                                            <button type="button" class="btn btn-sm btn-toba-secondary py-0 px-2 btn-route-single"
                                                    data-lat="{{ $tempat->latitude }}"
                                                    data-lng="{{ $tempat->longitude }}"
                                                    data-nama="{{ $tempat->nama }}"
                                                    style="font-size: 11px;">
                                                <i class="bi bi-sign-turn-right-fill text-maroon me-1"></i> Rute A → Persinggahan Ini
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if($isOwner)
                                <div class="d-flex align-items-center gap-1">
                                    @if($idx > 0)
                                        <form action="{{ route('itinerary.stop.urutan', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="arah" value="naik">
                                            <button type="submit" class="btn btn-sm btn-light border py-0 px-1" title="Geser Naik">
                                                <i class="bi bi-chevron-up"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($idx < $itinerary->items->count() - 1)
                                        <form action="{{ route('itinerary.stop.urutan', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="arah" value="turun">
                                            <button type="submit" class="btn btn-sm btn-light border py-0 px-1" title="Geser Turun">
                                                <i class="bi bi-chevron-down"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('itinerary.stop.hapus', $item) }}" method="POST" onsubmit="return confirm('Hapus titik persinggahan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 ms-1" title="Hapus Stop">
                                            <i class="bi bi-x-circle-fill fs-6"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada tempat persinggahan. Tambahkan destinasi kuliner atau titik wisata alam menggunakan tombol <strong>+ Toko Kuliner</strong> atau <strong>+ Wisata Alam</strong> di atas.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Peta Lintasan Interaktif & Panduan Rute OSRM API -->
        <div class="col-lg-7">
            <div class="card-toba p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-sign-turn-right-fill text-danger me-1"></i>
                            Peta Navigasi Rute API (Posisi Sekarang A → Persinggahan)
                        </h6>
                        <small class="text-muted" id="routeActiveLabel">Menghitung rute jalan raya OSRM API...</small>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div id="itineraryRouteStats" class="d-none small">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 me-1">
                                <i class="bi bi-rulers me-1"></i> <span id="itinTotalKm">-</span>
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                <i class="bi bi-stopwatch me-1"></i> <span id="itinTotalMin">-</span>
                            </span>
                        </div>
                        <button type="button" id="btnResetFullRoute" class="btn btn-toba-secondary btn-sm py-1 px-2" style="font-size: 11.5px;">
                            <i class="bi bi-arrow-repeat me-1"></i> Rute Semua Stop
                        </button>
                        <a href="#" id="btnExternalGmapsRoute" target="_blank" class="btn btn-toba-primary btn-sm py-1 px-2" style="font-size: 11.5px;">
                            <i class="bi bi-google me-1"></i> Buka Google Maps
                        </a>
                    </div>
                </div>

                <!-- Peta Leaflet Interaktif -->
                <div id="itineraryMap" style="height: 450px; border-radius: 12px;" class="border mb-3"></div>

                <!-- Ringkasan Segmen & Panduan Arah Jalan Raya dari OSRM Route API -->
                <div id="routeApiResultPanel" class="p-3 rounded-4 border" style="background-color: var(--toba-neutral);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="small text-dark">
                            <i class="bi bi-compass text-maroon me-1"></i> Rincian Segmen &amp; Panduan Jalan Raya (OSRM Route API)
                        </strong>
                        <span class="badge bg-success" style="font-size: 10px;">LIVE ROUTE API</span>
                    </div>

                    <!-- Segmen Perjalanan (A -> Stop 1 -> Stop 2) -->
                    <div id="routeSegmentsList" class="d-flex flex-column gap-2 mb-2 small"></div>

                    <!-- Langkah Belokan Jalan (Turn-by-turn steps) -->
                    <div id="routeTurnSteps" class="small bg-white p-2 px-3 rounded-3 border" style="max-height: 170px; overflow-y: auto;">
                        <span class="text-muted">Memuat panduan arah jalan dari posisi keberangkatan...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($isOwner)
<!-- Modal Tambah Destinasi Kuliner -->
<div class="modal fade" id="modalTambahKuliner" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('itinerary.stop', $itinerary) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Persinggahan Kuliner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Destinasi Kuliner *</label>
                    <select name="destinasi_id" class="form-select" required>
                        @foreach($destinasiList as $d)
                            <option value="{{ $d->id }}">{{ $d->nama }} ({{ $d->wilayah->kabupaten ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Hari Ke-</label>
                        <input type="number" name="hari" value="1" min="1" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Waktu Tiba</label>
                        <input type="time" name="waktu_tiba" value="12:00" class="form-control">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Catatan</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: Makan siang arsik ikan mas">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-toba-primary w-100">Simpan &amp; Perbarui Rute API</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Screen 13: Tambah Persinggahan Wisata Alam -->
<div class="modal fade" id="modalTambahAlam" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('itinerary.stop', $itinerary) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Persinggahan Wisata Alam</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Titik Wisata Alam Kaldera Toba *</label>
                    <select name="wisata_alam_id" class="form-select" required>
                        @foreach($wisataAlamList as $wa)
                            <option value="{{ $wa->id }}">{{ $wa->nama }} ({{ $wa->wilayah->kabupaten ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Hari Ke-</label>
                        <input type="number" name="hari" value="1" min="1" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Waktu Singgah</label>
                        <input type="time" name="waktu_tiba" value="14:30" class="form-control">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Catatan Singgah</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: Istirahat & foto panorama setelah makan">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-toba-primary w-100">Simpan &amp; Perbarui Rute API</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Salin URL Rencana
    const copyBtn = document.getElementById('btnCopyDetailUrl');
    copyBtn?.addEventListener('click', function () {
        navigator.clipboard.writeText(this.dataset.url).then(() => {
            const orig = this.innerHTML;
            this.innerHTML = '<i class="bi bi-check2 text-success"></i>';
            setTimeout(() => { this.innerHTML = orig; }, 1800);
        });
    });

    const isOwner = @json($isOwner);
    const saveOriginUrl = @json(route('itinerary.posisi-awal', $itinerary));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let currentOrigin = @json($originData);
    const stops = @json($stopsData);

    const map = L.map('itineraryMap').setView([currentOrigin.lat, currentOrigin.lng], 11);
    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    const satHybrid = L.layerGroup([
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'),
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png')
    ]);
    const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png');

    L.control.layers({
        "🗺️ Peta Jalan (OSM)": osm,
        "🛰️ Satelit + Jalan (Hybrid)": satHybrid,
        "⛰️ Topografi Kaldera": topo
    }).addTo(map);

    const routeLayerGroup = L.layerGroup().addTo(map);
    const stopMarkers = [];
    let originMarker = null;

    function createCirclePin(label, bgColor, size = 32) {
        return L.divIcon({
            className: '',
            html: `<div style="width:${size}px;height:${size}px;border-radius:50%;background:${bgColor};color:#fff;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;border:3px solid #fff;box-shadow:0 3px 8px rgba(0,0,0,0.4);">${label}</div>`,
            iconSize: [size, size],
            iconAnchor: [size / 2, size / 2]
        });
    }

    // Render Pin Persinggahan (1, 2, 3...)
    stops.forEach((s, idx) => {
        const bgColor = s.tipe === 'Kuliner' ? '#8B1E2D' : '#198754';
        const marker = L.marker([s.lat, s.lng], {
            icon: createCirclePin(idx + 1, bgColor, 32)
        }).addTo(map);

        marker.bindPopup(`
            <div class="p-2">
                <span class="badge ${s.tipe === 'Kuliner' ? 'bg-danger' : 'bg-success'} mb-1" style="font-size:10px;">Persinggahan #${idx + 1} • ${s.tipe}</span>
                <h6 class="fw-bold mb-1" style="font-size:13.5px;">${s.nama}</h6>
                <small class="text-muted d-block">${s.wilayah}</small>
                <small class="text-dark d-block mt-1">Hari ${s.hari} • ${s.waktu}</small>
            </div>
        `);
        stopMarkers.push(marker);
    });

    // Simpan perubahan Posisi Sekarang ke database jika pengguna adalah pemilik
    function persistOriginToServer(lat, lng, nama) {
        if (!isOwner) return;
        const statusEl = document.getElementById('originSaveStatus');
        if (statusEl) statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan posisi...';

        fetch(saveOriginUrl, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                asal_nama: nama,
                asal_lat: lat,
                asal_lng: lng
            })
        })
        .then(r => r.json())
        .then(() => {
            if (statusEl) statusEl.innerHTML = '<i class="bi bi-check-circle-fill text-success me-1"></i> Posisi awal tersimpan';
        })
        .catch(() => {});
    }

    // Update UI & Pin Biru A (Posisi Sekarang)
    function updateOriginMarker(lat, lng, label, saveToDb = false) {
        currentOrigin = {
            lat: parseFloat(lat),
            lng: parseFloat(lng),
            nama: label || currentOrigin.nama
        };

        document.getElementById('originTitleLabel').textContent = currentOrigin.nama;
        document.getElementById('originSearchInput').value = currentOrigin.nama;
        document.getElementById('originCoordText').textContent = `${currentOrigin.lat.toFixed(4)}, ${currentOrigin.lng.toFixed(4)}`;

        if (originMarker) {
            map.removeLayer(originMarker);
        }

        originMarker = L.marker([currentOrigin.lat, currentOrigin.lng], {
            icon: createCirclePin('A', '#0d6efd', 36),
            draggable: true
        }).addTo(map);

        originMarker.bindPopup(`
            <div class="p-2">
                <span class="badge bg-primary mb-1" style="font-size:10px;">TITIK AWAL (A) • POSISI SEKARANG</span>
                <h6 class="fw-bold mb-1" style="font-size:13.5px;">${currentOrigin.nama}</h6>
                <small class="text-muted">Geser pin biru ini ke titik mana saja untuk memperbarui rute API.</small>
            </div>
        `);

        originMarker.on('dragend', function (e) {
            const p = e.target.getLatLng();
            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${p.lat}&lon=${p.lng}`)
                .then(r => r.json())
                .then(d => {
                    const addr = d && d.display_name
                        ? d.display_name.split(',').slice(0, 3).join(',')
                        : `Titik Peta (${p.lat.toFixed(4)}, ${p.lng.toFixed(4)})`;
                    updateOriginMarker(p.lat, p.lng, addr, true);
                    calculateAndDrawOsrmRoute();
                })
                .catch(() => {
                    updateOriginMarker(p.lat, p.lng, `Titik Peta (${p.lat.toFixed(4)}, ${p.lng.toFixed(4)})`, true);
                    calculateAndDrawOsrmRoute();
                });
        });

        if (saveToDb) {
            persistOriginToServer(currentOrigin.lat, currentOrigin.lng, currentOrigin.nama);
        }
    }

    // Update tautan Google Maps eksternal (Origin = A, Destination = Last Stop, Waypoints = Intermediate Stops)
    function updateGoogleMapsLink(targetStops) {
        const gmapsBtn = document.getElementById('btnExternalGmapsRoute');
        if (!gmapsBtn) return;

        if (!targetStops || targetStops.length === 0) {
            gmapsBtn.href = `https://www.google.com/maps/search/?api=1&query=${currentOrigin.lat},${currentOrigin.lng}`;
            return;
        }

        const lastStop = targetStops[targetStops.length - 1];
        let gmapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${currentOrigin.lat},${currentOrigin.lng}&destination=${lastStop.lat},${lastStop.lng}`;

        if (targetStops.length > 1) {
            const waypoints = targetStops.slice(0, -1).map(s => `${s.lat},${s.lng}`).join('|');
            gmapsUrl += `&waypoints=${encodeURIComponent(waypoints)}`;
        }
        gmapsBtn.href = gmapsUrl;
    }

    // Panggil OSRM Route API dari Posisi Sekarang (A) -> Tempat Persinggahan (targetStops)
    function calculateAndDrawOsrmRoute(customStops = null) {
        const activeStops = customStops || stops;
        routeLayerGroup.clearLayers();
        updateGoogleMapsLink(activeStops);

        const routeLabelEl = document.getElementById('routeActiveLabel');
        const segmentsEl = document.getElementById('routeSegmentsList');
        const stepsEl = document.getElementById('routeTurnSteps');

        if (activeStops.length === 0) {
            map.setView([currentOrigin.lat, currentOrigin.lng], 13);
            if (routeLabelEl) routeLabelEl.textContent = 'Tambahkan tempat persinggahan untuk melihat rute jalan raya dari Posisi Sekarang (A).';
            if (segmentsEl) segmentsEl.innerHTML = '';
            if (stepsEl) stepsEl.innerHTML = '<span class="text-muted">Belum ada tempat persinggahan tujuan.</span>';
            return;
        }

        const allWaypoints = [
            { nama: `Posisi Sekarang: ${currentOrigin.nama}`, lat: currentOrigin.lat, lng: currentOrigin.lng },
            ...activeStops
        ];

        const coordStr = allWaypoints.map(pt => `${pt.lng},${pt.lat}`).join(';');
        if (routeLabelEl) {
            routeLabelEl.innerHTML = `<i class="bi bi-arrow-right-circle-fill text-primary me-1"></i> Rute Aktif: <strong>${currentOrigin.nama} (A)</strong> → <strong>${activeStops.map(s => s.nama).join(' → ')}</strong>`;
        }

        fetch(`https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson&steps=true`)
            .then(r => r.json())
            .then(res => {
                if (res.routes && res.routes.length > 0) {
                    const route = res.routes[0];

                    // Garis latar putih + garis utama rute jalan raya OSRM
                    L.geoJSON(route.geometry, {
                        style: { color: '#ffffff', weight: 9, opacity: 0.9 }
                    }).addTo(routeLayerGroup);

                    const roadLine = L.geoJSON(route.geometry, {
                        style: { color: '#0d6efd', weight: 5, opacity: 0.92 }
                    }).addTo(routeLayerGroup);

                    map.fitBounds(roadLine.getBounds(), { padding: [40, 40] });

                    const totalKm = (route.distance / 1000).toFixed(1) + ' km';
                    const totalMin = Math.max(1, Math.round(route.duration / 60)) + ' menit';
                    document.getElementById('itinTotalKm').textContent = totalKm;
                    document.getElementById('itinTotalMin').textContent = totalMin;
                    document.getElementById('itineraryRouteStats').classList.remove('d-none');

                    // Rincian Segmen (Leg 0: Posisi Sekarang -> Stop 1, Leg 1: Stop 1 -> Stop 2, dst.)
                    const legs = route.legs || [];
                    if (segmentsEl && legs.length > 0) {
                        segmentsEl.innerHTML = legs.map((leg, i) => {
                            const fromName = i === 0 ? `<span class="badge bg-primary me-1">A</span> ${currentOrigin.nama}` : `<span class="badge bg-danger me-1">${i}</span> ${activeStops[i - 1].nama}`;
                            const toName = `<span class="badge bg-danger ms-1 me-1">${i + 1}</span> ${activeStops[i].nama}`;
                            const legKm = (leg.distance / 1000).toFixed(1) + ' km';
                            const legMin = Math.max(1, Math.round(leg.duration / 60)) + ' menit';
                            return `
                                <div class="d-flex flex-wrap justify-content-between align-items-center bg-white p-2 rounded-3 border">
                                    <div class="fw-semibold text-dark">${fromName} <i class="bi bi-arrow-right text-muted mx-1"></i> ${toName}</div>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-light text-dark border"><i class="bi bi-rulers text-primary me-1"></i>${legKm}</span>
                                        <span class="badge bg-light text-dark border"><i class="bi bi-stopwatch text-success me-1"></i>${legMin}</span>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    }

                    // Panduan Belokan Jalan (Turn-by-turn steps)
                    if (stepsEl) {
                        const allSteps = [];
                        legs.forEach((leg, legIdx) => {
                            const destTitle = activeStops[legIdx]?.nama || 'Tujuan';
                            allSteps.push(`<div class="fw-bold text-maroon mt-1 mb-1">Menuju Persinggahan #${legIdx + 1}: ${destTitle}</div>`);
                            (leg.steps || []).forEach((s, sIdx) => {
                                const dText = s.distance >= 1000 ? (s.distance / 1000).toFixed(1) + ' km' : Math.round(s.distance) + ' m';
                                const road = s.name ? ` melalui <strong>${s.name}</strong>` : '';
                                allSteps.push(`<div class="py-1 border-bottom text-dark">${sIdx + 1}. Ikuti jalur${road} <span class="text-muted">(${dText})</span></div>`);
                            });
                        });
                        stepsEl.innerHTML = allSteps.join('');
                    }
                } else {
                    const latlngs = allWaypoints.map(pt => [pt.lat, pt.lng]);
                    const polyline = L.polyline(latlngs, { color: '#0d6efd', weight: 4, dashArray: '8, 8' }).addTo(routeLayerGroup);
                    map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
                }
            })
            .catch(() => {
                const latlngs = allWaypoints.map(pt => [pt.lat, pt.lng]);
                const polyline = L.polyline(latlngs, { color: '#0d6efd', weight: 4, dashArray: '8, 8' }).addTo(routeLayerGroup);
                map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
            });
    }

    // Inisialisasi Pin A & langsung jalankan OSRM Route API otomatis saat halaman dibuka!
    updateOriginMarker(currentOrigin.lat, currentOrigin.lng, currentOrigin.nama, false);
    calculateAndDrawOsrmRoute();

    // Klik pada area peta untuk memindahkan Posisi Sekarang (A) secara cepat
    map.on('click', function (e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        updateOriginMarker(lat, lng, `Titik Peta (${lat.toFixed(4)}, ${lng.toFixed(4)})`, true);
        calculateAndDrawOsrmRoute();
    });

    // Dropdown Ganti Cepat Posisi Keberangkatan di Kawasan Toba
    document.getElementById('quickOriginDropdown')?.addEventListener('change', function () {
        if (!this.value) return;
        const parts = this.value.split(',');
        const lat = parseFloat(parts[0]);
        const lng = parseFloat(parts[1]);
        const label = parts.slice(2).join(',');
        updateOriginMarker(lat, lng, label, true);
        calculateAndDrawOsrmRoute();
    });

    // Tombol Gunakan GPS Posisi Sekarang Live
    document.getElementById('btnUseLiveGps')?.addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Geolokasi tidak didukung oleh browser Anda.');
            return;
        }
        const origHtml = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mendeteksi...';
        this.disabled = true;

        navigator.geolocation.getCurrentPosition(
            pos => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                updateOriginMarker(lat, lng, 'Posisi GPS Saya Sekarang', true);
                calculateAndDrawOsrmRoute();

                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.display_name) {
                            const addr = 'GPS: ' + d.display_name.split(',').slice(0, 3).join(',');
                            updateOriginMarker(lat, lng, addr, true);
                        }
                    })
                    .finally(() => {
                        this.innerHTML = '<i class="bi bi-check2-circle me-1"></i> GPS Aktif';
                        this.disabled = false;
                    });
            },
            () => {
                this.innerHTML = origHtml;
                this.disabled = false;
                alert('Gagal mengambil posisi GPS. Pastikan izin lokasi diaktifkan atau pilih titik keberangkatan dari daftar.');
            },
            { enableHighAccuracy: true, timeout: 8000 }
        );
    });

    // Tombol Cari Lokasi Posisi Sekarang via Nominatim API & Langsung Buka Rute OSRM API
    function searchOriginAndRoute() {
        const q = document.getElementById('originSearchInput')?.value?.trim();
        if (!q) {
            calculateAndDrawOsrmRoute();
            return;
        }
        const btn = document.getElementById('btnSearchOriginApi');
        const origHtml = btn ? btn.innerHTML : '';
        if (btn) btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(q + ' Sumatera Utara')}&limit=1`)
            .then(r => r.json())
            .then(res => {
                if (res && res.length > 0) {
                    const shortName = res[0].display_name.split(',').slice(0, 2).join(',');
                    updateOriginMarker(parseFloat(res[0].lat), parseFloat(res[0].lon), shortName, true);
                    calculateAndDrawOsrmRoute();
                } else {
                    alert('Lokasi tidak ditemukan. Gunakan pilihan cepat kawasan Toba atau klik langsung pada peta.');
                }
            })
            .finally(() => {
                if (btn) btn.innerHTML = origHtml;
            });
    }

    document.getElementById('btnSearchOriginApi')?.addEventListener('click', searchOriginAndRoute);

    // Tombol Fokus ke Pin Persinggahan Tertentu
    document.querySelectorAll('.btn-focus-stop').forEach(btn => {
        btn.addEventListener('click', function () {
            const lat = parseFloat(this.dataset.lat);
            const lng = parseFloat(this.dataset.lng);
            const idx = parseInt(this.dataset.idx, 10);
            map.setView([lat, lng], 15);
            if (stopMarkers[idx]) stopMarkers[idx].openPopup();
        });
    });

    // Tombol Rute A -> 1 Persinggahan Spesifik
    document.querySelectorAll('.btn-route-single').forEach(btn => {
        btn.addEventListener('click', function () {
            const singleStop = [{
                nama: this.dataset.nama,
                lat: parseFloat(this.dataset.lat),
                lng: parseFloat(this.dataset.lng)
            }];
            calculateAndDrawOsrmRoute(singleStop);
        });
    });

    // Tombol Reset ke Rute Semua Stop
    document.getElementById('btnResetFullRoute')?.addEventListener('click', function () {
        calculateAndDrawOsrmRoute(stops);
    });
});
</script>
@endpush