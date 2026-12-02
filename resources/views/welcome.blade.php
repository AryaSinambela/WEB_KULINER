@extends('layouts.app')

@section('title', 'Beranda | Toba Kuliner: Ensiklopedia Rasa & Komunitas Danau Toba')

@section('content')
<<<<<<< Updated upstream
<!-- 1. HERO SECTION -->
<section class="hero-toba section-toba">
    <div class="container-toba">
        <div class="row align-items-center g-5">
            <!-- Kolom Kiri Hero -->
            <div class="col-lg-7">
                <p class="eyebrow-toba mb-2">Kaldera Toba • Warisan Rasa Batak</p>

                <h1 class="fw-bold mb-3" style="font-size: clamp(32px, 3.8vw, 48px); line-height: 1.15; color: var(--toba-primary);">
                    Menelusuri Dapur Pusaka &amp; Cerita Rasa di Lingkar Danau Toba
                </h1>

                <p class="text-muted mb-4" style="font-size: 15.5px; line-height: 1.75; max-width: 540px;">
                    Panduan kuliner pilihan di 7 kabupaten kawasan Toba—lengkap dengan latar adat <em>Dalihan Na Tolu</em>, kejelasan status Halal hingga Non-Halal, serta penyusun rute wisata rasa.
                </p>

                <!-- Search Bar Ramping -->
                <form action="{{ route('jelajah') }}" method="GET" class="card-toba card-toba-static p-3 p-md-4 mb-4">
                    <div class="input-group pb-3 mb-3 border-bottom" style="border-color: var(--toba-border) !important;">
                        <span class="input-group-text bg-transparent border-0 ps-1"><i class="bi bi-search text-maroon"></i></span>
                        <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari Mie Gomak, Naniura, Arsik, atau nama lapau...">
                    </div>
                    <div class="row g-2 align-items-center">
                        <div class="col-sm-4">
                            <select name="kabupaten" class="form-select form-select-sm toba-input-soft py-2">
                                <option value="">Semua Wilayah</option>
=======
@php
    $heroFeatured = $sorotanOtentik->first();
    $karakterLabels = [
        'kuah_hangat' => 'Kuah Hangat',
        'asam_segar' => 'Asam Segar',
        'bakar_panggang' => 'Panggang & Asap',
        'kudapan_kopi' => 'Kudapan & Kopi',
    ];
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
@endphp

{{-- 1. HERO ASIMETRIS 7:5 --}}
<section class="py-4 py-lg-5 border-bottom" style="background-color: var(--toba-surface-container);">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-7">
                <h1 class="mb-3">
                    Kenali Cerita di Balik Rasa, Temukan Kedainya Bersama Warga Lokal
                </h1>
                <p class="text-muted-toba mb-4">
                    Platform etnogastronomi 7 Kabupaten Kaldera Toba yang memadukan kisah adat <em>Dalihan Na Tolu</em>, kejelasan status Halal hingga Non-Halal, serta ruang tanya-jawab langsung antara wisatawan dan warga lokal.
                </p>

                <form action="{{ route('jelajah') }}" method="GET" class="surface-flat p-3 p-md-4 mb-3" role="search" aria-label="Pencarian kuliner Danau Toba">
                    <div class="row g-2 align-items-end">
                        <div class="col-12">
                            <label for="heroSearchInput" class="form-label">Cari hidangan pusaka atau nama kedai</label>
                            <input type="text"
                                   id="heroSearchInput"
                                   name="q"
                                   class="form-control"
                                   placeholder="Contoh: Arsik, Naniura, Mie Gomak, atau Pasar Balige">
                        </div>
                        <div class="col-sm-4">
                            <label for="heroKabupaten" class="form-label">Kabupaten</label>
                            <select id="heroKabupaten" name="kabupaten" class="form-select">
                                <option value="">Semua Kabupaten</option>
