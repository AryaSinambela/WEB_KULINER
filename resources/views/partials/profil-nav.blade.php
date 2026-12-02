<nav class="surface-flat p-2 mb-4" aria-label="Menu Profil Pengguna">
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('profil.edit') }}"
           class="chip-toba {{ request()->routeIs('profil.edit') ? 'active' : '' }}"
           @if(request()->routeIs('profil.edit')) aria-current="page" @endif>
            <i class="bi bi-person" aria-hidden="true"></i> Profil &amp; Peran
        </a>
        <a href="{{ route('profil.paspor') }}"
           class="chip-toba {{ request()->routeIs('profil.paspor') ? 'active' : '' }}"
           @if(request()->routeIs('profil.paspor')) aria-current="page" @endif>
            <i class="bi bi-journal-bookmark" aria-hidden="true"></i> Paspor Jejak Rasa
        </a>
        <a href="{{ route('kontribusi.index') }}"
           class="chip-toba {{ request()->routeIs('kontribusi*') ? 'active' : '' }}"
           @if(request()->routeIs('kontribusi*')) aria-current="page" @endif>
            <i class="bi bi-pencil-square" aria-hidden="true"></i> Kontribusi Saya
        </a>
        <a href="{{ route('profil.rencana') }}"
           class="chip-toba {{ request()->routeIs('profil.rencana') ? 'active' : '' }}"
           @if(request()->routeIs('profil.rencana')) aria-current="page" @endif>
            <i class="bi bi-map" aria-hidden="true"></i> Rencana Kunjungan
        </a>
        <a href="{{ route('profil.ulasan') }}"
           class="chip-toba {{ request()->routeIs('profil.ulasan') ? 'active' : '' }}"
           @if(request()->routeIs('profil.ulasan')) aria-current="page" @endif>
            <i class="bi bi-star" aria-hidden="true"></i> Ulasan Saya
        </a>
        <a href="{{ route('profil.keamanan') }}"
           class="chip-toba {{ request()->routeIs('profil.keamanan') ? 'active' : '' }}"
           @if(request()->routeIs('profil.keamanan')) aria-current="page" @endif>
            <i class="bi bi-lock" aria-hidden="true"></i> Keamanan Sandi
        </a>
    </div>
</nav>
