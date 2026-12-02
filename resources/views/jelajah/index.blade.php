@extends('layouts.app')

@section('title', 'Jelajah Kedai Kuliner Kaldera Toba | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5">
    <nav aria-label="Breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Jelajah Kedai</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <h1 class="mb-1">Direktori Kedai Kuliner Terkurasi</h1>
            <p class="small text-muted-toba mb-0">Temukan warung, lapau, dan rumah makan terverifikasi lengkap dengan kejelasan status Halal, kabar lapangan terkini, dan tombol bandingkan.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pusaka.index') }}" class="btn btn-outline-maroon btn-sm">Coba Pencocok Rasa</a>
            <a href="{{ route('kontribusi.index', ['jenis' => 'tambah_kedai']) }}" class="btn btn-maroon btn-sm">Usulkan Kedai Baru</a>
        </div>
    </div>

    <form action="{{ route('jelajah') }}" method="GET" class="surface-flat p-3 p-md-4 mb-4" role="search" aria-label="Filter direktori kedai">
        @if(request()->filled('kategori_id'))
            <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
        @endif
        @if(request()->filled('status_halal'))
            <input type="hidden" name="status_halal" value="{{ request('status_halal') }}">
        @endif

        <div class="row g-2 align-items-end mb-3">
            <div class="col-lg-5">
                <label for="jelajahSearch" class="form-label">Kata kunci makanan atau nama kedai</label>
                <input type="text" id="jelajahSearch" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: Naniura, Arsik, Mie Gomak, Balige">
            </div>
            <div class="col-md-6 col-lg-3">
                <label for="jelajahKabupaten" class="form-label">Wilayah Kabupaten</label>
                <select id="jelajahKabupaten" name="kabupaten" class="form-select">
                    <option value="">Semua Kabupaten</option>
                    @foreach($kabupatens as $kab)
                        <option value="{{ $kab }}" {{ request('kabupaten') === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-lg-2">
                <label for="jelajahSort" class="form-label">Urutkan</label>
                <select id="jelajahSort" name="sort" class="form-select">
                    <option value="rekomendasi" {{ request('sort', 'rekomendasi') === 'rekomendasi' ? 'selected' : '' }}>Rekomendasi</option>
                    <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-maroon w-100">Terapkan</button>
                @if(request()->anyFilled(['q', 'kategori_id', 'kabupaten', 'status_halal', 'otentik', 'sort']))
                    <a href="{{ route('jelajah') }}" class="btn btn-subtle btn-icon-tap" aria-label="Atur ulang filter" title="Atur ulang filter">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 pb-3 border-top border-bottom">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-semibold text-muted-toba">Status Halal:</span>
                @foreach(['' => 'Semua', 'halal' => '100% Halal', 'halal_friendly' => 'Halal-Friendly', 'non_halal' => 'Non-Halal'] as $val => $lbl)
                    <a href="{{ route('jelajah', array_merge(request()->except(['page', 'status_halal']), $val !== '' ? ['status_halal' => $val] : [])) }}"
                       class="chip-toba {{ request('status_halal', '') === $val ? 'active' : '' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>

            <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                <input class="form-check-input mt-0" type="checkbox" role="switch" id="filterOtentik" name="otentik" value="1"
                       {{ request()->boolean('otentik') ? 'checked' : '' }} onchange="this.form.submit()">
                <label class="form-check-label small fw-semibold" for="filterOtentik">Khusus Otentik Batak</label>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-3">
            <a href="{{ route('jelajah', request()->except(['kategori_id', 'page'])) }}"
               class="chip-toba {{ !request('kategori_id') ? 'active' : '' }}">Semua Kategori</a>
            @foreach($kategoris as $kat)
                <a href="{{ route('jelajah', array_merge(request()->except('page'), ['kategori_id' => $kat->id])) }}"
                   class="chip-toba {{ request('kategori_id') == $kat->id ? 'active' : '' }}">
                    {{ $kat->nama }} ({{ $kat->destinasi_count }})
                </a>
            @endforeach
        </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 small text-muted-toba">
        <span>Menampilkan <strong>{{ $destinasiList->firstItem() ?? 0 }}-{{ $destinasiList->lastItem() ?? 0 }}</strong> dari <strong>{{ $destinasiList->total() }}</strong> kedai</span>
        <a href="{{ route('peta', request()->query()) }}" class="fw-bold text-decoration-none">Lihat Hasil di Peta Budaya</a>
    </div>

    <div class="row g-4">
        @forelse($destinasiList as $item)
            @php
                $ratingDisplay = $item->skor_berbobot !== null
                    ? number_format($item->skor_berbobot, 1) . '/5'
                    : 'Belum diulas';
                $menuList = $item->menus->pluck('nama_menu')->take(3)->implode(', ') ?: 'Hidangan lokal terkurasi';
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card-toba card-interactive h-100 d-flex flex-column">
                    <div class="position-relative">
                        @if($item->url_foto_utama)
                            <img src="{{ $item->url_foto_utama }}"
                                 alt="{{ $item->nama }}"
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
                        <div class="position-absolute top-0 start-0 p-2 d-flex flex-wrap gap-1">
                            @if($item->is_otentik_batak)
                                <span class="badge-otentik">Otentik Batak</span>
                            @endif
                        </div>
                        <span class="{{ $item->badge_halal_class }} position-absolute top-0 end-0 m-2">
                            {{ $item->badge_halal_short }}
                        </span>
                    </div>

                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1 small text-muted-toba">
                            <span class="fw-semibold text-maroon">{{ $item->kategori->nama ?? 'Kuliner' }}</span>
                            <span>{{ $item->wilayah->nama_kecamatan ?? '' }}, {{ $item->wilayah->kabupaten ?? '' }}</span>
                        </div>

                        <h2 class="h5 mb-2">
                            <a href="{{ route('destinasi.show', $item->id) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                                {{ $item->nama }}
                            </a>
                        </h2>

                        @if($item->kabar_lapangan)
                            <div class="surface-warm px-2 py-1 rounded-2 small mb-2">
                                <strong>Kabar Lapangan:</strong> {{ $item->kabar_lapangan }}
                            </div>
                        @endif

                        <p class="small text-muted-toba mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}</p>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3 small">
                                <span>
                                    <strong class="text-maroon">Rp {{ number_format($item->harga_min ?? 15000, 0, ',', '.') }}</strong>/porsi
                                </span>
                                <span class="badge-otentik">{{ $ratingDisplay }}</span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('destinasi.show', $item->id) }}" class="btn btn-maroon btn-sm flex-grow-1">
                                    Detail &amp; Cerita
                                </a>
                                <button type="button"
                                        class="btn btn-outline-maroon btn-sm js-compare-toggle"
                                        data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama }}"
                                        data-kabupaten="{{ $item->wilayah->kabupaten ?? 'Toba' }}"
                                        data-halal="{{ $item->label_halal }}"
                                        data-harga="Rp {{ number_format($item->harga_min ?? 0, 0, ',', '.') }} - {{ number_format($item->harga_max ?? 0, 0, ',', '.') }}"
                                        data-rating="{{ $ratingDisplay }}"
                                        data-jam="{{ $item->jam_buka ? substr($item->jam_buka, 0, 5) : '08:00' }} - {{ $item->jam_tutup ? substr($item->jam_tutup, 0, 5) : '20:00' }}"
                                        data-menu="{{ $menuList }}"
                                        aria-pressed="false">
                                    Bandingkan
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="surface-flat p-5 text-center">
                    <h2 class="h5 mb-2">Kedai tidak ditemukan dengan filter saat ini</h2>
                    <p class="small text-muted-toba mb-3">Coba hapus sebagian filter atau usulkan kedai baru jika Anda mengetahui warung lokal di sekitar wilayah tersebut.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('jelajah') }}" class="btn btn-maroon btn-sm">Tampilkan Semua Kedai</a>
                        <a href="{{ route('kontribusi.index', ['jenis' => 'tambah_kedai']) }}" class="btn btn-outline-maroon btn-sm">Usulkan Kedai Baru</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $destinasiList->links() }}
    </div>
