@extends('layouts.app')

@section('title', $destinasi->nama . ' | Detail, Cerita, & Diskusi Kedai Toba Kuliner')

@push('styles')
<style>
    .destinasi-gallery-img {
        display: block;
        width: 100%;
        height: 205px;
        object-fit: cover;
        background-color: var(--toba-surface-container);
    }
</style>
@endpush

@section('content')
@php
    $kabarOpsi = [
        'Masih Buka & Lengkap',
        'Menu Utama Hampir Habis',
        'Sudah Habis Hari Ini',
        'Antrean Cukup Ramai',
        'Buka Khusus Hari Onan',
    ];
    $jumlahWisatawan = $destinasi->ulasans->where('tipe_penilai', 'wisatawan')->count();
    $jumlahLokal = $destinasi->ulasans->where('tipe_penilai', 'lokal')->count();
@endphp

<div class="container py-4 py-lg-5">
    <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jelajah') }}">Cari Kedai</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $destinasi->nama }}</li>
        </ol>
    </nav>

    <div class="surface-flat p-3 p-md-4 p-lg-5 mb-4">
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge-otentik">{{ $destinasi->kategori->nama ?? 'Kuliner Toba' }}</span>
                    @if($destinasi->is_otentik_batak)
                        <span class="badge-otentik">
                            <i class="bi bi-award-fill" aria-hidden="true"></i> Label Khas Asli
                        </span>
                    @endif
                    <span class="{{ $destinasi->badge_halal_class }}">{{ $destinasi->label_halal }}</span>
                </div>

                <h1 class="mb-2">{{ $destinasi->nama }}</h1>
                <p class="small text-muted-toba mb-3">
                    <i class="bi bi-person-check text-maroon me-1" aria-hidden="true"></i>
                    Didokumentasikan oleh <strong>{{ $destinasi->pemilik->nama ?? 'Komunitas Toba Kuliner' }}</strong>
                    |
                    <i class="bi bi-geo-alt text-maroon me-1" aria-hidden="true"></i>
                    {{ $destinasi->alamat }}
                </p>

                <p class="mb-4">{{ $destinasi->deskripsi }}</p>

                <div class="row g-3 pt-3 border-top small">
                    <div class="col-6 col-md-3">
                        <span class="text-muted-toba d-block fw-semibold">Wilayah</span>
                        <strong>{{ $destinasi->wilayah->nama_kecamatan ?? '' }}, {{ $destinasi->wilayah->kabupaten ?? '' }}</strong>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-muted-toba d-block fw-semibold">Jam Operasional</span>
                        <strong>
                            {{ $destinasi->jam_buka ? substr($destinasi->jam_buka, 0, 5) : '08:00' }} - {{ $destinasi->jam_tutup ? substr($destinasi->jam_tutup, 0, 5) : '20:00' }} WIB
                        </strong>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-muted-toba d-block fw-semibold">Rating Wisatawan</span>
                        <strong>{{ $destinasi->rating_wisatawan !== null ? number_format($destinasi->rating_wisatawan, 1) . '/5' : 'Belum diulas' }}</strong>
                        <span class="text-muted-toba d-block">({{ $jumlahWisatawan }} ulasan)</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-muted-toba d-block fw-semibold">Skor Warga Lokal (1.5x)</span>
                        <strong class="text-maroon">{{ $destinasi->rating_lokal !== null ? number_format($destinasi->rating_lokal, 1) . '/5' : 'Belum diulas' }}</strong>
                        <span class="text-muted-toba d-block">({{ $jumlahLokal }} warga lokal)</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('kontribusi.index', ['jenis' => 'tambah_menu', 'destinasi_id' => $destinasi->id]) }}"
                       class="btn btn-outline-maroon btn-sm">
                        <i class="bi bi-plus-circle" aria-hidden="true"></i> Tambah Info Menu
                    </a>
                    <a href="{{ route('kontribusi.index', ['jenis' => 'sunting_kedai', 'destinasi_id' => $destinasi->id]) }}"
                       class="btn btn-subtle btn-sm">
                        <i class="bi bi-pencil-square" aria-hidden="true"></i> Sunting Jam/Harga (Wiki-Edit)
                    </a>
                    @if(!$destinasi->is_otentik_batak)
                        <a href="{{ route('kontribusi.index', ['jenis' => 'nominasi_otentik', 'destinasi_id' => $destinasi->id]) }}"
                           class="btn btn-subtle btn-sm">
                            <i class="bi bi-award" aria-hidden="true"></i> Ajukan Label Khas Asli
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="surface-warm p-3 p-md-4 rounded-3">
                    <div class="d-flex justify-content-between align-items-center mb-3 small">
                        <span class="text-muted-toba">Kisaran Harga:</span>
                        <strong class="text-maroon fs-6">
                            Rp {{ number_format($destinasi->harga_min ?? 15000, 0, ',', '.') }} - {{ number_format($destinasi->harga_max ?? 50000, 0, ',', '.') }}
                        </strong>
                    </div>

                    @php
                        $halalDesc = match($destinasi->status_halal) {
                            'halal' => 'Seluruh bahan, bumbu, dan proses penyajian memenuhi standar halal.',
                            'non_halal' => 'Menyajikan olahan tradisi berbahan non-halal khas adat Batak.',
                            default => 'Tidak menggunakan daging babi atau lemak babi; umum di kedai ikan dan kopi Toba.',
                        };
                    @endphp
                    <div class="surface-flat p-3 mb-3 small">
                        <strong class="d-block mb-1">{{ $destinasi->label_halal }}</strong>
                        <span class="text-muted-toba d-block">{{ $halalDesc }}</span>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        @auth
                            <button type="button" class="btn btn-maroon" data-bs-toggle="modal" data-bs-target="#modalSimpanRencana">
                                <i class="bi bi-bookmark-plus" aria-hidden="true"></i> Simpan ke Rencana Trip
                            </button>
                            <a href="{{ route('ulasan.create', $destinasi->id) }}" class="btn btn-outline-maroon">
                                <i class="bi bi-star" aria-hidden="true"></i> Beri Ulasan &amp; Rating
                            </a>
                        @else
                            <button type="button" class="btn btn-maroon" data-bs-toggle="modal" data-bs-target="#modalLoginPrompt">
                                <i class="bi bi-bookmark-plus" aria-hidden="true"></i> Simpan ke Rencana Trip
                            </button>
                            <button type="button" class="btn btn-outline-maroon" data-bs-toggle="modal" data-bs-target="#modalLoginPrompt">
                                <i class="bi bi-star" aria-hidden="true"></i> Beri Ulasan &amp; Rating
                            </button>
                        @endauth

                        <a href="{{ route('destinasi.rute', $destinasi->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-subtle">
                            <i class="bi bi-sign-turn-right" aria-hidden="true"></i> Buka Rute Google Maps
                        </a>
                    </div>

                    <div class="surface-flat p-3">
                        <h2 class="h6 mb-1">Info Terkini</h2>
                        @if($destinasi->kabar_lapangan)
                            <p class="small fw-semibold text-maroon mb-1">{{ $destinasi->kabar_lapangan }}</p>
                            <p class="small text-muted-toba mb-2">
                                Dilaporkan oleh {{ $destinasi->kabar_oleh ?? 'Warga' }}
                                ({{ $destinasi->kabar_pada?->diffForHumans() ?? 'baru saja' }})
                            </p>
                        @else
                            <p class="small text-muted-toba mb-2">Belum ada info terkini soal antrean atau stok hari ini.</p>
                        @endif

                        @auth
                            <form action="{{ route('destinasi.kabar', $destinasi->id) }}" method="POST">
                                @csrf
                                <label for="kabar_lapangan" class="form-label small">Perbarui info terkini kedai:</label>
                                <div class="d-flex flex-column gap-2">
                                    <select id="kabar_lapangan" name="kabar_lapangan" class="form-select">
                                        @foreach($kabarOpsi as $opsi)
                                            <option value="{{ $opsi }}" {{ $destinasi->kabar_lapangan === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-outline-maroon btn-sm">Update Info Terkini</button>
                                </div>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($destinasi->fotos->count() > 0)
        @php $fotoCount = min($destinasi->fotos->count(), 3); @endphp
        <div class="row g-3 mb-4">
            @foreach($destinasi->fotos->take(3) as $foto)
                @php
                    $colClass = $fotoCount === 1
                        ? 'col-12 col-sm-8 col-md-5 col-lg-4'
                        : 'col-12 col-sm-6 col-lg-4';
                @endphp
                <div class="{{ $colClass }}">
                    <div class="card-toba h-100">
                        <img src="{{ $foto->url_foto }}"
                             alt="Foto {{ $destinasi->nama }}"
                             width="480"
                             height="205"
                             class="destinasi-gallery-img"
                             @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <ul class="nav nav-pills gap-2 mb-4" id="destinasiTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="chip-toba active" id="btn-tab-menu" role="tab" aria-controls="tab-menu" aria-selected="true" data-bs-toggle="tab" data-bs-target="#tab-menu" type="button">
                Daftar Menu ({{ $destinasi->menus->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="chip-toba" id="btn-tab-budaya" role="tab" aria-controls="tab-budaya" aria-selected="false" data-bs-toggle="tab" data-bs-target="#tab-budaya" type="button">
                Cerita Budaya ({{ $destinasi->ceritaBudaya->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="chip-toba" id="btn-tab-ulasan" role="tab" aria-controls="tab-ulasan" aria-selected="false" data-bs-toggle="tab" data-bs-target="#tab-ulasan" type="button">
                Ulasan &amp; Balasan ({{ $destinasi->ulasans->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="chip-toba" id="btn-tab-sunting" role="tab" aria-controls="tab-sunting" aria-selected="false" data-bs-toggle="tab" data-bs-target="#tab-sunting" type="button">
                Riwayat Suntingan ({{ $riwayatSuntingan->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="chip-toba" id="btn-tab-lokasi" role="tab" aria-controls="tab-lokasi" aria-selected="false" data-bs-toggle="tab" data-bs-target="#tab-lokasi" type="button">
                Peta &amp; Rute Jalan
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-menu" role="tabpanel" aria-labelledby="btn-tab-menu">
            <div class="row g-4">
                @forelse($destinasi->menus as $idx => $menu)
                    @php
                        $ceritaMenu = $menu->ceritaBudaya
                            ?? $destinasi->ceritaBudaya->firstWhere('menu_destinasi_id', $menu->id)
                            ?? $destinasi->ceritaBudaya->first(function($c) use ($menu) {
                                $menuClean = trim(mb_strtolower(\Illuminate\Support\Str::before($menu->nama_menu, '(')));
                                $titleLower = mb_strtolower($c->judul);
                                return $menuClean !== '' && (str_contains($titleLower, $menuClean) || str_contains($titleLower, mb_strtolower($menu->nama_menu)));
                            });

                        if (!$ceritaMenu && $menu->hidanganPusaka) {
                            $p = $menu->hidanganPusaka;
                            $ceritaMenu = (object) [
                                'judul' => $p->nama,
                                'asal_usul' => $p->asal_usul,
                                'waktu_sajian' => $p->waktu_sajian_detail,
                                'profil_rasa' => $p->profil_rasa,
                                'makna_adat' => $p->makna_adat,
                                'istilah_lokal' => $p->istilah_lokal,
                            ];
                        }

                        if (!$ceritaMenu && $destinasi->ceritaBudaya->count() === $destinasi->menus->count()) {
                            $ceritaMenu = $destinasi->ceritaBudaya->values()->get($idx);
                        }
                    @endphp
                    <div class="col-md-6">
                        <article class="card-toba h-100 d-flex flex-column">
                            @if(!empty($menu->url_foto))
                                <img src="{{ $menu->url_foto }}"
                                     alt="{{ $menu->nama_menu }}"
                                     width="640"
                                     height="360"
                                     class="img-cover-16x10"
                                     loading="lazy">
                            @endif
                            <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h2 class="h5 mb-0">{{ $menu->nama_menu }}</h2>
                                    <span class="badge-otentik text-nowrap">Rp {{ number_format($menu->harga ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <p class="small text-muted-toba mb-3">{{ $menu->deskripsi }}</p>

                                <div class="d-flex flex-wrap gap-2 mb-3 small">
                                    @if($menu->hidanganPusaka)
                                        <a href="{{ route('pusaka.show', $menu->hidanganPusaka->slug) }}" class="badge-otentik text-decoration-none">
                                            Khas Toba: {{ $menu->hidanganPusaka->nama }}
                                        </a>
                                    @endif
                                    @if($menu->kontributor)
                                        <span class="text-muted-toba">Dicatat oleh {{ $menu->kontributor->nama }}</span>
                                    @endif
                                </div>

                                @if($ceritaMenu)
                                    @php $collapseId = 'storyMenu-' . $menu->id . '-' . $idx; @endphp
                                    <div class="mt-auto">
                                        <button class="btn btn-subtle btn-sm w-100 justify-content-between collapsed"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="false"
                                                aria-controls="{{ $collapseId }}">
                                            <span>Cerita &amp; Filosofi Hidangan</span>
                                            <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                        </button>
                                        <div class="collapse mt-2" id="{{ $collapseId }}">
                                            <div class="story-callout small">
                                                <span class="story-callout-kicker">
                                                    <span class="toba-diamond" aria-hidden="true"></span>
                                                    Catatan Budaya, Rasa, &amp; Waktu Saji
                                                </span>
                                                <h3 class="h6 mb-2">{{ $ceritaMenu->judul }}</h3>
                                                <p class="mb-2"><strong>Asal-Usul:</strong> {{ $ceritaMenu->asal_usul }}</p>
                                                @if(!empty($ceritaMenu->waktu_sajian))
                                                    <p class="mb-2"><strong>Biasanya Dimasak &amp; Disajikan:</strong> {{ $ceritaMenu->waktu_sajian }}</p>
                                                @endif
                                                @if(!empty($ceritaMenu->profil_rasa))
                                                    <p class="mb-2"><strong>Cita Rasa &amp; Aroma:</strong> {{ $ceritaMenu->profil_rasa }}</p>
                                                @endif
                                                <p class="{{ !empty($ceritaMenu->istilah_lokal) ? 'mb-2' : 'mb-0' }}"><strong>Tata Adat &amp; Filosofi:</strong> {{ $ceritaMenu->makna_adat }}</p>
                                                @if(!empty($ceritaMenu->istilah_lokal))
                                                    <p class="mb-0 text-muted-toba"><strong>Istilah Lokal:</strong> {{ $ceritaMenu->istilah_lokal }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="surface-flat p-4 text-center">
                            <p class="fw-bold mb-1">Belum ada daftar menu terdokumentasi di kedai ini.</p>
                            <p class="small text-muted-toba mb-3">Pernah makan di sini? Bantu komunitas menambahkan menu yang tersedia.</p>
                            <a href="{{ route('kontribusi.index', ['jenis' => 'tambah_menu', 'destinasi_id' => $destinasi->id]) }}" class="btn btn-maroon btn-sm">
                                Usulkan Menu di Kedai Ini
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 2: CERITA BUDAYA --}}
        <div class="tab-pane fade" id="tab-budaya" role="tabpanel" aria-labelledby="btn-tab-budaya">
            @forelse($destinasi->ceritaBudaya as $cerita)
                <article class="surface-flat p-3 p-md-4 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge-otentik">Arsip Cerita Budaya | {{ $destinasi->nama }}</span>
                        @if($cerita->menuDestinasi)
                            <span class="badge-halal-ramah">Menu: {{ $cerita->menuDestinasi->nama_menu }}</span>
                        @endif
                    </div>
                    <h2 class="h4 mb-3">{{ $cerita->judul }}</h2>
                    <div class="row g-3 g-md-4">
                        <div class="col-12 col-md-6">
                            <h3 class="h6 text-maroon">Asal-Usul &amp; Kisah Lahirnya</h3>
                            <p class="small mb-0">{{ $cerita->asal_usul }}</p>
                        </div>
                        <div class="col-12 col-md-6">
                            <h3 class="h6 text-maroon">Tata Adat &amp; Makna dalam Budaya Batak</h3>
                            <p class="small mb-0">{{ $cerita->makna_adat }}</p>
                        </div>
                        @if($cerita->waktu_sajian)
                            <div class="col-12 col-md-6">
                                <div class="surface-warm p-3 rounded-3 h-100">
                                    <h3 class="h6 text-maroon mb-1">Biasanya Dimasak &amp; Digunakan Kapan</h3>
                                    <p class="small mb-0">{{ $cerita->waktu_sajian }}</p>
                                </div>
                            </div>
                        @endif
                        @if($cerita->profil_rasa)
                            <div class="col-12 col-md-6">
                                <div class="surface-warm p-3 rounded-3 h-100">
                                    <h3 class="h6 text-maroon mb-1">Bagaimana Rasanya di Lidah</h3>
                                    <p class="small mb-0">{{ $cerita->profil_rasa }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if($cerita->istilah_lokal)
                        <div class="story-callout small mt-3">
                            <span class="story-callout-kicker">
                                <span class="toba-diamond" aria-hidden="true"></span>
                                Khazanah Istilah Adat Toba
                            </span>
                            <p class="mb-0"><strong>Glosarium Lokal:</strong> {{ $cerita->istilah_lokal }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <div class="surface-flat p-4 text-center">
                    <p class="small text-muted-toba mb-3">Belum ada catatan cerita budaya khusus pada kedai ini. Anda dapat melihat cerita induk pada menu Khas Toba atau ikut melengkapi cerita menu kedai ini.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('pusaka.index') }}" class="btn btn-outline-maroon btn-sm">Lihat Cerita Khas Toba</a>
                        <a href="{{ route('kontribusi.index', ['jenis' => 'tambah_menu', 'destinasi_id' => $destinasi->id]) }}" class="btn btn-maroon btn-sm">Tambah Info Menu &amp; Cerita</a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- TAB 3: ULASAN, REAKSI, & BALASAN DISKUSI --}}
        <div class="tab-pane fade" id="tab-ulasan" role="tabpanel" aria-labelledby="btn-tab-ulasan">
            <div class="d-flex flex-column gap-3">
                @forelse($destinasi->ulasans as $ulasan)
                    @php
                        $cntMembantu = $ulasan->reaksis->where('jenis', 'membantu')->count();
                        $cntOtentik = $ulasan->reaksis->where('jenis', 'otentik')->count();
                        $cntIngin = $ulasan->reaksis->where('jenis', 'ingin_coba')->count();
                    @endphp
                    <article class="surface-flat p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h2 class="h6 mb-0">
                                    {{ $ulasan->user->nama ?? 'Pengguna Komunitas' }}
                                    @if($ulasan->tipe_penilai === 'lokal')
                                        <span class="badge-otentik ms-1">Warga Lokal (Bobot 1.5x)</span>
                                    @else
                                        <span class="badge-halal-ramah ms-1">Wisatawan</span>
                                    @endif
                                </h2>
                                <span class="small text-muted-toba">{{ \Carbon\Carbon::parse($ulasan->created_at)->diffForHumans() }}</span>
                            </div>
                            <span class="badge-otentik">{{ $ulasan->rating_umum }}.0 / 5</span>
                        </div>

                        <div class="d-flex flex-wrap gap-3 small text-muted-toba mb-2">
                            @if($ulasan->rating_rasa) <span>Rasa: <strong>{{ $ulasan->rating_rasa }}/5</strong></span> @endif
                            @if($ulasan->rating_harga) <span>Harga: <strong>{{ $ulasan->rating_harga }}/5</strong></span> @endif
                            @if($ulasan->rating_keotentikan) <span>Keotentikan: <strong>{{ $ulasan->rating_keotentikan }}/5</strong></span> @endif
                        </div>

                        <p class="mb-3">{{ $ulasan->komentar }}</p>

                        @if($ulasan->fotos->count() > 0)
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($ulasan->fotos as $fUlasan)
                                    @php $uFotoUrl = $fUlasan->url_foto ?? ($fUlasan->path_foto ? asset('storage/' . $fUlasan->path_foto) : null); @endphp
                                    @if($uFotoUrl)
                                        <img src="{{ $uFotoUrl }}"
                                             width="96"
                                             height="96"
                                             loading="lazy"
                                             class="rounded-3 object-fit-cover border"
                                             style="width: 96px; height: 96px;"
                                             alt="Foto ulasan {{ $destinasi->nama }}">
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        {{-- 3 Reaksi Kontekstual --}}
                        <div class="d-flex flex-wrap gap-2 pb-3 border-bottom mb-3">
                            @auth
                                @foreach(['membantu' => 'Info Membantu', 'otentik' => 'Setuju Otentik', 'ingin_coba' => 'Ingin Coba'] as $rKey => $rLabel)
                                    @php $rCount = match($rKey) { 'membantu' => $cntMembantu, 'otentik' => $cntOtentik, default => $cntIngin }; @endphp
                                    <form action="{{ route('ulasan.reaksi', $ulasan->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jenis" value="{{ $rKey }}">
                                        <button type="submit" class="btn btn-subtle btn-sm">
                                            {{ $rLabel }} ({{ $rCount }})
                                        </button>
                                    </form>
                                @endforeach
                            @else
                                <span class="small text-muted-toba">
                                    Info Membantu ({{ $cntMembantu }}) | Setuju Otentik ({{ $cntOtentik }}) | Ingin Coba ({{ $cntIngin }})
                                </span>
                            @endauth
                        </div>

                        {{-- Balasan Berutas (Threaded Replies) --}}
                        <div class="d-flex flex-column gap-2">
                            @foreach($ulasan->balasans as $balas)
                                <div class="surface-warm p-2 px-3 rounded-3 small">
                                    <strong>{{ $balas->user->nama ?? 'Anggota Komunitas' }}</strong>:
                                    {{ $balas->komentar }}
                                </div>
                            @endforeach

                            @auth
                                <form action="{{ route('ulasan.balas', $ulasan->id) }}" method="POST" class="d-flex flex-column flex-sm-row gap-2 mt-1">
                                    @csrf
                                    <label for="balas-{{ $ulasan->id }}" class="visually-hidden">Balas ulasan ini</label>
                                    <input type="text" id="balas-{{ $ulasan->id }}" name="komentar" class="form-control" required
                                           placeholder="Tulis tanggapan atau tanya detail ke pengulas ini...">
                                    <button type="submit" class="btn btn-outline-maroon btn-sm flex-shrink-0">Balas</button>
                                </form>
                            @endauth
                        </div>
                    </article>
                @empty
                    <div class="surface-flat p-4 text-center">
                        <p class="small text-muted-toba mb-2">Belum ada ulasan pengunjung pada kedai ini.</p>
                        @auth
                            <a href="{{ route('ulasan.create', $destinasi->id) }}" class="btn btn-maroon btn-sm">Jadilah Pengulas Pertama</a>
                        @endauth
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 4: RIWAYAT SUNTINGAN KOMUNITAS (WIKI-EDIT LOG) --}}
        <div class="tab-pane fade" id="tab-sunting" role="tabpanel" aria-labelledby="btn-tab-sunting">
            <div class="surface-flat p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-1">Catatan Pembaruan Terbuka (Wiki-Edit &amp; Kurasi)</h2>
                        <p class="small text-muted-toba mb-0">Menampilkan riwayat pembaruan jam buka, harga, menu, dan info lapangan yang telah disahkan.</p>
                    </div>
                    <a href="{{ route('kontribusi.index', ['jenis' => 'sunting_kedai', 'destinasi_id' => $destinasi->id]) }}" class="btn btn-outline-maroon btn-sm">
                        Perbarui Info Kedai Ini
                    </a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @forelse($riwayatSuntingan as $rev)
                        <div class="surface-warm p-3 rounded-3 small">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $rev->judul }}</strong>
                                <span class="badge-halal-murni">{{ $rev->label_jenis }}</span>
                            </div>
                            <p class="mb-1">{{ $rev->ringkasan }}</p>
                            <span class="text-muted-toba">
                                Oleh {{ $rev->user->nama ?? 'Kontributor Komunitas' }} | {{ $rev->ditinjau_pada?->diffForHumans() ?? '' }}
                            </span>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada riwayat suntingan komunitas tercatat pada kedai ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- TAB 5: PETA & NAVIGASI RUTE --}}
        <div class="tab-pane fade" id="tab-lokasi" role="tabpanel" aria-labelledby="btn-tab-lokasi">
            <div class="surface-flat p-3 p-md-4">
                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="surface-warm p-3 rounded-3 h-100">
                            <h2 class="h5 mb-2">Navigasi Rute Menuju Kedai</h2>
                            <div class="mb-2">
                                <label for="detailOriginInput" class="form-label">Titik Awal Keberangkatan (A)</label>
                                <input type="text" id="detailOriginInput" class="form-control mb-2" placeholder="Ketik kota/desa awal (mis. Parapat)">
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" id="btnDetailSearchOrigin" class="btn btn-outline-maroon btn-sm flex-grow-1">Cari Titik Awal</button>
                                    <button type="button" id="btnDetailRouteGps" class="btn btn-subtle btn-sm">Gunakan GPS</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="detailDestReadonly" class="form-label">Tujuan Kedai (B)</label>
                                <input type="text" id="detailDestReadonly" class="form-control" value="{{ $destinasi->nama }}" readonly>
                            </div>
                            <div class="d-grid gap-2 mb-3">
                                <button type="button" id="btnDetailCalcRoute" class="btn btn-maroon">Tampilkan Rute Jalan Raya</button>
                                <a href="{{ route('destinasi.rute', $destinasi->id) }}" id="detailExternalGmaps" target="_blank" rel="noopener noreferrer" class="btn btn-outline-maroon">
                                    Buka di Google Maps
                                </a>
                            </div>
                            <div id="detailRouteFeedback" class="alert alert-warning small py-2 px-3 d-none mb-2" role="status"></div>
                            <div id="detailRouteSummary" class="d-none">
                                <div class="row g-2 text-center mb-2">
                                    <div class="col-6">
                                        <div class="surface-flat p-2">
                                            <span class="small text-muted-toba d-block">Jarak</span>
                                            <strong id="detailRouteDist">-</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="surface-flat p-2">
                                            <span class="small text-muted-toba d-block">Waktu</span>
                                            <strong id="detailRouteTime">-</strong>
                                        </div>
                                    </div>
                                </div>
                                <div id="detailRouteSteps" class="surface-flat p-2 small overflow-auto" style="max-height: 160px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div id="detailMap" class="map-canvas-box" style="height: 440px;" aria-label="Peta lokasi dan rute menuju {{ $destinasi->nama }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@guest
<div class="modal fade" id="modalLoginPrompt" tabindex="-1" aria-labelledby="modalLoginPromptLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3 text-center">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <h2 class="h4 fw-bold" id="modalLoginPromptLabel">Silakan Masuk untuk Melanjutkan</h2>
                <p class="text-muted-toba small mb-4">Anda perlu masuk agar dapat memberi ulasan, mengirim info terkini kedai, atau menyimpan kedai ke Rencana Trip.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-maroon">Masuk ke Akun</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-maroon">Daftar Akun Baru</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endguest

@auth
<div class="modal fade" id="modalSimpanRencana" tabindex="-1" aria-labelledby="modalSimpanRencanaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="modalSimpanRencanaLabel">Simpan Kedai ke Rencana Trip</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                @if($itineraries->count() > 0)
                    <form action="{{ route('itinerary.stop', $itineraries->first()->id) }}" id="formTambahStop" method="POST">
                        @csrf
                        <input type="hidden" name="destinasi_id" value="{{ $destinasi->id }}">
                        <div class="mb-3">
                            <label for="selectItineraryId" class="form-label">Pilih Rencana Trip Anda</label>
                            <select id="selectItineraryId" name="itinerary_id" class="form-select" required>
                                @foreach($itineraries as $itin)
                                    <option value="{{ $itin->id }}" data-action-url="{{ route('itinerary.stop', $itin->id) }}">
                                        {{ $itin->judul }} ({{ $itin->tanggal_kunjungan ?? 'Fleksibel' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="stopHari" class="form-label">Hari Ke-</label>
                                <input type="number" id="stopHari" name="hari" value="1" min="1" class="form-control">
                            </div>
                            <div class="col-6">
                                <label for="stopWaktuTiba" class="form-label">Perkiraan Tiba</label>
                                <input type="time" id="stopWaktuTiba" name="waktu_tiba" value="12:00" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="stopCatatan" class="form-label">Catatan Khusus</label>
                            <input type="text" id="stopCatatan" name="catatan" class="form-control" placeholder="Contoh: Pesan andaliman terpisah">
                        </div>
                        <button type="submit" class="btn btn-maroon w-100">Tambahkan ke Rencana Trip Ini</button>
                    </form>
                    <hr>
                @endif

                <form action="{{ route('itinerary.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="destinasi_id" value="{{ $destinasi->id }}">
                    <div class="mb-2">
                        <label for="newItinJudul" class="form-label">Atau Buat Rencana Trip Baru</label>
                        <input type="text" id="newItinJudul" name="judul" class="form-control" placeholder="Judul Rencana Trip baru" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="newItinTanggal" class="form-label">Tanggal</label>
                            <input type="date" id="newItinTanggal" name="tanggal_kunjungan" value="{{ date('Y-m-d') }}" class="form-control">
                        </div>
                        <div class="col-6">
                            <label for="newItinModa" class="form-label">Moda</label>
                            <select id="newItinModa" name="moda" class="form-select">
                                <option value="Mobil">Mobil</option>
                                <option value="Motor">Motor</option>
                                <option value="Kapal Feri & Darat">Kapal Feri &amp; Darat</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-maroon w-100">Buat Rencana Baru &amp; Simpan Kedai</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endauth
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabLokasiBtn = document.querySelector('[data-bs-target="#tab-lokasi"]');
    const feedbackEl = document.getElementById('detailRouteFeedback');
    let detailMapInit = false;
    let dMap = null;
    let dRouteLayer = null;
    let dOriginMarker = null;
    let dOriginCoords = null;

    const destLat = {{ (float) $destinasi->latitude }};
    const destLng = {{ (float) $destinasi->longitude }};

    function showDetailFeedback(message, type = 'warning') {
        if (!feedbackEl) return;
        if (!message) {
            feedbackEl.classList.add('d-none');
            feedbackEl.textContent = '';
            return;
        }
        feedbackEl.className = `alert alert-${type} small py-2 px-3 mb-2`;
        feedbackEl.textContent = message;
    }

    function createBadgePin(letter, bgColor) {
        return L.divIcon({
            className: '',
            html: `<div style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;background:${bgColor};color:#fff;font-weight:800;font-size:14px;border:3px solid #fff;box-shadow:0 4px 10px rgba(0,0,0,0.4);">${letter}</div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 17]
        });
    }

    function drawOsrmDetailRoute(startLat, startLng, originLabel = null) {
        if (!dMap) return;
        dOriginCoords = { lat: startLat, lng: startLng };
        showDetailFeedback('Menghitung rute jalan raya...', 'info');

        if (dOriginMarker) dMap.removeLayer(dOriginMarker);
        dOriginMarker = L.marker([startLat, startLng], {
            icon: createBadgePin('A', '#8B1E2D'),
            draggable: true
        }).addTo(dMap);

        dOriginMarker.on('dragend', function (e) {
            const p = e.target.getLatLng();
            drawOsrmDetailRoute(p.lat, p.lng);
        });

        if (originLabel) {
            document.getElementById('detailOriginInput').value = originLabel;
            dOriginMarker.bindPopup(`<strong>Titik Awal (A): ${originLabel}</strong>`);
        } else {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${startLat}&lon=${startLng}`)
                .then(r => { if (!r.ok) throw new Error(); return r.json(); })
                .then(d => {
                    const addr = d.display_name ? d.display_name.split(',').slice(0, 3).join(',') : `${startLat.toFixed(4)}, ${startLng.toFixed(4)}`;
                    document.getElementById('detailOriginInput').value = addr;
                    dOriginMarker.bindPopup(`<strong>Titik Awal (A): ${addr}</strong>`);
                })
                .catch(() => {
                    const coordText = `${startLat.toFixed(4)}, ${startLng.toFixed(4)}`;
                    document.getElementById('detailOriginInput').value = coordText;
                    dOriginMarker.bindPopup(`<strong>Titik Awal (A): ${coordText}</strong>`);
                });
        }

        document.getElementById('detailExternalGmaps').href = `https://www.google.com/maps/dir/?api=1&origin=${startLat},${startLng}&destination=${destLat},${destLng}`;

        fetch(`https://router.project-osrm.org/route/v1/driving/${startLng},${startLat};${destLng},${destLat}?overview=full&geometries=geojson&steps=true`)
            .then(r => { if (!r.ok) throw new Error('OSRM error'); return r.json(); })
            .then(res => {
                dRouteLayer.clearLayers();
                if (res.routes && res.routes.length > 0) {
                    const route = res.routes[0];
                    L.geoJSON(route.geometry, { style: { color: '#ffffff', weight: 8, opacity: 0.9 } }).addTo(dRouteLayer);
                    const line = L.geoJSON(route.geometry, {
                        style: { color: '#8B1E2D', weight: 5, opacity: 0.95 }
                    }).addTo(dRouteLayer);
                    dMap.fitBounds(line.getBounds(), { padding: [45, 45] });

                    document.getElementById('detailRouteDist').textContent = (route.distance / 1000).toFixed(1) + ' km';
                    document.getElementById('detailRouteTime').textContent = Math.max(1, Math.round(route.duration / 60)) + ' menit';
                    document.getElementById('detailRouteSummary').classList.remove('d-none');

                    const steps = route.legs?.[0]?.steps || [];
                    const stepsContainer = document.getElementById('detailRouteSteps');
                    if (steps.length > 0) {
                        stepsContainer.innerHTML = `<strong class="d-block mb-1">Panduan Arah Jalan:</strong>` +
                            steps.map((s, i) => {
                                const dText = s.distance >= 1000 ? (s.distance / 1000).toFixed(1) + ' km' : Math.round(s.distance) + ' m';
                                const road = s.name ? ` ke <strong>${s.name}</strong>` : '';
                                return `<div class="py-1 border-bottom">${i + 1}. Ikuti jalur${road} (${dText})</div>`;
                            }).join('');
                    }
                    showDetailFeedback('');
                } else {
                    throw new Error('No route found');
                }
            })
            .catch(() => {
                dRouteLayer.clearLayers();
                const fallbackLine = L.polyline([[startLat, startLng], [destLat, destLng]], { color: '#8B1E2D', weight: 3, dashArray: '6, 8' }).addTo(dRouteLayer);
                dMap.fitBounds(fallbackLine.getBounds(), { padding: [45, 45] });
                showDetailFeedback('Rute OSRM sedang tidak terjangkau. Ditampilkan garis estimasi; gunakan Google Maps untuk navigasi penuh.', 'warning');
            });
    }

    tabLokasiBtn?.addEventListener('shown.bs.tab', function () {
        if (!detailMapInit) {
            dMap = L.map('detailMap').setView([destLat, destLng], 14);
            const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(dMap);
            const satHybrid = L.layerGroup([
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'),
                L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png')
            ]);
            const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png');

            L.control.layers({
                "Peta Jalan (OSM)": osm,
                "Satelit & Jalan (Hybrid)": satHybrid,
                "Topografi Kaldera": topo
            }).addTo(dMap);

            dRouteLayer = L.layerGroup().addTo(dMap);
            L.marker([destLat, destLng], { icon: createBadgePin('B', '#231815') })
                .addTo(dMap)
                .bindPopup("<strong>Tujuan (B): {{ addslashes($destinasi->nama) }}</strong>")
                .openPopup();

            dMap.on('click', function (e) {
                drawOsrmDetailRoute(e.latlng.lat, e.latlng.lng);
            });

            detailMapInit = true;
        }
    });

    function searchDetailOrigin() {
        const q = document.getElementById('detailOriginInput').value.trim();
        if (!q) {
            if (dOriginCoords) drawOsrmDetailRoute(dOriginCoords.lat, dOriginCoords.lng);
            else drawOsrmDetailRoute(2.3338, 99.0664, 'Pusat Kota Balige');
            return;
        }
        showDetailFeedback('Mencari lokasi titik awal...', 'info');
        fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(q + ' Sumatera Utara')}&limit=1`)
            .then(r => { if (!r.ok) throw new Error(); return r.json(); })
            .then(res => {
                if (res.length > 0) {
                    const shortName = res[0].display_name.split(',').slice(0, 2).join(',');
                    drawOsrmDetailRoute(parseFloat(res[0].lat), parseFloat(res[0].lon), shortName);
                } else {
                    showDetailFeedback('Lokasi tidak ditemukan. Coba kata kunci lain atau klik langsung di peta.', 'warning');
                }
            })
            .catch(() => {
                showDetailFeedback('Layanan pencarian alamat gagal dihubungi. Silakan klik langsung pada peta.', 'danger');
            });
    }

    document.getElementById('btnDetailSearchOrigin')?.addEventListener('click', searchDetailOrigin);
    document.getElementById('btnDetailCalcRoute')?.addEventListener('click', searchDetailOrigin);

    document.getElementById('btnDetailRouteGps')?.addEventListener('click', function () {
        if (!navigator.geolocation) {
            showDetailFeedback('Geolokasi tidak didukung browser ini.', 'warning');
            return;
        }
        showDetailFeedback('Mendeteksi posisi GPS...', 'info');
        navigator.geolocation.getCurrentPosition(
            pos => drawOsrmDetailRoute(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Saya'),
            () => {
                showDetailFeedback('Izin GPS tidak tersedia. Menggunakan Pusat Kota Balige sebagai titik awal.', 'warning');
                drawOsrmDetailRoute(2.3338, 99.0664, 'Pusat Kota Balige');
            }
        );
    });

    const formStop = document.getElementById('formTambahStop');
    const selectItin = document.getElementById('selectItineraryId');
    if (formStop && selectItin) {
        const updateAction = () => {
            const selectedOpt = selectItin.options[selectItin.selectedIndex];
            if (selectedOpt && selectedOpt.dataset.actionUrl) {
                formStop.action = selectedOpt.dataset.actionUrl;
            }
        };
        updateAction();
        selectItin.addEventListener('change', updateAction);
    }
});
</script>
@endpush