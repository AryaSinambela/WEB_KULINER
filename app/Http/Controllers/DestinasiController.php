<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\StatistikKunjungan;
use App\Models\UsulanKontribusi;
use Illuminate\Support\Facades\Auth;

class DestinasiController extends Controller
{
    public function show(Destinasi $destinasi)
    {
        abort_if($destinasi->status_verifikasi !== 'disetujui' && (!Auth::check() || !Auth::user()->isAdmin()), 404);

        $stat = StatistikKunjungan::firstOrCreate(
            ['destinasi_id' => $destinasi->id, 'tanggal' => now()->toDateString()],
            ['profil_dilihat' => 0, 'klik_rute' => 0]
        );
        $stat->increment('profil_dilihat');

        $destinasi->load([
            'pemilik',
            'wilayah',
            'kategori',
            'fotos',
            'menus.hidanganPusaka',
            'menus.kontributor',
            'menus.ceritaBudaya',
            'ceritaBudaya.menuDestinasi',
            'ulasans.user',
            'ulasans.fotos',
            'ulasans.balasans.user',
            'ulasans.reaksis',
        ]);

        $riwayatSuntingan = UsulanKontribusi::with('user')
            ->where('destinasi_id', $destinasi->id)
            ->where('status', 'disetujui')
            ->latest('ditinjau_pada')
            ->take(10)
            ->get();

        $itineraries = Auth::check()
            ? Auth::user()->itineraries()->latest()->get()
            : collect();

        return view('destinasi.show', compact('destinasi', 'itineraries', 'riwayatSuntingan'));
    }

    public function rute(Destinasi $destinasi)
    {
        $stat = StatistikKunjungan::firstOrCreate(
            ['destinasi_id' => $destinasi->id, 'tanggal' => now()->toDateString()],
            ['profil_dilihat' => 0, 'klik_rute' => 0]
        );
        $stat->increment('klik_rute');

        $mapsUrl = "https://www.google.com/maps/dir/?api=1&destination={$destinasi->latitude},{$destinasi->longitude}";
        return redirect()->away($mapsUrl);
    }
}