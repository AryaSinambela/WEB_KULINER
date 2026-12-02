@extends('layouts.app')

@section('title', 'Beranda — Toba Kuliner')

@section('content')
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
                                @foreach($wilayahs as $kab)
                                    <option value="{{ $kab }}">{{ $kab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="otentik" class="form-select form-select-sm toba-input-soft py-2">
                                <option value="">Semua Kategori &amp; Status</option>
                                <option value="1">Hanya Otentik Batak</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-toba-primary btn-sm w-100 py-2">
                                Cari Kuliner <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </form>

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
                    </div>
                </div>
            </div>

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
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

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
            </a>
        </div>

        <div class="row g-4">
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
                                {{ $item->badge_halal_short }}
                            </span>
                        </div>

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
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-5 text-center text-muted small rounded-4 border" style="border-color: var(--toba-border) !important;">
                        Belum ada destinasi otentik Batak yang ditampilkan saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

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
    const previewMapEl = document.getElementById('homePreviewMap');
    if (previewMapEl) {
        const petaUrl = "{{ route('peta') }}";
        const pMap = L.map('homePreviewMap', {
            scrollWheelZoom: false,
            zoomControl: false
        }).setView([2.4800, 98.9000], 9);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(pMap);

        pMap.on('click', function () {
            window.location.href = petaUrl;
        });

        function createHomePin(bgColor, iconClass) {
            return L.divIcon({
                className: '',
                html: `<div style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);background:${bgColor};border:2px solid #fff;box-shadow:0 3px 8px rgba(0,0,0,0.35);">
                         <i class="bi ${iconClass}" style="transform:rotate(45deg);color:#fff;font-size:12px;"></i>
                       </div>`,
                iconSize: [28, 28],
                iconAnchor: [14, 28],
                tooltipAnchor: [0, -26]
            });
        }

        fetch("{{ route('peta.data') }}")
            .then(r => r.json())
            .then(res => {
                const bounds = [];

                res.data.forEach(item => {
                    bounds.push([item.latitude, item.longitude]);
                    const pinColor = item.is_otentik_batak ? '#C9A24B' : '#8B1E2D';
                    const pinIcon = item.is_otentik_batak ? 'bi-award-fill' : 'bi-shop';

                    const marker = L.marker([item.latitude, item.longitude], {
                        icon: createHomePin(pinColor, pinIcon)
                    }).addTo(pMap);

                    marker.bindTooltip(`<strong>${item.nama}</strong><br><small>${item.kecamatan}, ${item.kabupaten} (Klik ke Peta Kuliner)</small>`, {
                        direction: 'top'
                    });

                    marker.on('click', function (e) {
                        L.DomEvent.stopPropagation(e);
                        window.location.href = `${petaUrl}?q=${encodeURIComponent(item.nama)}`;
                    });
                });

                if (res.wisata_alam) {
                    res.wisata_alam.forEach(wa => {
                        const waMarker = L.marker([wa.latitude, wa.longitude], {
                            icon: createHomePin('#198754', 'bi-tree-fill')
                        }).addTo(pMap);

                        waMarker.bindTooltip(`<strong>${wa.nama}</strong><br><small>Wisata Alam • Klik ke Peta Kuliner</small>`, {
                            direction: 'top'
                        });

                        waMarker.on('click', function (e) {
                            L.DomEvent.stopPropagation(e);
                            window.location.href = petaUrl;
                        });
                    });
                }

                if (bounds.length > 0) {
                    pMap.fitBounds(bounds, { padding: [25, 25] });
                }
            });
    }
});
</script>
@endpush