<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\FotoDestinasi;
use App\Models\KategoriMakanan;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfilUsahaController extends Controller
{
    public function edit()
    {
        $destinasi = Destinasi::with('fotos')->where('pemilik_id', Auth::id())->first();
        $wilayahs = Wilayah::orderBy('kabupaten')->get();
        $kategoris = KategoriMakanan::all();

        return view('umkm.usaha_edit', compact('destinasi', 'wilayahs', 'kategoris'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:255',
            'wilayah_id'   => 'required|exists:wilayah,id',
            'kategori_id'  => 'required|exists:kategori_makanan,id',
            'deskripsi'    => 'nullable|string',
            'alamat'       => 'required|string|max:255',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            'harga_min'    => 'nullable|integer|min:0',
            'harga_max'    => 'nullable|integer|min:0',
            'jam_buka'     => 'nullable',
            'jam_tutup'    => 'nullable',
            'status_halal' => 'required|in:halal,halal_friendly,non_halal',
            'foto_utama'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (isset($validated['harga_min'], $validated['harga_max']) && $validated['harga_max'] < $validated['harga_min']) {
            return back()
                ->withErrors(['harga_max' => 'Harga maksimal tidak boleh lebih kecil dari harga minimal.'])
                ->withInput();
        }

        $existing = Destinasi::where('pemilik_id', Auth::id())->first();
        // Pertahankan status disetujui saat mitra memperbarui profil agar usaha tidak hilang dari peta publik.
        $statusVerifikasi = (!$existing || $existing->status_verifikasi === 'ditolak')
            ? 'menunggu'
            : $existing->status_verifikasi;

        $destinasi = Destinasi::updateOrCreate(
            ['pemilik_id' => Auth::id()],
            [
                'wilayah_id'        => $validated['wilayah_id'],
                'kategori_id'       => $validated['kategori_id'],
                'nama'              => $validated['nama'],
                'deskripsi'         => $validated['deskripsi'] ?? null,
                'alamat'            => $validated['alamat'],
                'latitude'          => $validated['latitude'],
                'longitude'         => $validated['longitude'],
                'harga_min'         => $validated['harga_min'] ?? null,
                'harga_max'         => $validated['harga_max'] ?? null,
                'jam_buka'          => $validated['jam_buka'] ?? null,
                'jam_tutup'         => $validated['jam_tutup'] ?? null,
                'status_halal'      => $validated['status_halal'],
                'status_verifikasi' => $statusVerifikasi,
            ]
        );

        if ($request->hasFile('foto_utama')) {
            $oldUtamaFotos = FotoDestinasi::where('destinasi_id', $destinasi->id)
                ->where('is_utama', true)
                ->get();

            $file = $request->file('foto_utama');
            $filename = (Str::slug($destinasi->nama) ?: 'toko') . '-' . time() . '-' . Str::random(6) . '.' . $file->extension();
            File::ensureDirectoryExists(public_path('images/toko'));
            $file->move(public_path('images/toko'), $filename);
            $newPath = 'images/toko/' . $filename;

            foreach ($oldUtamaFotos as $oldFoto) {
                if ($oldFoto->path_foto && str_starts_with($oldFoto->path_foto, 'images/') && !str_contains($oldFoto->path_foto, '..') && $oldFoto->path_foto !== $newPath) {
                    $oldPath = public_path($oldFoto->path_foto);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $oldFoto->delete();
            }

            FotoDestinasi::where('destinasi_id', $destinasi->id)->update(['is_utama' => false]);
            FotoDestinasi::create([
                'destinasi_id' => $destinasi->id,
                'path_foto'    => $newPath,
                'is_utama'     => true,
            ]);
        }

        $pesan = $statusVerifikasi === 'disetujui'
            ? 'Profil destinasi usaha berhasil diperbarui.'
            : 'Data destinasi usaha berhasil disimpan dan dikirim untuk verifikasi.';

        return redirect()->route('umkm.dashboard')->with('success', $pesan);
    }
}