<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\KategoriMakanan;
use App\Models\Wilayah;
use App\Models\WisataAlam;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    public function index()
    {
        if (Destinasi::count() < 10 || \App\Models\FotoDestinasi::count() < 10) {
            app(\Database\Seeders\DatabaseSeeder::class)->run();
        }

        $kategoris = KategoriMakanan::all();
        $wilayahs = Wilayah::orderBy('kabupaten')->get();

        return view('peta.index', compact('kategoris', 'wilayahs'));
    }

    public function data(Request $request)
    {
        $query = Destinasi::with(['wilayah', 'kategori', 'fotoUtama', 'fotos', 'ulasans', 'pemilik', 'menus'])
            ->where('status_verifikasi', 'disetujui');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('menus', function ($m) use ($keyword) {
                        $m->where('nama_menu', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->boolean('otentik')) {
            $query->where('is_otentik_batak', true);
        }

        if ($request->filled('status_halal')) {
            $halalValues = is_array($request->status_halal) ? $request->status_halal : explode(',', $request->status_halal);
            $validHalal = array_values(array_intersect(array_filter($halalValues), ['halal', 'halal_friendly', 'non_halal']));
            if (!empty($validHalal)) {
                $query->whereIn('status_halal', $validHalal);
            }
        }

        if ($request->filled('kategori')) {
            $kategoriIds = is_array($request->kategori) ? $request->kategori : explode(',', $request->kategori);
            $query->whereIn('kategori_id', array_filter($kategoriIds));
        }

        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }

        if ($request->filled('kabupaten')) {
            $query->whereHas('wilayah', function ($w) use ($request) {
                $w->where('kabupaten', $request->kabupaten);
            });
        }

        if ($request->filled('harga_max')) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('harga_min')
                  ->orWhere('harga_min', '<=', (int) $request->harga_max);
            });
        }

        if ($request->boolean('buka_sekarang')) {
            $now = Carbon::now('Asia/Jakarta')->format('H:i:s');
            $query->whereNotNull('jam_buka')
                  ->whereNotNull('jam_tutup')
                  ->where(function ($timeQuery) use ($now) {
                      $timeQuery->where(function ($sameDay) use ($now) {
                          $sameDay->whereColumn('jam_buka', '<=', 'jam_tutup')
                                  ->where('jam_buka', '<=', $now)
                                  ->where('jam_tutup', '>=', $now);
                      })->orWhere(function ($crossMidnight) use ($now) {
                          // Tangani jam operasional melewati tengah malam (mis. 18:00-02:00).
                          $crossMidnight->whereColumn('jam_buka', '>', 'jam_tutup')
                                        ->where(function ($wrap) use ($now) {
                                            $wrap->where('jam_buka', '<=', $now)
                                                 ->orWhere('jam_tutup', '>=', $now);
                                        });
                      });
                  });
        }

        $destinasi = $query->get();

        if ($request->filled(['lat', 'lng', 'radius']) && (float) $request->radius > 0) {
            $lat = (float) $request->lat;
            $lng = (float) $request->lng;
            $radius = (float) $request->radius;

            $destinasi = $destinasi->filter(function ($item) use ($lat, $lng, $radius) {
                $distance = $this->haversine($lat, $lng, (float) $item->latitude, (float) $item->longitude);
                $item->jarak_km = round($distance, 1);
                return $distance <= $radius;
            })->values();
        } elseif ($request->filled(['lat', 'lng'])) {
            $lat = (float) $request->lat;
            $lng = (float) $request->lng;
            $destinasi->each(function ($item) use ($lat, $lng) {
                $item->jarak_km = round($this->haversine($lat, $lng, (float) $item->latitude, (float) $item->longitude), 1);
            });
        }

        $payload = $destinasi->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->nama,
                'kontributor' => $item->pemilik->nama ?? 'Komunitas Toba Kuliner',
                'menu_andalan' => $item->menus->pluck('nama_menu')->take(3)->values(),
                'alamat' => $item->alamat,
                'kecamatan' => $item->wilayah->nama_kecamatan ?? '',
                'kabupaten' => $item->wilayah->kabupaten ?? '',
                'kategori' => $item->kategori->nama ?? 'Kuliner',
                'kategori_id' => $item->kategori_id,
                'latitude' => (float) $item->latitude,
                'longitude' => (float) $item->longitude,
                'harga_min' => $item->harga_min,
                'harga_max' => $item->harga_max,
                'jam_buka' => $item->jam_buka ? substr($item->jam_buka, 0, 5) : null,
                'jam_tutup' => $item->jam_tutup ? substr($item->jam_tutup, 0, 5) : null,
                'is_buka_sekarang' => $item->is_buka_sekarang,
                'kabar_lapangan' => $item->kabar_lapangan,
                'is_otentik_batak' => (bool) $item->is_otentik_batak,
                'status_halal' => $item->status_halal,
                'label_halal' => $item->label_halal,
                'badge_halal_short' => $item->badge_halal_short,
                'badge_halal_class' => $item->badge_halal_class,
                'rating_wisatawan' => $item->rating_wisatawan,
                'rating_lokal' => $item->rating_lokal,
                'skor_berbobot' => $item->skor_berbobot,
                'jumlah_ulasan' => $item->ulasans->count(),
                'foto' => $item->url_foto_utama,
                'jarak_km' => $item->jarak_km ?? null,
                'url_detail' => route('destinasi.show', $item->id),
                'url_rute' => route('destinasi.rute', $item->id),
            ];
        });

        $wisataAlamQuery = WisataAlam::with('wilayah');
        if ($request->filled('wilayah_id')) {
            $wisataAlamQuery->where('wilayah_id', $request->wilayah_id);
        }
        if ($request->filled('kabupaten')) {
            $wisataAlamQuery->whereHas('wilayah', function ($w) use ($request) {
                $w->where('kabupaten', $request->kabupaten);
            });
        }
        $wisataAlam = $wisataAlamQuery->get()->map(function ($wa) {
            return [
                'id' => $wa->id,
                'nama' => $wa->nama,
                'deskripsi' => $wa->deskripsi,
                'kecamatan' => $wa->wilayah->nama_kecamatan ?? '',
                'kabupaten' => $wa->wilayah->kabupaten ?? '',
                'latitude' => (float) $wa->latitude,
                'longitude' => (float) $wa->longitude,
            ];
        });

        return response()->json([
            'total' => $payload->count(),
            'data' => $payload,
            'wisata_alam' => $wisataAlam,
        ]);
    }

    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }
}