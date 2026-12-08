<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toba Kuliner | Panduan Kuliner Khas & Forum Danau Toba')</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('toba-theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

    @vite(['resources/css/toba.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php
    $authShell = trim($__env->yieldContent('auth_shell'));
    $isAuthShell = $authShell !== '';
    $isCuratorShell = $authShell === 'curator';
@endphp
<body class="d-flex flex-column min-vh-100 {{ $isAuthShell ? 'body-auth-shell' : '' }} {{ $isCuratorShell ? 'auth-curator-shell' : '' }}">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header class="{{ $isAuthShell ? '' : 'sticky-top' }}">
        <div class="gorga-trim" aria-hidden="true"></div>

        @if($isAuthShell)
            <nav class="navbar navbar-auth py-2" aria-label="Navigasi otentikasi">
                <div class="container d-flex align-items-center justify-content-between gap-2">
                    <a class="navbar-brand d-flex align-items-center gap-2 font-heading fw-bold fs-5 mb-0"
                       href="{{ route('home') }}"
                       style="color: var(--toba-on-surface); min-height: 44px;">
                        @include('partials.toba-mark', ['variant' => $isCuratorShell ? 'footer' : 'header'])
                        <span>Toba Kuliner</span>
                        @if($isCuratorShell)
                            <span class="small fw-semibold opacity-75 d-none d-sm-inline">| Admin / Moderator</span>
                        @endif
                    </a>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('home') }}"
                           class="btn btn-sm {{ $isCuratorShell ? 'auth-curator-btn' : 'btn-subtle' }}">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline">Kembali ke Beranda</span>
                            <span class="d-sm-none">Beranda</span>
                        </a>
                        <button type="button"
                                class="btn btn-icon-tap js-theme-toggle {{ $isCuratorShell ? 'auth-curator-btn' : 'btn-subtle' }}"
                                aria-label="Ubah tema warna Terang atau Gelap"
                                aria-pressed="false"
                                title="Ubah tema">
                            <i class="bi bi-moon-stars js-theme-icon" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </nav>
        @else
        <nav class="navbar navbar-expand-lg navbar-toba py-2" aria-label="Navigasi utama">
            <div class="container d-flex align-items-center justify-content-between gap-2">
                <a class="navbar-brand d-flex align-items-center gap-2 font-heading fw-bold fs-5 mb-0"
                   href="{{ route('home') }}"
                   style="color: var(--toba-on-surface); min-height: 44px;">
                    @include('partials.toba-mark')
                    <span>Toba Kuliner</span>
                </a>

                <div class="d-flex align-items-center gap-2 d-lg-none">
                    <button type="button"
                            class="btn btn-subtle btn-icon-tap js-theme-toggle"
                            aria-label="Ubah tema warna Terang atau Gelap"
                            aria-pressed="false"
                            title="Ubah tema">
                        <i class="bi bi-moon-stars js-theme-icon" aria-hidden="true"></i>
                    </button>

                    <button class="btn btn-subtle btn-sm px-3"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#navToba"
                            aria-controls="navToba"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="navToba">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 gap-xl-2">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                               href="{{ route('home') }}"
                               @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pusaka*') ? 'active' : '' }}"
                               href="{{ route('pusaka.index') }}"
                               @if(request()->routeIs('pusaka*')) aria-current="page" @endif>Khas Toba</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jelajah*') || request()->routeIs('destinasi*') ? 'active' : '' }}"
                               href="{{ route('jelajah') }}"
                               @if(request()->routeIs('jelajah*')) aria-current="page" @endif>Cari Kedai</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('peta*') ? 'active' : '' }}"
                               href="{{ route('peta') }}"
                               @if(request()->routeIs('peta*')) aria-current="page" @endif>Peta Kuliner</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('komunitas*') ? 'active' : '' }}"
                               href="{{ route('komunitas.index') }}"
                               @if(request()->routeIs('komunitas*')) aria-current="page" @endif>Forum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('itinerary*') ? 'active' : '' }}"
                               href="{{ route('itinerary.index') }}"
                               @if(request()->routeIs('itinerary*')) aria-current="page" @endif>Rencana Trip</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0 pb-2 pb-lg-0">
                        <button type="button"
                                class="btn btn-subtle btn-icon-tap d-none d-lg-inline-flex js-theme-toggle"
                                aria-label="Ubah tema warna Terang atau Gelap"
                                aria-pressed="false"
                                title="Ubah tema Terang / Gelap">
                            <i class="bi bi-moon-stars js-theme-icon" aria-hidden="true"></i>
                        </button>

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-subtle btn-sm px-3">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-maroon btn-sm px-3">Gabung</a>
                        @else
                            <a href="{{ route('kontribusi.index') }}" class="btn btn-outline-maroon btn-sm px-3">
                                <i class="bi bi-plus-circle" aria-hidden="true"></i>
                                <span>Tambah Info</span>
                            </a>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-maroon btn-sm px-3">
                                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                                    <span>Admin</span>
                                </a>
                            @endif

                            @php
                                $unreadNotifCount = auth()->check()
                                    ? \App\Models\Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_pada')->count()
                                    : 0;
                            @endphp
                            <a href="{{ route('notifikasi.index') }}"
                               class="btn btn-subtle btn-icon-tap position-relative"
                               aria-label="Notifikasi{{ $unreadNotifCount > 0 ? ' (' . $unreadNotifCount . ' belum dibaca)' : '' }}"
                               title="Notifikasi">
                                <i class="bi bi-bell" aria-hidden="true"></i>
                                @if($unreadNotifCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                        {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
                                    </span>
                                @endif
                            </a>

                            <div class="dropdown">
                                <button class="btn btn-subtle btn-sm dropdown-toggle px-3"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                                    <span>{{ \Illuminate\Support\Str::limit(auth()->user()->nama, 14) }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2 mt-2">
                                    <li class="px-3 py-1">
                                        <span class="d-block small fw-bold">{{ auth()->user()->nama }}</span>
                                        <span class="d-block text-muted-toba" style="font-size: 0.78rem;">{{ auth()->user()->label_pangkat }} ({{ auth()->user()->poin_kontribusi ?? 0 }} poin)</span>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('profil.edit') }}">
                                            <i class="bi bi-person me-2" aria-hidden="true"></i>Profil &amp; Peran Penilai
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('profil.paspor') }}">
                                            <i class="bi bi-journal-bookmark me-2" aria-hidden="true"></i>Daftar Cicip
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('kontribusi.index') }}">
                                            <i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Info Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('profil.rencana') }}">
                                            <i class="bi bi-map me-2" aria-hidden="true"></i>Rencana Trip Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('profil.ulasan') }}">
                                            <i class="bi bi-star me-2" aria-hidden="true"></i>Ulasan Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('profil.keamanan') }}">
                                            <i class="bi bi-lock me-2" aria-hidden="true"></i>Keamanan Sandi
                                        </a>
                                    </li>
                                    @if(auth()->user()->isAdmin())
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item rounded-2 py-2 fw-semibold" href="{{ route('admin.dashboard') }}">
                                                <i class="bi bi-shield-check me-2" aria-hidden="true"></i>Panel Admin / Moderator
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item rounded-2 py-2" href="{{ route('admin.profil') }}">
                                                <i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>Profil &amp; Log Moderasi
                                            </a>
                                        </li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item rounded-2 py-2 text-danger">
                                                <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
        @endif
    </header>

    @if(session('success') || session('error') || session('info'))
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border" role="alert">
                    <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show rounded-3 border" role="alert">
                    <i class="bi bi-info-circle-fill me-2" aria-hidden="true"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                </div>
            @endif
        </div>
    @endif

    <main id="main-content" class="flex-grow-1 {{ $isAuthShell ? 'd-flex flex-column' : '' }}">
        @yield('content')
    </main>

    @if($isAuthShell)
        <footer class="auth-footer py-3">
            <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-center text-sm-start">
                <span>&copy; {{ date('Y') }} Toba Kuliner, Panduan Kuliner Khas Danau Toba.</span>
                <span>{{ $isCuratorShell ? 'Portal Panel Admin / Moderator' : 'Akses Pengguna Wisatawan & Warga Lokal' }}</span>
            </div>
        </footer>
    @else
    <footer class="footer-toba mt-5">
        <div class="ulos-seam" aria-hidden="true"></div>
        <div class="container pt-5 pb-4">
            <div class="row g-4 align-items-start pb-4 border-bottom border-secondary border-opacity-50">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @include('partials.toba-mark', ['variant' => 'footer', 'size' => 'lg'])
                        <h2 class="font-heading text-white h5 fw-bold mb-0">Toba Kuliner</h2>
                    </div>
                    <p class="small footer-muted mb-0">
                        Panduan kuliner khas, cerita tradisi, dan forum pecinta makan di 7 kabupaten kawasan Danau Toba. Dikelola bersama Admin / Moderator dan kontributor warga lokal.
                    </p>
                </div>

                <div class="col-6 col-lg-3">
                    <h3 class="h6 text-white fw-bold mb-2">Ruang Jelajah</h3>
                    <ul class="list-unstyled small mb-0">
                        <li><a href="{{ route('pusaka.index') }}">Khas Toba &amp; Filter Selera</a></li>
                        <li><a href="{{ route('jelajah') }}">Cari Kedai Pilihan</a></li>
                        <li><a href="{{ route('peta') }}">Peta Kuliner &amp; Rute</a></li>
                        <li><a href="{{ route('itinerary.index') }}">Rencana Trip</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h3 class="h6 text-white fw-bold mb-2">Forum &amp; Moderasi</h3>
                    <ul class="list-unstyled small mb-0">
                        <li><a href="{{ route('komunitas.index') }}">Forum Tanya Warga &amp; Jurnal Cerita</a></li>
                        <li><a href="{{ route('kontribusi.index') }}">Tambah Info Menu, Kedai, &amp; Wiki-Edit</a></li>
                        <li><a href="{{ route('tentang') }}">Tentang &amp; Cara Kerja Admin / Moderator</a></li>
                        <li><a href="{{ route('admin.login') }}">Masuk Panel Admin / Moderator</a></li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 pt-3 small footer-muted">
                <span>&copy; {{ date('Y') }} Toba Kuliner, Panduan Kuliner Khas Danau Toba.</span>
                <span>2 Peran Aktif: Pengguna Komunitas &amp; Admin / Moderator.</span>
            </div>
        </div>
    </footer>

    <nav class="mobile-bottom-nav d-lg-none" aria-label="Navigasi cepat seluler">
        <div class="mobile-bottom-nav-grid">
            <a href="{{ route('home') }}" class="mobile-bottom-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-house" aria-hidden="true"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('pusaka.index') }}" class="mobile-bottom-link {{ request()->routeIs('pusaka*') ? 'active' : '' }}">
                <i class="bi bi-book" aria-hidden="true"></i>
                <span>Khas Toba</span>
            </a>
            <a href="{{ route('jelajah') }}" class="mobile-bottom-link {{ request()->routeIs('jelajah*') || request()->routeIs('destinasi*') ? 'active' : '' }}">
                <i class="bi bi-compass" aria-hidden="true"></i>
                <span>Cari Kedai</span>
            </a>
            <a href="{{ route('peta') }}" class="mobile-bottom-link {{ request()->routeIs('peta*') ? 'active' : '' }}">
                <i class="bi bi-map" aria-hidden="true"></i>
                <span>Peta</span>
            </a>
            <a href="{{ route('komunitas.index') }}" class="mobile-bottom-link {{ request()->routeIs('komunitas*') || request()->routeIs('kontribusi*') ? 'active' : '' }}">
                <i class="bi bi-chat-square-text" aria-hidden="true"></i>
                <span>Forum</span>
            </a>
        </div>
    </nav>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toggles = document.querySelectorAll('.js-theme-toggle');
            function syncThemeUi() {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                toggles.forEach(function (btn) {
                    btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                    var icon = btn.querySelector('.js-theme-icon');
                    if (icon) {
                        icon.className = isDark ? 'bi bi-sun js-theme-icon' : 'bi bi-moon-stars js-theme-icon';
                    }
                });
            }
            syncThemeUi();
            toggles.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var current = document.documentElement.getAttribute('data-theme');
                    var next = current === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-theme', next);
                    try { localStorage.setItem('toba-theme', next); } catch (e) {}
                    syncThemeUi();
                });
            });

            document.querySelectorAll('.js-toggle-pw').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = document.getElementById(this.dataset.target);
                    if (!target) return;
                    var isHidden = target.type === 'password';
                    target.type = isHidden ? 'text' : 'password';
                    this.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    var icon = this.querySelector('i');
                    if (icon) {
                        icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                    }
                });
            });
        });
    </script>
    @if(!$isAuthShell && !\Illuminate\Support\Facades\Cache::get('toba_wikimedia_all_done'))
        <script>
            window.addEventListener('load', function () {
                try {
                    if (sessionStorage.getItem('tobaMediaSyncDone') === '1') return;
                    var lastRun = parseInt(sessionStorage.getItem('tobaMediaSyncAt') || '0', 10);
                    if (Date.now() - lastRun < 12000) return;
                    sessionStorage.setItem('tobaMediaSyncAt', String(Date.now()));
                    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfMeta) return;
                    fetch(@json(route('media.lengkapi')), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfMeta.getAttribute('content') || '',
                            'Accept': 'application/json'
                        }
                    })
                        .then(function (r) { return r.ok ? r.json() : null; })
                        .then(function (data) {
                            if (data && (data.remaining === 0 || (data.saved === 0 && data.status !== 'busy'))) {
                                sessionStorage.setItem('tobaMediaSyncDone', '1');
                            }
                        })
                        .catch(function () {});
                } catch (e) {}
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>