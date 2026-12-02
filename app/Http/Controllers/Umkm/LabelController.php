<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\CeritaBudaya;
use App\Models\Destinasi;
use App\Models\PengajuanOtentik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LabelController extends Controller
{
    public function index()
    {
        $destinasi = Destinasi::with(['pengajuanOtentik' => fn($q) => $q->latest('diajukan_pada'), 'ceritaBudaya'])
            ->where('pemilik_id', Auth::id())
            ->first();

        if (!$destinasi) {
            return redirect()->route('umkm.usaha.edit')->with('error', 'Silakan lengkapi profil toko terlebih dahulu sebelum mengajukan Label Otentik.');
        }

        return view('umkm.label', compact('destinasi'));
    }

    public function store(Request $request)
    {
        $destinasi = Destinasi::where('pemilik_id', Auth::id())->firstOrFail();

        if ($destinasi->is_otentik_batak) {
            return back()->with('info', 'Usaha Anda sudah terakreditasi Label Otentik Batak.');
        }

        $masihMenunggu = PengajuanOtentik::where('destinasi_id', $destinasi->id)
            ->where('status', 'menunggu')
            ->exists();

        if ($masihMenunggu) {
            return back()->with('info', 'Pengajuan Label Otentik Anda masih dalam peninjauan kurator.');
        }

        $validated = $request->validate([
            'judul_cerita'  => 'required|string|max:255',
            'asal_usul'     => 'required|string',
            'makna_adat'    => 'nullable|string',
            'istilah_lokal' => 'nullable|string',
            'catatan'       => 'nullable|string',
        ]);

        // Cocokkan berdasarkan judul agar cerita budaya per menu yang sudah ada tidak tertimpa.
        CeritaBudaya::updateOrCreate(
            [
                'destinasi_id' => $destinasi->id,
                'judul'        => $validated['judul_cerita'],
            ],
            [
                'asal_usul'     => $validated['asal_usul'],
                'makna_adat'    => $validated['makna_adat'] ?? null,
                'istilah_lokal' => $validated['istilah_lokal'] ?? null,
            ]
        );

        PengajuanOtentik::create([
            'destinasi_id'  => $destinasi->id,
            'diajukan_oleh' => Auth::id(),
            'status'        => 'menunggu',
            'catatan'       => $validated['catatan'] ?? 'Pengajuan kurasi keotentikan resep & rempah Batak Toba.',
            'diajukan_pada' => now(),
        ]);

        return back()->with('success', 'Pengajuan Label Otentik Batak telah dikirim ke Tim Kurator.');
    }
}