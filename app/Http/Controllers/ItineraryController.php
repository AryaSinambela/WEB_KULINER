<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Itinerary;
use App\Models\ItineraryItem;
use App\Models\ItineraryKomentar;
use App\Models\Notifikasi;
use App\Models\WisataAlam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItineraryController extends Controller
{
    public function index(Request $request)
    {
        $withRelations = [
            'user',
            'komentars',
            'items' => fn($q) => $q->orderBy('hari')->orderBy('urutan'),
            'items.destinasi.wilayah',
            'items.destinasi.kategori',
            'items.wisataAlam.wilayah',
        ];

        $baseQuery = Itinerary::with($withRelations);
        if (Auth::check()) {
            $tab = $request->get('cakupan', 'semua');
            if ($tab === 'saya') {
                $baseQuery->where('user_id', Auth::id());
            } else {
                $baseQuery->where(function ($q) {
                    $q->where('is_publik', true)->orWhere('user_id', Auth::id());
                });
            }
        } else {
            $baseQuery->where('is_publik', true);
        }

        $allForStats = (clone $baseQuery)->get();
        $stats = [
            'total' => $allForStats->count(),
            'aktif' => $allForStats->where('status', 'aktif')->count(),
            'draf' => $allForStats->where('status', 'draf')->count(),
            'selesai' => $allForStats->where('status', 'selesai')->count(),
            'total_stops' => $allForStats->sum(fn($it) => $it->items->count()),
        ];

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

        if ($request->filled('status') && in_array($request->status, ['aktif', 'draf', 'selesai'], true)) {
            $filteredQuery->where('status', $request->status);
        }

        if ($request->filled('moda')) {
            $filteredQuery->where('moda', $request->moda);
        }

        $itineraries = $filteredQuery->latest()->get();

        $rekomendasiItineraries = Itinerary::with($withRelations)
            ->where('is_publik', true)
            ->when(Auth::check(), fn($q) => $q->where('user_id', '!=', Auth::id()))
            ->latest()
            ->take(4)
            ->get();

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
        $destinasiList = Destinasi::with('wilayah')->where('status_verifikasi', 'disetujui')->get();
        $wisataAlamList = WisataAlam::with('wilayah')->get();

        return view('itinerary.create', compact('destinasiList', 'wisataAlamList'));
    }

    public function store(Request $request)
    {
        if ($request->filled('target_stop')) {
            $target = $request->input('target_stop');
            if (str_starts_with($target, 'destinasi_')) {
                $request->merge(['destinasi_id' => (int) substr($target, 10), 'wisata_alam_id' => null]);
            } elseif (str_starts_with($target, 'wisata_alam_')) {
                $request->merge(['wisata_alam_id' => (int) substr($target, 12), 'destinasi_id' => null]);
            }
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_kunjungan' => 'nullable|date',
            'moda' => 'nullable|string|max:30',
            'status' => 'nullable|in:draf,aktif,selesai',
            'is_publik' => 'nullable|boolean',
            'jumlah_orang' => 'nullable|integer|min:1|max:50',
            'asal_nama' => 'nullable|string|max:255',
            'asal_lat' => 'nullable|numeric',
            'asal_lng' => 'nullable|numeric',
            'destinasi_id' => 'nullable|exists:destinasi,id',
            'wisata_alam_id' => 'nullable|exists:wisata_alam,id',
            'hari' => 'nullable|integer|min:1',
            'waktu_tiba' => 'nullable',
            'catatan' => 'nullable|string',
        ]);

        $itinerary = Itinerary::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'] ?? date('Y-m-d'),
            'moda' => $validated['moda'] ?? 'Mobil',
            'status' => $validated['status'] ?? 'aktif',
            'is_publik' => $request->has('is_publik') ? $request->boolean('is_publik') : true,
            'jumlah_orang' => $validated['jumlah_orang'] ?? 2,
            'asal_nama' => !empty($validated['asal_nama']) ? $validated['asal_nama'] : 'Pusat Kota & Pasar Onan Balige',
            'asal_lat' => !empty($validated['asal_lat']) ? (float) $validated['asal_lat'] : 2.3338000,
            'asal_lng' => !empty($validated['asal_lng']) ? (float) $validated['asal_lng'] : 99.0664000,
        ]);

        $urutan = 1;
        if (!empty($validated['destinasi_id'])) {
            ItineraryItem::create([
                'itinerary_id' => $itinerary->id,
                'destinasi_id' => $validated['destinasi_id'],
                'wisata_alam_id' => null,
                'urutan' => $urutan++,
                'hari' => $validated['hari'] ?? 1,
                'waktu_tiba' => $validated['waktu_tiba'] ?? '12:00',
                'catatan' => $validated['catatan'] ?? null,
            ]);
        }

        if (!empty($validated['wisata_alam_id'])) {
            ItineraryItem::create([
                'itinerary_id' => $itinerary->id,
                'destinasi_id' => null,
                'wisata_alam_id' => $validated['wisata_alam_id'],
                'urutan' => $urutan++,
                'hari' => $validated['hari'] ?? 1,
                'waktu_tiba' => $urutan > 2 ? '15:00' : ($validated['waktu_tiba'] ?? '14:00'),
                'catatan' => $urutan > 2 ? 'Singgah wisata alam setelah kuliner' : ($validated['catatan'] ?? null),
            ]);
        }

        return redirect()->route('itinerary.show', $itinerary->id)
            ->with('success', 'Rencana kunjungan berhasil disimpan.');
    }

    public function show(Itinerary $itinerary)
    {
        $isOwner = Auth::check() && (int) $itinerary->user_id === (int) Auth::id();
        abort_if(!$itinerary->is_publik && !$isOwner && (!Auth::check() || !Auth::user()->isAdmin()), 403);

        $itinerary->load([
            'user',
            'komentars.user',
            'items' => fn($q) => $q->orderBy('hari')->orderBy('urutan'),
            'items.destinasi.wilayah',
            'items.destinasi.kategori',
            'items.wisataAlam.wilayah',
        ]);

        $destinasiList = Destinasi::with('wilayah')->where('status_verifikasi', 'disetujui')->get();
        $wisataAlamList = WisataAlam::with('wilayah')->get();

        $originData = [
            'nama' => $itinerary->asal_nama ?: 'Pusat Kota & Pasar Onan Balige',
            'lat' => (float) ($itinerary->asal_lat ?: 2.3338000),
            'lng' => (float) ($itinerary->asal_lng ?: 99.0664000),
        ];

        $stopsData = [];
        $biayaPerOrangMin = 0;
        $biayaPerOrangMax = 0;

        foreach ($itinerary->items as $item) {
            if ($item->destinasi) {
                $biayaPerOrangMin += (int) ($item->destinasi->harga_min ?? 0);
                $biayaPerOrangMax += (int) ($item->destinasi->harga_max ?? $item->destinasi->harga_min ?? 0);
            }

            $tempat = $item->destinasi ?? $item->wisataAlam;
            if ($tempat && $tempat->latitude && $tempat->longitude) {
                $stopsData[] = [
                    'id' => $item->id,
                    'nama' => $tempat->nama,
                    'lat' => (float) $tempat->latitude,
                    'lng' => (float) $tempat->longitude,
                    'tipe' => $item->destinasi_id ? 'Kuliner' : 'Wisata Alam',
                    'wilayah' => ($tempat->wilayah->nama_kecamatan ?? '') . ', ' . ($tempat->wilayah->kabupaten ?? ''),
                    'hari' => (int) $item->hari,
                    'waktu' => $item->waktu_tiba ? substr($item->waktu_tiba, 0, 5) . ' WIB' : 'Fleksibel',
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
            'stopsData',
            'biayaPerOrangMin',
            'biayaPerOrangMax'
        ));
    }

    public function update(Request $request, Itinerary $itinerary)
    {
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_kunjungan' => 'nullable|date',
            'moda' => 'nullable|string|max:30',
            'status' => 'nullable|in:draf,aktif,selesai',
            'jumlah_orang' => 'nullable|integer|min:1|max:50',
            'is_publik' => 'nullable|boolean',
            'asal_nama' => 'nullable|string|max:255',
            'asal_lat' => 'nullable|numeric',
            'asal_lng' => 'nullable|numeric',
        ]);

        $validated['is_publik'] = $request->boolean('is_publik');
        $itinerary->update($validated);

        return back()->with('success', 'Rencana kunjungan berhasil diperbarui.');
    }

    public function updatePosisiAwal(Request $request, Itinerary $itinerary)
    {
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'asal_nama' => 'required|string|max:255',
            'asal_lat' => 'required|numeric',
            'asal_lng' => 'required|numeric',
        ]);

        $itinerary->update([
            'asal_nama' => $validated['asal_nama'],
            'asal_lat' => (float) $validated['asal_lat'],
            'asal_lng' => (float) $validated['asal_lng'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'origin' => [
                    'nama' => $itinerary->asal_nama,
                    'lat' => (float) $itinerary->asal_lat,
                    'lng' => (float) $itinerary->asal_lng,
                ],
            ]);
        }

        return back()->with('success', 'Titik awal keberangkatan berhasil diperbarui.');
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
        $isOwner = (int) $itinerary->user_id === (int) Auth::id();
        abort_if(!$itinerary->is_publik && !$isOwner && !Auth::user()->isAdmin(), 403);

        $itinerary->load('items');

        $newItinerary = Itinerary::create([
            'user_id' => Auth::id(),
            'judul' => $itinerary->judul . ' (Salinan)',
            'tanggal_kunjungan' => now()->addDays(7)->toDateString(),
            'moda' => $itinerary->moda ?? 'Mobil',
            'status' => 'aktif',
            'is_publik' => false,
            'jumlah_orang' => $itinerary->jumlah_orang ?? 2,
            'asal_nama' => $itinerary->asal_nama ?? 'Pusat Kota & Pasar Onan Balige',
            'asal_lat' => $itinerary->asal_lat ?? 2.3338000,
            'asal_lng' => $itinerary->asal_lng ?? 99.0664000,
        ]);

        foreach ($itinerary->items as $item) {
            ItineraryItem::create([
                'itinerary_id' => $newItinerary->id,
                'destinasi_id' => $item->destinasi_id,
                'wisata_alam_id' => $item->wisata_alam_id,
                'urutan' => $item->urutan,
                'hari' => $item->hari,
                'waktu_tiba' => $item->waktu_tiba,
                'catatan' => $item->catatan,
            ]);
        }

        return redirect()->route('itinerary.show', $newItinerary->id)
            ->with('success', 'Rencana kunjungan berhasil disalin ke akun Anda.');
    }

    public function storeKomentar(Request $request, Itinerary $itinerary)
    {
        $isOwner = (int) $itinerary->user_id === (int) Auth::id();
        abort_if(!$itinerary->is_publik && !$isOwner && !Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'komentar' => 'required|string|min:4|max:600',
        ]);

        ItineraryKomentar::create([
            'itinerary_id' => $itinerary->id,
            'user_id' => Auth::id(),
            'komentar' => $validated['komentar'],
        ]);

        if ((int) $itinerary->user_id !== (int) Auth::id()) {
            Notifikasi::create([
                'user_id' => $itinerary->user_id,
                'tipe' => 'tips_rencana',
                'judul' => 'Tips Baru pada Rencana Kunjungan Anda',
                'pesan' => Auth::user()->nama . ' memberi saran di rencana "' . $itinerary->judul . '".',
            ]);
        }

        return back()->with('success', 'Tips perjalanan Anda telah ditambahkan.');
    }

    public function tambahStop(Request $request, Itinerary $itinerary)
    {
        abort_if((int) $itinerary->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'destinasi_id' => 'nullable|exists:destinasi,id',
            'wisata_alam_id' => 'nullable|exists:wisata_alam,id',
            'hari' => 'nullable|integer|min:1',
            'waktu_tiba' => 'nullable',
            'catatan' => 'nullable|string',
        ]);

        if (empty($validated['destinasi_id']) && empty($validated['wisata_alam_id'])) {
            return back()->with('error', 'Pilih minimal satu destinasi kuliner atau wisata alam.');
        }

        $nextUrutan = ($itinerary->items()->max('urutan') ?? 0) + 1;

        ItineraryItem::create([
            'itinerary_id' => $itinerary->id,
            'destinasi_id' => $validated['destinasi_id'] ?? null,
            'wisata_alam_id' => $validated['wisata_alam_id'] ?? null,
            'urutan' => $nextUrutan,
            'hari' => $validated['hari'] ?? 1,
            'waktu_tiba' => $validated['waktu_tiba'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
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
        ItineraryKomentar::where('itinerary_id', $itinerary->id)->delete();
        $itinerary->delete();
        return redirect()->route('itinerary.index')->with('success', 'Rencana kunjungan berhasil dihapus.');
    }
}