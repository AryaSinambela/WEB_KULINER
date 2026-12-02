<?php

namespace App\Http\Controllers;

use App\Models\CeritaBudaya;
use App\Models\Destinasi;
use App\Models\HidanganPusaka;
use App\Models\MenuDestinasi;
use App\Models\Wilayah;

class HalamanController extends Controller
{
    public function tentang()
    {
        $totalToko = Destinasi::where('status_verifikasi', 'disetujui')->count();
        $totalMenu = MenuDestinasi::count();
        $totalCerita = CeritaBudaya::count() + HidanganPusaka::count();
        $totalKabupaten = Wilayah::distinct('kabupaten')->count('kabupaten');

        return view('halaman.tentang', compact('totalToko', 'totalMenu', 'totalCerita', 'totalKabupaten'));
    }
}
