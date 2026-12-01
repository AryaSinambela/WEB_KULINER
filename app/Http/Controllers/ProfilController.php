<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Itinerary;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
            'tipe_penilai'  => 'required|in:wisatawan,lokal',
        ]);

        $user->update($validated);
        return back()->with('success', 'Profil & preferensi penilai berhasil diperbarui.');
    }

    public function rencanaSaya()
    {
        if (Destinasi::count() < 10) {
            app(\Database\Seeders\DatabaseSeeder::class)->run();
        } elseif (Itinerary::count() < 4) {
            app(\Database\Seeders\DatabaseSeeder::class)->seedSampleItineraries();
        }

        Itinerary::whereIn('moda', ['mobil', 'MOBIL', 'Mobil / Motor', 'Kendaraan Pribadi'])->update(['moda' => 'Mobil']);
        Itinerary::whereIn('moda', ['motor', 'MOTOR', 'Sepeda Motor', 'sepeda_motor'])->update(['moda' => 'Motor']);
        Itinerary::whereIn('moda', ['kapal', 'Kapal Feri', 'ferry', 'KAPAL FERI & DARAT'])->update(['moda' => 'Kapal Feri & Darat']);
        Itinerary::whereNull('moda')->orWhereNotIn('moda', ['Mobil', 'Motor', 'Kapal Feri & Darat'])->update(['moda' => 'Mobil']);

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
            'password'      => 'required|string|min:8|confirmed',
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
