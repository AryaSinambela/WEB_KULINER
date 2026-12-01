@extends('layouts.app')

@section('title', 'Daftar Rencana Kunjungan Saya — Toba Kuliner')

@section('content')
<div class="container py-4" style="max-width: 920px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-0">Daftar Rencana Kunjungan Saya</h1>
            <p class="text-muted small mb-0">Kelola rangkaian rencana kunjungan toko kuliner dan wisata alam Kaldera Toba dari akun Anda.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('profil.edit') }}" class="btn btn-toba-secondary btn-sm px-3">Profil Saya</a>
            <a href="{{ route('profil.rencana') }}" class="btn btn-toba-primary btn-sm px-3"><i class="bi bi-compass me-1"></i> Rencana Kunjungan</a>
            <a href="{{ route('profil.ulasan') }}" class="btn btn-toba-secondary btn-sm px-3">Riwayat Ulasan</a>
            <a href="{{ route('profil.keamanan') }}" class="btn btn-toba-secondary btn-sm px-3">Keamanan Sandi</a>
        </div>
    </div>

    <!-- Baris Ringkasan Cepat & Tombol Buat Baru -->
    <div class="card-toba p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap align-items-center gap-3 small">
            <span>Total Rencana: <strong class="text-maroon">{{ $itineraries->count() }}</strong></span>
            <span>•</span>
            <span>Aktif: <strong class="text-success">{{ $itineraries->where('status', 'aktif')->count() }}</strong></span>
            <span>•</span>
            <span>Draf: <strong class="text-warning-emphasis">{{ $itineraries->where('status', 'draf')->count() }}</strong></span>
            <span>•</span>
            <span>Selesai: <strong>{{ $itineraries->where('status', 'selesai')->count() }}</strong></span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('itinerary.index') }}" class="btn btn-toba-outlined btn-sm px-3">
                <i class="bi bi-grid me-1"></i> Halaman Rencana Penuh
            </a>
            <a href="{{ route('itinerary.create') }}" class="btn btn-toba-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i> Buat Rencana Baru
            </a>
        </div>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse($itineraries as $itin)
            @php
                $kulinerCount = $itin->items->whereNotNull('destinasi_id')->count();
                $alamCount    = $itin->items->whereNotNull('wisata_alam_id')->count();
                $statusClass  = match($itin->status) {
                    'aktif'   => 'bg-success text-white',
                    'draf'    => 'bg-warning text-dark',
                    'selesai' => 'bg-secondary text-white',
                    default   => 'bg-success text-white',
                };
            @endphp
            <div class="card-toba p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge {{ $statusClass }} text-uppercase" style="font-size: 10px;">{{ $itin->status }}</span>
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i> {{ $itin->tanggal_kunjungan ? \Carbon\Carbon::parse($itin->tanggal_kunjungan)->translatedFormat('d M Y') : 'Fleksibel' }}
                                • <i class="bi bi-truck-front ms-1"></i> {{ $itin->moda ?? 'Mobil' }}
                            </small>
                        </div>
                        <h5 class="fw-bold mb-1">
                            <a href="{{ route('itinerary.show', $itin) }}" class="text-decoration-none text-dark">{{ $itin->judul }}</a>
                        </h5>
                        <small class="text-muted">
                            <strong class="text-danger">{{ $kulinerCount }} Toko Kuliner</strong> &amp; <strong class="text-success">{{ $alamCount }} Wisata Alam</strong>
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('itinerary.show', $itin) }}" class="btn btn-toba-primary btn-sm px-3">
                            <i class="bi bi-map me-1"></i> Buka Peta Rute
                        </a>
                        <form action="{{ route('itinerary.duplicate', $itin) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-toba-secondary btn-sm" title="Duplikat Rencana">
                                <i class="bi bi-copy"></i>
                            </button>
                        </form>
                        <form action="{{ route('itinerary.destroy', $itin) }}" method="POST" onsubmit="return confirm('Hapus rencana kunjungan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Rencana">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                @if($itin->items->isNotEmpty())
                    <div class="p-3 rounded-3 border mt-2 small" style="background-color: var(--toba-neutral);">
                        <strong class="d-block mb-1 text-muted" style="font-size: 11px;">URUTAN TITIK SINGGAH:</strong>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @foreach($itin->items as $idx => $stop)
                                @php
                                    $isKuliner = !is_null($stop->destinasi_id);
                                    $tempat    = $isKuliner ? $stop->destinasi : $stop->wisataAlam;
                                @endphp
                                <span class="badge bg-white text-dark border py-1 px-2 fw-medium">
                                    <strong class="{{ $isKuliner ? 'text-danger' : 'text-success' }}">{{ $idx + 1 }}.</strong>
                                    {{ $tempat->nama ?? 'Stop' }}
                                </span>
                                @if(!$loop->last)
                                    <i class="bi bi-arrow-right text-muted"></i>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="card-toba p-5 text-center">
                <i class="bi bi-compass fs-1 text-muted d-block mb-2"></i>
                <h6 class="fw-bold text-dark">Belum Ada Rencana Kunjungan Pribadi</h6>
                <p class="small text-muted mb-3">Mulai susun rencana perjalanan kuliner Anda atau salin salah satu paket rute rekomendasi kurator Toba di bawah ini.</p>
                <a href="{{ route('itinerary.create') }}" class="btn btn-toba-primary btn-sm px-4">Buat Rencana Kunjungan Baru</a>
            </div>
        @endforelse
    </div>

    @if(isset($rekomendasiItineraries) && $rekomendasiItineraries->isNotEmpty())
        <div class="mt-4 pt-4 border-top">
            <h6 class="fw-bold mb-2"><i class="bi bi-stars text-warning me-1"></i> Paket Rekomendasi Rute Kaldera Toba (Salin 1-Klik)</h6>
            <div class="row g-3">
                @foreach($rekomendasiItineraries as $rek)
                    <div class="col-md-6">
                        <div class="card-toba p-3 h-100 d-flex flex-column justify-content-between" style="background-color: #FAF6EC;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-dark" style="font-size: 10px;">{{ $rek->items->count() }} Titik Singgah • {{ $rek->moda ?? 'Mobil' }}</span>
                                </div>
                                <h6 class="fw-bold mb-1">{{ $rek->judul }}</h6>
                                <p class="small text-muted mb-2" style="font-size: 11.5px;">
                                    {{ $rek->items->map(fn($i) => $i->destinasi->nama ?? $i->wisataAlam->nama ?? 'Stop')->implode(' → ') }}
                                </p>
                            </div>
                            <div class="d-flex gap-2 pt-2 border-top">
                                <a href="{{ route('itinerary.show', $rek) }}" class="btn btn-toba-outlined btn-sm flex-grow-1">Lihat Detail</a>
                                <form action="{{ route('itinerary.duplicate', $rek) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-toba-primary btn-sm">
                                        <i class="bi bi-plus-circle me-1"></i> Salin ke Rencana Saya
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
@endsection
