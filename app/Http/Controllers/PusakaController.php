<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\HidanganPusaka;
use App\Models\JejakRasaUser;
use App\Models\KategoriMakanan;
use App\Models\PasarOnan;
use App\Models\UsulanKontribusi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PusakaController extends Controller
{
    public function index(Request $request)
    {
        $pusakas = HidanganPusaka::with(['kategori', 'menus.destinasi.wilayah'])
            ->withCount('jejakUsers')
            ->get();

        $kategoris = KategoriMakanan::all();
        $pasarOnans = PasarOnan::with('wilayah')->get();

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
        $hariAktif = $request->get('hari', $hariMap[$nowToba->dayOfWeek] ?? 'Jumat');
        $jamSekarang = (int) $nowToba->format('H');
        $waktuAktif = $request->get('waktu', $jamSekarang < 11 ? 'pagi' : ($jamSekarang < 15 ? 'siang' : 'sore'));

        $jejakSayaIds = Auth::check()
            ? JejakRasaUser::where('user_id', Auth::id())->pluck('hidangan_pusaka_id')->toArray()
            : [];

        return view('pusaka.index', compact(
            'pusakas',
            'kategoris',
            'pasarOnans',
            'hariAktif',
            'waktuAktif',
            'jejakSayaIds'
        ));
    }

    public function show(string $slug)
    {
        $pusaka = HidanganPusaka::with(['kategori', 'menus.destinasi.wilayah'])
            ->withCount('jejakUsers')
            ->where('slug', $slug)
            ->firstOrFail();

        $kedaiPenyaji = Destinasi::with(['wilayah', 'kategori', 'fotoUtama', 'ulasans'])
            ->where('status_verifikasi', 'disetujui')
            ->where(function ($q) use ($pusaka) {
                $q->whereHas('menus', function ($m) use ($pusaka) {
                    $m->where('hidangan_pusaka_id', $pusaka->id)
                        ->orWhere('nama_menu', 'like', '%' . explode(' ', $pusaka->nama)[0] . '%');
                });
            })
            ->get();

        $riwayatTambahanCerita = UsulanKontribusi::with('user')
            ->where('hidangan_pusaka_id', $pusaka->id)
            ->where('jenis', 'lengkapi_cerita')
            ->where('status', 'disetujui')
            ->latest('ditinjau_pada')
            ->get();

        $jejakSaya = Auth::check()
            ? JejakRasaUser::where('user_id', Auth::id())->where('hidangan_pusaka_id', $pusaka->id)->first()
            : null;

        return view('pusaka.show', compact('pusaka', 'kedaiPenyaji', 'riwayatTambahanCerita', 'jejakSaya'));
    }

    public function simpanJejak(Request $request, HidanganPusaka $pusaka)
    {
        $validated = $request->validate([
            'catatan_pribadi' => 'nullable|string|max:255',
            'rating_pribadi' => 'nullable|integer|min:1|max:5',
            'tanggal_coba' => 'nullable|date',
        ]);

        JejakRasaUser::updateOrCreate(
            ['user_id' => Auth::id(), 'hidangan_pusaka_id' => $pusaka->id],
            [
                'catatan_pribadi' => $validated['catatan_pribadi'] ?? null,
                'rating_pribadi' => $validated['rating_pribadi'] ?? 5,
                'tanggal_coba' => $validated['tanggal_coba'] ?? now()->toDateString(),
            ]
        );

        return back()->with('success', "Hidangan {$pusaka->nama} tercatat di Paspor Jejak Rasa Anda.");
    }

    public function hapusJejak(HidanganPusaka $pusaka)
    {
        JejakRasaUser::where('user_id', Auth::id())
            ->where('hidangan_pusaka_id', $pusaka->id)
            ->delete();

        return back()->with('success', "Catatan {$pusaka->nama} dihapus dari Paspor Jejak Rasa.");
    }
}
