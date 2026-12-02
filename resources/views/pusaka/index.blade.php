@extends('layouts.app')

@section('title', 'Ensiklopedia Hidangan Pusaka & Pencocok Rasa | Toba Kuliner')

@section('content')
@php
    $waktuMap = [
        'pagi' => 'Pagi & Sarapan (06:30-10:30)',
        'siang' => 'Siang & Jam Makan (11:00-14:30)',
        'sore' => 'Sore & Kedai Kopi (15:00-20:00)',
    ];
    $karakterMap = [
        'kuah_hangat' => 'Kuah Rempah Hangat',
        'asam_segar' => 'Asam Segar & Mentah',
        'bakar_panggang' => 'Panggang & Asap',
        'kudapan_kopi' => 'Kudapan, Kue, & Kopi',
    ];
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
@endphp

<section class="py-4 py-lg-5 border-bottom" style="background-color: var(--toba-surface-container);">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <h1 class="mb-3">Atlas Hidangan Pusaka &amp; Cerita Adat Batak Kaldera Toba</h1>
                <p class="text-muted-toba mb-0">
                    Kenali asal-usul, tata krama adat, dan anatomi rempah tiap hidangan warisan leluhur sebelum mencari kedai penyajinya. Gunakan Pencocok Rasa di bawah untuk menyaring hidangan yang paling sesuai dengan selera Anda hari ini.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="surface-flat p-3 p-md-4 d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted-toba fw-semibold">Koleksi Terkurasi</span>
                        <span class="fw-bold">{{ $pusakas->count() }} Hidangan Pusaka</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted-toba fw-semibold">Pasar Pekan Terdata</span>
                        <span class="fw-bold">{{ $pasarOnans->count() }} Onan Mingguan</span>
                    </div>
                    @auth
                        <a href="{{ route('profil.paspor') }}" class="btn btn-maroon btn-sm mt-2">
                            <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                            Buka Paspor Jejak Rasa ({{ count($jejakSayaIds) }}/{{ $pusakas->count() }})
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-maroon btn-sm mt-2">
                            <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                            Masuk untuk Tandai Paspor Rasa
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Fitur Interaktif 1: Pencocok Rasa Toba --}}
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="surface-flat p-3 p-md-4 mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <h2 class="h4 mb-1">Pencocok Rasa Toba Interaktif</h2>
                    <p class="small text-muted-toba mb-0">Pilih preferensi kehalalan, toleransi getar andaliman, karakter sajian, dan waktu makan Anda.</p>
                </div>
                <button type="button" id="resetMatcherBtn" class="btn btn-subtle btn-sm align-self-start">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Atur Ulang Pilihan
                </button>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <label for="filterHalal" class="form-label">1. Preferensi Kehalalan</label>
                    <select id="filterHalal" class="form-select matcher-control">
                        <option value="semua">Semua Status Kehalalan</option>
                        <option value="halal">100% Halal</option>
                        <option value="halal_friendly">Halal-Friendly (Bebas Babi/Lard)</option>
                        <option value="non_halal">Kuliner Adat Non-Halal</option>
                    </select>
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="filterAndaliman" class="form-label">2. Toleransi Getar Andaliman</label>
                    <select id="filterAndaliman" class="form-select matcher-control">
                        <option value="semua">Semua Level Pedas Getir</option>
                        <option value="1">Level 1: Lembut / Tanpa Getar</option>
                        <option value="2">Level 2: Getar Rempah Sedang</option>
                        <option value="3">Level 3: Getar Andaliman Kuat</option>
                    </select>
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="filterKarakter" class="form-label">3. Karakter Hidangan</label>
                    <select id="filterKarakter" class="form-select matcher-control">
                        <option value="semua">Semua Karakter Masakan</option>
                        @foreach($karakterMap as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="filterWaktu" class="form-label">4. Waktu Santap</label>
                    <select id="filterWaktu" class="form-select matcher-control">
                        <option value="semua">Semua Waktu Makan</option>
                        @foreach($waktuMap as $val => $label)
                            <option value="{{ $val }}" {{ $waktuAktif === $val ? '' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                <p id="matcherCounter" class="small fw-semibold mb-0">
                    Menampilkan <span id="matcherCountNum">{{ $pusakas->count() }}</span> dari {{ $pusakas->count() }} hidangan pusaka.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($waktuMap as $wKey => $wLabel)
                        <button type="button"
                                class="chip-toba js-quick-waktu {{ $waktuAktif === $wKey ? '' : '' }}"
                                data-waktu="{{ $wKey }}">
                            <i class="bi bi-clock" aria-hidden="true"></i> {{ ucfirst($wKey) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Daftar Hidangan Pusaka + Bedah Anatomi Rempah --}}
        <div id="pusakaGrid" class="row g-4">
            @forelse($pusakas as $item)
                @php
                    $sudahDicicipi = in_array($item->id, $jejakSayaIds, true);
                    $rempahList = is_array($item->anatomi_rempah) ? $item->anatomi_rempah : [];
                @endphp
                <div class="col-12 col-md-6 col-xl-4 pusaka-card-col"
                     data-halal="{{ $item->status_halal }}"
                     data-andaliman="{{ $item->level_andaliman }}"
                     data-karakter="{{ $item->karakter_rasa }}"
                     data-waktu="{{ $item->waktu_terbaik }}">
                    <article class="card-toba card-interactive h-100 d-flex flex-column">
                        <div class="position-relative">
                            @if($item->url_foto)
                                <img src="{{ $item->url_foto }}"
                                     alt="{{ $item->nama }}"
                                     class="img-cover-16x10"
                                     width="640"
                                     height="400"
                                     loading="lazy">
                            @else
                                <div class="img-cover-16x10 d-flex flex-column align-items-center justify-content-center p-3 text-center">
                                    <i class="bi bi-journal-richtext fs-3 text-maroon mb-1" aria-hidden="true"></i>
                                    <span class="small text-muted-toba">Ilustrasi hidangan pusaka</span>
                                </div>
                            @endif
                            <div class="position-absolute top-0 start-0 p-2 d-flex flex-wrap gap-1">
                                <span class="{{ $item->badge_halal_class }}">{{ $item->label_halal }}</span>
                            </div>
                        </div>

                        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge-otentik">{{ $item->label_andaliman }}</span>
                                <span class="small text-muted-toba fw-semibold">Rp {{ number_format($item->kisaran_harga, 0, ',', '.') }}</span>
                            </div>

                            <h3 class="h4 mb-1">
                                <a href="{{ route('pusaka.show', $item->slug) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                                    {{ $item->nama }}
                                </a>
                            </h3>
                            <p class="small fw-semibold text-maroon mb-2">{{ $item->subjudul }}</p>
                            <p class="small text-muted-toba mb-3">{{ \Illuminate\Support\Str::limit($item->asal_usul, 145) }}</p>

                            @if(count($rempahList) > 0)
                                <div class="surface-warm p-2 rounded-3 mb-3">
                                    <span class="d-block fw-bold mb-2" style="font-size: 0.78rem;">Bedah Rempah &amp; Bahan Inti (klik untuk detail):</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($rempahList as $idx => $rempah)
                                            @php
                                                $detailRempah = trim(($rempah['peran'] ?? '') . '. ' . ($rempah['rasa'] ?? '') . (!empty($rempah['adat']) ? ' Makna adat: ' . $rempah['adat'] : ''));
                                            @endphp
                                            <button type="button"
                                                    class="btn btn-subtle btn-sm js-rempah-btn"
                                                    style="min-height: 36px; font-size: 0.78rem;"
                                                    data-nama="{{ $rempah['nama'] ?? 'Rempah Lokal' }}"
                                                    data-fungsi="{{ $detailRempah ?: 'Pembentuk karakter rasa khas Danau Toba.' }}"
                                                    data-target="rempah-info-{{ $item->id }}">
                                                {{ $rempah['nama'] ?? 'Rempah' }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <p id="rempah-info-{{ $item->id }}" class="small text-muted-toba mt-2 mb-0" style="min-height: 1.4rem;">
                                        Pilih salah satu bahan di atas untuk membaca fungsinya pada resep ini.
                                    </p>
                                </div>
                            @endif

                            <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                <a href="{{ route('pusaka.show', $item->slug) }}" class="btn btn-maroon btn-sm">
                                    Baca Cerita &amp; Cari Kedai
                                </a>
                                @auth
                                    <form action="{{ route('pusaka.jejak', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $sudahDicicipi ? 'btn-subtle' : 'btn-outline-maroon' }}">
                                            <i class="bi {{ $sudahDicicipi ? 'bi-check2-circle' : 'bi-bookmark-plus' }}" aria-hidden="true"></i>
                                            {{ $sudahDicicipi ? 'Sudah Dicoba' : 'Tandai Dicoba' }}
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-flat p-5 text-center">
                        <p class="fw-bold mb-1">Belum ada data Hidangan Pusaka.</p>
                        <p class="small text-muted-toba mb-0">Dewan Kurator sedang menyiapkan entri warisan gastronomi kawasan Toba.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div id="matcherEmptyState" class="surface-flat p-4 p-md-5 text-center mt-4 d-none">
            <h3 class="h5 mb-2">Belum ada hidangan pusaka yang cocok persis dengan kombinasi filter ini</h3>
            <p class="small text-muted-toba mb-3">Coba longgarkan salah satu pilihan, misalnya level getar andaliman atau waktu santap.</p>
            <button type="button" id="resetMatcherEmptyBtn" class="btn btn-maroon btn-sm">Tampilkan Semua Hidangan Pusaka</button>
        </div>
    </div>
</section>

{{-- Kalender Hari Onan & Jadwal Pasar Pekan Kaldera Toba --}}
<section class="py-4 py-lg-5 border-top" style="background-color: var(--toba-surface-container);">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="badge-otentik mb-2">
                    <i class="bi bi-calendar-week" aria-hidden="true"></i>
                    Radar Pasar Tradisional (Hari Onan)
                </span>
                <h2 class="h3 mb-1">Kalender Pekan Onan 7 Kabupaten Danau Toba</h2>
                <p class="small text-muted-toba mb-0">
                    Banyak hidangan pagi seperti Ombus-ombus hangat dan Ikan Asap Tradisional paling segar ditemukan saat hari pekan (<em>Onan</em>) berlangsung.
                </p>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Pilih hari pekan Onan">
            @foreach($daftarHari as $hari)
                <button type="button"
                        class="chip-toba js-hari-onan {{ $hariAktif === $hari ? 'active' : '' }}"
                        data-hari="{{ $hari }}"
                        aria-pressed="{{ $hariAktif === $hari ? 'true' : 'false' }}">
                    {{ $hari }}
                </button>
            @endforeach
        </div>

        <div class="row g-3" id="onanGrid">
            @forelse($pasarOnans as $onan)
                <div class="col-12 col-md-6 col-lg-4 onan-card-col" data-hari="{{ $onan->hari_pekan }}">
                    <div class="surface-flat p-3 p-md-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge-otentik">Setiap {{ $onan->hari_pekan }}</span>
                            <span class="small text-muted-toba fw-semibold">{{ $onan->wilayah->kabupaten ?? 'Kawasan Toba' }}</span>
                        </div>
                        <h3 class="h5 mb-1">{{ $onan->nama_pasar }}</h3>
                        <p class="small text-muted-toba mb-2">{{ $onan->jam_aktif }}</p>
                        <p class="small mb-2"><strong>Sajian Paling Dicari:</strong> {{ $onan->sajian_khas }}</p>
                        @if($onan->catatan_lokal)
                            <p class="small text-muted-toba mb-3">{{ $onan->catatan_lokal }}</p>
                        @endif
                        <div class="mt-auto">
                            <a href="{{ route('jelajah', ['kabupaten' => $onan->wilayah->kabupaten ?? '']) }}" class="btn btn-outline-maroon btn-sm">
                                Lihat Kedai di {{ $onan->wilayah->kabupaten ?? 'Sekitarnya' }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="surface-flat p-4 text-center">Jadwal Pasar Onan belum tersedia.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var selHalal = document.getElementById('filterHalal');
    var selAndaliman = document.getElementById('filterAndaliman');
    var selKarakter = document.getElementById('filterKarakter');
    var selWaktu = document.getElementById('filterWaktu');
    var cards = document.querySelectorAll('.pusaka-card-col');
    var countEl = document.getElementById('matcherCountNum');
    var emptyState = document.getElementById('matcherEmptyState');

    function applyMatcher() {
        var halal = selHalal.value;
        var andaliman = selAndaliman.value;
        var karakter = selKarakter.value;
        var waktu = selWaktu.value;
        var visible = 0;

        cards.forEach(function (card) {
            var match = true;
            if (halal !== 'semua' && card.dataset.halal !== halal) match = false;
            if (andaliman !== 'semua' && card.dataset.andaliman !== andaliman) match = false;
            if (karakter !== 'semua' && card.dataset.karakter !== karakter) match = false;
            if (waktu !== 'semua' && card.dataset.waktu !== waktu) match = false;

            card.classList.toggle('d-none', !match);
            if (match) visible++;
        });

        countEl.textContent = visible;
        emptyState.classList.toggle('d-none', visible > 0);
    }

    function resetMatcher() {
        selHalal.value = 'semua';
        selAndaliman.value = 'semua';
        selKarakter.value = 'semua';
        selWaktu.value = 'semua';
        document.querySelectorAll('.js-quick-waktu').forEach(function (b) {
            b.classList.remove('active');
        });
        applyMatcher();
    }

    document.querySelectorAll('.matcher-control').forEach(function (el) {
        el.addEventListener('change', applyMatcher);
    });

    document.querySelectorAll('.js-quick-waktu').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var w = this.dataset.waktu;
            var isSame = selWaktu.value === w;
            selWaktu.value = isSame ? 'semua' : w;
            document.querySelectorAll('.js-quick-waktu').forEach(function (b) {
                b.classList.toggle('active', !isSame && b.dataset.waktu === w);
            });
            applyMatcher();
        });
    });

    document.getElementById('resetMatcherBtn').addEventListener('click', resetMatcher);
    document.getElementById('resetMatcherEmptyBtn').addEventListener('click', resetMatcher);

    document.querySelectorAll('.js-rempah-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(this.dataset.target);
            if (target) {
                target.textContent = '';
                var titleEl = document.createElement('strong');
                titleEl.textContent = (this.dataset.nama || '') + ': ';
                target.appendChild(titleEl);
                target.appendChild(document.createTextNode(this.dataset.fungsi || ''));
            }
        });
    });

    var hariBtns = document.querySelectorAll('.js-hari-onan');
    var onanCards = document.querySelectorAll('.onan-card-col');

    function filterOnan(hari) {
        hariBtns.forEach(function (b) {
            var active = b.dataset.hari === hari;
            b.classList.toggle('active', active);
            b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        onanCards.forEach(function (c) {
            c.classList.toggle('d-none', hari && c.dataset.hari !== hari);
        });
    }

    hariBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterOnan(this.dataset.hari);
        });
    });

    filterOnan(@json($hariAktif));
});
</script>
@endpush
