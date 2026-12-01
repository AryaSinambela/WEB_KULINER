@extends('layouts.app')

@section('title', 'Daftar Rencana Kunjungan — Toba Kuliner')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="small mb-2">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Daftar Rencana Kunjungan</li>
        </ol>
    </nav>

    <!-- Header & Tombol Aksi -->
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end mb-4 gap-3">
        <div>
            <small class="fw-bold text-uppercase" style="color: var(--toba-primary); letter-spacing: 0.05em;">
                <i class="bi bi-compass-fill me-1"></i> GORGA PATHFINDER • PENYUSUN RUTE KALDERA
            </small>
            <h1 class="h2 fw-bold mb-1">Daftar Rencana Kunjungan Kuliner &amp; Wisata</h1>
            <p class="text-muted small mb-0">
                Tentukan posisi keberangkatan Anda sekarang dan pilih tempat persinggahan tujuan untuk langsung membuka navigasi rute jalan raya (OSRM Route API).
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a href="{{ route('profil.rencana') }}" class="btn btn-toba-outlined btn-sm px-3 py-2">
                    <i class="bi bi-person-lines-fill me-1"></i> Rencana di Profil Saya
                </a>
                <a href="{{ route('itinerary.create') }}" class="btn btn-toba-secondary btn-sm px-3 py-2">
                    <i class="bi bi-journal-plus me-1"></i> Form Lengkap
                </a>
                <button class="btn btn-toba-primary btn-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalBuatRencana">
                    <i class="bi bi-plus-lg me-1"></i> Buat Rencana Baru
                </button>
            @else
                <a href="{{ route('login') }}" class="btn btn-toba-secondary btn-sm px-3 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Menyusun Rute
                </a>
                <button class="btn btn-toba-primary btn-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalLoginRencana">
                    <i class="bi bi-plus-lg me-1"></i> Buat Rencana Baru
                </button>
            @endauth
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Statistik Rencana Kunjungan -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card-toba p-3 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 46px; height: 46px; background-color: var(--toba-primary-fixed); color: var(--toba-primary);">
                    <i class="bi bi-map-fill fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block" style="font-size: 11px;">Total Rencana</small>
                    <h4 class="fw-bold mb-0" style="color: var(--toba-primary);">{{ $stats['total'] }} <span class="fs-6 fw-normal text-muted">Rute</span></h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-toba p-3 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 46px; height: 46px; background-color: #d1e7dd; color: #0f5132;">
                    <i class="bi bi-geo-alt-fill fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block" style="font-size: 11px;">Rencana Aktif</small>
                    <h4 class="fw-bold mb-0 text-success">{{ $stats['aktif'] }} <span class="fs-6 fw-normal text-muted">Jadwal</span></h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-toba p-3 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 46px; height: 46px; background-color: #fff3cd; color: #664d03;">
                    <i class="bi bi-pencil-square fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block" style="font-size: 11px;">Draf Rencana</small>
                    <h4 class="fw-bold mb-0 text-warning-emphasis">{{ $stats['draf'] }} <span class="fs-6 fw-normal text-muted">Draf</span></h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-toba p-3 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 46px; height: 46px; background-color: var(--toba-secondary-light); color: var(--toba-on-secondary);">
                    <i class="bi bi-check2-all fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block" style="font-size: 11px;">Selesai / Total Stop</small>
                    <h4 class="fw-bold mb-0 text-dark">{{ $stats['selesai'] }} <span class="fs-6 fw-normal text-muted">({{ $stats['total_stops'] }} Stop)</span></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Bar Pencarian & Filter Status / Moda -->
    <form action="{{ route('itinerary.index') }}" method="GET" class="card-toba p-3 mb-4">
        <div class="row g-2 align-items-center mb-3">
            <div class="col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-light border-0 shadow-none"
                           placeholder="Cari judul rencana, posisi awal, nama toko kuliner (mis. Mie Gomak, Naniura), atau wisata alam...">
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <select name="moda" class="form-select bg-light border-0 shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Moda Kendaraan</option>
                    <option value="Mobil" {{ request('moda') === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="Motor" {{ request('moda') === 'Motor' ? 'selected' : '' }}>Motor</option>
                    <option value="Kapal Feri & Darat" {{ request('moda') === 'Kapal Feri & Darat' ? 'selected' : '' }}>Kapal Feri &amp; Darat</option>
                </select>
            </div>
            <div class="col-md-6 col-lg-3 d-flex gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <button type="submit" class="btn btn-toba-primary w-100">Filter Rencana</button>
                @if(request()->anyFilled(['q', 'status', 'moda']))
                    <a href="{{ route('itinerary.index') }}" class="btn btn-toba-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Tab Filter Status -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top" style="border-color: var(--toba-border) !important;">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('itinerary.index', request()->except('status')) }}"
                   class="btn btn-sm rounded-pill px-3 {{ !request('status') ? 'btn-toba-primary' : 'btn-toba-secondary' }}">
                    Semua Rencana ({{ $stats['total'] }})
                </a>
                <a href="{{ route('itinerary.index', array_merge(request()->query(), ['status' => 'aktif'])) }}"
                   class="btn btn-sm rounded-pill px-3 {{ request('status') === 'aktif' ? 'btn-toba-primary' : 'btn-toba-secondary' }}">
                    <i class="bi bi-circle-fill text-success me-1" style="font-size: 8px;"></i> Aktif ({{ $stats['aktif'] }})
                </a>
                <a href="{{ route('itinerary.index', array_merge(request()->query(), ['status' => 'draf'])) }}"
                   class="btn btn-sm rounded-pill px-3 {{ request('status') === 'draf' ? 'btn-toba-primary' : 'btn-toba-secondary' }}">
                    <i class="bi bi-circle-fill text-warning me-1" style="font-size: 8px;"></i> Draf ({{ $stats['draf'] }})
                </a>
                <a href="{{ route('itinerary.index', array_merge(request()->query(), ['status' => 'selesai'])) }}"
                   class="btn btn-sm rounded-pill px-3 {{ request('status') === 'selesai' ? 'btn-toba-primary' : 'btn-toba-secondary' }}">
                    <i class="bi bi-check-circle-fill me-1" style="font-size: 10px;"></i> Selesai Dikunjungi ({{ $stats['selesai'] }})
                </a>
            </div>
            <small class="text-muted">Menampilkan <strong>{{ $itineraries->count() }}</strong> rencana perjalanan</small>
        </div>
    </form>

    <!-- Daftar Kartu Rencana Kunjungan -->
    <div class="row g-4">
        @forelse($itineraries as $itin)
            @php
                $kulinerCount = $itin->items->whereNotNull('destinasi_id')->count();
                $alamCount    = $itin->items->whereNotNull('wisata_alam_id')->count();
                $totalHari    = max(1, (int) $itin->items->max('hari'));
                $isOwner      = auth()->check() && (int) $itin->user_id === (int) auth()->id();
                $statusClass  = match($itin->status) {
                    'aktif'   => 'bg-success text-white',
                    'draf'    => 'bg-warning text-dark',
                    'selesai' => 'bg-secondary text-white',
                    default   => 'bg-success text-white',
                };
                $wilayahList  = $itin->items->map(function($item) {
                    return $item->destinasi->wilayah->kabupaten ?? $item->wisataAlam->wilayah->kabupaten ?? null;
                })->filter()->unique()->values();
            @endphp
            <div class="col-lg-6">
                <div class="card-toba p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Baris Atas: Status, Moda, Durasi Hari & Tanggal -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge {{ $statusClass }} text-uppercase px-2 py-1" style="font-size: 10.5px;">
                                    @if($itin->status === 'aktif') <i class="bi bi-broadcast me-1"></i>
                                    @elseif($itin->status === 'draf') <i class="bi bi-journal-text me-1"></i>
                                    @else <i class="bi bi-check2-circle me-1"></i> @endif
                                    {{ $itin->status }}
                                </span>
                                <span class="badge bg-light text-dark border" style="font-size: 11px;">
                                    <i class="bi bi-clock-history text-danger me-1"></i> {{ $totalHari }} Hari
                                </span>
                                <span class="badge bg-light text-dark border" style="font-size: 11px;">
                                    <i class="bi bi-truck-front text-primary me-1"></i> {{ $itin->moda ?? 'Mobil' }}
                                </span>
                            </div>
                            <small class="text-muted fw-medium">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $itin->tanggal_kunjungan ? \Carbon\Carbon::parse($itin->tanggal_kunjungan)->translatedFormat('d M Y') : 'Tanggal Fleksibel' }}
                            </small>
                        </div>

                        <!-- Judul Rencana & Wilayah Cakupan -->
                        <h5 class="fw-bold mb-1">
                            <a href="{{ route('itinerary.show', $itin) }}" class="text-decoration-none text-dark">
                                {{ $itin->judul }}
                            </a>
                        </h5>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-3">
                            <span><i class="bi bi-shop text-danger me-1"></i><strong>{{ $kulinerCount }}</strong> Toko Kuliner</span>
                            <span>•</span>
                            <span><i class="bi bi-tree-fill text-success me-1"></i><strong>{{ $alamCount }}</strong> Wisata Alam</span>
                            @if($wilayahList->isNotEmpty())
                                <span>•</span>
                                <span><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $wilayahList->implode(', ') }}</span>
                            @endif
                        </div>

                        <!-- Daftar Rangkaian Posisi Sekarang (A) -> Titik Persinggahan (B) -->
                        <div class="p-3 rounded-4 border mb-3" style="background-color: var(--toba-neutral); border-color: var(--toba-border) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="fw-bold text-uppercase text-muted" style="font-size: 10.5px;">
                                    RUTE: POSISI AWAL (A) → {{ $itin->items->count() }} PERSINGGAHAN
                                </small>
                                <a href="{{ route('itinerary.show', ['itinerary' => $itin->id, 'autoroute' => 1]) }}" class="text-decoration-none fw-semibold" style="font-size: 11px; color: var(--toba-primary);">
                                    Buka Rute API <i class="bi bi-sign-turn-right-fill"></i>
                                </a>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <!-- Titik Awal (A): Posisi Sekarang -->
                                <div class="d-flex align-items-center gap-2 bg-white p-2 rounded-3 border" style="border-color: rgba(13,110,253,0.25) !important;">
                                    <span class="badge rounded-circle bg-primary d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                          style="width: 24px; height: 24px; font-size: 11px;">
                                        A
                                    </span>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold small text-primary text-truncate">
                                                {{ $itin->asal_nama ?: 'Pusat Kota & Pasar Onan Balige' }}
                                            </span>
                                            <span class="badge bg-primary-subtle text-primary" style="font-size: 9.5px;">Posisi Awal</span>
                                        </div>
                                    </div>
                                </div>

                                @foreach($itin->items->take(4) as $idx => $stop)
                                    @php
                                        $isKuliner = !is_null($stop->destinasi_id);
                                        $tempat    = $isKuliner ? $stop->destinasi : $stop->wisataAlam;
                                    @endphp
                                    <div class="d-flex align-items-start gap-2 bg-white p-2 rounded-3 border" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                                              style="width: 24px; height: 24px; font-size: 11px; background-color: {{ $isKuliner ? 'var(--toba-primary)' : '#198754' }};">
                                            {{ $idx + 1 }}
                                        </span>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1">
                                                <span class="fw-bold small text-dark text-truncate" style="max-width: 260px;">
                                                    {{ $tempat->nama ?? 'Titik Persinggahan' }}
                                                </span>
                                                <div class="d-flex align-items-center gap-1">
                                                    <span class="badge {{ $isKuliner ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}" style="font-size: 9.5px;">
                                                        {{ $isKuliner ? 'Kuliner' : 'Alam' }}
                                                    </span>
                                                    <small class="text-muted" style="font-size: 10.5px;">
                                                        H{{ $stop->hari }}{{ $stop->waktu_tiba ? ' • ' . substr($stop->waktu_tiba, 0, 5) : '' }}
                                                    </small>
                                                </div>
                                            </div>
                                            @if($stop->catatan)
                                                <small class="text-muted d-block text-truncate" style="font-size: 11px;">
                                                    "{{ $stop->catatan }}"
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach

                                @if($itin->items->count() > 4)
                                    <div class="text-center pt-1">
                                        <a href="{{ route('itinerary.show', $itin) }}" class="small text-decoration-none fw-semibold" style="color: var(--toba-primary); font-size: 11.5px;">
                                            + {{ $itin->items->count() - 4 }} titik persinggahan lainnya...
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Footer Aksi Kartu -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top" style="border-color: var(--toba-border) !important;">
                        <div class="d-flex flex-wrap gap-2 flex-grow-1">
                            <a href="{{ route('itinerary.show', ['itinerary' => $itin->id, 'autoroute' => 1]) }}" class="btn btn-toba-primary btn-sm px-3">
                                <i class="bi bi-sign-turn-right-fill me-1"></i> {{ $isOwner ? 'Buka Rute API & Kelola' : 'Buka Peta Rute API' }}
                            </a>

                            @auth
                                <form action="{{ route('itinerary.duplicate', $itin) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-toba-secondary btn-sm px-3" title="Salin rencana ini ke daftar rencana saya">
                                        <i class="bi bi-copy me-1"></i> {{ $isOwner ? 'Duplikat' : 'Gunakan Rencana Ini' }}
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-toba-secondary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalLoginRencana">
                                    <i class="bi bi-copy me-1"></i> Gunakan Rencana Ini
                                </button>
                            @endauth
                        </div>

                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-light border btn-sm btn-copy-link"
                                    data-url="{{ route('itinerary.show', $itin) }}"
                                    title="Salin Tautan Rencana">
                                <i class="bi bi-share"></i>
                            </button>

                            @if($isOwner)
                                <div class="dropdown">
                                    <button class="btn btn-light border btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Ubah Status Rencana">
                                        <i class="bi bi-sliders"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 small">
                                        <li class="dropdown-header fw-bold">Ubah Status Rencana</li>
                                        @foreach(['aktif' => 'Aktif', 'draf' => 'Draf', 'selesai' => 'Selesai Dikunjungi'] as $stKey => $stLabel)
                                            <li>
                                                <form action="{{ route('itinerary.status', $itin) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $stKey }}">
                                                    <button type="submit" class="dropdown-item {{ $itin->status === $stKey ? 'fw-bold text-maroon' : '' }}">
                                                        @if($itin->status === $stKey) <i class="bi bi-check2 me-1"></i> @endif {{ $stLabel }}
                                                    </button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <form action="{{ route('itinerary.destroy', $itin) }}" method="POST" onsubmit="return confirm('Hapus rencana kunjungan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Rencana">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-toba p-5 text-center">
                    <i class="bi bi-journal-bookmark fs-1 text-muted mb-2 d-block"></i>
                    <h5 class="fw-bold">Tidak Ada Rencana Kunjungan yang Cocok</h5>
                    <p class="text-muted small mb-3">
                        Susun rute jelajah kuliner khas Toba dari posisi Anda sekarang menuju tempat persinggahan tujuan.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        @if(request()->anyFilled(['q', 'status', 'moda']))
                            <a href="{{ route('itinerary.index') }}" class="btn btn-toba-secondary px-4">Reset Filter</a>
                        @endif
                        @auth
                            <button class="btn btn-toba-primary px-4" data-bs-toggle="modal" data-bs-target="#modalBuatRencana">
                                <i class="bi bi-plus-lg me-1"></i> Buat Rencana Baru
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-toba-primary px-4">Masuk &amp; Buat Rencana</a>
                        @endauth
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Seksi Paket Inspirasi & Rekomendasi Rute Kurator Toba -->
    @if(isset($rekomendasiItineraries) && $rekomendasiItineraries->isNotEmpty() && auth()->check())
        <div class="mt-5 pt-4 border-top" style="border-color: var(--toba-border) !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-3 gap-2">
                <div>
                    <span class="badge-otentik mb-1 d-inline-block">★ INSPIRASI RUTE KURATOR TOBA</span>
                    <h4 class="fw-bold mb-0" style="color: var(--toba-primary);">Template &amp; Rekomendasi Rencana Kunjungan Populer</h4>
                    <p class="text-muted small mb-0">Salin paket rute rekomendasi di bawah ini ke daftar rencana Anda dengan satu klik lalu buka navigasi rute API-nya.</p>
                </div>
            </div>

            <div class="row g-3">
                @foreach($rekomendasiItineraries as $rek)
                    <div class="col-md-6 col-lg-3">
                        <div class="card-toba p-3 h-100 d-flex flex-column justify-content-between" style="background-color: #FAF6EC;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-dark text-white" style="font-size: 10px;">{{ max(1, (int) $rek->items->max('hari')) }} Hari • {{ $rek->moda ?? 'Mobil' }}</span>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">{{ $rek->items->count() }} Stop</small>
                                </div>
                                <h6 class="fw-bold mb-2" style="font-size: 14.5px;">{{ $rek->judul }}</h6>
                                <p class="small text-muted mb-3" style="font-size: 11.5px; line-height: 1.5;">
                                    {{ $rek->items->map(fn($i) => $i->destinasi->nama ?? $i->wisataAlam->nama ?? 'Stop')->implode(' → ') }}
                                </p>
                            </div>
                            <div class="d-flex gap-2 pt-2 border-top">
                                <a href="{{ route('itinerary.show', $rek) }}" class="btn btn-toba-outlined btn-sm flex-grow-1" style="font-size: 11.5px;">Lihat Rute</a>
                                <form action="{{ route('itinerary.duplicate', $rek) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-toba-primary btn-sm" style="font-size: 11.5px;" title="Salin ke Rencana Saya & Buka Rute">
                                        <i class="bi bi-plus-circle me-1"></i> Pakai
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Modal Buat Rencana Baru dengan Posisi Sekarang (A) & Tujuan Tempat Persinggahan (B) -->
@auth
<div class="modal fade" id="modalBuatRencana" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('itinerary.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Buat Rencana Kunjungan Baru (Rute A → B)</h5>
                    <small class="text-muted">Atur posisi sekarang dan pilih tempat persinggahan tujuan untuk langsung membuka rute API</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Judul Rencana Perjalanan *</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Eksplorasi Kuliner Balige" required>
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
                            <span class="badge rounded-circle bg-primary d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px;">A</span>
                            <label class="form-label small fw-bold mb-0 text-primary">Posisi Sekarang / Titik Keberangkatan *</label>
                        </div>
                        <button type="button" id="btnModalDetectGps" class="btn btn-primary btn-sm py-1 px-3 rounded-pill" style="font-size: 11.5px;">
                            <i class="bi bi-crosshair me-1"></i> Gunakan Posisi Sekarang (GPS)
                        </button>
                    </div>

                    <div class="mb-2">
                        <div class="input-group input-group-sm">
                            <input type="text" name="asal_nama" id="modalAsalNama" value="Pusat Kota & Pasar Onan Balige" class="form-control" placeholder="Ketik posisi sekarang (mis. Hotel Labersa Balige)..." required>
                            <button type="button" id="btnModalSearchOrigin" class="btn btn-outline-primary" title="Cari Koordinat Lokasi via API">
                                <i class="bi bi-search"></i> Cari API
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center small text-muted">
                        <span id="modalOriginStatus" class="text-primary fw-medium" style="font-size: 11px;">
                            <i class="bi bi-pin-map-fill me-1"></i> Koordinat Titik Awal (A): <strong id="modalCoordLabel">2.3338, 99.0664</strong>
                        </span>
                        <input type="hidden" name="asal_lat" id="modalAsalLat" value="2.3338000">
                        <input type="hidden" name="asal_lng" id="modalAsalLng" value="99.0664000">
                    </div>
                </div>

                <!-- 2. TUJUAN / TEMPAT PERSINGGAHAN (TITIK TUJUAN B) -->
                <div class="p-3 rounded-4 border" style="background-color: var(--toba-neutral);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 26px; height: 26px; background-color: var(--toba-primary);">B</span>
                        <label class="form-label small fw-bold mb-0" style="color: var(--toba-primary);">Tujuan Tempat Persinggahan (Kuliner / Wisata Alam) *</label>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small text-muted mb-1" style="font-size: 11px;">Pilih Toko Kuliner / Wisata Alam Tujuan:</label>
                        <select name="target_stop" id="modalDestinasiSelect" class="form-select form-select-sm" required>
                            <optgroup label="🍲 Toko & Destinasi Kuliner">
                                @foreach($destinasiList as $d)
                                    <option value="destinasi_{{ $d->id }}">{{ $d->nama }} ({{ $d->wilayah->kabupaten ?? '' }})</option>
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
                        <div class="col-4 col-md-3">
                            <label class="form-label small text-muted mb-1" style="font-size: 11px;">Waktu Tiba</label>
                            <input type="time" name="waktu_tiba" value="12:00" class="form-control form-control-sm">
                        </div>
                        <div class="col-8 col-md-6">
                            <label class="form-label small text-muted mb-1" style="font-size: 11px;">Catatan Persinggahan</label>
                            <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Contoh: Makan siang Arsik / Mie Gomak">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small text-muted mb-1" style="font-size: 11px;">Status Rencana</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="aktif">Aktif</option>
                                <option value="draf">Draf</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-toba-primary w-100 py-2 fw-bold">
                    <i class="bi bi-sign-turn-right-fill me-1"></i> Simpan &amp; Langsung Buka Rute API
                </button>
            </div>
        </form>
    </div>
</div>
@else
<!-- Modal Prompt Login untuk Pengunjung Tamu -->
<div class="modal fade" id="modalLoginRencana" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 p-3 text-center">
            <div class="modal-body">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 56px; height: 56px; background-color: #F8E8EA; color: var(--toba-primary);">
                    <i class="bi bi-compass-fill fs-3"></i>
                </div>
                <h5 class="fw-bold">Masuk untuk Menyimpan Rencana Kunjungan</h5>
                <p class="text-muted small mb-4">
                    Anda dapat melihat seluruh daftar rencana rekomendasi dan peta rute secara bebas. Untuk membuat atau menyalin rencana ke akun pribadi Anda, silakan masuk terlebih dahulu.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-toba-primary py-2">Masuk ke Akun Saya</a>
                    <a href="{{ route('register') }}" class="btn btn-toba-secondary py-2">Daftar Akun Penjelajah Baru</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endauth
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Salin tautan rencana
    document.querySelectorAll('.btn-copy-link').forEach(btn => {
        btn.addEventListener('click', function () {
            const url = this.dataset.url;
            navigator.clipboard.writeText(url).then(() => {
                const originalHtml = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check2 text-success"></i>';
                setTimeout(() => { this.innerHTML = originalHtml; }, 1800);
            });
        });
    });

    // Handler Posisi Sekarang di Modal Buat Rencana
    const quickSelect = document.getElementById('modalQuickOriginSelect');
    const asalNama = document.getElementById('modalAsalNama');
    const asalLat = document.getElementById('modalAsalLat');
    const asalLng = document.getElementById('modalAsalLng');
    const coordLabel = document.getElementById('modalCoordLabel');
    const btnDetectGps = document.getElementById('btnModalDetectGps');
    const btnSearchOrigin = document.getElementById('btnModalSearchOrigin');

    function setModalOrigin(lat, lng, label) {
        if (!asalLat || !asalLng) return;
        asalLat.value = parseFloat(lat).toFixed(7);
        asalLng.value = parseFloat(lng).toFixed(7);
        if (label && asalNama) asalNama.value = label;
        if (coordLabel) coordLabel.textContent = `${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}`;
    }

    quickSelect?.addEventListener('change', function () {
        if (!this.value) return;
        const parts = this.value.split(',');
        const lat = parts[0];
        const lng = parts[1];
        const label = parts.slice(2).join(',');
        setModalOrigin(lat, lng, label);
    });

    btnDetectGps?.addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Geolokasi tidak didukung oleh browser Anda.');
            return;
        }
        const origHtml = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mendeteksi GPS...';
        this.disabled = true;

        navigator.geolocation.getCurrentPosition(
            pos => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                setModalOrigin(lat, lng, 'Posisi GPS Saya Sekarang');
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.display_name) {
                            const shortAddr = 'GPS: ' + d.display_name.split(',').slice(0, 3).join(',');
                            setModalOrigin(lat, lng, shortAddr);
                        }
                    })
                    .catch(() => {})
                    .finally(() => {
                        this.innerHTML = '<i class="bi bi-check2-circle me-1"></i> GPS Terdeteksi';
                        this.disabled = false;
                    });
            },
            () => {
                this.innerHTML = origHtml;
                this.disabled = false;
                alert('Gagal mendapatkan lokasi GPS. Pastikan izin lokasi browser aktif, atau pilih titik dari daftar.');
            },
            { enableHighAccuracy: true, timeout: 8000 }
        );
    });

    btnSearchOrigin?.addEventListener('click', function () {
        const q = asalNama?.value?.trim();
        if (!q) return;
        const origHtml = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(q + ' Sumatera Utara')}&limit=1`)
            .then(r => r.json())
            .then(res => {
                if (res && res.length > 0) {
                    const shortName = res[0].display_name.split(',').slice(0, 2).join(',');
                    setModalOrigin(res[0].lat, res[0].lon, shortName);
                } else {
                    alert('Lokasi tidak ditemukan di peta. Gunakan pilihan cepat atau kata kunci kecamatan/kota.');
                }
            })
            .finally(() => {
                this.innerHTML = origHtml;
            });
    });
});
</script>
@endpush