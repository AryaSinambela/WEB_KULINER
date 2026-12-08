@extends('layouts.app')

@section('title', 'Beranda | Toba Kuliner: Panduan Kuliner Khas & Forum Danau Toba')

@push('styles')
<style>
    .hero-banner-bg {
        opacity: 0.14;
    }
    .hero-banner-body--compact {
        padding: 1.75rem 1.25rem 1.5rem;
    }
    @media (min-width: 992px) {
        .hero-banner-body--compact {
            padding: 2.15rem 2.5rem 1.8rem;
        }
    }
    .img-cover-16x10 {
        display: block;
        max-height: 195px;
    }
    .story-toolbar {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .story-mood-form {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        width: 100%;
    }
    @media (min-width: 576px) {
        .story-mood-form {
            flex-direction: row;
            align-items: center;
        }
        .story-mood-form .form-control {
            min-width: 240px;
        }
    }
    @media (min-width: 992px) {
        .story-mood-form {
            width: auto;
            min-width: 340px;
        }
    }
    .story-carousel-stage {
        position: relative;
    }
    .story-carousel-viewport {
        overflow: hidden;
        border-radius: var(--radius-lg);
        touch-action: pan-y;
    }
    .story-carousel-track {
        display: flex;
        align-items: stretch;
        transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .story-carousel-slide {
        flex: 0 0 100%;
        min-width: 100%;
    }
    .story-carousel-slide .home-spotlight-card {
        display: grid;
        grid-template-columns: 1fr;
    }
    .story-carousel-slide .home-spotlight-media {
        height: 190px;
        aspect-ratio: auto;
        min-height: 0;
    }
    @media (min-width: 992px) {
        .story-carousel-slide .home-spotlight-card {
            grid-template-columns: minmax(0, 34fr) minmax(0, 66fr);
            align-items: start;
            padding: 1.35rem;
            gap: 1.65rem;
        }
        .story-carousel-slide .home-spotlight-media {
            height: clamp(190px, 21vw, 225px);
            border-radius: var(--radius-md);
            border: 1px solid var(--toba-border);
        }
        .story-carousel-slide .home-spotlight-body {
            padding: 0.15rem 0.35rem 0.15rem 0;
        }
    }
    .story-reason-note {
        background-color: var(--toba-surface-container);
        border-radius: var(--radius-sm);
        padding: 0.55rem 0.85rem;
        color: var(--toba-on-surface);
    }
    .story-timer-track {
        width: 100%;
        height: 3px;
        border-radius: 999px;
        background-color: var(--toba-border);
        overflow: hidden;
    }
    .story-timer-fill {
        width: 0%;
        height: 100%;
        background-color: var(--toba-primary);
    }
    .story-dots-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.25rem;
    }
    .story-dot-btn {
        min-width: 44px;
        min-height: 44px;
        padding: 0 0.35rem;
        background: transparent;
        border: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .story-dot-pill {
        width: 20px;
        height: 4px;
        border-radius: 999px;
        background-color: var(--toba-border);
        transition: width 0.2s ease, background-color 0.2s ease;
    }
    .story-dot-btn.active .story-dot-pill {
        width: 34px;
        background-color: var(--toba-primary);
    }
    .story-dot-btn:hover .story-dot-pill {
        background-color: var(--toba-muted);
    }
    .js-story-expand {
        white-space: normal;
        text-align: left;
    }
    @media (prefers-reduced-motion: reduce) {
        .story-carousel-track,
        .story-timer-fill,
        .story-dot-pill {
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $heroImgUrl = \App\Models\FotoDestinasi::resolveImageUrl('images/hero/hero-arsik-toba.jpg');
    $sorotanGrid = $sorotanOtentik->take(3);
    $recoItems = $ceritaRekomendasi['items'] ?? [];
    $recoMode = $ceritaRekomendasi['mode'] ?? 'otomatis';
    $recoEngineLabel = $ceritaRekomendasi['engine_label'] ?? 'Rekomendasi Kontekstual';
    $recoWaktuLabel = $ceritaRekomendasi['waktu_label'] ?? 'Sepanjang Hari';
    $recoHariIni = $ceritaRekomendasi['hari_ini'] ?? $hariIni;
    $firstStoryTitle = $recoItems[0]['nama'] ?? '';
    $recoModes = [
        'otomatis' => 'Sesuai Waktu & Onan',
        'halal' => '100% Halal',
        'pemula' => 'Ramah Pemula',
        'andaliman' => 'Andaliman Kuat',
        'adat' => 'Sajian Adat',
    ];
    if (auth()->check()) {
        $recoModes['belum_dicoba'] = 'Belum Dicoba';
    }
    $karakterLabels = [
        'kuah_hangat' => 'Kuah Hangat',
        'asam_segar' => 'Asam Segar',
        'bakar_panggang' => 'Panggang & Asap',
        'kudapan_kopi' => 'Kudapan & Kopi',
    ];
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
@endphp

<section class="pt-3 pt-lg-4 pb-3 pb-lg-4">
    <div class="container">
        <div class="hero-banner-card">
            <div class="auth-gorga-ribbon" aria-hidden="true"></div>
            @if($heroImgUrl)
                <img src="{{ $heroImgUrl }}" alt="" width="1200" height="520" fetchpriority="high" class="hero-banner-bg" aria-hidden="true">
            @endif
            <div class="hero-banner-scrim" aria-hidden="true"></div>

            <div class="hero-banner-body hero-banner-body--compact">
                <h1 class="mb-3">
                    Jelajahi Kuliner Khas &amp; Kedai Terverifikasi di Danau Toba
                </h1>
                <p class="hero-banner-lead mb-4">
                    Cek status kehalalan dengan jelas, baca cerita tradisi tiap hidangan, dan temukan tempat makan rekomendasi warga di 7 kabupaten Danau Toba.
                </p>

                <form action="{{ route('jelajah') }}" method="GET" class="hero-search-dock mb-4" role="search" aria-label="Pencarian kuliner Danau Toba">
                    <div class="hero-input-wrap hero-search-keyword">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <label for="heroSearchInput" class="visually-hidden">Cari hidangan atau kedai</label>
                        <input type="text"
                               id="heroSearchInput"
                               name="q"
                               class="form-control"
                               placeholder="Cari Arsik, Naniura, Mie Gomak...">
                    </div>
                    <div>
                        <label for="heroKabupaten" class="visually-hidden">Pilih Kabupaten</label>
                        <select id="heroKabupaten" name="kabupaten" class="form-select">
                            <option value="">Semua Kabupaten</option>
                            @foreach($wilayahs as $kab)
                                <option value="{{ $kab }}">{{ $kab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="heroStatusHalal" class="visually-hidden">Status Kehalalan</label>
                        <select id="heroStatusHalal" name="status_halal" class="form-select">
                            <option value="">Semua Status Halal</option>
                            <option value="halal">100% Halal</option>
                            <option value="halal_friendly">Halal-Friendly</option>
                            <option value="non_halal">Non-Halal</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-maroon hero-search-submit">Cari Kedai</button>
                </form>

                <div class="hero-stats-inline" aria-label="Ringkasan data pilihan">
                    <div>
                        <span class="hero-stat-num">{{ number_format($stats['pusaka'], 0, ',', '.') }}</span>
                        <span class="hero-stat-label d-block d-sm-inline ms-sm-1">Kuliner Khas Toba</span>
                    </div>
                    <div>
                        <span class="hero-stat-num">{{ number_format($stats['destinasi'], 0, ',', '.') }}</span>
                        <span class="hero-stat-label d-block d-sm-inline ms-sm-1">Kedai Pilihan</span>
                    </div>
                    <div>
                        <span class="hero-stat-num">{{ number_format($stats['diskusi'], 0, ',', '.') }}</span>
                        <span class="hero-stat-label d-block d-sm-inline ms-sm-1">Diskusi Warga</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 py-lg-5" id="cerita-makanan-beranda">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
            <div>
                <h2 class="h3 mb-1">Cerita Makanan Khas Toba</h2>
                <p id="storyEngineMeta" class="small text-muted-toba mb-1">
                    {{ $recoEngineLabel }} &middot; {{ $recoWaktuLabel }} &middot; Onan {{ $recoHariIni }}
                </p>
                <p class="small text-muted-toba mb-0">
                    Geser atau sentuh kartu untuk membaca asal-usul, waktu dimasak, rasa, dan adat penyajiannya.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span id="storySlideCounter" class="small fw-semibold text-muted-toba px-2" aria-live="polite">
                    {{ count($recoItems) > 0 ? '1 / ' . count($recoItems) . ($firstStoryTitle ? ' · ' . \Illuminate\Support\Str::limit($firstStoryTitle, 26) : '') : '0 / 0' }}
                </span>
                <button type="button"
                        id="btnStoryAutoToggle"
                        class="btn btn-subtle btn-sm"
                        aria-pressed="false"
                        aria-label="Jeda pergantian cerita otomatis">
                    <i class="bi bi-pause-fill" id="storyAutoIcon" aria-hidden="true"></i>
                    <span id="storyAutoText">Jeda</span>
                </button>
                <button type="button"
                        id="btnStoryPrev"
                        class="btn btn-subtle btn-icon-tap"
                        aria-label="Cerita makanan sebelumnya">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button"
                        id="btnStoryNext"
                        class="btn btn-subtle btn-icon-tap"
                        aria-label="Cerita makanan berikutnya">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="surface-flat p-3 p-md-4 mb-4">
            <div class="story-toolbar">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-2" role="group" aria-label="Mode rekomendasi cerita makanan">
                        <span class="small fw-semibold text-muted-toba me-1">Fokus cerita:</span>
                        @foreach($recoModes as $mKey => $mLabel)
                            <button type="button"
                                    class="chip-toba js-story-mode {{ $recoMode === $mKey ? 'active' : '' }}"
                                    data-mode="{{ $mKey }}"
                                    aria-pressed="{{ $recoMode === $mKey ? 'true' : 'false' }}">
                                {{ $mLabel }}
                            </button>
                        @endforeach
                    </div>

                    <form id="storyMoodForm" class="story-mood-form" role="search" aria-label="Sesuaikan rekomendasi cerita dengan selera atau suasana">
                        <label for="storyMoodInput" class="visually-hidden">Ketik selera atau suasana makan Anda</label>
                        <input type="text"
                               id="storyMoodInput"
                               name="suasana"
                               class="form-control"
                               maxlength="120"
                               placeholder="Mis. kuah hangat pagi, atau sajian adat...">
                        <button type="submit" id="btnStoryMoodSubmit" class="btn btn-outline-maroon btn-sm flex-shrink-0">
                            Sesuaikan
                        </button>
                    </form>
                </div>

                <div id="storyFetchStatus" class="small text-muted-toba d-none" role="status" aria-live="polite"></div>
            </div>
        </div>

        <div id="storyCarouselRegion"
             class="story-carousel-stage"
             role="region"
             aria-roledescription="carousel"
             aria-label="Cerita asal-usul, waktu masak, rasa, dan adat makanan khas Toba">
            <div id="storyCarouselViewport" class="story-carousel-viewport {{ count($recoItems) === 0 ? 'd-none' : '' }}">
                <div id="storyCarouselTrack" class="story-carousel-track">
                    @foreach($recoItems as $idx => $story)
                        @php
                            $topReason = $story['alasan_list'][0] ?? 'Rekomendasi pilihan untuk Anda';
                            $expandId = 'storyMore-' . $story['id'] . '-' . $idx;
                            $kedai = $story['kedai_utama'] ?? null;
                        @endphp
                        <div class="story-carousel-slide" data-index="{{ $idx }}" data-title="{{ $story['nama'] }}">
                            <article class="home-spotlight-card">
                                <div class="home-spotlight-media">
                                    @if(!empty($story['foto_url']))
                                        <img src="{{ $story['foto_url'] }}"
                                             alt="{{ $story['nama'] }}"
                                             width="480"
                                             height="300"
                                             @if($idx === 0) fetchpriority="high" @endif>
                                    @else
                                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center">
                                            <i class="bi bi-book fs-2 text-maroon mb-2" aria-hidden="true"></i>
                                            <span class="small text-muted-toba fw-semibold">{{ $story['nama'] }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="home-spotlight-body">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="{{ $story['badge_halal_class'] }}">{{ $story['label_halal'] }}</span>
                                            <span class="badge-otentik">{{ $story['label_andaliman'] }}</span>
                                        </div>
                                        <span class="small fw-semibold text-muted-toba">
                                            Kisaran Rp {{ number_format($story['kisaran_harga'], 0, ',', '.') }}/porsi
                                        </span>
                                    </div>

                                    <h3 class="h3 mb-1">{{ $story['nama'] }}</h3>
                                    <p class="small fw-semibold text-maroon mb-3">{{ $story['subjudul'] }}</p>

                                    <p class="story-reason-note small mb-3">
                                        <strong class="text-maroon">Cocok saat ini:</strong>
                                        {{ implode(' · ', array_slice($story['alasan_list'], 0, 2)) }}
                                    </p>

                                    <p class="small mb-2" style="line-height: 1.65;">
                                        <strong>Asal-Usul:</strong> {{ \Illuminate\Support\Str::limit($story['asal_usul'], 175) }}
                                    </p>
                                    <p class="small text-muted-toba mb-4" style="line-height: 1.65;">
                                        <strong>Cita Rasa:</strong> {{ \Illuminate\Support\Str::limit($story['profil_rasa'], 140) }}
                                    </p>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <button type="button"
                                                class="btn btn-subtle btn-sm js-story-expand"
                                                data-target="{{ $expandId }}"
                                                aria-expanded="false"
                                                aria-controls="{{ $expandId }}">
                                            <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                            <span>Lihat Waktu Saji &amp; Tata Adat</span>
                                        </button>
                                        <a href="{{ $story['url_cerita'] }}" class="btn btn-maroon btn-sm">
                                            Baca Cerita &amp; Rempah
                                        </a>
                                    </div>

                                    <div id="{{ $expandId }}" class="collapse story-expand-panel">
                                        <div class="story-callout small mb-3">
                                            <span class="story-callout-kicker">
                                                <span class="toba-diamond" aria-hidden="true"></span>
                                                Kisah Lengkap, Waktu Saji, &amp; Adat Batak
                                            </span>
                                            <p class="mb-2"><strong>Asal-Usul Lengkap:</strong> {{ $story['asal_usul'] }}</p>
                                            <p class="mb-2"><strong>Biasanya Dimasak &amp; Digunakan Kapan:</strong> {{ $story['waktu_sajian'] }}</p>
                                            <p class="mb-2"><strong>Bagaimana Rasanya:</strong> {{ $story['profil_rasa'] }}</p>
                                            <p class="{{ !empty($story['istilah_lokal']) ? 'mb-2' : 'mb-0' }}"><strong>Tata Adat Bila Digunakan:</strong> {{ $story['makna_adat'] }}</p>
                                            @if(!empty($story['istilah_lokal']))
                                                <p class="mb-0 text-muted-toba"><strong>Istilah Lokal:</strong> {{ $story['istilah_lokal'] }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($kedai)
                                        <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted-toba">
                                            <span>
                                                Kedai terkait:
                                                <a href="{{ $kedai['url'] }}" class="fw-semibold text-decoration-none text-maroon">{{ $kedai['nama'] }}</a>
                                                &middot; {{ $kedai['wilayah'] }}
                                            </span>
                                            @if($kedai['skor_berbobot'] !== null)
                                                <span>Skor {{ number_format($kedai['skor_berbobot'], 1) }}/5</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>

            <div id="storyTimerTrack" class="story-timer-track mt-3 {{ count($recoItems) === 0 ? 'd-none' : '' }}" aria-hidden="true">
                <div id="storyTimerFill" class="story-timer-fill"></div>
            </div>

            <div id="storyDotsNav" class="story-dots-row mt-2 {{ count($recoItems) === 0 ? 'd-none' : '' }}" role="tablist" aria-label="Pilih cerita makanan">
                @foreach($recoItems as $idx => $story)
                    <button type="button"
                            class="story-dot-btn js-story-dot {{ $idx === 0 ? 'active' : '' }}"
                            data-index="{{ $idx }}"
                            role="tab"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-label="Cerita {{ $idx + 1 }}: {{ $story['nama'] }}"
                            title="{{ $story['nama'] }}">
                        <span class="story-dot-pill" aria-hidden="true"></span>
                    </button>
                @endforeach
            </div>

            <div id="storyEmptyState" class="surface-flat p-4 text-center {{ count($recoItems) > 0 ? 'd-none' : '' }}">
                <p class="fw-bold mb-1">Belum ada cerita makanan untuk kombinasi filter ini.</p>
                <p class="small text-muted-toba mb-3">Kembalikan ke mode otomatis untuk melihat rekomendasi cerita kuliner Khas Toba.</p>
                <button type="button" id="btnStoryResetReco" class="btn btn-maroon btn-sm">Kembalikan Rekomendasi Otomatis</button>
            </div>
        </div>
    </div>
</section>

<div class="container">
    @include('partials.gorga-divider', ['spacingClass' => 'my-2'])
</div>

<section class="py-4 py-lg-5" id="pencocok-rasa">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="h3 mb-1">Pencocok Rasa &amp; Khas Toba</h2>
                <p class="small text-muted-toba mb-0">Pilih jenis rasa yang Anda inginkan untuk menyaring daftar hidangan khas secara cepat.</p>
            </div>
            <a href="{{ route('pusaka.index') }}" class="small fw-semibold text-maroon home-inline-cta flex-shrink-0">
                Lihat Semua Khas Toba
            </a>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter karakter rasa hidangan">
            <button type="button" class="chip-toba js-home-rasa active" data-karakter="semua" aria-pressed="true">
                Semua Karakter
            </button>
            @foreach($karakterLabels as $kKey => $kLabel)
                <button type="button" class="chip-toba js-home-rasa" data-karakter="{{ $kKey }}" aria-pressed="false">
                    {{ $kLabel }}
                </button>
            @endforeach
        </div>

        <div class="row g-4" id="homeRasaGrid">
            @forelse($pusakaList as $p)
                <div class="col-12 col-sm-6 col-lg-4 home-rasa-card" data-karakter="{{ $p->karakter_rasa }}">
                    <article class="card-toba card-interactive h-100 d-flex flex-column position-relative">
                        @if($p->url_foto)
                            <img src="{{ $p->url_foto }}"
                                 alt="{{ $p->nama }}"
                                 class="img-cover-16x10"
                                 width="480"
                                 height="300"
                                 loading="lazy">
                        @else
                            <div class="img-cover-16x10 d-flex flex-column align-items-center justify-content-center p-3 text-center">
                                <i class="bi bi-book fs-3 text-maroon mb-1" aria-hidden="true"></i>
                                <span class="small text-muted-toba">Foto sajian belum tersedia</span>
                            </div>
                        @endif

                        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="{{ $p->badge_halal_class }}">{{ $p->label_halal }}</span>
                                <span class="badge-otentik">{{ $p->label_andaliman }}</span>
                            </div>

                            <h3 class="h5 mb-2">
                                <a href="{{ route('pusaka.show', $p->slug) }}" class="stretched-link text-decoration-none" style="color: var(--toba-on-surface);">
                                    {{ $p->nama }}
                                </a>
                            </h3>
                            <p class="small text-muted-toba mb-4">{{ \Illuminate\Support\Str::limit($p->subjudul, 95) }}</p>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center small text-muted-toba">
                                <span>{{ $karakterLabels[$p->karakter_rasa] ?? 'Khas Toba' }}</span>
                                <span>{{ $p->jejak_users_count }} daftar cicip</span>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-flat p-4 text-center small text-muted-toba">
                        Belum ada data kuliner khas Toba tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        <p id="homeRasaEmpty" class="surface-flat p-4 text-center small text-muted-toba mt-4 d-none">
            Belum ada sajian khas pada karakter rasa ini di ringkasan Beranda. <a href="{{ route('pusaka.index') }}" class="fw-semibold text-maroon">Lihat direktori lengkap Khas Toba</a>.
        </p>
    </div>
</section>

<div class="container">
    @include('partials.gorga-divider', ['spacingClass' => 'my-2'])
</div>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="h3 mb-1">Sorotan Kedai Otentik Batak</h2>
                <p class="small text-muted-toba mb-0">Kedai pilihan yang menjaga resep asli daerah dan diulas langsung warga setempat.</p>
            </div>
            <a href="{{ route('jelajah', ['otentik' => 1]) }}" class="small fw-semibold text-maroon home-inline-cta flex-shrink-0">
                Lihat {{ $stats['destinasi'] }} Kedai Pilihan
            </a>
        </div>

        <div class="row g-4">
            @forelse($sorotanGrid as $item)
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="card-toba card-interactive h-100 d-flex flex-column position-relative">
                        @if($item->url_foto_utama)
                            <img src="{{ $item->url_foto_utama }}"
                                 alt="{{ $item->nama }}"
                                 class="img-cover-16x10"
                                 width="480"
                                 height="300"
                                 loading="lazy">
                        @else
                            <div class="img-cover-16x10 d-flex flex-column align-items-center justify-content-center p-3 text-center">
                                <i class="bi bi-cup-hot fs-3 text-maroon mb-1" aria-hidden="true"></i>
                                <span class="small text-muted-toba">Foto kedai belum tersedia</span>
                            </div>
                        @endif

                        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <span class="{{ $item->badge_halal_class }}">{{ $item->badge_halal_short }}</span>
                                @if($item->skor_berbobot !== null)
                                    <span class="badge-score-lokal">
                                        Skor {{ number_format($item->skor_berbobot, 1) }}/5
                                    </span>
                                @endif
                            </div>

                            <h3 class="h5 mb-2">
                                <a href="{{ route('destinasi.show', $item) }}" class="stretched-link text-decoration-none" style="color: var(--toba-on-surface);">
                                    {{ $item->nama }}
                                </a>
                            </h3>
                            <p class="small text-muted-toba mb-4">
                                {{ $item->wilayah->nama_kecamatan ?? '' }}, Kab. {{ $item->wilayah->kabupaten ?? 'Danau Toba' }}
                            </p>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center small">
                                <span class="fw-semibold text-maroon">
                                    Rp {{ number_format($item->harga_min ?? 15000, 0, ',', '.') }}/porsi
                                </span>
                                <span class="text-muted-toba">{{ $item->ulasans->count() }} ulasan</span>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-flat p-4 text-center small text-muted-toba">
                        Belum ada kedai otentik Batak yang ditampilkan saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<div class="container">
    @include('partials.gorga-divider', ['spacingClass' => 'my-2'])
</div>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="h3 mb-1">Jadwal Pasar Pekan (Onan)</h2>
                <p class="small text-muted-toba mb-0">Cek pasar tradisional mingguan yang buka hari ini beserta sajian khas yang mudah ditemui.</p>
            </div>
            <a href="{{ route('pusaka.index') }}" class="small fw-semibold text-maroon home-inline-cta flex-shrink-0">
                Lihat Panduan Lengkap
            </a>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Pilih hari pasar pekan Onan">
            @foreach($daftarHari as $h)
                <button type="button" class="chip-toba js-home-onan {{ $hariIni === $h ? 'active' : '' }}" data-hari="{{ $h }}">
                    {{ $h }}
                </button>
            @endforeach
        </div>

        <div class="surface-flat rounded-4 p-3 p-md-4 mb-5">
            @forelse($pasarOnanList as $onan)
                <div class="toba-list-row home-onan-card" data-hari="{{ $onan->hari_pekan }}">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div class="min-w-0">
                            <span class="small text-muted-toba d-block mb-1">
                                {{ $onan->nama_pasar }} &middot; {{ $onan->wilayah->kabupaten ?? 'Kawasan Toba' }}
                            </span>
                            <h3 class="h5 mb-1">Sajian Khas Hari {{ $onan->hari_pekan }}</h3>
                            <p class="small text-muted-toba mb-0">{{ $onan->sajian_khas }}</p>
                        </div>
                        <span class="badge-halal-murni flex-shrink-0 align-self-start align-self-sm-center">{{ $onan->jam_aktif }}</span>
                    </div>
                </div>
            @empty
                <p class="small text-muted-toba mb-0">Belum ada jadwal Pasar Pekan (Onan) terdaftar.</p>
            @endforelse
            <p id="homeOnanEmpty" class="small text-muted-toba mb-0 d-none">
                Belum ada jadwal Pasar Pekan (Onan) aktif terdaftar untuk hari yang dipilih.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-12 col-lg-7">
                <div class="surface-flat p-4 h-100 d-flex flex-column">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <h2 class="h4 mb-1">Forum Tanya Warga Lokal</h2>
                            <p class="small text-muted-toba mb-0">Diskusi langsung seputar jam buka, status halal kedai, dan adat sajian.</p>
                        </div>
                        <a href="{{ route('komunitas.index') }}" class="btn btn-outline-maroon btn-sm">Buka Forum</a>
                    </div>

                    <div class="d-flex flex-column flex-grow-1 justify-content-center">
                        @forelse($diskusiTerbaru as $tanya)
                            <div class="toba-list-row">
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <span class="badge-otentik">{{ $tanya->topik }}</span>
                                    @if($tanya->kabupaten)
                                        <span class="badge-halal-ramah">{{ $tanya->kabupaten }}</span>
                                    @endif
                                    @if($tanya->is_terjawab)
                                        <span class="badge-halal-murni">Terjawab</span>
                                    @endif
                                </div>
                                <h3 class="h6 mb-1">{{ $tanya->judul }}</h3>
                                <p class="small text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($tanya->isi, 115) }}</p>
                                <div class="d-flex flex-wrap justify-content-between gap-2 small text-muted-toba">
                                    <span>Oleh {{ $tanya->user->nama ?? 'Warga Toba Kuliner' }}</span>
                                    <span>{{ $tanya->jawabans->count() }} jawaban &middot; {{ $tanya->created_at?->diffForHumans() }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="small text-muted-toba mb-0">Belum ada diskusi aktif. Mulai ajukan pertanyaan di Forum Komunitas.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="surface-warm p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge-otentik mb-3">Akses Cepat Wisatawan</span>
                        <h2 class="h4 mb-2">Rencanakan Singgah atau Bagikan Info Kedai</h2>
                        <p class="small text-muted-toba mb-4" style="line-height: 1.65;">
                            Lihat lokasi kedai di peta 7 kabupaten, susun jadwal perjalanan kuliner, atau bantu lengkapi info kedai lokal di sekitar Danau Toba.
                        </p>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('peta') }}" class="btn btn-maroon w-100">Buka Peta Kuliner 7 Kabupaten</a>
                        <a href="{{ route('itinerary.index') }}" class="btn btn-outline-maroon w-100">Rencana Kunjungan Saya</a>
                        <a href="{{ auth()->check() ? route('kontribusi.index') : route('login') }}" class="btn btn-subtle w-100">Tambah Info atau Usulkan Kedai</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var oBtns = document.querySelectorAll('.js-home-onan');
    var oCards = document.querySelectorAll('.home-onan-card');
    var oEmpty = document.getElementById('homeOnanEmpty');

    function filterHomeOnan(hari) {
        oBtns.forEach(function (b) {
            var isAct = b.dataset.hari === hari;
            b.classList.toggle('active', isAct);
            b.setAttribute('aria-pressed', isAct ? 'true' : 'false');
        });
        var visibleCount = 0;
        oCards.forEach(function (c) {
            var show = !hari || c.dataset.hari === hari;
            c.classList.toggle('d-none', !show);
            if (show) visibleCount++;
        });
        if (oEmpty) {
            oEmpty.classList.toggle('d-none', visibleCount > 0 || oCards.length === 0);
        }
    }
    oBtns.forEach(function (b) {
        b.addEventListener('click', function () { filterHomeOnan(this.dataset.hari); });
    });
    filterHomeOnan(@json($hariIni));

    var rBtns = document.querySelectorAll('.js-home-rasa');
    var rCards = document.querySelectorAll('.home-rasa-card');
    var rEmpty = document.getElementById('homeRasaEmpty');

    function filterHomeRasa(karakter) {
        var target = karakter || 'semua';
        rBtns.forEach(function (b) {
            var isAct = b.dataset.karakter === target;
            b.classList.toggle('active', isAct);
            b.setAttribute('aria-pressed', isAct ? 'true' : 'false');
        });
        var visible = 0;
        rCards.forEach(function (card) {
            var show = target === 'semua' || card.dataset.karakter === target;
            card.classList.toggle('d-none', !show);
            if (show) visible++;
        });
        if (rEmpty) {
            rEmpty.classList.toggle('d-none', visible > 0 || rCards.length === 0);
        }
    }
    rBtns.forEach(function (b) {
        b.addEventListener('click', function () {
            filterHomeRasa(this.dataset.karakter);
        });
    });

    // Kelola auto-slide, sentuh/geser, jeda baca, dan pemuatan rekomendasi dinamis.
    var storyRegion = document.getElementById('storyCarouselRegion');
    var storyViewport = document.getElementById('storyCarouselViewport');
    var storyTrack = document.getElementById('storyCarouselTrack');
    var storyDotsNav = document.getElementById('storyDotsNav');
    var storyCounter = document.getElementById('storySlideCounter');
    var storyEngineMeta = document.getElementById('storyEngineMeta');
    var storyStatusEl = document.getElementById('storyFetchStatus');
    var storyEmptyState = document.getElementById('storyEmptyState');
    var storyTimerTrack = document.getElementById('storyTimerTrack');
    var storyTimerFill = document.getElementById('storyTimerFill');
    var btnAutoToggle = document.getElementById('btnStoryAutoToggle');
    var storyAutoIcon = document.getElementById('storyAutoIcon');
    var storyAutoText = document.getElementById('storyAutoText');
    var btnPrev = document.getElementById('btnStoryPrev');
    var btnNext = document.getElementById('btnStoryNext');
    var moodForm = document.getElementById('storyMoodForm');
    var moodInput = document.getElementById('storyMoodInput');
    var moodSubmit = document.getElementById('btnStoryMoodSubmit');
    var modeBtns = document.querySelectorAll('.js-story-mode');
    var btnResetReco = document.getElementById('btnStoryResetReco');

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var slideIntervalMs = 6500;
    var activeIndex = 0;
    var totalSlides = storyTrack ? storyTrack.children.length : 0;
    var userPaused = prefersReduced;
    var hoverPaused = false;
    var focusPaused = false;
    var expandPaused = false;
    var autoTimer = null;
    var activeMode = @json($recoMode);

    function escapeHtml(val) {
        return String(val === null || val === undefined ? '' : val)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function truncateText(text, maxLen) {
        var str = String(text || '');
        return str.length > maxLen ? str.slice(0, maxLen).trim() + '...' : str;
    }

    function formatRupiah(num) {
        return Number(num || 0).toLocaleString('id-ID');
    }

    function isAutoRunning() {
        return !userPaused && !hoverPaused && !focusPaused && !expandPaused && totalSlides > 1;
    }

    function syncAutoButton() {
        if (!btnAutoToggle) return;
        btnAutoToggle.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
        btnAutoToggle.setAttribute('aria-label', userPaused ? 'Putar pergantian cerita otomatis' : 'Jeda pergantian cerita otomatis');
        if (storyAutoIcon) {
            storyAutoIcon.className = userPaused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
        }
        if (storyAutoText) {
            storyAutoText.textContent = userPaused ? 'Putar' : 'Jeda';
        }
    }

    function restartTimerProgress() {
        if (!storyTimerFill) return;
        storyTimerFill.style.transition = 'none';
        storyTimerFill.style.width = '0%';
        if (!isAutoRunning()) return;
        void storyTimerFill.offsetWidth;
        storyTimerFill.style.transition = 'width ' + slideIntervalMs + 'ms linear';
        storyTimerFill.style.width = '100%';
    }

    function stopAutoTimer() {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
        }
        if (storyTimerFill) {
            storyTimerFill.style.transition = 'none';
            storyTimerFill.style.width = '0%';
        }
    }

    function scheduleAutoTimer() {
        stopAutoTimer();
        if (!isAutoRunning()) return;
        restartTimerProgress();
        autoTimer = setInterval(function () {
            goToSlide(activeIndex + 1, false);
        }, slideIntervalMs);
    }

    function updateCounterAndDots() {
        if (storyCounter) {
            var currentSlide = storyTrack && storyTrack.children[activeIndex] ? storyTrack.children[activeIndex] : null;
            var slideTitle = currentSlide ? currentSlide.getAttribute('data-title') || '' : '';
            storyCounter.textContent = totalSlides > 0
                ? (activeIndex + 1) + ' / ' + totalSlides + (slideTitle ? ' \u00b7 ' + truncateText(slideTitle, 26) : '')
                : '0 / 0';
        }
        if (storyDotsNav) {
            var dots = storyDotsNav.querySelectorAll('.js-story-dot');
            dots.forEach(function (dot, i) {
                var isAct = i === activeIndex;
                dot.classList.toggle('active', isAct);
                dot.setAttribute('aria-selected', isAct ? 'true' : 'false');
            });
        }
    }

    function collapseOpenPanels() {
        if (!storyTrack) return;
        storyTrack.querySelectorAll('.story-expand-panel.show').forEach(function (panel) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
                var inst = bootstrap.Collapse.getInstance(panel);
                if (inst) inst.hide();
                else panel.classList.remove('show');
            } else {
                panel.classList.remove('show');
            }
        });
        storyTrack.querySelectorAll('.js-story-expand').forEach(function (btn) {
            btn.setAttribute('aria-expanded', 'false');
        });
        expandPaused = false;
    }

    function goToSlide(idx, resetTimer) {
        if (!storyTrack || totalSlides === 0) return;
        activeIndex = ((idx % totalSlides) + totalSlides) % totalSlides;
        collapseOpenPanels();
        storyTrack.style.transform = 'translateX(-' + (activeIndex * 100) + '%)';
        updateCounterAndDots();
        if (resetTimer !== false) {
            scheduleAutoTimer();
        } else {
            restartTimerProgress();
        }
    }

    function bindExpandButtons() {
        if (!storyTrack) return;
        storyTrack.querySelectorAll('.js-story-expand').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(this.dataset.target);
                if (!target) return;
                var isCurrentlyOpen = target.classList.contains('show');
                if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
                    var collapse = bootstrap.Collapse.getOrCreateInstance(target, { toggle: false });
                    if (isCurrentlyOpen) collapse.hide();
                    else collapse.show();
                } else {
                    target.classList.toggle('show', !isCurrentlyOpen);
                }

                if (isCurrentlyOpen) {
                    this.setAttribute('aria-expanded', 'false');
                    expandPaused = false;
                    scheduleAutoTimer();
                } else {
                    this.setAttribute('aria-expanded', 'true');
                    expandPaused = true;
                    stopAutoTimer();
                }
            });
        });
    }

    function bindDotButtons() {
        if (!storyDotsNav) return;
        storyDotsNav.querySelectorAll('.js-story-dot').forEach(function (dot) {
            dot.addEventListener('click', function () {
                goToSlide(parseInt(this.dataset.index || '0', 10), true);
            });
        });
    }

    function renderRecommendedStories(data) {
        var items = Array.isArray(data.items) ? data.items : [];
        if (storyEngineMeta) {
            storyEngineMeta.textContent = (data.engine_label || 'Rekomendasi Kontekstual') +
                ' \u00b7 ' + (data.waktu_label || '') +
                ' \u00b7 Onan ' + (data.hari_ini || '');
        }

        if (!storyTrack || !storyDotsNav) return;

        if (items.length === 0) {
            storyViewport.classList.add('d-none');
            if (storyTimerTrack) storyTimerTrack.classList.add('d-none');
            storyDotsNav.classList.add('d-none');
            storyEmptyState.classList.remove('d-none');
            totalSlides = 0;
            activeIndex = 0;
            updateCounterAndDots();
            stopAutoTimer();
            return;
        }

        storyViewport.classList.remove('d-none');
        if (storyTimerTrack) storyTimerTrack.classList.remove('d-none');
        storyDotsNav.classList.remove('d-none');
        storyEmptyState.classList.add('d-none');

        storyTrack.innerHTML = items.map(function (story, idx) {
            var reasons = Array.isArray(story.alasan_list) && story.alasan_list.length
                ? story.alasan_list
                : ['Rekomendasi pilihan untuk Anda'];
            var expandId = 'storyMore-' + story.id + '-' + idx;
            var kedai = story.kedai_utama || null;
            var mediaHtml = story.foto_url
                ? '<img src="' + escapeHtml(story.foto_url) + '" alt="' + escapeHtml(story.nama) + '" width="480" height="300">'
                : '<div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center"><i class="bi bi-book fs-2 text-maroon mb-2" aria-hidden="true"></i><span class="small text-muted-toba fw-semibold">' + escapeHtml(story.nama) + '</span></div>';

            var kedaiFootHtml = kedai
                ? '<div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted-toba">' +
                    '<span>Kedai terkait: <a href="' + escapeHtml(kedai.url) + '" class="fw-semibold text-decoration-none text-maroon">' + escapeHtml(kedai.nama) + '</a> \u00b7 ' + escapeHtml(kedai.wilayah) + '</span>' +
                    (kedai.skor_berbobot !== null ? '<span>Skor ' + Number(kedai.skor_berbobot).toFixed(1) + '/5</span>' : '') +
                  '</div>'
                : '';

            var istilahHtml = story.istilah_lokal
                ? '<p class="mb-0 text-muted-toba"><strong>Istilah Lokal:</strong> ' + escapeHtml(story.istilah_lokal) + '</p>'
                : '';

            return '<div class="story-carousel-slide" data-index="' + idx + '" data-title="' + escapeHtml(story.nama) + '">' +
                '<article class="home-spotlight-card">' +
                    '<div class="home-spotlight-media">' +
                        mediaHtml +
                    '</div>' +
                    '<div class="home-spotlight-body">' +
                        '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">' +
                            '<div class="d-flex flex-wrap gap-2">' +
                                '<span class="' + escapeHtml(story.badge_halal_class) + '">' + escapeHtml(story.label_halal) + '</span>' +
                                '<span class="badge-otentik">' + escapeHtml(story.label_andaliman) + '</span>' +
                            '</div>' +
                            '<span class="small fw-semibold text-muted-toba">Kisaran Rp ' + formatRupiah(story.kisaran_harga) + '/porsi</span>' +
                        '</div>' +
                        '<h3 class="h3 mb-1">' + escapeHtml(story.nama) + '</h3>' +
                        '<p class="small fw-semibold text-maroon mb-3">' + escapeHtml(story.subjudul) + '</p>' +
                        '<p class="story-reason-note small mb-3"><strong class="text-maroon">Cocok saat ini:</strong> ' + escapeHtml(reasons.slice(0, 2).join(' \u00b7 ')) + '</p>' +
                        '<p class="small mb-2" style="line-height: 1.65;"><strong>Asal-Usul:</strong> ' + escapeHtml(truncateText(story.asal_usul, 175)) + '</p>' +
                        '<p class="small text-muted-toba mb-4" style="line-height: 1.65;"><strong>Cita Rasa:</strong> ' + escapeHtml(truncateText(story.profil_rasa, 140)) + '</p>' +
                        '<div class="d-flex flex-wrap gap-2 mb-3">' +
                            '<button type="button" class="btn btn-subtle btn-sm js-story-expand" data-target="' + expandId + '" aria-expanded="false" aria-controls="' + expandId + '">' +
                                '<i class="bi bi-chevron-down" aria-hidden="true"></i><span>Lihat Waktu Saji &amp; Tata Adat</span>' +
                            '</button>' +
                            '<a href="' + escapeHtml(story.url_cerita) + '" class="btn btn-maroon btn-sm">Baca Cerita &amp; Rempah</a>' +
                        '</div>' +
                        '<div id="' + expandId + '" class="collapse story-expand-panel">' +
                            '<div class="story-callout small mb-3">' +
                                '<span class="story-callout-kicker"><span class="toba-diamond" aria-hidden="true"></span>Kisah Lengkap, Waktu Saji, &amp; Adat Batak</span>' +
                                '<p class="mb-2"><strong>Asal-Usul Lengkap:</strong> ' + escapeHtml(story.asal_usul) + '</p>' +
                                '<p class="mb-2"><strong>Biasanya Dimasak &amp; Digunakan Kapan:</strong> ' + escapeHtml(story.waktu_sajian) + '</p>' +
                                '<p class="mb-2"><strong>Bagaimana Rasanya:</strong> ' + escapeHtml(story.profil_rasa) + '</p>' +
                                '<p class="' + (story.istilah_lokal ? 'mb-2' : 'mb-0') + '"><strong>Tata Adat Bila Digunakan:</strong> ' + escapeHtml(story.makna_adat) + '</p>' +
                                istilahHtml +
                            '</div>' +
                        '</div>' +
                        kedaiFootHtml +
                    '</div>' +
                '</article>' +
            '</div>';
        }).join('');

        storyDotsNav.innerHTML = items.map(function (story, idx) {
            return '<button type="button" class="story-dot-btn js-story-dot ' + (idx === 0 ? 'active' : '') + '" data-index="' + idx + '" role="tab" aria-selected="' + (idx === 0 ? 'true' : 'false') + '" aria-label="Cerita ' + (idx + 1) + ': ' + escapeHtml(story.nama) + '" title="' + escapeHtml(story.nama) + '">' +
                '<span class="story-dot-pill" aria-hidden="true"></span>' +
            '</button>';
        }).join('');

        totalSlides = items.length;
        bindExpandButtons();
        bindDotButtons();
        goToSlide(0, true);
    }

    function setFetchStatus(msg) {
        if (!storyStatusEl) return;
        if (!msg) {
            storyStatusEl.classList.add('d-none');
            storyStatusEl.textContent = '';
            return;
        }
        storyStatusEl.classList.remove('d-none');
        storyStatusEl.textContent = msg;
    }

    function fetchRecommendations(mode, suasana) {
        activeMode = mode || 'otomatis';
        modeBtns.forEach(function (btn) {
            var isAct = btn.dataset.mode === activeMode;
            btn.classList.toggle('active', isAct);
            btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
        });

        setFetchStatus('Menyusun urutan cerita makanan sesuai pilihan Anda...');
        if (moodSubmit) moodSubmit.disabled = true;

        var params = new URLSearchParams();
        params.set('preferensi', activeMode);
        if (suasana) params.set('suasana', suasana);

        fetch(@json(route('home.rekomendasi')) + '?' + params.toString(), {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (r) {
                if (!r.ok) throw new Error('Request failed');
                return r.json();
            })
            .then(function (data) {
                renderRecommendedStories(data);
                setFetchStatus('Urutan cerita makanan diperbarui sesuai rekomendasi.');
            })
            .catch(function () {
                setFetchStatus('Gagal memuat rekomendasi baru; menampilkan cerita yang tersedia.');
            })
            .finally(function () {
                if (moodSubmit) moodSubmit.disabled = false;
            });
    }

    if (storyTrack) {
        bindExpandButtons();
        bindDotButtons();
        syncAutoButton();
        scheduleAutoTimer();

        if (btnAutoToggle) {
            btnAutoToggle.addEventListener('click', function () {
                userPaused = !userPaused;
                syncAutoButton();
                scheduleAutoTimer();
            });
        }
        if (btnPrev) {
            btnPrev.addEventListener('click', function () {
                goToSlide(activeIndex - 1, true);
            });
        }
        if (btnNext) {
            btnNext.addEventListener('click', function () {
                goToSlide(activeIndex + 1, true);
            });
        }

        if (storyRegion) {
            storyRegion.addEventListener('mouseenter', function () {
                hoverPaused = true;
                stopAutoTimer();
            });
            storyRegion.addEventListener('mouseleave', function () {
                hoverPaused = false;
                scheduleAutoTimer();
            });
            storyRegion.addEventListener('focusin', function () {
                focusPaused = true;
                stopAutoTimer();
            });
            storyRegion.addEventListener('focusout', function () {
                focusPaused = false;
                scheduleAutoTimer();
            });
            storyRegion.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft') {
                    goToSlide(activeIndex - 1, true);
                } else if (e.key === 'ArrowRight') {
                    goToSlide(activeIndex + 1, true);
                }
            });
        }

        if (storyViewport) {
            var touchStartX = 0;
            var touchStartY = 0;
            var isTrackingTouch = false;

            storyViewport.addEventListener('touchstart', function (e) {
                if (e.touches.length !== 1) return;
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                isTrackingTouch = true;
                stopAutoTimer();
            }, { passive: true });

            storyViewport.addEventListener('touchend', function (e) {
                if (!isTrackingTouch || !e.changedTouches.length) return;
                isTrackingTouch = false;
                var dx = e.changedTouches[0].clientX - touchStartX;
                var dy = e.changedTouches[0].clientY - touchStartY;
                if (Math.abs(dx) >= 42 && Math.abs(dx) > Math.abs(dy)) {
                    goToSlide(dx < 0 ? activeIndex + 1 : activeIndex - 1, true);
                } else {
                    scheduleAutoTimer();
                }
            }, { passive: true });

            var mouseStartX = null;
            storyViewport.addEventListener('mousedown', function (e) {
                if (e.target.closest('button, a, input, select, textarea')) return;
                mouseStartX = e.clientX;
            });
            window.addEventListener('mouseup', function (e) {
                if (mouseStartX === null) return;
                var dx = e.clientX - mouseStartX;
                mouseStartX = null;
                if (Math.abs(dx) >= 50) {
                    goToSlide(dx < 0 ? activeIndex + 1 : activeIndex - 1, true);
                }
            });
        }
    }

    modeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            fetchRecommendations(this.dataset.mode, moodInput ? moodInput.value.trim() : '');
        });
    });

    if (moodForm) {
        moodForm.addEventListener('submit', function (e) {
            e.preventDefault();
            fetchRecommendations(activeMode, moodInput ? moodInput.value.trim() : '');
        });
    }

    if (btnResetReco) {
        btnResetReco.addEventListener('click', function () {
            if (moodInput) moodInput.value = '';
            fetchRecommendations('otomatis', '');
        });
    }
});
</script>
@endpush
