<?php

namespace App\Http\Controllers;

use App\Models\CeritaKomunitas;
use App\Models\Destinasi;
use App\Models\DiskusiTanya;
use App\Models\HidanganPusaka;
use App\Models\Itinerary;
use App\Models\KategoriMakanan;
use App\Models\PasarOnan;
use App\Models\Ulasan;
use App\Models\Wilayah;
use App\Services\KulinerRecommendationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request, KulinerRecommendationService $recommender)
    {
        $kategoris = KategoriMakanan::withCount(['destinasi' => function ($q) {
            $q->where('status_verifikasi', 'disetujui');
        }])->take(6)->get();

        $wilayahs = Wilayah::select('kabupaten')->distinct()->orderBy('kabupaten')->pluck('kabupaten');

        $sorotanOtentik = Destinasi::with(['wilayah', 'kategori', 'fotoUtama', 'ulasans'])
            ->where('status_verifikasi', 'disetujui')
            ->where('is_otentik_batak', true)
            ->latest()
            ->take(4)
            ->get();

        $pusakaList = HidanganPusaka::with('kategori')->withCount('jejakUsers')->take(6)->get();

        $hariMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $nowToba = Carbon::now('Asia/Jakarta');
        $hariIni = $hariMap[$nowToba->dayOfWeek] ?? 'Jumat';
        $pasarOnanList = PasarOnan::with('wilayah')->get();

        $diskusiTerbaru = DiskusiTanya::with(['user', 'jawabans.user'])
            ->latest()
            ->take(3)
            ->get();

        $ceritaTerbaru = CeritaKomunitas::with(['user', 'destinasi', 'hidanganPusaka'])
            ->where('status_moderasi', 'tampil')
            ->latest()
            ->take(2)
            ->get();

        $ulasanTerkini = Ulasan::with(['user', 'destinasi.wilayah'])
            ->where('status_moderasi', 'tampil')
            ->latest('created_at')
            ->take(2)
            ->get();

        $itineraries = Auth::check()
            ? Auth::user()->itineraries()->latest()->get()
            : collect();

        $stats = [
            'destinasi' => Destinasi::where('status_verifikasi', 'disetujui')->count(),
            'pusaka' => HidanganPusaka::count(),
            'kabupaten' => Wilayah::distinct('kabupaten')->count('kabupaten'),
            'ulasan_lokal' => Ulasan::where('tipe_penilai', 'lokal')->where('status_moderasi', 'tampil')->count(),
            'diskusi' => DiskusiTanya::count(),
        ];

        $ceritaRekomendasi = $recommender->recommend(
            Auth::user(),
            (string) $request->query('preferensi', 'otomatis'),
            (string) $request->query('suasana', '')
        );

        return view('welcome', compact(
            'kategoris',
            'wilayahs',
            'sorotanOtentik',
            'pusakaList',
            'hariIni',
            'pasarOnanList',
            'diskusiTerbaru',
            'ceritaTerbaru',
            'ulasanTerkini',
            'itineraries',
            'stats',
            'ceritaRekomendasi'
        ));
    }

    public function rekomendasiCerita(Request $request, KulinerRecommendationService $recommender)
    {
        $data = $recommender->recommend(
            Auth::user(),
            (string) $request->query('preferensi', 'otomatis'),
            (string) $request->query('suasana', '')
        );

        return response()->json($data);
    }
}