>>>>>>> Stashed changes
                                @foreach($wilayahs as $kab)
                                    <option value="{{ $kab }}">{{ $kab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4">
<<<<<<< Updated upstream
                            <select name="otentik" class="form-select form-select-sm toba-input-soft py-2">
                                <option value="">Semua Kategori &amp; Status</option>
                                <option value="1">Hanya Otentik Batak</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-toba-primary btn-sm w-100 py-2">
                                Cari Kuliner <i class="bi bi-arrow-right ms-1"></i>
=======
                            <label for="heroStatusHalal" class="form-label">Klasifikasi Halal</label>
                            <select id="heroStatusHalal" name="status_halal" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="halal">100% Halal</option>
                                <option value="halal_friendly">Halal-Friendly</option>
                                <option value="non_halal">Non-Halal (Adat)</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-maroon w-100">
                                <i class="bi bi-search" aria-hidden="true"></i> Cari Kedai
>>>>>>> Stashed changes
                            </button>
                        </div>
                    </div>
                </form>

<<<<<<< Updated upstream
                <!-- Pintasan Jelajah -->
                <div class="d-flex flex-wrap align-items-center gap-2 small mb-5">
                    <span class="text-muted me-1">Populer:</span>
                    <a href="{{ route('jelajah', ['q' => 'Mie Gomak']) }}" class="chip-toba">Mie Gomak</a>
                    <a href="{{ route('jelajah', ['q' => 'Naniura']) }}" class="chip-toba">Naniura</a>
                    <a href="{{ route('jelajah', ['q' => 'Arsik']) }}" class="chip-toba">Arsik Ikan Mas</a>
                    <a href="{{ route('jelajah', ['q' => 'Kopi']) }}" class="chip-toba">Kopi Lintong</a>
                    <a href="{{ route('jelajah', ['otentik' => 1]) }}" class="chip-toba">Resep Otentik</a>
                </div>

                <!-- 3 Statistik Ringkas Tanpa Kotak Berlapis -->
                <div class="d-flex flex-wrap gap-4 gap-md-5 pt-3 border-top" style="border-color: var(--toba-border) !important; max-width: 520px;">
                    <div>
                        <h4 class="fw-bold mb-0 text-maroon">{{ max($stats['destinasi'], 240) }}+</h4>
                        <small class="text-muted">Kedai &amp; Lapau</small>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-maroon">{{ number_format(max($stats['ulasan_lokal'], 1800), 0, ',', '.') }}+</h4>
                        <small class="text-muted">Catatan Warga Lokal</small>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-maroon">7 Kabupaten</h4>
                        <small class="text-muted">Lingkar Kaldera</small>
=======
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('pusaka.index') }}" class="chip-toba active">Pencocok Rasa Interaktif</a>
                    <a href="{{ route('komunitas.index') }}" class="chip-toba">Tanya Warga Lokal</a>
                    <a href="{{ route('peta') }}" class="chip-toba">Peta Budaya &amp; Rute</a>
                    <a href="{{ route('jelajah', ['otentik' => 1]) }}" class="chip-toba">Kedai Otentik Batak</a>
                </div>

                <div class="row g-2 g-md-3">
                    <div class="col-4">
                        <div class="surface-flat p-2 p-md-3">
                            <span class="h4 d-block fw-bold text-maroon mb-0">{{ number_format($stats['pusaka'], 0, ',', '.') }}</span>
                            <span class="small text-muted-toba">Hidangan Pusaka</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="surface-flat p-2 p-md-3">
                            <span class="h4 d-block fw-bold text-maroon mb-0">{{ number_format($stats['destinasi'], 0, ',', '.') }}</span>
                            <span class="small text-muted-toba">Kedai Terkurasi</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="surface-flat p-2 p-md-3">
                            <span class="h4 d-block fw-bold text-maroon mb-0">{{ number_format($stats['diskusi'], 0, ',', '.') }}</span>
                            <span class="small text-muted-toba">Topik Tanya Lokal</span>
                        </div>
>>>>>>> Stashed changes
                    </div>
                </div>
            </div>

