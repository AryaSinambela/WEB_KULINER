<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\KontribusiController;
use App\Models\CeritaBudaya;
use App\Models\Destinasi;
use App\Models\HidanganPusaka;
use App\Models\KategoriMakanan;
use App\Models\MenuDestinasi;
use App\Models\Notifikasi;
use App\Models\PengajuanOtentik;
use App\Models\UsulanKontribusi;
use App\Models\Wilayah;
use App\Services\WikimediaImageFetcher;
use App\Support\KulinerStoryCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VerifikasiController extends Controller
{
    public function index()
    {
        $antreanUsulan = UsulanKontribusi::with(['user', 'destinasi.wilayah', 'hidanganPusaka'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $antreanDestinasi = Destinasi::with(['pemilik', 'wilayah', 'kategori'])
            ->where('status_verifikasi', 'menunggu')
            ->latest()
            ->get();

        $antreanLabel = PengajuanOtentik::with(['destinasi.wilayah', 'diajukanOleh'])
            ->where('status', 'menunggu')
            ->latest('diajukan_pada')
            ->get();

        $riwayatDestinasi = Destinasi::with(['wilayah', 'kategori', 'pemilik'])
            ->whereIn('status_verifikasi', ['disetujui', 'ditolak'])
            ->latest('updated_at')
            ->take(15)
            ->get();

        $pusakas = HidanganPusaka::with('kategori')->orderBy('nama')->get();
        $wilayahs = Wilayah::orderBy('kabupaten')->get();
        $kategoris = KategoriMakanan::all();

        return view('admin.verifikasi_index', compact(
            'antreanUsulan',
            'antreanDestinasi',
            'antreanLabel',
            'riwayatDestinasi',
            'pusakas',
            'wilayahs',
            'kategoris'
        ));
    }

    public function show(Destinasi $destinasi)
    {
        $destinasi->load([
            'pemilik',
            'wilayah',
            'kategori',
            'fotos',
            'menus.ceritaBudaya',
            'ceritaBudaya.menuDestinasi',
            'pengajuanOtentik',
        ]);
        $pusakas = HidanganPusaka::orderBy('nama')->get();
        return view('admin.verifikasi_show', compact('destinasi', 'pusakas'));
    }

    public function setujui(Destinasi $destinasi, WikimediaImageFetcher $fetcher)
    {
        $destinasi->update([
            'status_verifikasi' => 'disetujui',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
            'catatan_verifikasi' => null,
        ]);

        if ($destinasi->url_foto_utama === null) {
            $fetcher->fillForDestinasi($destinasi);
        }

        if ($destinasi->pemilik_id) {
            Notifikasi::create([
                'user_id' => $destinasi->pemilik_id,
                'tipe' => 'verifikasi_destinasi',
                'judul' => 'Dokumentasi Kedai Disetujui',
                'pesan' => "Kedai {$destinasi->nama} telah disetujui Admin / Moderator dan tampil pada daftar Toba Kuliner.",
            ]);
        }

        return back()->with('success', "Kedai {$destinasi->nama} berhasil disetujui dan dipublikasikan.");
    }

    public function tolak(Request $request, Destinasi $destinasi)
    {
        $request->validate(['catatan_verifikasi' => 'required|string|min:5']);

        $destinasi->update([
            'status_verifikasi' => 'ditolak',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        if ($destinasi->pemilik_id) {
            Notifikasi::create([
                'user_id' => $destinasi->pemilik_id,
                'tipe' => 'verifikasi_destinasi',
                'judul' => 'Catatan Perbaikan Admin / Moderator',
                'pesan' => "Catatan Admin / Moderator untuk {$destinasi->nama}: {$request->catatan_verifikasi}",
            ]);
        }

        return back()->with('success', "Catatan revisi untuk {$destinasi->nama} telah dikirim.");
    }

    public function revisi(Request $request, Destinasi $destinasi)
    {
        return $this->tolak($request, $destinasi);
    }

    public function label(Request $request, Destinasi $destinasi)
    {
        $validated = $request->validate([
            'aksi' => 'required|in:disetujui,ditolak,cabut',
            'catatan' => 'nullable|string',
        ]);

        $pengajuan = PengajuanOtentik::where('destinasi_id', $destinasi->id)
            ->where('status', 'menunggu')
            ->latest('diajukan_pada')
            ->first();

        if ($validated['aksi'] === 'disetujui') {
            $destinasi->update(['is_otentik_batak' => true]);
            if ($pengajuan) {
                $pengajuan->update([
                    'status' => 'disetujui',
                    'ditinjau_oleh' => Auth::id(),
                    'ditinjau_pada' => now(),
                    'catatan' => $validated['catatan'] ?? 'Memenuhi standar Label Khas Asli Toba.',
                ]);
            }
            return back()->with('success', "Label Khas Asli resmi diterbitkan untuk {$destinasi->nama}.");
        }

        $destinasi->update(['is_otentik_batak' => false]);
        if ($pengajuan) {
            $pengajuan->update([
                'status' => 'ditolak',
                'ditinjau_oleh' => Auth::id(),
                'ditinjau_pada' => now(),
                'catatan' => $validated['catatan'] ?? 'Belum memenuhi kriteria keaslian resep atau bumbu utama.',
            ]);
        }

        return back()->with('success', 'Status Label Khas Asli berhasil diperbarui.');
    }

    public function setujuiUsulan(Request $request, UsulanKontribusi $usulan, WikimediaImageFetcher $fetcher)
    {
        $payload = $usulan->payload ?? [];
        $narasiKurator = $request->input('narasi_kurator');

        if ($usulan->jenis === 'tambah_kedai') {
            $dest = Destinasi::create([
                'pemilik_id' => $usulan->user_id,
                'wilayah_id' => $payload['wilayah_id'] ?? Wilayah::first()?->id,
                'kategori_id' => $payload['kategori_id'] ?? KategoriMakanan::first()?->id,
                'nama' => $payload['nama_kedai'] ?? $usulan->judul,
                'deskripsi' => $narasiKurator ?: ($payload['deskripsi'] ?? $usulan->ringkasan),
                'alamat' => $payload['alamat'] ?? 'Kawasan Danau Toba',
                'latitude' => !empty($payload['latitude']) ? (float) $payload['latitude'] : 2.3338000,
                'longitude' => !empty($payload['longitude']) ? (float) $payload['longitude'] : 99.0664000,
                'harga_min' => $payload['harga_min'] ?? 15000,
                'harga_max' => $payload['harga_max'] ?? 40000,
                'jam_buka' => $payload['jam_buka'] ?? '08:00',
                'jam_tutup' => $payload['jam_tutup'] ?? '20:00',
                'status_halal' => $payload['status_halal'] ?? 'halal_friendly',
                'status_verifikasi' => 'disetujui',
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
            ]);

            $fetcher->fillForDestinasi($dest);

            if (!empty($payload['menu_awal'])) {
                $menuAwal = MenuDestinasi::create([
                    'destinasi_id' => $dest->id,
                    'kontributor_id' => $usulan->user_id,
                    'nama_menu' => $payload['menu_awal'],
                    'harga' => (int) ($payload['harga_menu_awal'] ?? $dest->harga_min ?? 20000),
                    'deskripsi' => 'Menu unggulan dokumentasi warga.',
                    'status_kurasi' => 'disetujui',
                ]);
                $fetcher->fillForMenu($menuAwal);
            }

            $usulan->destinasi_id = $dest->id;
        } elseif ($usulan->jenis === 'tambah_menu' && $usulan->destinasi_id) {
            $hasCustomStory = !empty($payload['cerita_opsional'])
                || !empty($payload['waktu_sajian_opsional'])
                || !empty($payload['profil_rasa_opsional']);

            $menu = MenuDestinasi::create([
                'destinasi_id' => $usulan->destinasi_id,
                'kontributor_id' => $usulan->user_id,
                'hidangan_pusaka_id' => $payload['hidangan_pusaka_id'] ?? $usulan->hidangan_pusaka_id,
                'nama_menu' => $payload['nama_menu'] ?? $usulan->judul,
                'harga' => (int) ($payload['harga'] ?? 20000),
                'deskripsi' => $narasiKurator ?: ($payload['deskripsi_menu'] ?? $usulan->ringkasan),
                'path_foto' => $payload['path_foto'] ?? null,
                'status_kurasi' => 'disetujui',
                'has_auto_cerita' => true,
            ]);

            if ($menu->url_foto === null) {
                $fetcher->fillForMenu($menu);
            }

            if ($hasCustomStory) {
                CeritaBudaya::create([
                    'destinasi_id' => $usulan->destinasi_id,
                    'menu_destinasi_id' => $menu->id,
                    'judul' => ($payload['nama_menu'] ?? 'Hidangan') . ': Catatan Tradisi',
                    'asal_usul' => $payload['cerita_opsional'] ?? ($payload['deskripsi_menu'] ?? 'Resep tradisi warga sekitar Danau Toba.'),
                    'waktu_sajian' => $payload['waktu_sajian_opsional'] ?? null,
                    'profil_rasa' => $payload['profil_rasa_opsional'] ?? null,
                    'makna_adat' => 'Catatan warga yang telah ditinjau Admin / Moderator.',
                ]);
            } elseif ($catalogStory = KulinerStoryCatalog::findStoryForMenu($menu->nama_menu)) {
                $this->createCeritaFromCatalog($usulan->destinasi_id, $menu->id, $catalogStory);
            }
        } elseif ($usulan->jenis === 'sunting_kedai' && $usulan->destinasi) {
            KontribusiController::terapkanSuntingKedai($usulan->destinasi, $payload);
        } elseif ($usulan->jenis === 'lengkapi_cerita' && $usulan->hidanganPusaka) {
            $pusaka = $usulan->hidanganPusaka;
            if (!empty($payload['istilah_baru'])) {
                $pusaka->update([
                    'istilah_lokal' => trim(($pusaka->istilah_lokal ? $pusaka->istilah_lokal . '; ' : '') . $payload['istilah_baru']),
                ]);
            }
            if ($narasiKurator) {
                $usulan->ringkasan = $narasiKurator;
            }
        } elseif ($usulan->jenis === 'nominasi_otentik' && $usulan->destinasi) {
            $usulan->destinasi->update(['is_otentik_batak' => true]);
        }

        $usulan->status = 'disetujui';
        $usulan->ditinjau_oleh = Auth::id();
        $usulan->ditinjau_pada = now();
        $usulan->catatan_admin = $request->input('catatan_admin', 'Disetujui dan diterbitkan oleh Admin / Moderator.');
        $usulan->save();

        if ($usulan->user) {
            $usulan->user->increment('poin_kontribusi');

            Notifikasi::create([
                'user_id' => $usulan->user_id,
                'tipe' => 'usulan_disetujui',
                'judul' => 'Info Kuliner Anda Diterbitkan',
                'pesan' => 'Usulan "' . $usulan->judul . '" telah disetujui Admin / Moderator (+1 Poin Reputasi).',
            ]);
        }

        return back()->with('success', 'Usulan info berhasil disetujui dan langsung tayang.');
    }

    public function revisiUsulan(Request $request, UsulanKontribusi $usulan)
    {
        $validated = $request->validate([
            'catatan_admin' => 'required|string|min:5|max:500',
        ]);

        $usulan->update([
            'status' => 'revisi',
            'catatan_admin' => $validated['catatan_admin'],
            'ditinjau_oleh' => Auth::id(),
            'ditinjau_pada' => now(),
        ]);

        if ($usulan->user) {
            Notifikasi::create([
                'user_id' => $usulan->user_id,
                'tipe' => 'usulan_revisi',
                'judul' => 'Usulan Anda Memerlukan Revisi Ringan',
                'pesan' => 'Catatan Admin / Moderator untuk "' . $usulan->judul . '": ' . $validated['catatan_admin'],
            ]);
        }

        return back()->with('success', 'Catatan revisi telah dikirim ke pengusul.');
    }

    public function storeDestinasiLangsung(Request $request, WikimediaImageFetcher $fetcher)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:180',
            'wilayah_id' => 'required|exists:wilayah,id',
            'kategori_id' => 'required|exists:kategori_makanan,id',
            'status_halal' => 'required|in:halal,halal_friendly,non_halal',
            'alamat' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'harga_min' => 'nullable|integer|min:0',
            'harga_max' => 'nullable|integer|min:0',
            'jam_buka' => 'nullable|string|max:10',
            'jam_tutup' => 'nullable|string|max:10',
            'is_otentik_batak' => 'nullable|boolean',
            'deskripsi' => 'required|string|min:10',
        ]);

        $dest = Destinasi::create([
            'pemilik_id' => Auth::id(),
            'wilayah_id' => $validated['wilayah_id'],
            'kategori_id' => $validated['kategori_id'],
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'alamat' => $validated['alamat'],
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'harga_min' => $validated['harga_min'] ?? 15000,
            'harga_max' => $validated['harga_max'] ?? 45000,
            'jam_buka' => $validated['jam_buka'] ?? '08:00',
            'jam_tutup' => $validated['jam_tutup'] ?? '20:00',
            'is_otentik_batak' => $request->boolean('is_otentik_batak'),
            'status_halal' => $validated['status_halal'],
            'status_verifikasi' => 'disetujui',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
        ]);

        $fetcher->fillForDestinasi($dest);

        return back()->with('success', 'Kedai kuliner baru berhasil ditambahkan langsung oleh Admin / Moderator.');
    }

    public function storeMenuLangsung(Request $request, Destinasi $destinasi, WikimediaImageFetcher $fetcher)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:180',
            'harga' => 'required|integer|min:0',
            'hidangan_pusaka_id' => 'nullable|exists:hidangan_pusaka,id',
            'deskripsi' => 'nullable|string|max:800',
            'asal_usul' => 'nullable|string|max:1500',
            'waktu_sajian' => 'nullable|string|max:800',
            'profil_rasa' => 'nullable|string|max:800',
            'makna_adat' => 'nullable|string|max:1500',
            'istilah_lokal' => 'nullable|string|max:500',
        ]);

        $menu = MenuDestinasi::create([
            'destinasi_id' => $destinasi->id,
            'kontributor_id' => Auth::id(),
            'hidangan_pusaka_id' => $validated['hidangan_pusaka_id'] ?: null,
            'nama_menu' => $validated['nama_menu'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status_kurasi' => 'disetujui',
            'has_auto_cerita' => true,
        ]);

        $fetcher->fillForMenu($menu);

        $hasStoryInput = !empty($validated['asal_usul'])
            || !empty($validated['waktu_sajian'])
            || !empty($validated['profil_rasa'])
            || !empty($validated['makna_adat']);

        if ($hasStoryInput) {
            CeritaBudaya::create([
                'destinasi_id' => $destinasi->id,
                'menu_destinasi_id' => $menu->id,
                'judul' => $validated['nama_menu'] . ': Catatan Tradisi',
                'asal_usul' => $validated['asal_usul'] ?? 'Resep tradisi keluarga kawasan Danau Toba.',
                'waktu_sajian' => $validated['waktu_sajian'] ?? null,
                'profil_rasa' => $validated['profil_rasa'] ?? null,
                'makna_adat' => $validated['makna_adat'] ?? 'Disajikan dengan tata krama kekeluargaan Batak.',
                'istilah_lokal' => $validated['istilah_lokal'] ?? null,
            ]);
        } elseif ($catalogStory = KulinerStoryCatalog::findStoryForMenu($menu->nama_menu)) {
            $this->createCeritaFromCatalog($destinasi->id, $menu->id, $catalogStory);
        }

        return back()->with('success', 'Menu dan cerita tradisi berhasil ditambahkan ke kedai.');
    }

    public function storeCeritaBudaya(Request $request, Destinasi $destinasi)
    {
        $payload = $this->validatedCeritaPayload($request, $destinasi->id);
        CeritaBudaya::create(array_merge(['destinasi_id' => $destinasi->id], $payload));

        return back()->with('success', 'Cerita makanan dan makna adat berhasil ditambahkan ke kedai.');
    }

    public function updateCeritaBudaya(Request $request, CeritaBudaya $ceritaBudaya)
    {
        $payload = $this->validatedCeritaPayload($request, (int) $ceritaBudaya->destinasi_id);
        $ceritaBudaya->update($payload);

        return back()->with('success', 'Cerita makanan berhasil diperbarui.');
    }

    private function validatedCeritaPayload(Request $request, int $destinasiId): array
    {
        $validated = $request->validate([
            'menu_destinasi_id' => 'nullable|integer',
            'judul' => 'required|string|min:4|max:200',
            'asal_usul' => 'required|string|min:10|max:2000',
            'waktu_sajian' => 'nullable|string|max:1000',
            'profil_rasa' => 'nullable|string|max:1000',
            'makna_adat' => 'required|string|min:10|max:2000',
            'istilah_lokal' => 'nullable|string|max:500',
        ]);

        $menuId = null;
        if (!empty($validated['menu_destinasi_id'])) {
            $menu = MenuDestinasi::where('id', $validated['menu_destinasi_id'])
                ->where('destinasi_id', $destinasiId)
                ->first();
            if ($menu) {
                $menuId = $menu->id;
                $menu->update(['has_auto_cerita' => true]);
            }
        }

        return [
            'menu_destinasi_id' => $menuId,
            'judul' => $validated['judul'],
            'asal_usul' => $validated['asal_usul'],
            'waktu_sajian' => $validated['waktu_sajian'] ?? null,
            'profil_rasa' => $validated['profil_rasa'] ?? null,
            'makna_adat' => $validated['makna_adat'],
            'istilah_lokal' => $validated['istilah_lokal'] ?? null,
        ];
    }

    private function createCeritaFromCatalog(int $destinasiId, int $menuId, array $catalogStory): void
    {
        CeritaBudaya::create([
            'destinasi_id' => $destinasiId,
            'menu_destinasi_id' => $menuId,
            'judul' => $catalogStory['judul'],
            'asal_usul' => $catalogStory['asal_usul'],
            'waktu_sajian' => $catalogStory['waktu_sajian'],
            'profil_rasa' => $catalogStory['profil_rasa'],
            'makna_adat' => $catalogStory['makna_adat'],
            'istilah_lokal' => $catalogStory['istilah_lokal'],
        ]);
    }

    public function destroyCeritaBudaya(CeritaBudaya $ceritaBudaya)
    {
        $ceritaBudaya->delete();
        return back()->with('success', 'Catatan cerita budaya telah dihapus dari kedai.');
    }

    public function storePusaka(Request $request, WikimediaImageFetcher $fetcher)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:180',
            'kategori_id' => 'required|exists:kategori_makanan,id',
            'subjudul' => 'required|string|max:255',
            'status_halal' => 'required|in:halal,halal_friendly,non_halal',
            'level_andaliman' => 'required|integer|min:1|max:3',
            'karakter_rasa' => 'required|in:kuah_hangat,asam_segar,bakar_panggang,kudapan_kopi',
            'waktu_terbaik' => 'required|in:pagi,siang,sore',
            'kisaran_harga' => 'required|integer|min:0',
            'asal_usul' => 'required|string|min:15',
            'waktu_sajian_detail' => 'nullable|string|max:1500',
            'profil_rasa' => 'nullable|string|max:1500',
            'makna_adat' => 'required|string|min:15',
            'istilah_lokal' => 'nullable|string',
        ]);

        $slug = Str::slug($validated['nama']) . '-' . substr(uniqid(), -4);
        $validated['slug'] = HidanganPusaka::where('slug', Str::slug($validated['nama']))->exists()
            ? $slug
            : Str::slug($validated['nama']);
        $validated['foto'] = null;

        $pusaka = HidanganPusaka::create($validated);
        $fetcher->fillForPusaka($pusaka);

        return back()->with('success', 'Data kuliner Khas Toba berhasil diterbitkan.');
    }

    public function lengkapiFoto(WikimediaImageFetcher $fetcher)
    {
        $result = $fetcher->fillMissing(24, true);

        return back()->with(
            'success',
            "Sinkronisasi Wikimedia Commons selesai: {$result['saved']} foto baru disimpan lokal, tersisa {$result['remaining']} item belum memiliki gambar."
        );
    }

    public function updatePusaka(Request $request, HidanganPusaka $pusaka)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:180',
            'kategori_id' => 'required|exists:kategori_makanan,id',
            'subjudul' => 'required|string|max:255',
            'status_halal' => 'required|in:halal,halal_friendly,non_halal',
            'level_andaliman' => 'required|integer|min:1|max:3',
            'karakter_rasa' => 'required|in:kuah_hangat,asam_segar,bakar_panggang,kudapan_kopi',
            'waktu_terbaik' => 'required|in:pagi,siang,sore',
            'kisaran_harga' => 'required|integer|min:0',
            'asal_usul' => 'required|string|min:15',
            'waktu_sajian_detail' => 'nullable|string|max:1500',
            'profil_rasa' => 'nullable|string|max:1500',
            'makna_adat' => 'required|string|min:15',
            'istilah_lokal' => 'nullable|string',
        ]);

        $pusaka->update($validated);
        return back()->with('success', "Data kuliner Khas Toba {$pusaka->nama} berhasil diperbarui.");
    }

    public function destroyPusaka(HidanganPusaka $pusaka)
    {
        $pusaka->delete();
        return back()->with('success', 'Entri kuliner Khas Toba telah dihapus.');
    }
}