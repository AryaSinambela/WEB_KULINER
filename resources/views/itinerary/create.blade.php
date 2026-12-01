@extends('layouts.app')

@section('title', 'Buat Rencana Kunjungan Baru (Rute A → B) — Toba Kuliner')

@section('content')
<div class="container py-4" style="max-width: 820px;">
    <div class="mb-4">
        <a href="{{ route('itinerary.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Rencana Kunjungan
        </a>
        <h1 class="h3 fw-bold mb-1 mt-1">Susun Rencana Perjalanan (Posisi Sekarang → Tempat Persinggahan)</h1>
        <p class="text-muted small mb-0">
            Tentukan posisi keberangkatan Anda saat ini dan pilih tempat persinggahan kuliner/wisata alam tujuan. Setelah disimpan, sistem akan langsung membuka navigasi rute jalan raya (OSRM Route API).
        </p>
    </div>

    <div class="card-toba p-4">
        <form action="{{ route('itinerary.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Judul Rencana Perjalanan *</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Jelajah Kuliner Balige & Samosir" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" value="{{ date('Y-m-d') }}" class="form-control">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold">Moda Kendaraan</label>
                    <select name="moda" class="form-select">
                        <option value="Mobil">Mobil</option>
                        <option value="Motor">Motor</option>
                        <option value="Kapal Feri & Darat">Kapal Feri &amp; Darat</option>
                    </select>
                </div>
            </div>

            <!-- 1. POSISI SEKARANG / TITIK KEBERANGKATAN (TITIK AWAL A) -->
            <div class="p-3 rounded-4 border mb-3" style="background-color: #f0f6ff; border-color: #b6d4fe !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-circle bg-primary d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">A</span>
                        <label class="form-label small fw-bold mb-0 text-primary">Posisi Sekarang / Titik Keberangkatan (A) *</label>
                    </div>
                    <button type="button" id="btnCreateDetectGps" class="btn btn-primary btn-sm py-1 px-3 rounded-pill">
                        <i class="bi bi-crosshair me-1"></i> Gunakan Posisi Sekarang (GPS)
                    </button>
                </div>

                <div class="mb-2">
                    <div class="input-group input-group-sm">
                        <input type="text" name="asal_nama" id="createAsalNama" value="Pusat Kota & Pasar Onan Balige" class="form-control" placeholder="Ketik posisi sekarang..." required>
                        <button type="button" id="btnCreateSearchOrigin" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i> Cari API
                        </button>
                    </div>
                </div>

                <div class="small text-primary">
                    <i class="bi bi-pin-map-fill me-1"></i> Koordinat Posisi Sekarang (A): <strong id="createCoordLabel">2.3338, 99.0664</strong>
                    <input type="hidden" name="asal_lat" id="createAsalLat" value="2.3338000">
                    <input type="hidden" name="asal_lng" id="createAsalLng" value="99.0664000">
                </div>
            </div>

            <!-- 2. TUJUAN / TEMPAT PERSINGGAHAN (TITIK TUJUAN B) -->
            <div class="p-3 rounded-4 border mb-4" style="background-color: var(--toba-neutral);">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-circle text-white d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background-color: var(--toba-primary);">B</span>
                    <label class="form-label small fw-bold mb-0" style="color: var(--toba-primary);">Tujuan Tempat Persinggahan (Kuliner / Wisata Alam) *</label>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Toko Kuliner / Wisata Alam Tujuan *</label>
                    <select name="target_stop" class="form-select" required>
                        <optgroup label="🍲 Toko & Destinasi Kuliner">
                            @foreach($destinasiList as $d)
                                <option value="destinasi_{{ $d->id }}">{{ $d->nama }} ({{ $d->wilayah->nama_kecamatan ?? '' }}, {{ $d->wilayah->kabupaten ?? '' }})</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="🌲 Wisata Alam Kaldera Toba">
                            @foreach($wisataAlamList as $wa)
                                <option value="wisata_alam_{{ $wa->id }}">{{ $wa->nama }} ({{ $wa->wilayah->kabupaten ?? '' }})</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Perkiraan Waktu Tiba</label>
                        <input type="time" name="waktu_tiba" value="12:00" class="form-control">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Catatan Persinggahan</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Contoh: Makan siang Arsik Ikan Mas / Mie Gomak">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-toba-primary w-100 py-2 fw-bold">
                <i class="bi bi-sign-turn-right-fill me-1"></i> Simpan Rencana &amp; Langsung Buka Rute API
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quickSelect = document.getElementById('createQuickOriginSelect');
    const asalNama = document.getElementById('createAsalNama');
    const asalLat = document.getElementById('createAsalLat');
    const asalLng = document.getElementById('createAsalLng');
    const coordLabel = document.getElementById('createCoordLabel');
    const btnDetectGps = document.getElementById('btnCreateDetectGps');
    const btnSearchOrigin = document.getElementById('btnCreateSearchOrigin');

    function setOrigin(lat, lng, label) {
        asalLat.value = parseFloat(lat).toFixed(7);
        asalLng.value = parseFloat(lng).toFixed(7);
        if (label) asalNama.value = label;
        coordLabel.textContent = `${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}`;
    }

    quickSelect?.addEventListener('change', function () {
        if (!this.value) return;
        const parts = this.value.split(',');
        setOrigin(parts[0], parts[1], parts.slice(2).join(','));
    });

    btnDetectGps?.addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Geolokasi tidak didukung browser Anda.');
            return;
        }
        const origHtml = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mendeteksi GPS...';
        navigator.geolocation.getCurrentPosition(
            pos => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                setOrigin(lat, lng, 'Posisi GPS Saya Sekarang');
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.display_name) {
                            setOrigin(lat, lng, 'GPS: ' + d.display_name.split(',').slice(0, 3).join(','));
                        }
                    })
                    .finally(() => {
                        this.innerHTML = '<i class="bi bi-check2-circle me-1"></i> GPS Terdeteksi';
                    });
            },
            () => {
                this.innerHTML = origHtml;
                alert('Gagal mendeteksi lokasi GPS.');
            }
        );
    });

    btnSearchOrigin?.addEventListener('click', function () {
        const q = asalNama.value.trim();
        if (!q) return;
        fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(q + ' Sumatera Utara')}&limit=1`)
            .then(r => r.json())
            .then(res => {
                if (res && res.length > 0) {
                    setOrigin(res[0].lat, res[0].lon, res[0].display_name.split(',').slice(0, 2).join(','));
                } else {
                    alert('Lokasi tidak ditemukan.');
                }
            });
    });
});
</script>
@endpush
