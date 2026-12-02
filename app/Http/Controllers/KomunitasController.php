<?php

namespace App\Http\Controllers;

use App\Models\CeritaKomunitas;
use App\Models\Destinasi;
use App\Models\DiskusiJawaban;
use App\Models\DiskusiTanya;
use App\Models\HidanganPusaka;
use App\Models\Notifikasi;
use App\Models\UsulanKontribusi;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KomunitasController extends Controller
{
    public function index(Request $request)
    {
        $tanyaQuery = DiskusiTanya::with(['user', 'destinasi', 'jawabans.user'])
            ->latest();

        if ($request->filled('kabupaten')) {
            $tanyaQuery->where('kabupaten', $request->kabupaten);
        }
        if ($request->filled('topik')) {
            $tanyaQuery->where('topik', $request->topik);
        }
        if ($request->filled('q')) {
            $kw = $request->q;
            $tanyaQuery->where(function ($sub) use ($kw) {
                $sub->where('judul', 'like', "%{$kw}%")
                    ->orWhere('isi', 'like', "%{$kw}%");
            });
        }

        $pertanyaans = $tanyaQuery->paginate(8)->withQueryString();

        $ceritas = CeritaKomunitas::with(['user', 'destinasi.wilayah', 'hidanganPusaka'])
            ->where('status_moderasi', 'tampil')
            ->latest()
            ->take(12)
            ->get();

        $antreanValidasi = UsulanKontribusi::with(['user', 'destinasi.wilayah', 'hidanganPusaka', 'dukungans'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(10)
            ->get();

        $votedJawabanIds = Auth::check()
            ? DB::table('diskusi_vote')->where('user_id', Auth::id())->pluck('jawaban_id')->toArray()
            : [];

        $kabupatens = Wilayah::select('kabupaten')->distinct()->orderBy('kabupaten')->pluck('kabupaten');
        $destinasis = Destinasi::where('status_verifikasi', 'disetujui')->orderBy('nama')->get(['id', 'nama']);
        $pusakas = HidanganPusaka::orderBy('nama')->get(['id', 'nama']);

        return view('komunitas.index', compact(
            'pertanyaans',
            'ceritas',
            'antreanValidasi',
            'votedJawabanIds',
            'kabupatens',
            'destinasis',
            'pusakas'
        ));
    }

    public function storeTanya(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|min:8|max:180',
            'isi' => 'required|string|min:10|max:1500',
            'topik' => 'required|in:Rekomendasi,Status Halal,Adat & Budaya,Hari Onan & Waktu',
            'kabupaten' => 'nullable|string|max:80',
            'destinasi_id' => 'nullable|exists:destinasi,id',
        ]);

        DiskusiTanya::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'topik' => $validated['topik'],
            'kabupaten' => $validated['kabupaten'] ?: null,
            'destinasi_id' => $validated['destinasi_id'] ?: null,
            'is_terjawab' => false,
        ]);

        return back()->with('success', 'Pertanyaan Anda berhasil diterbitkan di ruang Tanya Warga Lokal.');
    }

    public function updateTanya(Request $request, DiskusiTanya $tanya)
    {
        abort_if((int) $tanya->user_id !== (int) Auth::id() && !Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul' => 'required|string|min:8|max:180',
            'isi' => 'required|string|min:10|max:1500',
            'topik' => 'required|in:Rekomendasi,Status Halal,Adat & Budaya,Hari Onan & Waktu',
            'kabupaten' => 'nullable|string|max:80',
        ]);

        $tanya->update($validated);
        return back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroyTanya(DiskusiTanya $tanya)
    {
        abort_if((int) $tanya->user_id !== (int) Auth::id() && !Auth::user()->isAdmin(), 403);
        DiskusiJawaban::where('tanya_id', $tanya->id)->delete();
        $tanya->delete();
        return back()->with('success', 'Pertanyaan telah dihapus.');
    }

    public function storeJawaban(Request $request, DiskusiTanya $tanya)
    {
        $validated = $request->validate([
            'isi' => 'required|string|min:5|max:1500',
        ]);

        DiskusiJawaban::create([
            'tanya_id' => $tanya->id,
            'user_id' => Auth::id(),
            'isi' => $validated['isi'],
        ]);

        if ((int) $tanya->user_id !== (int) Auth::id()) {
            Notifikasi::create([
                'user_id' => $tanya->user_id,
                'tipe' => 'komunitas_jawaban',
                'judul' => 'Jawaban Baru pada Pertanyaan Anda',
                'pesan' => Auth::user()->nama . ' menjawab pertanyaan: "' . $tanya->judul . '"',
            ]);
        }

        return back()->with('success', 'Jawaban Anda telah ditambahkan ke diskusi.');
    }

    public function toggleVote(DiskusiJawaban $jawaban)
    {
        $exists = DB::table('diskusi_vote')
            ->where('jawaban_id', $jawaban->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($exists) {
            DB::table('diskusi_vote')
                ->where('jawaban_id', $jawaban->id)
                ->where('user_id', Auth::id())
                ->delete();
            $jawaban->decrement('votes_count');
        } else {
            DB::table('diskusi_vote')->insert([
                'jawaban_id' => $jawaban->id,
                'user_id' => Auth::id(),
            ]);
            $jawaban->increment('votes_count');
        }

        return back()->with('success', 'Dukungan suara pada jawaban berhasil diperbarui.');
    }

    public function markTerbaik(DiskusiJawaban $jawaban)
    {
        $tanya = $jawaban->tanya;
        abort_if((int) $tanya->user_id !== (int) Auth::id() && !Auth::user()->isAdmin(), 403);

        DiskusiJawaban::where('tanya_id', $tanya->id)->update(['is_terbaik' => false]);
        $jawaban->update(['is_terbaik' => true]);
        $tanya->update(['is_terjawab' => true]);

        return back()->with('success', 'Jawaban telah ditandai sebagai solusi terbaik.');
    }

    public function storeCerita(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|min:6|max:160',
            'isi' => 'required|string|min:15|max:2000',
            'tips_singkat' => 'nullable|string|max:200',
            'destinasi_id' => 'nullable|exists:destinasi,id',
            'hidangan_pusaka_id' => 'nullable|exists:hidangan_pusaka,id',
        ]);

        CeritaKomunitas::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'tips_singkat' => $validated['tips_singkat'] ?? null,
            'destinasi_id' => $validated['destinasi_id'] ?: null,
            'hidangan_pusaka_id' => $validated['hidangan_pusaka_id'] ?: null,
            'status_moderasi' => 'tampil',
        ]);

        return back()->with('success', 'Jurnal cerita kuliner Anda berhasil dibagikan ke komunitas.');
    }

    public function updateCerita(Request $request, CeritaKomunitas $cerita)
    {
        abort_if((int) $cerita->user_id !== (int) Auth::id() && !Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul' => 'required|string|min:6|max:160',
            'isi' => 'required|string|min:15|max:2000',
            'tips_singkat' => 'nullable|string|max:200',
        ]);

        $cerita->update($validated);
        return back()->with('success', 'Jurnal cerita Anda berhasil diperbarui.');
    }

    public function destroyCerita(CeritaKomunitas $cerita)
    {
        abort_if((int) $cerita->user_id !== (int) Auth::id() && !Auth::user()->isAdmin(), 403);
        $cerita->delete();
        return back()->with('success', 'Jurnal cerita berhasil dihapus.');
    }

    public function sukaCerita(CeritaKomunitas $cerita)
    {
        $cerita->increment('suka_count');
        return back()->with('success', 'Apresiasi Anda pada cerita ini telah tercatat.');
    }
}