<<<<<<< Updated upstream
            <!-- Kolom Kanan Hero Visual Editorial -->
            <div class="col-lg-5">
                <div class="position-relative">
                    <div class="rounded-4 overflow-hidden shadow-sm border" style="border-color: var(--toba-border) !important;">
                        <img src="{{ \App\Models\FotoDestinasi::resolveImageUrl('images/hero/hero-arsik-toba.jpg') }}" 
                             alt="Arsik Ikan Mas Pusaka" class="w-100 object-fit-cover d-block" style="height: 440px;">
                    </div>

                    <!-- Caption Editorial Melayang -->
                    <div class="hero-floating-callout">
                        <span class="eyebrow-toba d-block mb-1" style="font-size: 10px;">Hidangan Adat Pilihan</span>
                        <strong class="d-block text-dark mb-1" style="font-size: 14px;">Arsik Ikan Mas Pusaka</strong>
                        <span class="text-muted d-block" style="font-size: 12px;">
                            RM Arsik Boru Tobing • Balige, Toba
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. 6 PILAR KATEGORI WARISAN KULINER -->
<section class="section-toba">
    <div class="container-toba">
        <div class="row align-items-end mb-5 g-3">
            <div class="col-lg-7">
                <p class="eyebrow-toba mb-1">Khasanah Rasa Batak</p>
                <h2 class="fw-bold mb-0" style="color: var(--toba-primary);">6 Pilar Warisan Kuliner</h2>
            </div>
            <div class="col-lg-5">
                <p class="text-muted small mb-0" style="line-height: 1.65;">
                    Dari sajian upacara adat hingga kudapan hangat di tepi dermaga, telusuri kekayaan resep Kaldera Toba berdasarkan bahan dan tradisi penyajiannya.
                </p>
            </div>
        </div>

        @php
            $katMeta = [
                ['img' => 'images/kategori/kategori-1-pusaka-ikan-kuah.jpg', 'tag' => 'Sajian Utama', 'desc' => 'Arsik ikan mas, Naniura asam jungga, dan sup ikan segar tangkapan perairan dalam Danau Toba.'],
                ['img' => 'images/kategori/kategori-2-mie-olahan-tepung.jpg', 'tag' => 'Sarapan & Onan', 'desc' => 'Mie Gomak kuah santan andaliman dan mie lidi goreng bumbu rias yang melegenda di setiap pasar pekan.'],
                ['img' => 'images/kategori/kategori-3-kudapan-kue-adat.jpg', 'tag' => 'Manisan Tradisi', 'desc' => 'Ombus-ombus hangat, Lapet daun pisang, Pohul-pohul kepal adat, hingga Kacang Sihobuk sangrai pasir.'],
                ['img' => 'images/kategori/kategori-4-kopi-teh-dataran-tinggi.jpg', 'tag' => 'Seduhan Lereng', 'desc' => 'Arabika Lintong Nihuta, kopi Sigararutang, teh daun kopi sangrai, dan bandrek jahe merah andaliman.'],
                ['img' => 'images/kategori/kategori-5-olahan-daging-tradisi.jpg', 'tag' => 'Pesta & Perayaan', 'desc' => 'Panggang tradisional, Saksang rempah kelapa gongseng, dan Dali Ni Horbo (olahan susu kerbau Samosir).'],
                ['img' => 'images/kategori/kategori-6-bumbu-sambal-khas.jpg', 'tag' => 'Rempah Endemik', 'desc' => 'Sambal Tuktuk ikan aso-aso, sambal rias kecombrang, dan ulekan merica Batak andaliman hijau segar.'],
            ];
        @endphp

        <div class="row g-4">
            @foreach($kategoris as $idx => $kat)
                @php $meta = $katMeta[$idx % count($katMeta)]; @endphp
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('jelajah', ['kategori_id' => $kat->id]) }}" class="text-decoration-none d-block h-100">
                        <div class="card-toba h-100 d-flex flex-column">
                            <div class="position-relative overflow-hidden" style="aspect-ratio: 16/10;">
                                <img src="{{ \App\Models\FotoDestinasi::resolveImageUrl($meta['img']) }}" class="w-100 h-100 object-fit-cover" alt="{{ $kat->nama }}">
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                                <div>
                                    <span class="eyebrow-toba d-block mb-1" style="font-size: 10.5px;">{{ $meta['tag'] }}</span>
                                    <h5 class="fw-bold mb-2 text-dark" style="font-size: 17.5px;">{{ $kat->nama }}</h5>
                                    <p class="text-muted small mb-0" style="font-size: 13px; line-height: 1.6;">{{ $meta['desc'] }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center small fw-semibold text-maroon" style="border-color: var(--toba-border) !important;">
                                    <span>{{ $kat->destinasi_count }} Lokasi</span>
                                    <i class="bi bi-arrow-right"></i>
                                </div>
                            </div>
=======
            <div class="col-lg-5">
                <div class="card-toba p-2 p-md-3" style="background-color: var(--toba-primary);">
                    <div class="position-relative rounded-3 overflow-hidden">
                        <span class="badge-otentik position-absolute top-0 start-0 m-3" style="z-index: 2;">
                            Kurasi Etnogastronomi
                        </span>
                        <img src="{{ \App\Models\FotoDestinasi::resolveImageUrl('images/hero/hero-arsik-toba.jpg') }}"
                             alt="{{ $heroFeatured ? $heroFeatured->nama . ', sajian kuliner kawasan Danau Toba' : 'Sajian Arsik Ikan Mas khas Danau Toba' }}"
                             width="640"
                             height="400"
                             fetchpriority="high"
                             class="img-cover-16x10 rounded-3">
                    </div>

                    <div class="surface-flat p-3 mt-2 d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            @if($heroFeatured)
                                <a href="{{ route('destinasi.show', $heroFeatured->id) }}" class="fw-bold text-decoration-none d-block text-truncate" style="color: var(--toba-on-surface);">
                                    {{ $heroFeatured->nama }}
                                </a>
                                <span class="small text-muted-toba d-block text-truncate">
                                    {{ $heroFeatured->wilayah->nama_kecamatan ?? '' }}, {{ $heroFeatured->wilayah->kabupaten ?? 'Kawasan Toba' }}
                                </span>
                            @else
                                <a href="{{ route('pusaka.index') }}" class="fw-bold text-decoration-none d-block" style="color: var(--toba-on-surface);">
                                    Arsik Ikan Mas &amp; Naniura
                                </a>
                                <span class="small text-muted-toba d-block">7 Kabupaten Kawasan Danau Toba</span>
                            @endif
>>>>>>> Stashed changes
                        </div>
                        @if($heroFeatured && $heroFeatured->rating_lokal !== null)
                            <span class="badge-otentik text-nowrap">{{ number_format($heroFeatured->rating_lokal, 1) }}/5 Lokal</span>
                        @else
                            <span class="badge-otentik text-nowrap">Terkurasi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<<<<<<< Updated upstream
<!-- 3. SOROTAN DESTINASI "OTENTIK BATAK" (3 KOLOM BERSIH & LEGA) -->
<section class="section-toba bg-surface-soft">
    <div class="container-toba">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
            <div>
                <p class="eyebrow-toba mb-1">Rekomendasi Kurator &amp; Warga Lokal</p>
                <h2 class="fw-bold mb-2" style="color: var(--toba-primary);">Sorotan Destinasi Otentik Batak</h2>
                <p class="text-muted small mb-0" style="max-width: 560px;">Kedai dan rumah makan yang menjaga kemurnian resep leluhur, rempah lokal, serta cerita budaya di balik hidangannya.</p>
            </div>
            <a href="{{ route('jelajah', ['otentik' => 1]) }}" class="fw-semibold text-decoration-none small text-maroon text-nowrap">
                Lihat Semua {{ max($stats['destinasi'], 10) }}+ Destinasi <i class="bi bi-arrow-right ms-1"></i>
=======
{{-- 2. FITUR INTERAKTIF: PENCOCOK RASA CEPAT & HARI ONAN HARI INI --}}
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="surface-flat p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h2 class="h4 mb-1">Pencocok Rasa Cepat</h2>
                            <p class="small text-muted-toba mb-0">Bingung mulai dari hidangan apa? Pilih preferensi Anda untuk rekomendasi langsung.</p>
                        </div>
                        <a href="{{ route('pusaka.index') }}" class="btn btn-outline-maroon btn-sm flex-shrink-0">Buka Versi Lengkap</a>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Pilih karakter hidangan cepat">
                        @foreach($karakterLabels as $kKey => $kName)
                            <button type="button" class="chip-toba js-home-karakter {{ $loop->first ? 'active' : '' }}" data-karakter="{{ $kKey }}">
                                {{ $kName }}
                            </button>
                        @endforeach
                    </div>

                    <div id="homeMatcherResults" class="row g-3">
                        @forelse($pusakaList as $p)
                            <div class="col-md-6 home-pusaka-item" data-karakter="{{ $p->karakter_rasa }}">
                                <div class="surface-warm p-3 rounded-3 h-100 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="{{ $p->badge_halal_class }}">{{ $p->label_halal }}</span>
                                        <span class="small fw-semibold">Rp {{ number_format($p->kisaran_harga, 0, ',', '.') }}</span>
                                    </div>
                                    <h3 class="h6 mb-1 mt-1">{{ $p->nama }}</h3>
                                    <p class="small text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($p->subjudul, 90) }}</p>
                                    <a href="{{ route('pusaka.show', $p->slug) }}" class="small fw-bold text-maroon mt-auto">
                                        Baca Makna Adat &amp; Kedai Penyaji
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="small text-muted-toba mb-0">Belum ada hidangan pusaka terdaftar.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="surface-flat p-3 p-md-4 h-100 d-flex flex-column">
                    <span class="badge-otentik align-self-start mb-2">Kalender Pasar Pekan (Hari Onan)</span>
                    <h2 class="h4 mb-1">Hari Onan Aktif: {{ $hariIni }}</h2>
                    <p class="small text-muted-toba mb-3">Jadwal pasar mingguan di sekitar Danau Toba tempat berburu kudapan pagi dan rempah segar.</p>

                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach($daftarHari as $h)
                            <button type="button" class="chip-toba js-home-onan {{ $hariIni === $h ? 'active' : '' }}" data-hari="{{ $h }}" style="min-height: 38px; font-size: 0.8rem;">
                                {{ $h }}
                            </button>
                        @endforeach
                    </div>

                    <div class="d-flex flex-column gap-2 mb-3">
                        @forelse($pasarOnanList as $onan)
                            <div class="surface-warm p-3 rounded-3 home-onan-card" data-hari="{{ $onan->hari_pekan }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small">{{ $onan->nama_pasar }}</strong>
                                    <span class="badge-otentik">{{ $onan->hari_pekan }}</span>
                                </div>
                                <span class="d-block small text-muted-toba">{{ $onan->jam_aktif }}</span>
                                <span class="d-block small mt-1">{{ $onan->sajian_khas }}</span>
                            </div>
                        @empty
                            <p class="small text-muted-toba mb-0">Belum ada jadwal Onan.</p>
                        @endforelse
                    </div>

                    <a href="{{ route('pusaka.index') }}" class="btn btn-subtle btn-sm mt-auto">Lihat Jadwal Lengkap 7 Kabupaten</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. KEDAI OTENTIK TERKURASI --}}
