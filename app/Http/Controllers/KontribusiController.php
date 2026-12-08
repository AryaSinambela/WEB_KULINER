<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\DukunganKontribusi;
use App\Models\HidanganPusaka;
use App\Models\KategoriMakanan;
use App\Models\Notifikasi;
use App\Models\Ulasan;
use App\Models\UlasanBalasan;
use App\Models\UlasanReaksi;
use App\Models\UsulanKontribusi;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KontribusiController extends Controller
{
    public function index(Request $request)
    {
        $usulanSaya = UsulanKontribusi::with(['destinasi', 'hidanganPusaka', 'peninjau'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $antreanKomunitas = UsulanKontribusi::with(['user', 'destinasi.wilayah', 'hidanganPusaka', 'dukungans'])
            ->where('status', 'menunggu')
            ->where('user_id', '!=', Auth::id())
            ->latest()
            ->take(12)
            ->get();

        $destinasis = Destinasi::with('wilayah')
            ->where('status_verifikasi', 'disetujui')
            ->orderBy('nama')
            ->get();

        $pusakas = HidanganPusaka::orderBy('nama')->get();
        $wilayahs = Wilayah::orderBy('kabupaten')->get();
        $kategoris = KategoriMakanan::all();

        $allowedTabs = ['tambah_menu', 'tambah_kedai', 'sunting_kedai', 'lengkapi_cerita', 'nominasi_otentik'];
        $rawTab = old('jenis', $request->query('jenis', 'tambah_menu'));

        $presetDestinasiId = old('destinasi_id', $request->query('destinasi_id'));
        $presetPusakaId = old('hidangan_pusaka_id', $request->query('pusaka_id'));
        $presetTab = in_array($rawTab, $allowedTabs, true) ? $rawTab : 'tambah_menu';

        return view('kontribusi.index', compact(
            'usulanSaya',
            'antreanKomunitas',
            'destinasis',
            'pusakas',
            'wilayahs',
            'kategoris',
            'presetDestinasiId',
            'presetPusakaId',
            'presetTab'
        ));
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis');
        $user = Auth::user();

        if ($jenis === 'tambah_kedai') {
            $validated = $request->validate([
                'nama_kedai' => 'required|string|max:180',
                'wilayah_id' => 'required|exists:wilayah,id',
                'kategori_id' => 'required|exists:kategori_makanan,id',
                'status_halal' => 'required|in:halal,halal_friendly,non_halal',
                'alamat' => 'required|string|max:255',
                'harga_min' => 'nullable|integer|min:0',
                'harga_max' => 'nullable|integer|min:0',
                'jam_buka' => 'nullable|string|max:10',
                'jam_tutup' => 'nullable|string|max:10',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'deskripsi' => 'required|string|min:15|max:1500',
                'menu_awal' => 'nullable|string|max:180',
                'harga_menu_awal' => 'nullable|integer|min:0',
            ]);

            UsulanKontribusi::create([
                'user_id' => $user->id,
                'jenis' => 'tambah_kedai',
                'judul' => 'Usulan Kedai Baru: ' . $validated['nama_kedai'],
                'ringkasan' => $validated['deskripsi'],
                'payload' => $validated,
                'status' => 'menunggu',
            ]);

            return redirect()->route('kontribusi.index')
                ->with('success', 'Usulan kedai baru dikirim ke Admin / Moderator. Anda masih dapat mengeditnya selama menunggu persetujuan.');
        }

        if ($jenis === 'tambah_menu') {
            $validated = $request->validate([
                'destinasi_id' => 'required|exists:destinasi,id',
                'nama_menu' => 'required|string|max:180',
                'harga' => 'required|integer|min:0',
                'hidangan_pusaka_id' => 'nullable|exists:hidangan_pusaka,id',
                'deskripsi_menu' => 'required|string|min:10|max:800',
                'cerita_opsional' => 'nullable|string|max:1500',
                'waktu_sajian_opsional' => 'nullable|string|max:600',
                'profil_rasa_opsional' => 'nullable|string|max:600',
                'foto_menu' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            $fotoPath = null;
            if ($request->hasFile('foto_menu')) {
                $file = $request->file('foto_menu');
                $filename = \Illuminate\Support\Str::slug($validated['nama_menu']) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/menu'), $filename);
                $fotoPath = 'images/menu/' . $filename;
            }

            $dest = Destinasi::findOrFail($validated['destinasi_id']);

            UsulanKontribusi::create([
                'user_id' => $user->id,
                'jenis' => 'tambah_menu',
                'destinasi_id' => $dest->id,
                'hidangan_pusaka_id' => $validated['hidangan_pusaka_id'] ?: null,
                'judul' => 'Menu Baru "' . $validated['nama_menu'] . '" di ' . $dest->nama,
                'ringkasan' => $validated['deskripsi_menu'],
                'payload' => [
                    'nama_menu' => $validated['nama_menu'],
                    'harga' => (int) $validated['harga'],
                    'hidangan_pusaka_id' => $validated['hidangan_pusaka_id'] ?: null,
                    'deskripsi_menu' => $validated['deskripsi_menu'],
                    'cerita_opsional' => $validated['cerita_opsional'] ?? null,
                    'waktu_sajian_opsional' => $validated['waktu_sajian_opsional'] ?? null,
                    'profil_rasa_opsional' => $validated['profil_rasa_opsional'] ?? null,
                    'path_foto' => $fotoPath,
                ],
                'status' => 'menunggu',
            ]);

            return redirect()->route('kontribusi.index')
                ->with('success', 'Usulan menu makanan berhasil disimpan dan menunggu persetujuan Admin / Moderator.');
        }

        if ($jenis === 'sunting_kedai') {
            $validated = $request->validate([
                'destinasi_id' => 'required|exists:destinasi,id',
                'harga_min' => 'nullable|integer|min:0',
                'harga_max' => 'nullable|integer|min:0',
                'jam_buka' => 'nullable|string|max:10',
                'jam_tutup' => 'nullable|string|max:10',
                'alamat' => 'nullable|string|max:255',
                'tambahan_deskripsi' => 'nullable|string|max:800',
                'alasan_sunting' => 'required|string|min:5|max:400',
            ]);

            $dest = Destinasi::findOrFail($validated['destinasi_id']);
            $canDirectApply = $user->isPenjagaRasa() || ((int) $dest->pemilik_id === (int) $user->id);

            $usulan = UsulanKontribusi::create([
                'user_id' => $user->id,
                'jenis' => 'sunting_kedai',
                'destinasi_id' => $dest->id,
                'judul' => 'Sunting Info Terkini: ' . $dest->nama,
                'ringkasan' => $validated['alasan_sunting'],
                'payload' => $validated,
                'status' => $canDirectApply ? 'disetujui' : 'menunggu',
                'ditinjau_pada' => $canDirectApply ? now() : null,
            ]);

            if ($canDirectApply) {
                self::terapkanSuntingKedai($dest, $validated);
                return redirect()->route('destinasi.show', $dest)
                    ->with('success', 'Sebagai Kontributor Aktif, pembaruan info kedai langsung diterapkan dan tercatat di Riwayat Suntingan.');
            }

            return redirect()->route('kontribusi.index')
                ->with('success', 'Suntingan info kedai masuk ke antrean validasi. Perubahan akan terbit setelah disetujui Admin / Moderator atau divalidasi 2 Warga Lokal.');
        }

        if ($jenis === 'lengkapi_cerita') {
            $validated = $request->validate([
                'hidangan_pusaka_id' => 'required|exists:hidangan_pusaka,id',
                'judul_tambahan' => 'required|string|max:180',
                'isi_cerita' => 'required|string|min:15|max:1500',
                'istilah_baru' => 'nullable|string|max:300',
            ]);

            $pusaka = HidanganPusaka::findOrFail($validated['hidangan_pusaka_id']);

            UsulanKontribusi::create([
                'user_id' => $user->id,
                'jenis' => 'lengkapi_cerita',
                'hidangan_pusaka_id' => $pusaka->id,
                'judul' => $validated['judul_tambahan'],
                'ringkasan' => $validated['isi_cerita'],
                'payload' => $validated,
                'status' => 'menunggu',
            ]);

            return redirect()->route('kontribusi.index')
                ->with('success', 'Usulan pelengkap cerita & istilah tradisi telah dikirim untuk ditinjau Admin / Moderator.');
        }

        if ($jenis === 'nominasi_otentik') {
            $validated = $request->validate([
                'destinasi_id' => 'required|exists:destinasi,id',
                'alasan_otentik' => 'required|string|min:15|max:1000',
                'rempah_utama' => 'required|string|max:255',
            ]);

            $dest = Destinasi::findOrFail($validated['destinasi_id']);

            UsulanKontribusi::create([
                'user_id' => $user->id,
                'jenis' => 'nominasi_otentik',
                'destinasi_id' => $dest->id,
                'judul' => 'Ajukan Label Khas Asli: ' . $dest->nama,
                'ringkasan' => $validated['alasan_otentik'],
                'payload' => $validated,
                'status' => 'menunggu',
            ]);

            return redirect()->route('kontribusi.index')
                ->with('success', 'Pengajuan Label Khas Asli telah tercatat untuk verifikasi Admin / Moderator.');
        }

        return back()->with('error', 'Jenis info yang dikirim tidak dikenali.');
    }

    public function edit(UsulanKontribusi $usulan)
    {
        abort_if((int) $usulan->user_id !== (int) Auth::id() || $usulan->status === 'disetujui', 403);
        $destinasis = Destinasi::where('status_verifikasi', 'disetujui')->orderBy('nama')->get();
        $pusakas = HidanganPusaka::orderBy('nama')->get();
        $wilayahs = Wilayah::orderBy('kabupaten')->get();
        $kategoris = KategoriMakanan::all();

        return view('kontribusi.edit', compact('usulan', 'destinasis', 'pusakas', 'wilayahs', 'kategoris'));
    }

    public function update(Request $request, UsulanKontribusi $usulan)
    {
        abort_if((int) $usulan->user_id !== (int) Auth::id() || $usulan->status === 'disetujui', 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:180',
            'ringkasan' => 'required|string|min:8|max:1500',
            'harga' => 'nullable|integer|min:0',
            'harga_min' => 'nullable|integer|min:0',
            'harga_max' => 'nullable|integer|min:0',
            'jam_buka' => 'nullable|string|max:10',
            'jam_tutup' => 'nullable|string|max:10',
            'alamat' => 'nullable|string|max:255',
        ]);

        $payload = $usulan->payload ?? [];
        foreach (['harga', 'harga_min', 'harga_max', 'jam_buka', 'jam_tutup', 'alamat'] as $field) {
            if ($request->filled($field)) {
                $payload[$field] = $validated[$field];
            }
        }
        if ($usulan->jenis === 'tambah_menu') {
            $payload['deskripsi_menu'] = $validated['ringkasan'];
        } elseif ($usulan->jenis === 'lengkapi_cerita') {
            $payload['isi_cerita'] = $validated['ringkasan'];
        }

        $usulan->update([
            'judul' => $validated['judul'],
            'ringkasan' => $validated['ringkasan'],
            'payload' => $payload,
            'status' => 'menunggu',
        ]);

        return redirect()->route('kontribusi.index')
            ->with('success', 'Usulan info Anda berhasil diperbarui.');
    }

    public function destroy(UsulanKontribusi $usulan)
    {
        abort_if((int) $usulan->user_id !== (int) Auth::id() && !Auth::user()->isAdmin(), 403);
        DukunganKontribusi::where('usulan_id', $usulan->id)->delete();
        $usulan->delete();

        return back()->with('success', 'Usulan info telah dihapus.');
    }

    public function dukung(UsulanKontribusi $usulan)
    {
        if ((int) $usulan->user_id === (int) Auth::id()) {
            return back()->with('info', 'Anda tidak dapat memvalidasi usulan milik Anda sendiri.');
        }

        $existing = DukunganKontribusi::where('usulan_id', $usulan->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('info', 'Anda sudah memberikan validasi pada usulan ini.');
        }

        DukunganKontribusi::create([
            'usulan_id' => $usulan->id,
            'user_id' => Auth::id(),
            'created_at' => now(),
        ]);

        $usulan->increment('jumlah_dukungan');
        $usulan->refresh();

        if ($usulan->jenis === 'sunting_kedai' && $usulan->status === 'menunggu' && $usulan->jumlah_dukungan >= 2 && $usulan->destinasi) {
            self::terapkanSuntingKedai($usulan->destinasi, $usulan->payload ?? []);
            $usulan->update([
                'status' => 'disetujui',
                'ditinjau_pada' => now(),
                'catatan_admin' => 'Disahkan melalui validasi bersama warga lokal.',
            ]);
            $usulan->user?->increment('poin_kontribusi');

            Notifikasi::create([
                'user_id' => $usulan->user_id,
                'tipe' => 'validasi_komunitas',
                'judul' => 'Suntingan Kedai Divalidasi Warga',
                'pesan' => "Pembaruan Anda untuk {$usulan->destinasi->nama} telah aktif berkat dukungan sesama pengguna.",
            ]);
        }

        return back()->with('success', 'Terima kasih! Validasi Anda tercatat pada usulan ini.');
    }

    public function laporKabarLapangan(Request $request, Destinasi $destinasi)
    {
        $validated = $request->validate([
            'kabar_lapangan' => 'required|in:Masih Buka & Lengkap,Menu Utama Hampir Habis,Sudah Habis Hari Ini,Antrean Cukup Ramai,Buka Khusus Hari Onan',
        ]);

        $destinasi->update([
            'kabar_lapangan' => $validated['kabar_lapangan'],
            'kabar_oleh' => Auth::user()->nama,
            'kabar_pada' => now(),
        ]);

        return back()->with('success', 'Info terkini kedai berhasil dibagikan kepada pengunjung lain.');
    }

    public function balasUlasan(Request $request, Ulasan $ulasan)
    {
        $validated = $request->validate([
            'komentar' => 'required|string|min:3|max:600',
        ]);

        UlasanBalasan::create([
            'ulasan_id' => $ulasan->id,
            'user_id' => Auth::id(),
            'komentar' => $validated['komentar'],
        ]);

        if ((int) $ulasan->user_id !== (int) Auth::id()) {
            Notifikasi::create([
                'user_id' => $ulasan->user_id,
                'tipe' => 'balasan_ulasan',
                'judul' => 'Balasan Baru pada Ulasan Anda',
                'pesan' => Auth::user()->nama . ' menanggapi ulasan Anda di ' . ($ulasan->destinasi->nama ?? 'destinasi kuliner'),
            ]);
        }

        return back()->with('success', 'Tanggapan Anda pada ulasan berhasil ditambahkan.');
    }

    public function reaksiUlasan(Request $request, Ulasan $ulasan)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:membantu,otentik,ingin_coba',
        ]);

        $existing = UlasanReaksi::where('ulasan_id', $ulasan->id)
            ->where('user_id', Auth::id())
            ->where('jenis', $validated['jenis'])
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            UlasanReaksi::create([
                'ulasan_id' => $ulasan->id,
                'user_id' => Auth::id(),
                'jenis' => $validated['jenis'],
                'created_at' => now(),
            ]);
        }

        return back()->with('success', 'Reaksi ulasan diperbarui.');
    }

    public static function terapkanSuntingKedai(Destinasi $dest, array $payload): void
    {
        $updates = [];
        if (!empty($payload['harga_min'])) {
            $updates['harga_min'] = (int) $payload['harga_min'];
        }
        if (!empty($payload['harga_max'])) {
            $updates['harga_max'] = (int) $payload['harga_max'];
        }
        if (!empty($payload['jam_buka'])) {
            $updates['jam_buka'] = $payload['jam_buka'];
        }
        if (!empty($payload['jam_tutup'])) {
            $updates['jam_tutup'] = $payload['jam_tutup'];
        }
        if (!empty($payload['alamat'])) {
            $updates['alamat'] = $payload['alamat'];
        }
        if (!empty($payload['tambahan_deskripsi'])) {
            $updates['deskripsi'] = trim(($dest->deskripsi ? $dest->deskripsi . ' ' : '') . $payload['tambahan_deskripsi']);
        }
        if (!empty($updates)) {
            $dest->update($updates);
        }
    }
}
