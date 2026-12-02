@extends('layouts.app')

@section('title', 'Profil & Log Kurator | Konsol Admin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Profil Dewan Kurator &amp; Log Kurasi</h1>
            <p class="small text-muted-toba mb-0">Catatan keputusan publikasi dan sertifikasi Otentik Batak oleh Kurator.</p>
        </div>
        <a href="{{ route('admin.profil.log') }}" class="btn btn-maroon btn-sm">Unduh Log Kurasi (CSV)</a>
    </div>

    <div class="surface-flat p-4 mb-4">
        <div class="row g-3 small">
            <div class="col-md-4">
                <span class="text-muted-toba d-block">Nama Kurator</span>
                <strong class="fs-6">{{ $admin->nama }}</strong>
            </div>
            <div class="col-md-4">
                <span class="text-muted-toba d-block">Email</span>
                <strong>{{ $admin->email }}</strong>
            </div>
            <div class="col-md-4">
                <span class="text-muted-toba d-block">Otoritas</span>
                <span class="badge-otentik">Dewan Kurator Etnogastronomi</span>
            </div>
        </div>
    </div>

    <div class="surface-flat p-3 p-md-4">
        <h2 class="h5 mb-3">Riwayat Kurasi Kedai ({{ $logVerifikasi->count() }})</h2>
        <table class="table align-middle small table-mobile-cards mb-0">
            <thead>
                <tr>
                    <th>Nama Kedai</th>
                    <th>Wilayah</th>
                    <th>Status</th>
                    <th>Otentik Batak</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logVerifikasi as $log)
                    <tr>
                        <td data-label="Kedai">
                            <a href="{{ route('destinasi.show', $log->id) }}" class="fw-semibold">{{ $log->nama }}</a>
                        </td>
                        <td data-label="Wilayah">{{ $log->wilayah->nama_kecamatan ?? '' }}, {{ $log->wilayah->kabupaten ?? '' }}</td>
                        <td data-label="Status"><span class="badge-halal-murni text-uppercase">{{ $log->status_verifikasi }}</span></td>
                        <td data-label="Otentik">{{ $log->is_otentik_batak ? 'Ya' : 'Tidak' }}</td>
                        <td data-label="Waktu">{{ $log->diverifikasi_pada }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-toba py-3">Belum ada riwayat kurasi kedai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