<section class="py-4 py-lg-5 border-top" style="background-color: var(--toba-surface-container);">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
            <div>
                <h2 class="h3 mb-1">Kedai dengan Kurasi Otentik Batak</h2>
                <p class="small text-muted-toba mb-0">Diverifikasi oleh Dewan Kurator berdasarkan keaslian resep, pemakaian rempah lokal, dan catatan komunitas.</p>
            </div>
            <a href="{{ route('jelajah', ['otentik' => 1]) }}" class="btn btn-outline-maroon btn-sm">
                Jelajahi {{ $stats['destinasi'] }} Kedai
>>>>>>> Stashed changes
            </a>
        </div>

        <div class="row g-4">
<<<<<<< Updated upstream
            @forelse($sorotanOtentik->take(6) as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card-toba h-100 d-flex flex-column position-relative">
                        <!-- Area Foto / Placeholder Bersih Tanpa Teks Duplikat -->
                        <div class="destinasi-card-img-wrap">
                            <div class="destinasi-placeholder-fallback">
                                <div class="placeholder-icon-circle">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                                <span class="placeholder-subtitle">Dokumentasi Foto Belum Tersedia</span>
                            </div>

                            @if(!empty($item->url_foto_utama))
                                <img src="{{ $item->url_foto_utama }}" 
                                     class="destinasi-card-img" 
                                     alt="{{ $item->nama }}"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.remove();">
                            @endif

                            <!-- Cukup 1 Badge Status Halal di Pojok Foto -->
                            <span class="badge {{ $item->badge_halal_class }} rounded-pill position-absolute top-0 end-0 m-3 shadow-sm" style="z-index: 3; font-size: 11px; font-weight: 600;">
=======
            @forelse($sorotanOtentik as $item)
                <div class="col-12 col-md-6 col-xl-3">
                    <article class="card-toba card-interactive h-100 d-flex flex-column">
                        <div class="position-relative">
                            <img src="{{ $item->url_foto_utama }}"
                                 alt="{{ $item->nama }}"
                                 class="img-cover-16x10"
                                 width="480"
                                 height="300"
                                 loading="lazy">
                            <span class="{{ $item->badge_halal_class }} position-absolute top-0 end-0 m-2">
>>>>>>> Stashed changes
                                {{ $item->badge_halal_short }}
                            </span>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="small text-muted-toba mb-1">
                                {{ $item->kategori->nama ?? 'Kuliner' }} | {{ $item->wilayah->kabupaten ?? 'Toba' }}
                            </span>
                            <h3 class="h5 mb-2">
                                <a href="{{ route('destinasi.show', $item->id) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                                    {{ $item->nama }}
                                </a>
                            </h3>
                            <p class="small text-muted-toba mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi, 95) }}</p>

<<<<<<< Updated upstream
                        <!-- Konten Kartu -->
                        <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <small class="text-muted text-truncate" style="font-size: 12px;">
                                        <i class="bi bi-geo-alt text-maroon me-1"></i>{{ $item->wilayah->nama_kecamatan ?? '' }}, {{ $item->wilayah->kabupaten ?? '' }}
                                    </small>
                                    <span class="small fw-semibold text-nowrap" style="color: var(--toba-on-secondary); font-size: 12px;">
                                        ★ {{ $item->rating_lokal ?: '4.9' }}
                                    </span>
                                </div>

                                <h5 class="fw-bold mb-2 line-clamp-2" style="font-size: 17px; line-height: 1.4;">
                                    <a href="{{ route('destinasi.show', $item) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ $item->nama }}
                                    </a>
                                </h5>

                                <p class="text-muted small mb-4 line-clamp-2" style="font-size: 13px; line-height: 1.6;">
                                    {{ $item->deskripsi }}
                                </p>
                            </div>

                            <!-- Footer Kartu Minimalis -->
                            <div class="pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: var(--toba-border) !important;">
                                <span class="small">
                                    <span class="text-muted">Mulai</span>
                                    <strong class="text-maroon ms-1">Rp {{ number_format($item->harga_min ?? 15000, 0, ',', '.') }}</strong>
                                </span>
                                <span class="small fw-semibold text-maroon">
                                    Baca Cerita <i class="bi bi-arrow-right ms-1"></i>
                                </span>
=======
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                                <span class="small fw-semibold text-maroon">
                                    Rp {{ number_format($item->harga_min ?? 15000, 0, ',', '.') }}
                                </span>
                                @if($item->rating_lokal !== null)
                                    <span class="badge-otentik">{{ number_format($item->rating_lokal, 1) }}/5 Lokal</span>
                                @else
                                    <span class="badge-otentik">Baru</span>
                                @endif
>>>>>>> Stashed changes
                            </div>
                            <a href="{{ route('destinasi.show', $item->id) }}" class="btn btn-maroon btn-sm w-100 mt-2">
                                Buka Kedai &amp; Cerita
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
<<<<<<< Updated upstream
                    <div class="p-5 text-center text-muted small rounded-4 border" style="border-color: var(--toba-border) !important;">
                        Belum ada destinasi otentik Batak yang ditampilkan saat ini.
                    </div>
=======
                    <div class="surface-flat p-4 text-center">Belum ada kedai berlabel Otentik Batak.</div>
>>>>>>> Stashed changes
                </div>
            @endforelse
        </div>
    </div>
</section>

<<<<<<< Updated upstream
<!-- 4. GEOSPASIAL & RUTE RASA (PETA EKSPLORASI 7 KABUPATEN LINGKAR DANAU) -->
<section class="section-toba">
    <div class="container-toba">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <p class="eyebrow-toba mb-1">Geospasial &amp; Rute Rasa</p>
                <h2 class="fw-bold mb-3" style="color: var(--toba-primary);">Peta 7 Kabupaten Lingkar Danau</h2>
                <p class="text-muted small mb-4" style="line-height: 1.7; font-size: 14px;">
                    Tiap sudut kaldera memiliki racikan rempah yang berbeda. Gunakan peta interaktif untuk menyaring kedai berdasarkan wilayah dan menyusun rute perjalanan dari titik awal ke tujuan.
                </p>

                @php
                    $kabChips = [
                        ['label' => 'Toba (Balige & Laguboti)', 'q' => 'Toba'],
                        ['label' => 'Samosir (Pangururan & Tuktuk)', 'q' => 'Samosir'],
                        ['label' => 'Simalungun (Parapat)', 'q' => 'Simalungun'],
                        ['label' => 'Tapanuli Utara (Tarutung)', 'q' => 'Tapanuli Utara'],
                        ['label' => 'Humbang Hasundutan', 'q' => 'Humbang Hasundutan'],
                        ['label' => 'Dairi (Silalahi)', 'q' => 'Dairi'],
                        ['label' => 'Karo (Tongging)', 'q' => 'Karo'],
                    ];
                @endphp
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach($kabChips as $chip)
                        <a href="{{ route('peta', ['q' => $chip['q']]) }}" class="chip-toba">
                            {{ $chip['label'] }}
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('peta') }}" class="btn btn-toba-primary px-4 py-2">
                    Buka Peta Interaktif <i class="bi bi-map ms-1"></i>
                </a>
            </div>

            <div class="col-lg-7">
                <div class="position-relative rounded-4 overflow-hidden border" style="cursor: pointer; border-color: var(--toba-border) !important;" id="homePreviewMapWrapper" title="Klik untuk membuka Peta Kuliner Interaktif">
                    <a href="{{ route('peta') }}" class="position-absolute bottom-0 start-0 m-3 btn btn-toba-primary btn-sm rounded-pill px-3 py-2 shadow-sm" style="z-index: 500; font-size: 12px;">
                        <i class="bi bi-geo-alt-fill text-warning me-1"></i> {{ max($stats['destinasi'], 10) }} Lokasi Terpetakan
                    </a>

                    <div id="homePreviewMap" style="height: 380px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. STANDAR KURASI GASTRONOMI DANAU TOBA -->
