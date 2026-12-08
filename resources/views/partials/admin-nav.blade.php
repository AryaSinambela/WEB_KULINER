<nav class="surface-flat p-2 mb-4" aria-label="Navigasi Panel Admin / Moderator">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard') }}"
               class="chip-toba {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <i class="bi bi-speedometer2" aria-hidden="true"></i> Ringkasan
            </a>
            <a href="{{ route('admin.verifikasi.index') }}"
               class="chip-toba {{ request()->routeIs('admin.verifikasi*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.verifikasi*')) aria-current="page" @endif>
                <i class="bi bi-clipboard2-check" aria-hidden="true"></i> Verifikasi &amp; Khas Toba
            </a>
            <a href="{{ route('admin.ulasan.index') }}"
               class="chip-toba {{ request()->routeIs('admin.ulasan*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.ulasan*')) aria-current="page" @endif>
                <i class="bi bi-chat-left-quote" aria-hidden="true"></i> Moderasi Forum &amp; Ulasan
            </a>
            <a href="{{ route('admin.peta') }}"
               class="chip-toba {{ request()->routeIs('admin.peta') ? 'active' : '' }}"
               @if(request()->routeIs('admin.peta')) aria-current="page" @endif>
                <i class="bi bi-geo-alt" aria-hidden="true"></i> Sebaran Peta
            </a>
            <a href="{{ route('admin.master') }}"
               class="chip-toba {{ request()->routeIs('admin.master') ? 'active' : '' }}"
               @if(request()->routeIs('admin.master')) aria-current="page" @endif>
                <i class="bi bi-sliders" aria-hidden="true"></i> Data Master
            </a>
            <a href="{{ route('admin.pengguna.index') }}"
               class="chip-toba {{ request()->routeIs('admin.pengguna*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.pengguna*')) aria-current="page" @endif>
                <i class="bi bi-people" aria-hidden="true"></i> Pengguna &amp; Kontributor
            </a>
            <a href="{{ route('admin.profil') }}"
               class="chip-toba {{ request()->routeIs('admin.profil*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.profil*')) aria-current="page" @endif>
                <i class="bi bi-journal-text" aria-hidden="true"></i> Profil &amp; Log Moderasi
            </a>
        </div>
        <a href="{{ route('home') }}" class="btn btn-subtle btn-sm">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Lihat Situs Publik
        </a>
    </div>
</nav>
