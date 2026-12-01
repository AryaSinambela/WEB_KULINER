@extends('layouts.app')

@section('title', 'Jelajah Ragam Kuliner Tradisional Danau Toba')

@section('content')
<div class="container-toba py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="small mb-2">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Jelajah Destinasi</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div>
            <small class="fw-bold text-uppercase" style="color: var(--toba-primary);">KURASI ETNOGASTRONOMI KALDERA TOBA</small>
            <h1 class="h2 fw-bold mb-1">Jelajah Ragam Kuliner Tradisional Danau Toba</h1>
            <p class="text-muted small mb-0">Temukan warung, lapau, rumah makan, dan kedai kopi terverifikasi lengkap dengan kejelasan status Halal &amp; cerita adat.</p>
        </div>
        <div class="btn-group" role="group" aria-label="Mode Tampilan">
            <button type="button" id="btnGrid" class="btn btn-toba-primary btn-sm px-3"><i class="bi bi-grid-fill me-1"></i> Kisi</button>
            <button type="button" id="btnList" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-list-ul me-1"></i> Daftar</button>
        </div>
    </div>

    <!-- Form Pencarian & Filter Terstruktur -->
    <form action="{{ route('jelajah') }}" method="GET" class="card-toba card-toba-static p-3 p-md-4 mb-4">
        @if(request()->filled('kategori_id'))
            <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
        @endif
        @if(request()->filled('status_halal'))
            <input type="hidden" name="status_halal" value="{{ request('status_halal') }}">
        @endif

        <div class="row g-2 align-items-center mb-3">
            <div class="col-lg-6">
                <div class="input-group toba-input-soft px-2">
                    <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-maroon"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-transparent border-0 shadow-none" placeholder="Cari makanan (Mie Gomak, Arsik, Andaliman) atau nama kedai...">
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <select name="kabupaten" class="form-select toba-input-soft shadow-none">
                    <option value="">Semua Wilayah Kabupaten</option>
                    @foreach($kabupatens as $kab)
                        <option value="{{ $kab }}" {{ request('kabupaten') === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-toba-primary w-100">Cari Kuliner <i class="bi bi-arrow-right ms-1"></i></button>
                @if(request()->anyFilled(['q', 'kategori_id', 'kabupaten', 'status_halal', 'otentik', 'sort']))
                    <a href="{{ route('jelajah') }}" class="btn btn-toba-secondary" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </div>

        <!-- Baris 2: Klasifikasi Halal (Pembeda Kawasan Toba) + Otentik + Urutkan -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 border-top border-bottom" style="border-color: var(--toba-border) !important;">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-bold text-muted me-1">Klasifikasi Halal:</span>
                @php
                    $halalOpts = [
                        '' => 'Semua',
                        'halal' => '✓ 100% Halal',
                        'halal_friendly' => '◐ Halal-Friendly',
                        'non_halal' => '● Non-Halal',
                    ];
                @endphp
                @foreach($halalOpts as $val => $lbl)
                    @php
                        $halalQuery = array_merge(request()->except(['page', 'status_halal']), $val !== '' ? ['status_halal' => $val] : []);
                    @endphp
                    <a href="{{ route('jelajah', $halalQuery) }}"
                       class="chip-toba {{ request('status_halal', '') === $val ? 'active' : '' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="filterOtentik" name="otentik" value="1"
                           {{ request()->boolean('otentik') ? 'checked' : '' }} onchange="this.form.submit()">
                    <label class="form-check-label small fw-semibold" for="filterOtentik">
                        <span class="badge-otentik"><i class="bi bi-patch-check-fill text-warning"></i> Otentik Batak</span>
                    </label>
                </div>

                <select name="sort" class="form-select form-select-sm toba-input-soft w-auto" onchange="this.form.submit()">
                    <option value="rekomendasi" {{ request('sort') === 'rekomendasi' ? 'selected' : '' }}>Paling Direkomendasikan</option>
                    <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                </select>
            </div>
        </div>

        <!-- Baris 3: Pill Kategori -->
        <div class="d-flex flex-wrap align-items-center gap-2 pt-3">
            <a href="{{ route('jelajah', request()->except(['kategori_id', 'page'])) }}"
               class="chip-toba {{ !request('kategori_id') ? 'active' : '' }}">
                Semua Kategori
            </a>
            @foreach($kategoris as $kat)
                <a href="{{ route('jelajah', array_merge(request()->except('page'), ['kategori_id' => $kat->id])) }}"
                   class="chip-toba {{ request('kategori_id') == $kat->id ? 'active' : '' }}">
                    {{ $kat->nama }} ({{ $kat->destinasi_count }})
                </a>
            @endforeach
        </div>
    </form>

    <!-- Info Jumlah Hasil -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2 small text-muted">
        <span>Menampilkan <strong>{{ $destinasiList->firstItem() ?? 0 }} - {{ $destinasiList->lastItem() ?? 0 }}</strong> dari <strong>{{ $destinasiList->total() }}</strong> destinasi kuliner</span>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('itinerary.index') }}" class="text-decoration-none fw-semibold text-muted">
                <i class="bi bi-calendar2-check me-1 text-maroon"></i> Rencana Kunjungan Saya
            </a>
            <a href="{{ route('peta', request()->query()) }}" class="text-decoration-none fw-semibold" style="color: var(--toba-primary);">
                <i class="bi bi-map me-1"></i> Lihat di Peta Interaktif
            </a>
        </div>
    </div>

    <!-- Daftar Destinasi (Kartu Ramping) -->
    <div class="row g-4" id="destinasiContainer">
        @forelse($destinasiList as $item)
            <div class="col-md-6 col-lg-3 destinasi-col">
                <div class="card-toba h-100 overflow-hidden d-flex flex-column destinasi-card">
                    <div class="destinasi-card-img-wrap">
                        <div class="destinasi-placeholder-fallback">
                            <div class="placeholder-icon-circle">
                                <i class="bi bi-shop"></i>
                            </div>
                            <span class="placeholder-title">{{ Str::limit($item->nama, 26) }}</span>
                            <span class="placeholder-subtitle"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $item->wilayah->kabupaten ?? 'Kaldera Toba' }}</span>
                        </div>

                        @if(!empty($item->url_foto_utama))
                            <img src="{{ $item->url_foto_utama }}"
                                 class="destinasi-card-img"
                                 alt="{{ $item->nama }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.remove();">
                        @endif

                        {{-- Maksimal 2 badge terpisah kiri-atas & kanan-atas --}}
                        @if($item->is_otentik_batak)
                            <span class="badge-otentik position-absolute top-0 start-0 m-2 shadow-sm" style="z-index: 3; font-size: 9.5px;">
                                ★ Otentik
                            </span>
                        @endif
                        <span class="badge {{ $item->badge_halal_class }} rounded-pill position-absolute top-0 end-0 m-2 shadow-sm" style="z-index: 3; font-size: 10px;">
                            {{ $item->badge_halal_short }}
                        </span>
                    </div>

                    <div class="p-3 p-xl-4 d-flex flex-column flex-grow-1 justify-content-between min-w-0">
                        <div>
                            <div class="text-truncate small text-muted mb-1" style="font-size: 11.5px;">
                                <span class="fw-semibold text-maroon">{{ $item->kategori->nama ?? 'Kuliner' }}</span>
                                • {{ $item->wilayah->nama_kecamatan ?? '' }}, {{ $item->wilayah->kabupaten ?? '' }}
                            </div>

                            <h6 class="fw-bold mb-2 line-clamp-2" style="font-size: 15.5px; line-height: 1.35;">
                                <a href="{{ route('destinasi.show', $item) }}" class="text-decoration-none text-dark">{{ $item->nama }}</a>
                            </h6>

                            <p class="text-muted small mb-3 line-clamp-2" style="font-size: 12.5px; line-height: 1.55;">
                                {{ $item->deskripsi ?? 'Sajian kuliner khas kawasan Danau Toba dengan racikan bumbu tradisional.' }}
                            </p>

                            {{-- Detail tambahan hanya muncul saat mode Daftar (List) --}}
                            <div class="destinasi-list-only mb-3">
                                <small class="text-muted d-block mb-1" style="font-size: 11.5px;">
                                    <i class="bi bi-geo-alt-fill text-maroon me-1"></i>{{ $item->alamat }}
                                </small>
                                @if($item->menus && $item->menus->count() > 0)
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @foreach($item->menus->take(3) as $mn)
                                            <span class="badge bg-light text-dark border" style="font-size: 10.5px;">{{ $mn->nama_menu }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="pt-3 border-top" style="border-color: var(--toba-border) !important;">
                            <div class="d-flex justify-content-between align-items-center gap-2 small mb-3">
                                <span class="text-nowrap">
                                    <strong class="text-maroon">Rp {{ number_format($item->harga_min ?? 15000, 0, ',', '.') }}</strong>
                                    <span class="text-muted" style="font-size: 11px;">/ porsi</span>
                                </span>
                                <span class="badge-otentik py-1 px-2 text-nowrap" style="font-size: 10.5px;"
                                      title="Skor Warga Lokal (1.5x) / Wisatawan {{ $item->rating_wisatawan ?: '4.7' }}">
                                    ★ {{ $item->rating_lokal ?: '4.9' }} Lokal
                                </span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('destinasi.show', $item) }}" class="btn btn-toba-primary btn-sm flex-grow-1 py-2">
                                    Detail &amp; Cerita
                                </a>
                                <button type="button"
                                        class="btn btn-toba-secondary btn-sm px-3 py-2 btn-quick-plan"
                                        data-destinasi-id="{{ $item->id }}"
                                        data-destinasi-nama="{{ $item->nama }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSimpanCepatRencana"
                                        title="Simpan ke Rencana Kunjungan">
                                    <i class="bi bi-bookmark-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-toba card-toba-static p-5 text-center">
                    <i class="bi bi-search fs-1 text-muted mb-2"></i>
                    <h5 class="fw-bold">Destinasi Kuliner Tidak Ditemukan</h5>
                    <p class="text-muted small">Coba ubah kata kunci pencarian atau reset filter wilayah/status halal Anda.</p>
                    <a href="{{ route('jelajah') }}" class="btn btn-toba-primary btn-sm px-4">Tampilkan Semua Destinasi</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $destinasiList->links() }}
    </div>

    <!-- Banner Edukasi Dual Rating -->
    <div class="card-toba card-toba-static p-4 p-lg-5 mt-5" style="background-color: #F6F1E3;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <small class="fw-bold text-uppercase" style="color: var(--toba-primary);">METODOLOGI KURASI TOBA KULINER</small>
                <h4 class="fw-bold mt-1 mb-2">Mengapa Penilaian Warga Lokal Diberi Bobot 1.5x?</h4>
                <p class="text-muted small mb-0">
                    Dalam tradisi Batak, keaslian rasa tidak semata soal bumbu sedap di lidah pelancong, melainkan kesetiaan pada resep leluhur yang diwariskan dalam filosofi <em>Dalihan Na Tolu</em>. Lidah masyarakat lokal memahami takaran andaliman segar (<em>Zanthoxylum acanthopodium</em>), kematangan ikan mas tanpa bau lumpur, serta keotentikan asam rias tanpa penyedap instan.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="bg-white p-3 rounded-4 border">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Wisatawan Luar</span>
                        <span class="fw-bold">Bobot 1.0x</span>
                    </div>
                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-secondary" style="width: 66%;"></div>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-bold" style="color: var(--toba-primary);">Warga Lokal Batak</span>
                        <span class="fw-bold" style="color: var(--toba-primary);">Bobot 1.5x</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: 100%; background-color: var(--toba-primary);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Simpan Cepat Toko ke Daftar Rencana Kunjungan -->
