@extends('layouts.app')

@section('title', 'Rencana Kunjungan Saya | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 920px;">
    @include('partials.profil-nav')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Rencana Kunjungan Saya</h1>
            <p class="small text-muted-toba mb-0">Kelola rangkaian kunjungan kuliner &amp; wisata alam Danau Toba milik Anda.</p>
        </div>
        <a href="{{ route('itinerary.create') }}" class="btn btn-maroon btn-sm">Buat Rencana Baru</a>
    </div>

    <div class="d-flex flex-column gap-3 mb-5">
        @forelse($itineraries as $itin)
            <article class="surface-flat p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="badge-otentik text-uppercase mb-1">{{ $itin->status }}</span>
                        <h2 class="h5 mb-1">
                            <a href="{{ route('itinerary.show', $itin->id) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                                {{ $itin->judul }}
                            </a>
                        </h2>
                        <p class="small text-muted-toba mb-0">
                            {{ $itin->tanggal_kunjungan ? \Carbon\Carbon::parse($itin->tanggal_kunjungan)->translatedFormat('d M Y') : 'Fleksibel' }}
                            | {{ $itin->moda ?? 'Mobil' }} | {{ $itin->items->count() }} titik persinggahan
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('itinerary.show', $itin->id) }}" class="btn btn-maroon btn-sm">Buka Rute</a>
                        <form action="{{ route('itinerary.duplicate', $itin->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-subtle btn-sm">Salin</button>
                        </form>
                        <form action="{{ route('itinerary.destroy', $itin->id) }}" method="POST" onsubmit="return confirm('Hapus rencana kunjungan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="surface-flat p-4 text-center">
                <p class="fw-bold mb-1">Belum ada rencana kunjungan pribadi</p>
                <p class="small text-muted-toba mb-3">Susun rencana baru atau salin rute dari komunitas.</p>
                <a href="{{ route('itinerary.create') }}" class="btn btn-maroon btn-sm">Buat Rencana Pertama</a>
            </div>
        @endforelse
    </div>

    @if(isset($rekomendasiItineraries) && $rekomendasiItineraries->isNotEmpty())
        <h2 class="h5 mb-3">Rencana Publik Komunitas yang Dapat Disalin</h2>
        <div class="row g-3">
            @foreach($rekomendasiItineraries as $rek)
                <div class="col-md-6">
                    <div class="surface-warm p-3 rounded-3 h-100 d-flex flex-column">
                        <h3 class="h6 mb-1">{{ $rek->judul }}</h3>
                        <p class="small text-muted-toba mb-3">{{ $rek->items->count() }} persinggahan | {{ $rek->moda ?? 'Mobil' }}</p>
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('itinerary.show', $rek->id) }}" class="btn btn-outline-maroon btn-sm flex-grow-1">Lihat Rute</a>
                            <form action="{{ route('itinerary.duplicate', $rek->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-maroon btn-sm">Salin</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
