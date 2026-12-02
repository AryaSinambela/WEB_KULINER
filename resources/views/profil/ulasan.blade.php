@extends('layouts.app')

@section('title', 'Ulasan Kuliner Saya | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 880px;">
    @include('partials.profil-nav')

    <div class="mb-4">
        <h1 class="h3 mb-1">Riwayat Ulasan Kuliner Saya</h1>
        <p class="small text-muted-toba mb-0">Daftar penilaian dan pengalaman rasa yang telah Anda tulis pada kedai kawasan Toba.</p>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse($ulasans as $u)
            <article class="surface-flat p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <h2 class="h5 mb-0">
                            <a href="{{ route('destinasi.show', $u->destinasi_id) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                                {{ $u->destinasi->nama ?? 'Kedai Kuliner' }}
                            </a>
                        </h2>
                        <span class="small text-muted-toba">{{ $u->destinasi->wilayah->nama_kecamatan ?? '' }}, {{ $u->destinasi->wilayah->kabupaten ?? '' }}</span>
                    </div>
                    <span class="badge-otentik">{{ $u->rating_umum }}.0 / 5</span>
                </div>

                <div class="d-flex flex-wrap gap-3 small text-muted-toba mb-2">
                    @if($u->rating_rasa) <span>Rasa: <strong>{{ $u->rating_rasa }}/5</strong></span> @endif
                    @if($u->rating_harga) <span>Harga: <strong>{{ $u->rating_harga }}/5</strong></span> @endif
                    @if($u->rating_keotentikan) <span>Keotentikan: <strong>{{ $u->rating_keotentikan }}/5</strong></span> @endif
                </div>

                <p class="small mb-3">{{ $u->komentar }}</p>

                @if($u->fotos && $u->fotos->count() > 0)
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($u->fotos as $f)
                            @php $uFotoUrl = $f->url_foto ?? ($f->path_foto ? asset('storage/' . $f->path_foto) : null); @endphp
                            @if($uFotoUrl)
                                <img src="{{ $uFotoUrl }}" width="72" height="72" loading="lazy" class="rounded-3 border object-fit-cover" style="width: 72px; height: 72px;" alt="Foto ulasan {{ $u->destinasi->nama ?? '' }}">
                            @endif
                        @endforeach
                    </div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top small">
                    <span class="text-muted-toba">{{ \Carbon\Carbon::parse($u->created_at)->diffForHumans() }}</span>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('destinasi.show', $u->destinasi_id) }}" class="btn btn-subtle btn-sm">Lihat Kedai</a>
                        <a href="{{ route('ulasan.edit', $u->id) }}" class="btn btn-outline-maroon btn-sm">Sunting</a>
                        <form action="{{ route('ulasan.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="surface-flat p-5 text-center">
                <h2 class="h5 mb-2">Belum Ada Ulasan</h2>
                <p class="small text-muted-toba mb-3">Anda belum menulis ulasan pada kedai kuliner mana pun.</p>
                <a href="{{ route('jelajah') }}" class="btn btn-maroon btn-sm">Jelajah &amp; Ulas Kedai</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