<div class="modal fade" id="modalSimpanCepatRencana" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Simpan ke Rencana Kunjungan</h5>
                    <small class="text-maroon fw-semibold" id="quickPlanStoreName">Toko Kuliner</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @auth
                    @php
                        $myItineraries = \App\Models\Itinerary::where('user_id', auth()->id())->latest()->get();
                    @endphp
                    @if($myItineraries->isNotEmpty())
                        <form action="{{ route('itinerary.stop', $myItineraries->first()->id) }}" id="formQuickAddStop" method="POST">
                            @csrf
                            <input type="hidden" name="destinasi_id" class="quick-plan-dest-id" value="">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Pilih dari Daftar Rencana Kunjungan Saya</label>
                                <select id="selectQuickItinId" class="form-select" required>
                                    @foreach($myItineraries as $itin)
                                        <option value="{{ $itin->id }}" data-action-url="{{ route('itinerary.stop', $itin->id) }}">
                                            {{ $itin->judul }} ({{ $itin->tanggal_kunjungan ?? 'Fleksibel' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Hari Ke-</label>
                                    <input type="number" name="hari" value="1" min="1" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Waktu Tiba</label>
                                    <input type="time" name="waktu_tiba" value="12:00" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Catatan Singgah</label>
                                <input type="text" name="catatan" class="form-control" placeholder="Contoh: Cicip menu andalan & cerita budaya">
                            </div>
                            <button type="submit" class="btn btn-toba-primary w-100 py-2">
                                <i class="bi bi-check2-circle me-1"></i> Tambahkan ke Rencana Terpilih
                            </button>
                        </form>
                        <hr>
                    @endif

                    <form action="{{ route('itinerary.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="destinasi_id" class="quick-plan-dest-id" value="">
                        <label class="form-label small fw-bold text-muted">Atau Buat Rencana Kunjungan Baru dengan Toko Ini:</label>
                        <div class="mb-2">
                            <input type="text" name="judul" class="form-control" placeholder="Judul rencana baru (mis. Wisata Rasa Balige)" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <input type="date" name="tanggal_kunjungan" value="{{ date('Y-m-d') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <select name="moda" class="form-select form-select-sm">
                                    <option value="Mobil">Mobil</option>
                                    <option value="Motor">Motor</option>
                                    <option value="Kapal Feri & Darat">Kapal Feri &amp; Darat</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-toba-secondary w-100 py-2">
                            <i class="bi bi-plus-circle me-1"></i> Buat Rencana Baru &amp; Simpan Toko
                        </button>
                    </form>
                @else
                    <div class="text-center py-2">
                        <p class="small text-muted mb-3">Silakan masuk ke akun Anda untuk menyimpan toko ini ke dalam Daftar Rencana Kunjungan pribadi.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-toba-primary py-2">Masuk ke Akun Saya</a>
                            <a href="{{ route('itinerary.index') }}" class="btn btn-toba-secondary py-2">Lihat Daftar Rencana Kunjungan</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle Grid vs List View
    const btnGrid = document.getElementById('btnGrid');
    const btnList = document.getElementById('btnList');
    const destContainer = document.getElementById('destinasiContainer');
    const cols = document.querySelectorAll('.destinasi-col');

    btnList?.addEventListener('click', () => {
        destContainer?.classList.add('destinasi-list-mode');
        cols.forEach(c => {
            c.classList.remove('col-md-6', 'col-lg-3');
            c.classList.add('col-12');
        });
        btnList.classList.replace('btn-toba-secondary', 'btn-toba-primary');
        btnGrid.classList.replace('btn-toba-primary', 'btn-toba-secondary');
    });

    btnGrid?.addEventListener('click', () => {
        destContainer?.classList.remove('destinasi-list-mode');
        cols.forEach(c => {
            c.classList.remove('col-12');
            c.classList.add('col-md-6', 'col-lg-3');
        });
        btnGrid.classList.replace('btn-toba-secondary', 'btn-toba-primary');
        btnList.classList.replace('btn-toba-primary', 'btn-toba-secondary');
    });

    // Quick Save to Itinerary Modal Handler
    document.querySelectorAll('.btn-quick-plan').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.destinasiId;
            const nama = this.dataset.destinasiNama;
            document.getElementById('quickPlanStoreName').textContent = nama;
            document.querySelectorAll('.quick-plan-dest-id').forEach(inp => inp.value = id);
        });
    });

    const selectQuickItin = document.getElementById('selectQuickItinId');
    const formQuickAdd = document.getElementById('formQuickAddStop');
    if (selectQuickItin && formQuickAdd) {
        selectQuickItin.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.actionUrl) {
                formQuickAdd.action = opt.dataset.actionUrl;
            }
        });
    }
</script>
@endpush