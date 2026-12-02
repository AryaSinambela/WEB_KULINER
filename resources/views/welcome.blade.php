@extends('layouts.app')

@section('title', 'Beranda | Toba Kuliner: Ensiklopedia Rasa & Komunitas Danau Toba')

@section('content')
@php
    $heroFeatured = $sorotanOtentik->first();
    $heroImgUrl = \App\Models\FotoDestinasi::resolveImageUrl('images/hero/hero-arsik-toba.jpg');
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
                                @foreach($wilayahs as $kab)
                                    <option value="{{ $kab }}">{{ $kab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4">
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
                            </button>
                        </div>
                    </div>
                </form>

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
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-toba p-2 p-md-3" style="background-color: var(--toba-primary);">
                    <div class="position-relative rounded-3 overflow-hidden">
                        <span class="badge-otentik position-absolute top-0 start-0 m-3" style="z-index: 2;">
                            Kurasi Etnogastronomi
                        </span>
                        @if($heroImgUrl)
                            <img src="{{ $heroImgUrl }}"
                                 alt="{{ $heroFeatured ? $heroFeatured->nama . ', sajian kuliner kawasan Danau Toba' : 'Sajian Arsik Ikan Mas khas Danau Toba' }}"
                                 width="640"
                                 height="400"
                                 fetchpriority="high"
                                 class="img-cover-16x10 rounded-3">
                        @else
                            <div class="img-cover-16x10 rounded-3 d-flex flex-column align-items-center justify-content-center p-4 text-center">
                                <i class="bi bi-cup-hot fs-1 text-maroon mb-2" aria-hidden="true"></i>
                                <span class="small text-muted-toba fw-semibold">Dokumentasi Kuliner Kaldera Toba</span>
                            </div>
                        @endif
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
                                    <p class="small text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($p->subjudul ?? '', 90) }}</p>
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
            </a>
        </div>

        <div class="row g-4">
            @forelse($sorotanOtentik as $item)
                <div class="col-12 col-md-6 col-xl-3">
                    <article class="card-toba card-interactive h-100 d-flex flex-column">
                        <div class="position-relative">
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
                            <span class="{{ $item->badge_halal_class }} position-absolute top-0 end-0 m-2">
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
                            <p class="small text-muted-toba mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi ?? '', 95) }}</p>

                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                                <span class="small fw-semibold text-maroon">
                                    Rp {{ number_format($item->harga_min ?? 15000, 0, ',', '.') }}
                                </span>
                                @if($item->rating_lokal !== null)
                                    <span class="badge-otentik">{{ number_format($item->rating_lokal, 1) }}/5 Lokal</span>
                                @else
                                    <span class="badge-otentik">Baru</span>
                                @endif
                            </div>
                            <a href="{{ route('destinasi.show', $item->id) }}" class="btn btn-maroon btn-sm w-100 mt-2">
                                Buka Kedai &amp; Cerita
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-flat p-4 text-center">Belum ada kedai berlabel Otentik Batak.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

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
                                <p class="small text-muted-toba mb-0">{{ \Illuminate\Support\Str::limit($tanya->isi ?? '', 100) }}</p>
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