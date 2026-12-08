@extends('layouts.app')

@section('title', $pusaka->nama . ' | Cerita & Kedai Penyaji Toba Kuliner')

@push('styles')
<style>
    .pusaka-detail-photo {
        display: block;
        width: 100%;
        height: 215px;
        object-fit: cover;
        background-color: var(--toba-surface-container);
    }
</style>
@endpush

@section('content')
@php
    $rempahList = is_array($pusaka->anatomi_rempah) ? $pusaka->anatomi_rempah : [];
@endphp

<div class="container py-4 py-lg-5">
    <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pusaka.index') }}">Khas Toba</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $pusaka->nama }}</li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5 align-items-start mb-5">
        <div class="col-md-5 col-lg-4">
            <div class="card-toba">
                @if($pusaka->url_foto)
                    <img src="{{ $pusaka->url_foto }}"
                         alt="{{ $pusaka->nama }}"
                         class="pusaka-detail-photo"
                         width="480"
                         height="215"
                         fetchpriority="high">
                @else
                    <div class="pusaka-detail-photo d-flex flex-column align-items-center justify-content-center p-4 text-center">
                        <i class="bi bi-journal-richtext fs-1 text-maroon mb-2" aria-hidden="true"></i>
                        <span class="small text-muted-toba">{{ $pusaka->nama }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-7 col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="{{ $pusaka->badge_halal_class }}">{{ $pusaka->label_halal }}</span>
                <span class="badge-otentik">{{ $pusaka->label_andaliman }}</span>
                <span class="badge-otentik">Rp {{ number_format($pusaka->kisaran_harga, 0, ',', '.') }}/porsi</span>
            </div>

            <h1 class="mb-1">{{ $pusaka->nama }}</h1>
            <p class="text-maroon fw-semibold mb-4">{{ $pusaka->subjudul }}</p>

            <div class="surface-flat p-3 p-md-4 mb-3">
                <h2 class="h5 mb-2">Asal-Usul &amp; Cerita Tradisi (Verifikasi Admin / Moderator)</h2>
                <p class="mb-3">{{ $pusaka->asal_usul }}</p>

                @if($pusaka->waktu_sajian_detail || $pusaka->profil_rasa)
                    <div class="row g-3 mb-3">
                        @if($pusaka->waktu_sajian_detail)
                            <div class="col-12 col-md-6">
                                <div class="surface-warm p-3 rounded-3 h-100">
                                    <h3 class="h6 text-maroon mb-1">Biasanya Dimasak &amp; Digunakan Kapan</h3>
                                    <p class="small mb-0">{{ $pusaka->waktu_sajian_detail }}</p>
                                </div>
                            </div>
                        @endif
                        @if($pusaka->profil_rasa)
                            <div class="col-12 col-md-6">
                                <div class="surface-warm p-3 rounded-3 h-100">
                                    <h3 class="h6 text-maroon mb-1">Cita Rasa &amp; Tekstur di Lidah</h3>
                                    <p class="small mb-0">{{ $pusaka->profil_rasa }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="story-callout">
                    <span class="story-callout-kicker">
                        <span class="toba-diamond" aria-hidden="true"></span>
                        Filosofi Adat &amp; Dalihan Na Tolu
                    </span>
                    <h3 class="h6 mb-1">Makna Adat &amp; Tata Krama Penyajian</h3>
                    <p class="small mb-2">{{ $pusaka->makna_adat }}</p>
                    @if($pusaka->istilah_lokal)
                        <p class="small fw-semibold mb-0"><strong>Istilah Lokal:</strong> {{ $pusaka->istilah_lokal }}</p>
                    @endif
                </div>
            </div>

            @if(count($rempahList) > 0)
                <div class="surface-flat p-3 p-md-4 mb-3">
                    <h2 class="h5 mb-2">Bumbu Utama &amp; Teknik Masak</h2>
                    <p class="small text-muted-toba mb-3">Kenali bumbu utama dan cara memasak yang membentuk cita rasa hidangan ini:</p>
                    <div class="row g-2">
                        @foreach($rempahList as $rempah)
                            <div class="col-12 col-sm-6">
                                <div class="surface-warm p-3 h-100 rounded-3">
                                    <span class="d-block fw-bold small text-maroon mb-1">{{ $rempah['nama'] ?? 'Bumbu Toba' }}</span>
                                    @if(!empty($rempah['peran']))
                                        <span class="d-block small fw-semibold mb-1">{{ $rempah['peran'] }}</span>
                                    @endif
                                    <span class="d-block small text-muted-toba mb-1">{{ $rempah['rasa'] ?? '' }}</span>
                                    @if(!empty($rempah['adat']))
                                        <span class="d-block small text-muted-toba"><strong>Adat:</strong> {{ $rempah['adat'] }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="surface-flat p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-0">Daftar Cicip</h2>
                        <span class="small text-muted-toba">{{ $pusaka->jejak_users_count ?? 0 }} pengguna telah mencicipi hidangan ini.</span>
                    </div>
                    <a href="{{ route('kontribusi.index', ['jenis' => 'lengkapi_cerita', 'pusaka_id' => $pusaka->id]) }}"
                       class="btn btn-outline-maroon btn-sm">
                        <i class="bi bi-pencil-square" aria-hidden="true"></i> Tambah Info Cerita Daerah
                    </a>
                </div>

                @auth
                    <form action="{{ route('pusaka.jejak', $pusaka->id) }}" method="POST" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-7">
                            <label for="catatan_pribadi" class="form-label">Catatan Rasa Pribadi Anda (opsional)</label>
                            <input type="text"
                                   id="catatan_pribadi"
                                   name="catatan_pribadi"
                                   class="form-control"
                                   value="{{ old('catatan_pribadi', $jejakSaya->catatan_pribadi ?? '') }}"
                                   placeholder="Contoh: Arsik di Balige paling pas dimakan saat masih hangat.">
                        </div>
                        <div class="col-md-3">
                            <label for="rating_pribadi" class="form-label">Kesan Rasa</label>
                            <select id="rating_pribadi" name="rating_pribadi" class="form-select">
                                @for($s = 5; $s >= 1; $s--)
                                    <option value="{{ $s }}" {{ (int) ($jejakSaya->rating_pribadi ?? 5) === $s ? 'selected' : '' }}>
                                        {{ $s }} / 5
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-maroon w-100">
                                {{ $jejakSaya ? 'Perbarui' : 'Tandai' }}
                            </button>
                        </div>
                    </form>
                    @if($jejakSaya)
                        <form action="{{ route('pusaka.jejak.destroy', $pusaka->id) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus Tanda Sudah Dicoba</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-maroon btn-sm">Masuk untuk Mencatat ke Daftar Cicip</a>
                @endauth
            </div>
        </div>
    </div>

    <section class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 mb-0">Catatan Variasi Daerah dari Warga Lokal</h2>
            <a href="{{ route('kontribusi.index', ['jenis' => 'lengkapi_cerita', 'pusaka_id' => $pusaka->id]) }}" class="btn btn-subtle btn-sm">
                Tambahkan Variasi Daerah Anda
            </a>
        </div>
        <div class="row g-3">
            @forelse($riwayatTambahanCerita as $tambahan)
                <div class="col-md-6">
                    <div class="surface-flat p-3 p-md-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small">{{ $tambahan->judul }}</span>
                            <span class="badge-otentik">Terverifikasi Admin</span>
                        </div>
                        <p class="small mb-2">{{ $tambahan->ringkasan }}</p>
                        <span class="small text-muted-toba">Kontributor: {{ $tambahan->user->nama ?? 'Warga Lokal Toba' }}</span>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-warm p-3 rounded-3">
                        <p class="small text-muted-toba mb-0">
                            Belum ada variasi cerita atau sebutan daerah tambahan untuk {{ $pusaka->nama }}. Jika daerah asal Anda memiliki teknik masak atau istilah tradisi berbeda, Anda dapat mengirimkannya melalui tombol di atas.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    @include('partials.gorga-divider', ['spacingClass' => 'mb-4 mb-lg-5'])

    <section>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1">Kedai Pilihan Penyaji {{ $pusaka->nama }}</h2>
                <p class="small text-muted-toba mb-0">Daftar kedai yang menyajikan menu ini dan telah diverifikasi Admin / Moderator.</p>
            </div>
            <a href="{{ route('jelajah', ['q' => explode(' ', $pusaka->nama)[0]]) }}" class="btn btn-outline-maroon btn-sm">
                Cari Semua Kedai
            </a>
        </div>

        <div class="row g-4">
            @forelse($kedaiPenyaji as $kedai)
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="card-toba card-interactive h-100 d-flex flex-column">
                        @if($kedai->url_foto_utama)
                            <img src="{{ $kedai->url_foto_utama }}"
                                 alt="{{ $kedai->nama }}"
                                 class="img-cover-16x10"
                                 width="640"
                                 height="400"
                                 loading="lazy">
                        @else
                            <div class="img-cover-16x10 d-flex flex-column align-items-center justify-content-center p-3 text-center">
                                <i class="bi bi-cup-hot fs-3 text-maroon mb-1" aria-hidden="true"></i>
                                <span class="small text-muted-toba">Foto kedai belum tersedia</span>
                            </div>
                        @endif
                        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="{{ $kedai->badge_halal_class }}">{{ $kedai->badge_halal_short }}</span>
                                @if($kedai->is_otentik_batak)
                                    <span class="badge-otentik">Otentik Batak</span>
                                @endif
                            </div>
                            <h3 class="h5 mb-1">{{ $kedai->nama }}</h3>
                            <p class="small text-muted-toba mb-2">
                                {{ $kedai->wilayah->nama_kecamatan ?? '' }}, {{ $kedai->wilayah->kabupaten ?? 'Kawasan Toba' }}
                            </p>
                            <p class="small mb-3">
                                @if($kedai->skor_berbobot !== null)
                                    <strong>Skor Terbobot:</strong> {{ number_format($kedai->skor_berbobot, 1) }}/5
                                    ({{ $kedai->ulasans->count() }} ulasan)
                                @else
                                    Belum ada ulasan pengunjung
                                @endif
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('destinasi.show', $kedai->id) }}" class="btn btn-maroon btn-sm w-100">
                                    Lihat Kedai &amp; Rute
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-flat p-4 text-center">
                        <p class="fw-bold mb-1">Belum ada kedai penyaji {{ $pusaka->nama }} yang tertaut.</p>
                        <p class="small text-muted-toba mb-3">Mengetahui kedai yang menjual hidangan ini? Bantu lengkapi info Toba Kuliner.</p>
                        <a href="{{ route('kontribusi.index', ['jenis' => 'tambah_menu', 'pusaka_id' => $pusaka->id]) }}" class="btn btn-maroon btn-sm">
                            Tambah Info Kedai &amp; Menu Ini
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