</div>

{{-- Laci Pembanding Kedai (2-3 Kedai Berdampingan) --}}
<div id="compareDrawer" class="compare-drawer d-none" role="region" aria-label="Pembanding kedai terpilih">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="small fw-bold d-block">Bandingkan Kedai (<span id="compareCount">0</span>/3)</span>
            <span id="compareNames" class="small text-muted-toba">Pilih maksimal 3 kedai.</span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" id="openCompareModalBtn" class="btn btn-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#compareModal" disabled>
                Lihat Perbandingan
            </button>
            <button type="button" id="clearCompareBtn" class="btn btn-subtle btn-sm">Bersihkan</button>
        </div>
    </div>
</div>

<div class="modal fade" id="compareModal" tabindex="-1" aria-labelledby="compareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="compareModalLabel">Perbandingan Kedai Kuliner Terpilih</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body" id="compareModalBody"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var selected = [];
    var drawer = document.getElementById('compareDrawer');
    var countEl = document.getElementById('compareCount');
    var namesEl = document.getElementById('compareNames');
    var openBtn = document.getElementById('openCompareModalBtn');
    var modalBody = document.getElementById('compareModalBody');

    function renderDrawer() {
        countEl.textContent = selected.length;
        drawer.classList.toggle('d-none', selected.length === 0);
        openBtn.disabled = selected.length < 2;
        namesEl.textContent = selected.length
            ? selected.map(function (s) { return s.nama; }).join(' | ')
            : 'Pilih maksimal 3 kedai.';
    }

    document.querySelectorAll('.js-compare-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.dataset.id;
            var idx = selected.findIndex(function (s) { return s.id === id; });
            if (idx > -1) {
                selected.splice(idx, 1);
                this.classList.remove('btn-maroon');
                this.classList.add('btn-outline-maroon');
                this.setAttribute('aria-pressed', 'false');
                this.textContent = 'Bandingkan';
            } else {
                if (selected.length >= 3) {
                    alert('Maksimal 3 kedai dapat dibandingkan sekaligus.');
                    return;
                }
                selected.push({
                    id: id,
                    nama: this.dataset.nama,
                    kabupaten: this.dataset.kabupaten,
                    halal: this.dataset.halal,
                    harga: this.dataset.harga,
                    rating: this.dataset.rating,
                    jam: this.dataset.jam,
                    menu: this.dataset.menu
                });
                this.classList.remove('btn-outline-maroon');
                this.classList.add('btn-maroon');
                this.setAttribute('aria-pressed', 'true');
                this.textContent = 'Dipilih';
            }
            renderDrawer();
        });
    });

    document.getElementById('clearCompareBtn').addEventListener('click', function () {
        selected = [];
        document.querySelectorAll('.js-compare-toggle').forEach(function (b) {
            b.classList.remove('btn-maroon');
            b.classList.add('btn-outline-maroon');
            b.setAttribute('aria-pressed', 'false');
            b.textContent = 'Bandingkan';
        });
        renderDrawer();
    });

    openBtn.addEventListener('click', function () {
        var escapeCompare = function (val) {
            return String(val || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        };
        var html = '<div class="row g-3">';
        selected.forEach(function (s) {
            html += '<div class="col-md-4"><div class="surface-warm p-3 rounded-3 h-100">' +
                '<h3 class="h6 mb-2">' + escapeCompare(s.nama) + '</h3>' +
                '<p class="small mb-1"><strong>Wilayah:</strong> ' + escapeCompare(s.kabupaten) + '</p>' +
                '<p class="small mb-1"><strong>Status Halal:</strong> ' + escapeCompare(s.halal) + '</p>' +
                '<p class="small mb-1"><strong>Harga:</strong> ' + escapeCompare(s.harga) + '</p>' +
                '<p class="small mb-1"><strong>Skor:</strong> ' + escapeCompare(s.rating) + '</p>' +
                '<p class="small mb-1"><strong>Jam Buka:</strong> ' + escapeCompare(s.jam) + ' WIB</p>' +
                '<p class="small mb-0"><strong>Menu Andalan:</strong> ' + escapeCompare(s.menu) + '</p>' +
                '</div></div>';
        });
        html += '</div>';
        modalBody.innerHTML = html;
    });
});
</script>
@endpush