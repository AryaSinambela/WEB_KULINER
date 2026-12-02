<?php

namespace App\Http\Controllers;

use App\Models\HidanganPusaka;
use App\Models\Itinerary;
use App\Models\JejakRasaUser;
use App\Models\Ulasan;
use App\Models\UsulanKontribusi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $ringkasan = [
            'jejak' => JejakRasaUser::where('user_id', $user->id)->count(),
            'total_pusaka' => HidanganPusaka::count(),
            'kontribusi' => UsulanKontribusi::where('user_id', $user->id)->count(),
            'ulasan' => Ulasan::where('user_id', $user->id)->count(),
        ];

        return view('profil.edit', compact('user', 'ringkasan'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
            'tipe_penilai' => 'required|in:wisatawan,lokal',
        ]);

        $user->update($validated);
        return back()->with('success', 'Profil dan preferensi penilai berhasil diperbarui.');
    }

    public function paspor()
    {
        $user = Auth::user();
        $pusakas = HidanganPusaka::with('kategori')->get();
        $jejakMap = JejakRasaUser::where('user_id', $user->id)
            ->get()
            ->keyBy('hidangan_pusaka_id');

        $usulanSaya = UsulanKontribusi::with(['destinasi', 'hidanganPusaka'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(8)
            ->get();

        return view('profil.paspor', compact('user', 'pusakas', 'jejakMap', 'usulanSaya'));
    }

    public function rencanaSaya()
    {
        $withRelations = [
            'items' => fn($q) => $q->orderBy('hari')->orderBy('urutan'),
            'items.destinasi.wilayah',
            'items.wisataAlam.wilayah',
        ];

        $itineraries = Itinerary::with($withRelations)
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $rekomendasiItineraries = Itinerary::with($withRelations)
            ->where('user_id', '!=', Auth::id())
            ->where('is_publik', true)
            ->latest()
            ->take(4)
            ->get();

        return view('profil.rencana', compact('itineraries', 'rekomendasiItineraries'));
    }

    public function keamanan()
    {
        return view('profil.keamanan');
    }

    public function ubahSandi(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    public function ulasanSaya()
    {
        $ulasans = Ulasan::with(['destinasi.wilayah', 'fotos'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('profil.ulasan', compact('ulasans'));
    }
}