<section class="section-toba bg-surface-soft">
    <div class="container-toba">
        <div class="mb-5" style="max-width: 620px;">
            <p class="eyebrow-toba mb-1">Metodologi Penilaian Berbobot</p>
            <h2 class="fw-bold mb-2" style="color: var(--toba-primary);">Standar Kurasi Gastronomi Danau Toba</h2>
            <p class="text-muted small mb-0" style="line-height: 1.65; font-size: 14px;">
                Menjaga keaslian warisan dapur Batak melalui verifikasi resep berlapis dan sistem penilaian yang adil bagi wisatawan maupun masyarakat lokal.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 h-100 rounded-4 bg-white border" style="border-color: var(--toba-border) !important;">
                    <i class="bi bi-shield-check fs-4 text-maroon d-block mb-3"></i>
                    <h5 class="fw-bold mb-2" style="font-size: 16.5px;">4 Pilar Kurasi Adat</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.65;">
                        Setiap destinasi dinilai dari keaslian resep turun-temurun, pemakaian rempah lokal (andaliman &amp; asam jungga), teknik masak tradisional, serta cerita budaya di setiap menu.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 h-100 rounded-4 bg-white border" style="border-color: var(--toba-border) !important;">
                    <i class="bi bi-people fs-4 text-maroon d-block mb-3"></i>
                    <h5 class="fw-bold mb-2" style="font-size: 16.5px;">Bobot Suara Warga Lokal 1.5x</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.65;">
                        Ulasan dari warga lokal terverifikasi memiliki bobot 1.5x dibanding wisatawan umum (1.0x) untuk memastikan standar cita rasa asli Batak tidak terdistorsi selera komersial semata.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 h-100 rounded-4 bg-white border" style="border-color: var(--toba-border) !important;">
                    <i class="bi bi-sign-turn-right fs-4 text-maroon d-block mb-3"></i>
                    <h5 class="fw-bold mb-2" style="font-size: 16.5px;">Penyusun Rute &amp; Peta</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.65;">
                        Rangkai perjalanan kuliner berdampingan langsung dengan jadwal wisata alam (Bukit Holbung, Pantai Bulbul, Salib Kasih) lengkap dengan navigasi rute jalan raya.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. ULASAN & KESAKSIAN RASA TERKINI -->
