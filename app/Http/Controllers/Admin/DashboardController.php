<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\HidanganPusaka;
use App\Models\KategoriMakanan;
use App\Models\PengajuanOtentik;
use App\Models\Ulasan;
use App\Models\UsulanKontribusi;
use App\Models\Wilayah;

class DashboardController extends Controller
{
    public function index()
    {
        $usulanMenunggu = UsulanKontribusi::with(['user', 'destinasi.wilayah', 'hidanganPusaka'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(8)
            ->get();

        $avgRating = Ulasan::where('status_moderasi', 'tampil')->avg('rating_umum');

        $rekap = [
            'total_destinasi' => Destinasi::where('status_verifikasi', 'disetujui')->count(),
            'total_pusaka' => HidanganPusaka::count(),
            'usulan_menunggu' => UsulanKontribusi::where('status', 'menunggu')->count(),
            'destinasi_menunggu' => Destinasi::where('status_verifikasi', 'menunggu')->count(),
            'label_menunggu' => PengajuanOtentik::where('status', 'menunggu')->count(),
            'total_otentik' => Destinasi::where('is_otentik_batak', true)->count(),
            'rata_rating' => $avgRating !== null ? round((float) $avgRating, 2) : null,
            'total_ulasan' => Ulasan::where('status_moderasi', 'tampil')->count(),
        ];

        $sebaranWilayah = Wilayah::withCount(['destinasi' => fn($q) => $q->where('status_verifikasi', 'disetujui')])
            ->orderByDesc('destinasi_count')
            ->get();

        $kategoriPopuler = KategoriMakanan::withCount(['destinasi' => fn($q) => $q->where('status_verifikasi', 'disetujui')])
            ->orderByDesc('destinasi_count')
            ->get();

        return view('admin.dashboard', compact('rekap', 'usulanMenunggu', 'sebaranWilayah', 'kategoriPopuler'));
    }
}