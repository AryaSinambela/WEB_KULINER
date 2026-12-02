<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CeritaKomunitas;
use App\Models\DiskusiJawaban;
use App\Models\DiskusiTanya;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with(['user', 'destinasi', 'fotos'])
            ->latest('created_at')
            ->paginate(12);

        $ceritas = CeritaKomunitas::with(['user', 'destinasi'])
            ->latest()
            ->take(15)
            ->get();

        $tanyas = DiskusiTanya::with('user')
            ->withCount('jawabans')
            ->latest()
            ->take(15)
            ->get();

        return view('admin.ulasan_index', compact('ulasans', 'ceritas', 'tanyas'));
    }

    public function moderasi(Request $request, Ulasan $ulasan)
    {
        $validated = $request->validate([
            'status_moderasi' => 'required|in:tampil,ditahan,dihapus',
        ]);

        $ulasan->update(['status_moderasi' => $validated['status_moderasi']]);
        return back()->with('success', "Status moderasi ulasan diubah menjadi {$validated['status_moderasi']}.");
    }

    public function moderasiCerita(Request $request, CeritaKomunitas $cerita)
    {
        $validated = $request->validate([
            'status_moderasi' => 'required|in:tampil,ditahan',
        ]);

        $cerita->update(['status_moderasi' => $validated['status_moderasi']]);
        return back()->with('success', 'Status moderasi cerita komunitas berhasil diperbarui.');
    }

    public function hapusTanya(DiskusiTanya $tanya)
    {
        DiskusiJawaban::where('tanya_id', $tanya->id)->delete();
        $tanya->delete();
        return back()->with('success', 'Topik diskusi telah dihapus oleh moderator.');
    }
}