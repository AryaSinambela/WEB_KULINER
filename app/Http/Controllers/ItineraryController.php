<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Itinerary;
use App\Models\ItineraryItem;
use App\Models\WisataAlam;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ItineraryController extends Controller
{
    private function ensureSchemaColumns(): void
    {
        if (Schema::hasTable('itinerary')) {
            if (!Schema::hasColumn('itinerary', 'asal_nama')) {
                Schema::table('itinerary', function (Blueprint $table) {
                    $table->string('asal_nama')->nullable();
                    $table->decimal('asal_lat', 10, 7)->nullable();
                    $table->decimal('asal_lng', 10, 7)->nullable();
                });

                Itinerary::whereNull('asal_lat')->update([
                    'asal_nama' => 'Pusat Kota & Pasar Onan Balige',
                    'asal_lat'  => 2.3338000,
                    'asal_lng'  => 99.0664000,
                ]);
            }

            // Seragamkan penamaan kendaraan pada data lama di database
            Itinerary::whereIn('moda', ['mobil', 'MOBIL', 'Mobil / Motor', 'Kendaraan Pribadi'])->update(['moda' => 'Mobil']);
            Itinerary::whereIn('moda', ['motor', 'MOTOR', 'Sepeda Motor', 'sepeda_motor'])->update(['moda' => 'Motor']);
            Itinerary::whereIn('moda', ['kapal', 'Kapal Feri', 'ferry', 'KAPAL FERI & DARAT'])->update(['moda' => 'Kapal Feri & Darat']);
            Itinerary::whereNull('moda')->orWhereNotIn('moda', ['Mobil', 'Motor', 'Kapal Feri & Darat'])->update(['moda' => 'Mobil']);
        }
    }

    private function ensureSampleData(): void
    {
        $this->ensureSchemaColumns();

        if (Destinasi::count() < 10) {
            app(\Database\Seeders\DatabaseSeeder::class)->run();
        } elseif (Itinerary::count() < 4) {
            app(\Database\Seeders\DatabaseSeeder::class)->seedSampleItineraries();
        }
    }

    public function index(Request $request)
    {
        $this->ensureSampleData();

        $withRelations = [
            'user',
            'items' => fn($q) => $q->orderBy('hari')->orderBy('urutan'),
            'items.destinasi.wilayah',
            'items.destinasi.kategori',
            'items.wisataAlam.wilayah',
        ];

        // Basis query untuk statistik & daftar utama
        $baseQuery = Itinerary::with($withRelations);
        if (Auth::check()) {
            $userHasOwn = Itinerary::where('user_id', Auth::id())->exists();
            if ($userHasOwn) {
                $baseQuery->where('user_id', Auth::id());
            }
        }

        // Hitung statistik sebelum filter status/kata kunci diterapkan
        $allForStats = (clone $baseQuery)->get();
        $stats = [
            'total'       => $allForStats->count(),
            'aktif'       => $allForStats->where('status', 'aktif')->count(),
            'draf'        => $allForStats->where('status', 'draf')->count(),
            'selesai'     => $allForStats->where('status', 'selesai')->count(),
            'total_stops' => $allForStats->sum(fn($it) => $it->items->count()),
        ];

        // Terapkan filter pencarian (judul atau nama destinasi/wisata alam)
        $filteredQuery = clone $baseQuery;
        if ($request->filled('q')) {
            $kw = $request->q;
            $filteredQuery->where(function ($q) use ($kw) {
                $q->where('judul', 'like', "%{$kw}%")
                  ->orWhere('moda', 'like', "%{$kw}%")
                  ->orWhere('asal_nama', 'like', "%{$kw}%")
                  ->orWhereHas('items.destinasi', fn($d) => $d->where('nama', 'like', "%{$kw}%"))
                  ->orWhereHas('items.wisataAlam', fn($w) => $w->where('nama', 'like', "%{$kw}%"));
            });
        }

        // Filter Status (aktif, draf, selesai)
        if ($request->filled('status') && in_array($request->status, ['aktif', 'draf', 'selesai'])) {
            $filteredQuery->where('status', $request->status);
        }

        // Filter Moda Transportasi
        if ($request->filled('moda')) {
            $filteredQuery->where('moda', $request->moda);
        }

        $itineraries = $filteredQuery->latest()->get();

        // Paket Inspirasi & Rekomendasi Rute Kaldera Toba
        $rekomendasiItineraries = Itinerary::with($withRelations)
            ->when(Auth::check() && ($userHasOwn ?? false), fn($q) => $q->where('user_id', '!=', Auth::id()))
            ->latest()
            ->take(4)
            ->get();

        if ($rekomendasiItineraries->isEmpty()) {
            $rekomendasiItineraries = Itinerary::with($withRelations)->latest()->take(4)->get();
        }

        $destinasiList = Destinasi::with('wilayah')->where('status_verifikasi', 'disetujui')->get();
        $wisataAlamList = WisataAlam::with('wilayah')->get();

        return view('itinerary.index', compact(
            'itineraries',
            'rekomendasiItineraries',
            'stats',
            'destinasiList',
            'wisataAlamList'
        ));
    }

    public function create()
    {
        $this->ensureSampleData();
        $destinasiList = Destinasi::with('wilayah')->where('status_verifikasi', 'disetujui')->get();
        $wisataAlamList = WisataAlam::with('wilayah')->get();

        return view('itinerary.create', compact('destinasiList', 'wisataAlamList'));
    }

    public function store(Request $request)
    {
        $this->ensureSchemaColumns();

        if ($request->filled('target_stop')) {
            $target = $request->input('target_stop');
            if (str_starts_with($target, 'destinasi_')) {
                $request->merge(['destinasi_id' => (int) substr($target, 10), 'wisata_alam_id' => null]);
            } elseif (str_starts_with($target, 'wisata_alam_')) {
                $request->merge(['wisata_alam_id' => (int) substr($target, 12), 'destinasi_id' => null]);
            }
        }

        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'tanggal_kunjungan' => 'nullable|date',
            'moda'              => 'nullable|string|max:30',
            'status'            => 'nullable|in:draf,aktif,selesai',
            'asal_nama'         => 'nullable|string|max:255',
            'asal_lat'          => 'nullable|numeric',
            'asal_lng'          => 'nullable|numeric',
            'destinasi_id'      => 'nullable|exists:destinasi,id',
            'wisata_alam_id'    => 'nullable|exists:wisata_alam,id',
            'hari'              => 'nullable|integer|min:1',
            'waktu_tiba'        => 'nullable',
            'catatan'           => 'nullable|string',
        ]);

        $itinerary = Itinerary::create([
            'user_id'           => Auth::id(),
            'judul'             => $validated['judul'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'] ?? date('Y-m-d'),
            'moda'              => $validated['moda'] ?? 'Mobil',
            'status'            => $validated['status'] ?? 'aktif',
            'asal_nama'         => !empty($validated['asal_nama']) ? $validated['asal_nama'] : 'Pusat Kota & Pasar Onan Balige',
            'asal_lat'          => !empty($validated['asal_lat']) ? (float) $validated['asal_lat'] : 2.3338000,
            'asal_lng'          => !empty($validated['asal_lng']) ? (float) $validated['asal_lng'] : 99.0664000,
        ]);

        $urutan = 1;
        if (!empty($validated['destinasi_id'])) {
            ItineraryItem::create([
                'itinerary_id'   => $itinerary->id,
                'destinasi_id'   => $validated['destinasi_id'],
                'wisata_alam_id' => null,
                'urutan'         => $urutan++,
                'hari'           => $validated['hari'] ?? 1,
                'waktu_tiba'     => $validated['waktu_tiba'] ?? '12:00',
                'catatan'        => $validated['catatan'] ?? null,
            ]);
        }

        if (!empty($validated['wisata_alam_id'])) {
            ItineraryItem::create([
                'itinerary_id'   => $itinerary->id,
                'destinasi_id'   => null,
                'wisata_alam_id' => $validated['wisata_alam_id'],
                'urutan'         => $urutan++,
                'hari'           => $validated['hari'] ?? 1,
                'waktu_tiba'     => $urutan > 2 ? '15:00' : ($validated['waktu_tiba'] ?? '14:00'),
                'catatan'        => $urutan > 2 ? 'Singgah wisata alam setelah kuliner' : ($validated['catatan'] ?? null),
            ]);
        }

        return redirect()->route('itinerary.show', ['itinerary' => $itinerary->id, 'autoroute' => 1])
            ->with('success', 'Rencana kunjungan berhasil disimpan! Rute API dari Posisi Sekarang ke Tempat Persinggahan langsung dibuka.');
    }

    public function show(Itinerary $itinerary)
    {
        $this->ensureSchemaColumns();

        $itinerary->load([
            'user',
            'items' => function ($q) {
                $q->orderBy('hari')->orderBy('urutan');
            },
            'items.destinasi.wilayah',
            'items.destinasi.kategori',
            'items.wisataAlam.wilayah',
        ]);

        $isOwner = Auth::check() && (int) $itinerary->user_id === (int) Auth::id();
        $destinasiList = Destinasi::with('wilayah')->where('status_verifikasi', 'disetujui')->get();
        $wisataAlamList = WisataAlam::with('wilayah')->get();

        $originData = [
            'nama' => $itinerary->asal_nama ?: 'Pusat Kota & Pasar Onan Balige',
            'lat'  => (float) ($itinerary->asal_lat ?: 2.3338000),
            'lng'  => (float) ($itinerary->asal_lng ?: 99.0664000),
        ];

        $stopsData = [];
        foreach ($itinerary->items as $item) {
            $tempat = $item->destinasi ?? $item->wisataAlam;
            if ($tempat && $tempat->latitude && $tempat->longitude) {
                $stopsData[] = [
                    'id'      => $item->id,
                    'nama'    => $tempat->nama,
                    'lat'     => (float) $tempat->latitude,
                    'lng'     => (float) $tempat->longitude,
                    'tipe'    => $item->destinasi_id ? 'Kuliner' : 'Wisata Alam',
                    'wilayah' => ($tempat->wilayah->nama_kecamatan ?? '') . ', ' . ($tempat->wilayah->kabupaten ?? ''),
                    'hari'    => (int) $item->hari,
                    'waktu'   => $item->waktu_tiba ? substr($item->waktu_tiba, 0, 5) . ' WIB' : 'Fleksibel',
                    'catatan' => $item->catatan ?? '',
                ];
            }
        }

        return view('itinerary.show', compact(
            'itinerary',
            'destinasiList',
            'wisataAlamList',
            'isOwner',
            'originData',
            'stopsData'
        ));
    }

    public function update(Request $request, Itinerary $itinerary)
    {
        $this->ensureSchemaColumns();
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'tanggal_kunjungan' => 'nullable|date',
            'moda'              => 'nullable|string|max:30',
            'status'            => 'nullable|in:draf,aktif,selesai',
            'asal_nama'         => 'nullable|string|max:255',
            'asal_lat'          => 'nullable|numeric',
            'asal_lng'          => 'nullable|numeric',
        ]);

        $itinerary->update($validated);
        return back()->with('success', 'Rencana kunjungan & titik posisi keberangkatan diperbarui.');
    }

    public function updatePosisiAwal(Request $request, Itinerary $itinerary)
    {
        $this->ensureSchemaColumns();
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'asal_nama' => 'required|string|max:255',
            'asal_lat'  => 'required|numeric',
            'asal_lng'  => 'required|numeric',
        ]);

        $itinerary->update([
            'asal_nama' => $validated['asal_nama'],
            'asal_lat'  => (float) $validated['asal_lat'],
            'asal_lng'  => (float) $validated['asal_lng'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'origin'  => [
                    'nama' => $itinerary->asal_nama,
                    'lat'  => (float) $itinerary->asal_lat,
                    'lng'  => (float) $itinerary->asal_lng,
                ],
            ]);
        }

        return back()->with('success', 'Posisi keberangkatan (Titik Awal A) berhasil disimpan & rute diperbarui.');
    }

    public function ubahStatus(Request $request, Itinerary $itinerary)
    {
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'status' => 'required|in:draf,aktif,selesai',
        ]);

        $itinerary->update(['status' => $validated['status']]);
        return back()->with('success', 'Status rencana kunjungan diubah menjadi ' . strtoupper($validated['status']) . '.');
    }

    public function duplicate(Itinerary $itinerary)
    {
        $this->ensureSchemaColumns();
        $itinerary->load('items');

        $newItinerary = Itinerary::create([
            'user_id'           => Auth::id(),
            'judul'             => $itinerary->judul . ' (Salinan)',
            'tanggal_kunjungan' => now()->addDays(7)->toDateString(),
            'moda'              => $itinerary->moda ?? 'Mobil',
            'status'            => 'aktif',
            'asal_nama'         => $itinerary->asal_nama ?? 'Pusat Kota & Pasar Onan Balige',
            'asal_lat'          => $itinerary->asal_lat ?? 2.3338000,
            'asal_lng'          => $itinerary->asal_lng ?? 99.0664000,
        ]);

        foreach ($itinerary->items as $item) {
            ItineraryItem::create([
                'itinerary_id'   => $newItinerary->id,
                'destinasi_id'   => $item->destinasi_id,
                'wisata_alam_id' => $item->wisata_alam_id,
                'urutan'         => $item->urutan,
                'hari'           => $item->hari,
                'waktu_tiba'     => $item->waktu_tiba,
                'catatan'        => $item->catatan,
            ]);
        }

        return redirect()->route('itinerary.show', ['itinerary' => $newItinerary->id, 'autoroute' => 1])
            ->with('success', 'Rencana kunjungan berhasil disalin dan rute API langsung dibuka!');
    }

    public function tambahStop(Request $request, Itinerary $itinerary)
    {
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'destinasi_id'   => 'nullable|exists:destinasi,id',
            'wisata_alam_id' => 'nullable|exists:wisata_alam,id',
            'hari'           => 'nullable|integer|min:1',
            'waktu_tiba'     => 'nullable',
            'catatan'        => 'nullable|string',
        ]);

        if (empty($validated['destinasi_id']) && empty($validated['wisata_alam_id'])) {
            return back()->with('error', 'Pilih minimal satu destinasi kuliner atau wisata alam.');
        }

        $nextUrutan = ($itinerary->items()->max('urutan') ?? 0) + 1;

        ItineraryItem::create([
            'itinerary_id'   => $itinerary->id,
            'destinasi_id'   => $validated['destinasi_id'] ?? null,
            'wisata_alam_id' => $validated['wisata_alam_id'] ?? null,
            'urutan'         => $nextUrutan,
            'hari'           => $validated['hari'] ?? 1,
            'waktu_tiba'     => $validated['waktu_tiba'] ?? null,
            'catatan'        => $validated['catatan'] ?? null,
        ]);

        return back()->with('success', 'Persinggahan berhasil ditambahkan ke rencana kunjungan.');
    }

    public function geserStop(Request $request, ItineraryItem $item)
    {
        abort_if((int) $item->itinerary->user_id !== (int) Auth::id(), 403);

        $arah = $request->input('arah', 'naik');
        $items = $item->itinerary->items()->orderBy('hari')->orderBy('urutan')->get()->values();
        $currentIndex = $items->search(fn($i) => $i->id === $item->id);

        if ($currentIndex !== false) {
            $swapIndex = $arah === 'naik' ? $currentIndex - 1 : $currentIndex + 1;
            if (isset($items[$swapIndex])) {
                // Normalisasi urutan terlebih dahulu
                foreach ($items as $idx => $it) {
                    $it->update(['urutan' => $idx + 1]);
                }
                $currUrutan = $currentIndex + 1;
                $swapUrutan = $swapIndex + 1;
                $items[$currentIndex]->update(['urutan' => $swapUrutan]);
                $items[$swapIndex]->update(['urutan' => $currUrutan]);
            }
        }

        return back()->with('success', 'Urutan titik persinggahan diperbarui.');
    }

    public function hapusStop(ItineraryItem $item)
    {
        abort_if((int) $item->itinerary->user_id !== (int) Auth::id(), 403);
        $item->delete();
        return back()->with('success', 'Persinggahan dihapus dari rencana.');
    }

    public function destroy(Itinerary $itinerary)
    {
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);
        $itinerary->delete();
        return redirect()->route('itinerary.index')->with('success', 'Rencana kunjungan berhasil dihapus.');
    }
}