@if($ulasanTerkini->count() > 0)
<section class="section-toba">
    <div class="container-toba">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-2">
            <div>
                <p class="eyebrow-toba mb-1">Suara Komunitas &amp; Pelancong</p>
                <h2 class="fw-bold mb-0" style="color: var(--toba-primary);">Ulasan &amp; Kesaksian Rasa Terkini</h2>
            </div>
            <small class="text-muted">Penilaian langsung dari warga lokal dan wisatawan yang telah berkunjung.</small>
        </div>

        <div class="row g-4">
            @foreach($ulasanTerkini as $ul)
                <div class="col-md-6">
                    <div class="card-toba card-toba-static p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width: 40px; height: 40px; background-color: {{ $ul->tipe_penilai === 'lokal' ? 'var(--toba-primary)' : 'var(--toba-secondary)' }};">
                                        {{ strtoupper(substr($ul->user->nama ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">{{ $ul->user->nama ?? 'Penjelajah Rasa' }}</h6>
                                        @if($ul->tipe_penilai === 'lokal')
                                            <span class="text-muted" style="font-size: 11.5px;">Warga Lokal Terverifikasi</span>
                                        @else
                                            <span class="text-muted" style="font-size: 11.5px;">Wisatawan Nusantara</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="small fw-bold" style="color: var(--toba-on-secondary);">★ {{ $ul->rating_umum }}.0</span>
                            </div>
                            <p class="text-muted small mb-4" style="line-height: 1.7; font-size: 13.5px;">"{{ $ul->komentar }}"</p>
                        </div>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center small" style="border-color: var(--toba-border) !important; font-size: 12px;">
                            <a href="{{ route('destinasi.show', $ul->destinasi_id) }}" class="fw-semibold text-decoration-none text-maroon">
                                {{ $ul->destinasi->nama ?? '' }}
                            </a>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($ul->created_at)->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 7. DUAL CTA BANNER (WISATAWAN & MITRA UMKM) -->
<section class="section-toba">
    <div class="container-toba">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="p-4 p-lg-5 rounded-4 text-white h-100 d-flex flex-column justify-content-between"
                     style="background: linear-gradient(135deg, #6B0119 0%, #8B1E2D 100%);">
                    <div>
                        <p class="text-uppercase fw-bold mb-2" style="color: var(--toba-secondary-container); font-size: 11px; letter-spacing: 0.08em;">
                            Rencanakan Perjalanan Kuliner
                        </p>
                        <h3 class="font-headline text-white fw-bold mb-3">Mulai Rancang Petualangan Rasa Danau Toba Anda</h3>
                        <p class="text-white-50 small mb-4" style="max-width: 480px; line-height: 1.7; font-size: 13.5px;">
                            Simpan kedai favorit, gabungkan dengan jadwal kunjungan wisata alam, dan bagikan ulasan otentik Anda bersama komunitas.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('itinerary.index') }}" class="btn btn-toba-gold px-4 py-2 small">Buat Rencana Kunjungan</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-2 small rounded-3">Daftar Akun Penjelajah</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card-toba card-toba-static p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <i class="bi bi-shop fs-4 text-maroon d-block mb-3"></i>
                        <h4 class="fw-bold mb-2" style="color: var(--toba-primary);">Miliki Kedai Warisan Kuliner Toba?</h4>
                        <p class="text-muted small mb-4" style="line-height: 1.7; font-size: 13.5px;">
                            Daftarkan usaha kuliner Anda secara gratis, tampil di peta resmi wisatawan, dan ajukan sertifikasi <strong>Label Kuliner Otentik Batak</strong> kepada tim kurator kami.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('umkm.register') }}" class="btn btn-toba-secondary w-100 py-2 mb-2">
                            Daftarkan Usaha Kuliner (UMKM) <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <div class="text-center">
                            <a href="{{ route('umkm.login') }}" class="text-muted text-decoration-none" style="font-size: 12px;">
                                Sudah terdaftar? <strong class="text-maroon">Masuk Portal Mitra</strong>
                            </a>
                        </div>
