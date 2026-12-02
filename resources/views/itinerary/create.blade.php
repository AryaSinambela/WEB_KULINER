@extends('layouts.app')

@section('title', 'Buat Rencana Kunjungan Baru | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 820px;">
    <div class="mb-4">
        <a href="{{ route('itinerary.index') }}" class="small fw-semibold text-decoration-none">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Daftar Rencana
        </a>
        <h1 class="mt-2 mb-1">Susun Rencana Perjalanan Kuliner</h1>
        <p class="small text-muted-toba mb-0">
            Atur titik keberangkatan, jumlah rombongan, dan persinggahan pertama Anda.
        </p>
    </div>

    <div class="surface-flat p-3 p-md-4">
        @if($errors->any())
            <div class="alert alert-danger small mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('itinerary.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="createJudul" class="form-label">Judul Rencana Perjalanan</label>
                    <input type="text" id="createJudul" name="judul" value="{{ old('judul') }}" class="form-control" placeholder="Contoh: Jelajah Kuliner Balige & Samosir" required>
                </div>
                <div class="col-6 col-md-3">
                    <label for="createTanggal" class="form-label">Tanggal</label>
                    <input type="date" id="createTanggal" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" class="form-control">
                </div>
                <div class="col-6 col-md-3">
                    <label for="createOrang" class="form-label">Jumlah Orang</label>
                    <input type="number" id="createOrang" name="jumlah_orang" value="{{ old('jumlah_orang', 2) }}" min="1" max="50" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="createModa" class="form-label">Moda Kendaraan</label>
                    <select id="createModa" name="moda" class="form-select">
                        <option value="Mobil" {{ old('moda') === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                        <option value="Motor" {{ old('moda') === 'Motor' ? 'selected' : '' }}>Motor</option>
                        <option value="Kapal Feri & Darat" {{ old('moda') === 'Kapal Feri & Darat' ? 'selected' : '' }}>Kapal Feri &amp; Darat</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_publik" value="0">
                        <input class="form-check-input" type="checkbox" id="createPublik" name="is_publik" value="1" {{ old('is_publik', '1') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="createPublik">Izinkan warga lokal memberi tips di rencana ini (Publik)</label>
                    </div>
                </div>
            </div>

            <div class="surface-warm p-3 rounded-3 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <label for="createAsalNama" class="form-label mb-0">Titik Awal Keberangkatan (A)</label>
                    <button type="button" id="btnCreateDetectGps" class="btn btn-outline-maroon btn-sm">Gunakan GPS Sekarang</button>
                </div>
                <div class="d-flex gap-2 mb-2">
                    <input type="text" name="asal_nama" id="createAsalNama" value="{{ old('asal_nama', 'Pusat Kota & Pasar Onan Balige') }}" class="form-control" required>
                    <button type="button" id="btnCreateSearchOrigin" class="btn btn-subtle">Cari</button>
                </div>
                <span class="small text-muted-toba">Koordinat: <strong id="createCoordLabel">2.3338, 99.0664</strong></span>
                <span id="createOriginFeedback" class="d-block small mt-1"></span>
                <input type="hidden" name="asal_lat" id="createAsalLat" value="{{ old('asal_lat', '2.3338000') }}">
                <input type="hidden" name="asal_lng" id="createAsalLng" value="{{ old('asal_lng', '99.0664000') }}">
            </div>

            <div class="surface-warm p-3 rounded-3 mb-4">
                <div class="mb-3">
                    <label for="createTargetStop" class="form-label">Tujuan Tempat Persinggahan Pertama (B)</label>
                    <select id="createTargetStop" name="target_stop" class="form-select" required>
                        @foreach($destinasiList as $d)
                            <option value="destinasi_{{ $d->id }}">[Kuliner] {{ $d->nama }} ({{ $d->wilayah->kabupaten ?? 'Toba' }})</option>
                        @endforeach
                        @foreach($wisataAlamList as $wa)
                            <option value="wisata_alam_{{ $wa->id }}">[Wisata Alam] {{ $wa->nama }} ({{ $wa->wilayah->kabupaten ?? 'Toba' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label for="createWaktuTiba" class="form-label">Waktu Tiba</label>
                        <input type="time" id="createWaktuTiba" name="waktu_tiba" value="{{ old('waktu_tiba', '12:00') }}" class="form-control">
                    </div>
                    <div class="col-md-8">
                        <label for="createCatatan" class="form-label">Catatan Persinggahan</label>
                        <input type="text" id="createCatatan" name="catatan" value="{{ old('catatan') }}" class="form-control" placeholder="Contoh: Makan siang Arsik Ikan Mas">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-maroon w-100">Simpan Rencana &amp; Buka Peta Rute</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asalNama = document.getElementById('createAsalNama');
    const asalLat = document.getElementById('createAsalLat');
    const asalLng = document.getElementById('createAsalLng');
    const coordLabel = document.getElementById('createCoordLabel');
    const feedbackEl = document.getElementById('createOriginFeedback');

    function setFeedback(msg) { if (feedbackEl) feedbackEl.textContent = msg; }
    function setOrigin(lat, lng, label) {
        asalLat.value = parseFloat(lat).toFixed(7);
        asalLng.value = parseFloat(lng).toFixed(7);
        if (label) asalNama.value = label;
        coordLabel.textContent = `${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}`;
    }

    document.getElementById('btnCreateDetectGps')?.addEventListener('click', function () {
        if (!navigator.geolocation) { setFeedback('Geolokasi tidak didukung.'); return; }
        setFeedback('Mendeteksi GPS...');
        navigator.geolocation.getCurrentPosition(pos => {
            setOrigin(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Saya');
            setFeedback('Koordinat GPS diterapkan.');
        }, () => setFeedback('Gagal mendeteksi lokasi GPS.'));
    });

    document.getElementById('btnCreateSearchOrigin')?.addEventListener('click', function () {
        const q = asalNama.value.trim();
        if (!q) return;
        setFeedback('Mencari koordinat...');
        fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(q + ' Sumatera Utara')}&limit=1`)
            .then(r => r.json())
            .then(res => {
                if (res && res.length > 0) {
                    setOrigin(res[0].lat, res[0].lon, res[0].display_name.split(',').slice(0, 2).join(','));
                    setFeedback('Koordinat ditemukan.');
                } else {
                    setFeedback('Lokasi tidak ditemukan.');
                }
            })
            .catch(() => setFeedback('Gagal menghubungi layanan alamat.'));
    });
});
</script>
@endpush
