@extends('layouts.app')

@section('title', 'Daftar Rencana Kunjungan | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5">
    <nav aria-label="Breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Rencana Kunjungan</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="mb-1">Rencana Kunjungan Kuliner &amp; Wisata</h1>
            <p class="small text-muted-toba mb-0">
                Susun rute perjalanan makan lintas kabupaten, hitung estimasi biaya rombongan, dan baca tips warga lokal di setiap rencana terbuka.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a href="{{ route('profil.rencana') }}" class="btn btn-outline-maroon btn-sm">Rencana Saya</a>
                <a href="{{ route('itinerary.create') }}" class="btn btn-subtle btn-sm">Form Lengkap</a>
                <button type="button" class="btn btn-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalBuatRencana">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Rencana Baru
                </button>
            @else
                <a href="{{ route('login') }}" class="btn btn-maroon btn-sm">Masuk untuk Menyusun Rencana</a>
            @endauth
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Total Rencana</span>
                <strong class="h4 text-maroon mb-0">{{ $stats['total'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Rencana Aktif</span>
                <strong class="h4 text-maroon mb-0">{{ $stats['aktif'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Draf Tersimpan</span>
                <strong class="h4 text-maroon mb-0">{{ $stats['draf'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Selesai ({{ $stats['total_stops'] }} Stop)</span>
                <strong class="h4 text-maroon mb-0">{{ $stats['selesai'] }}</strong>
            </div>
        </div>
    </div>

    <form action="{{ route('itinerary.index') }}" method="GET" class="surface-flat p-3 p-md-4 mb-4">
        <div class="row g-2 align-items-end mb-3">
            <div class="col-lg-5">
                <label for="itinSearchInput" class="form-label">Cari rencana atau destinasi</label>
                <input type="text" id="itinSearchInput" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Judul rencana, kota asal, atau nama kedai">
            </div>
            <div class="col-md-6 col-lg-3">
                <label for="itinModaFilter" class="form-label">Moda Kendaraan</label>
                <select id="itinModaFilter" name="moda" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Moda</option>
                    <option value="Mobil" {{ request('moda') === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="Motor" {{ request('moda') === 'Motor' ? 'selected' : '' }}>Motor</option>
                    <option value="Kapal Feri & Darat" {{ request('moda') === 'Kapal Feri & Darat' ? 'selected' : '' }}>Kapal Feri &amp; Darat</option>
                </select>
            </div>
            <div class="col-md-6 col-lg-4 d-flex gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if(request('cakupan'))
                    <input type="hidden" name="cakupan" value="{{ request('cakupan') }}">
                @endif
                <button type="submit" class="btn btn-maroon flex-grow-1">Terapkan Filter</button>
                @if(request()->anyFilled(['q', 'status', 'moda', 'cakupan']))
                    <a href="{{ route('itinerary.index') }}" class="btn btn-subtle btn-icon-tap" aria-label="Atur ulang filter rencana">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
            <div class="d-flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('itinerary.index', array_merge(request()->except('cakupan'), ['cakupan' => 'semua'])) }}"
                       class="chip-toba {{ request('cakupan', 'semua') === 'semua' ? 'active' : '' }}">Semua Terbuka</a>
                    <a href="{{ route('itinerary.index', array_merge(request()->except('cakupan'), ['cakupan' => 'saya'])) }}"
                       class="chip-toba {{ request('cakupan') === 'saya' ? 'active' : '' }}">Milik Saya</a>
                @endauth
                @foreach(['' => 'Semua Status', 'aktif' => 'Aktif', 'draf' => 'Draf', 'selesai' => 'Selesai'] as $sVal => $sLab)
                    <a href="{{ route('itinerary.index', array_merge(request()->except('status'), $sVal !== '' ? ['status' => $sVal] : [])) }}"
                       class="chip-toba {{ request('status', '') === $sVal ? 'active' : '' }}">{{ $sLab }}</a>
                @endforeach
            </div>
            <span class="small text-muted-toba">{{ $itineraries->count() }} rencana</span>
        </div>
    </form>

    <div class="row g-4">
        @forelse($itineraries as $itin)
            @php
                $kulinerCount = $itin->items->whereNotNull('destinasi_id')->count();
                $alamCount = $itin->items->whereNotNull('wisata_alam_id')->count();
                $totalHari = max(1, (int) $itin->items->max('hari'));
                $isOwner = auth()->check() && (int) $itin->user_id === (int) auth()->id();
            @endphp
            <div class="col-lg-6">
                <article class="card-toba p-3 p-md-4 h-100 d-flex flex-column">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge-otentik text-uppercase">{{ $itin->status }}</span>
                            <span class="badge-halal-ramah">{{ $totalHari }} Hari | {{ $itin->moda ?? 'Mobil' }}</span>
                        </div>
                        <span class="small text-muted-toba">
                            {{ $itin->tanggal_kunjungan ? \Carbon\Carbon::parse($itin->tanggal_kunjungan)->translatedFormat('d M Y') : 'Fleksibel' }}
                        </span>
                    </div>

                    <h2 class="h5 mb-1">
                        <a href="{{ route('itinerary.show', $itin->id) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                            {{ $itin->judul }}
                        </a>
                    </h2>
                    <p class="small text-muted-toba mb-3">
                        Oleh <strong>{{ $itin->user->nama ?? 'Komunitas' }}</strong>
                        | {{ $kulinerCount }} Kedai &amp; {{ $alamCount }} Wisata Alam
                        | {{ $itin->jumlah_orang ?? 2 }} Orang
                        | {{ $itin->komentars->count() }} Tips Komunitas
                    </p>

                    <div class="surface-warm p-3 rounded-3 mb-3 small">
                        <strong class="d-block mb-1">Berangkat dari: {{ $itin->asal_nama ?: 'Pusat Kota Balige' }}</strong>
                        @foreach($itin->items->take(3) as $idx => $stop)
                            @php $tempat = $stop->destinasi ?? $stop->wisataAlam; @endphp
                            <span class="d-block text-muted-toba">{{ $idx + 1 }}. {{ $tempat->nama ?? 'Persinggahan' }} (Hari {{ $stop->hari }})</span>
                        @endforeach
                        @if($itin->items->count() > 3)
                            <span class="d-block fw-semibold text-maroon mt-1">+ {{ $itin->items->count() - 3 }} persinggahan lainnya</span>
                        @endif
                    </div>

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('itinerary.show', ['itinerary' => $itin->id, 'autoroute' => 1]) }}" class="btn btn-maroon btn-sm">
                                {{ $isOwner ? 'Kelola & Buka Rute' : 'Lihat Rute & Tips' }}
                            </a>
                            @auth
                                <form action="{{ route('itinerary.duplicate', $itin->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-maroon btn-sm">Salin Rencana</button>
                                </form>
                            @endauth
                        </div>

                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-subtle btn-icon-tap btn-copy-link"
                                    data-url="{{ route('itinerary.show', $itin->id) }}"
                                    aria-label="Salin tautan rencana {{ $itin->judul }}">
                                <i class="bi bi-share" aria-hidden="true"></i>
                            </button>
                            @if($isOwner)
                                <form action="{{ route('itinerary.destroy', $itin->id) }}" method="POST" onsubmit="return confirm('Hapus rencana kunjungan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-subtle btn-icon-tap text-danger" aria-label="Hapus rencana {{ $itin->judul }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="surface-flat p-5 text-center">
                    <h2 class="h5 mb-2">Belum ada rencana kunjungan yang sesuai filter</h2>
                    <p class="small text-muted-toba mb-3">Mulai buat rencana rute makan pribadi atau atur ulang pencarian.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('itinerary.index') }}" class="btn btn-subtle btn-sm">Tampilkan Semua</a>
                        @auth
                            <a href="{{ route('itinerary.create') }}" class="btn btn-maroon btn-sm">Buat Rencana Baru</a>
                        @endauth
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

@auth
<div class="modal fade" id="modalBuatRencana" tabindex="-1" aria-labelledby="modalBuatRencanaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('itinerary.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalBuatRencanaLabel">Buat Rencana Kunjungan Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="modalJudul" class="form-label">Judul Rencana</label>
                        <input type="text" id="modalJudul" name="judul" class="form-control" placeholder="Contoh: Kuliner Akhir Pekan Balige" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="modalTanggal" class="form-label">Tanggal</label>
                        <input type="date" id="modalTanggal" name="tanggal_kunjungan" value="{{ date('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="modalOrang" class="form-label">Jumlah Orang</label>
                        <input type="number" id="modalOrang" name="jumlah_orang" value="2" min="1" max="50" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="modalModa" class="form-label">Moda Kendaraan</label>
                        <select id="modalModa" name="moda" class="form-select">
                            <option value="Mobil">Mobil</option>
                            <option value="Motor">Motor</option>
                            <option value="Kapal Feri & Darat">Kapal Feri &amp; Darat</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="is_publik" value="0">
                            <input class="form-check-input" type="checkbox" id="modalPublik" name="is_publik" value="1" checked>
                            <label class="form-check-label small fw-semibold" for="modalPublik">Buka untuk saran warga lokal (Publik)</label>
                        </div>
                    </div>
                </div>

                <div class="surface-warm p-3 rounded-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label for="modalAsalNama" class="form-label mb-0">Titik Awal Keberangkatan (A)</label>
                        <button type="button" id="btnModalDetectGps" class="btn btn-outline-maroon btn-sm">Gunakan GPS</button>
                    </div>
                    <div class="d-flex gap-2 mb-2">
                        <input type="text" name="asal_nama" id="modalAsalNama" value="Pusat Kota & Pasar Onan Balige" class="form-control" required>
                        <button type="button" id="btnModalSearchOrigin" class="btn btn-subtle">Cari</button>
                    </div>
                    <span class="small text-muted-toba">Koordinat: <strong id="modalCoordLabel">2.3338, 99.0664</strong></span>
                    <span id="modalOriginFeedback" class="d-block small mt-1"></span>
                    <input type="hidden" name="asal_lat" id="modalAsalLat" value="2.3338000">
                    <input type="hidden" name="asal_lng" id="modalAsalLng" value="99.0664000">
                </div>

                <div class="surface-warm p-3 rounded-3">
                    <label for="modalDestinasiSelect" class="form-label">Persinggahan Pertama (Tujuan B)</label>
                    <select name="target_stop" id="modalDestinasiSelect" class="form-select mb-3" required>
                        @foreach($destinasiList as $d)
                            <option value="destinasi_{{ $d->id }}">[Kuliner] {{ $d->nama }} ({{ $d->wilayah->kabupaten ?? 'Toba' }})</option>
                        @endforeach
                        @foreach($wisataAlamList as $wa)
                            <option value="wisata_alam_{{ $wa->id }}">[Wisata Alam] {{ $wa->nama }} ({{ $wa->wilayah->kabupaten ?? 'Toba' }})</option>
                        @endforeach
                    </select>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label for="modalWaktuTiba" class="form-label">Waktu Tiba</label>
                            <input type="time" id="modalWaktuTiba" name="waktu_tiba" value="12:00" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <label for="modalCatatan" class="form-label">Catatan Persinggahan</label>
                            <input type="text" id="modalCatatan" name="catatan" class="form-control" placeholder="Contoh: Pesan arsik porsi rombongan">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Simpan &amp; Hitung Rute</button>
            </div>
        </form>
    </div>
</div>
@endauth
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-copy-link').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(this.dataset.url).then(() => {
                const orig = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check2" aria-hidden="true"></i>';
                setTimeout(() => { this.innerHTML = orig; }, 1600);
            }).catch(() => {});
        });
    });

    const asalNama = document.getElementById('modalAsalNama');
    const asalLat = document.getElementById('modalAsalLat');
    const asalLng = document.getElementById('modalAsalLng');
    const coordLabel = document.getElementById('modalCoordLabel');
    const feedbackEl = document.getElementById('modalOriginFeedback');

    function setFeedback(msg) {
        if (feedbackEl) feedbackEl.textContent = msg;
    }

    function setOrigin(lat, lng, label) {
        if (!asalLat || !asalLng) return;
        asalLat.value = parseFloat(lat).toFixed(7);
        asalLng.value = parseFloat(lng).toFixed(7);
        if (label && asalNama) asalNama.value = label;
        if (coordLabel) coordLabel.textContent = `${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}`;
    }

    document.getElementById('btnModalDetectGps')?.addEventListener('click', function () {
        if (!navigator.geolocation) { setFeedback('Geolokasi tidak didukung.'); return; }
        setFeedback('Mendeteksi GPS...');
        navigator.geolocation.getCurrentPosition(pos => {
            setOrigin(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Saya');
            setFeedback('Koordinat GPS diterapkan.');
        }, () => setFeedback('Gagal mengambil lokasi GPS.'));
    });

    document.getElementById('btnModalSearchOrigin')?.addEventListener('click', function () {
        const q = asalNama?.value?.trim();
        if (!q) return;
        setFeedback('Mencari lokasi...');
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
            .catch(() => setFeedback('Layanan pencarian gagal dihubungi.'));
    });
});
</script>
@endpush