=======
{{-- 4. INTERAKSI KOMUNITAS & KONTRIBUSI PENGGUNA --}}
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="surface-flat p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 mb-0">Tanya Warga Lokal Terbaru</h2>
                        <a href="{{ route('komunitas.index') }}" class="small fw-bold">Semua Diskusi</a>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        @forelse($diskusiTerbaru as $tanya)
                            <div class="surface-warm p-3 rounded-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge-otentik">{{ $tanya->topik }}</span>
                                    <span class="small text-muted-toba">{{ $tanya->jawabans->count() }} jawaban</span>
                                </div>
                                <h3 class="h6 mb-1">{{ $tanya->judul }}</h3>
                                <p class="small text-muted-toba mb-0">{{ \Illuminate\Support\Str::limit($tanya->isi, 100) }}</p>
                            </div>
                        @empty
                            <p class="small text-muted-toba mb-0">Belum ada diskusi komunitas.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="surface-flat p-3 p-md-4 h-100 d-flex flex-column">
                    <span class="badge-otentik align-self-start mb-2">Peran Kolaborasi 2 Arah</span>
                    <h2 class="h4 mb-2">Punya Info Kedai Baru, Menu Khas, atau Pembaruan Jam Buka?</h2>
                    <p class="small text-muted-toba mb-3">
                        Toba Kuliner kini digerakkan bersama oleh Pengguna Komunitas (Wisatawan &amp; Warga Lokal) dan Dewan Kurator. Anda dapat mengusulkan kedai baru, menambahkan menu beserta ceritanya, maupun menyunting info lapangan melalui fitur Wiki-Edit.
                    </p>

                    <div class="row g-2 mb-4">
                        <div class="col-12 col-sm-6">
                            <div class="surface-warm p-3 rounded-3 h-100">
                                <strong class="d-block small mb-1">Pengguna Komunitas</strong>
                                <span class="d-block small text-muted-toba">Bertanya, mengulas jujur, mencatat Paspor Rasa, serta mengusulkan &amp; menyunting info kedai.</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="surface-warm p-3 rounded-3 h-100">
                                <strong class="d-block small mb-1">Dewan Kurator Admin</strong>
                                <span class="d-block small text-muted-toba">Menjaga mutu Cerita Induk Hidangan Pusaka, menyetujui usulan, dan mengesahkan Label Otentik.</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        <a href="{{ route('kontribusi.index') }}" class="btn btn-maroon">Kirim Kontribusi Sekarang</a>
                        <a href="{{ route('komunitas.index') }}" class="btn btn-outline-maroon">Masuk ke Ruang Komunitas</a>
>>>>>>> Stashed changes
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
    var kBtns = document.querySelectorAll('.js-home-karakter');
    var pCards = document.querySelectorAll('.home-pusaka-item');
    function filterHomeKarakter(k) {
        kBtns.forEach(function (b) { b.classList.toggle('active', b.dataset.karakter === k); });
        pCards.forEach(function (c) { c.classList.toggle('d-none', k && c.dataset.karakter !== k); });
    }
    kBtns.forEach(function (b) {
        b.addEventListener('click', function () { filterHomeKarakter(this.dataset.karakter); });
    });
    if (kBtns.length) filterHomeKarakter(kBtns[0].dataset.karakter);

    var oBtns = document.querySelectorAll('.js-home-onan');
    var oCards = document.querySelectorAll('.home-onan-card');
    function filterHomeOnan(hari) {
        oBtns.forEach(function (b) { b.classList.toggle('active', b.dataset.hari === hari); });
        oCards.forEach(function (c) { c.classList.toggle('d-none', hari && c.dataset.hari !== hari); });
    }
    oBtns.forEach(function (b) {
        b.addEventListener('click', function () { filterHomeOnan(this.dataset.hari); });
    });
    filterHomeOnan(@json($hariIni));
});
</script>
@endpush