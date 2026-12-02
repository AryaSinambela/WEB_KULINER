<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\FotoUlasan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UlasanController extends Controller
{
    public function create(Destinasi $destinasi)
    {
        abort_if($destinasi->status_verifikasi !== 'disetujui', 404);

        $existing = Ulasan::where('destinasi_id', $destinasi->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return redirect()->route('ulasan.edit', $existing)
                ->with('info', 'Anda sudah memberikan ulasan untuk destinasi ini. Silakan perbarui ulasan Anda.');
        }

        return view('ulasan.create', compact('destinasi'));
    }

    public function store(Request $request, Destinasi $destinasi)
    {
        abort_if($destinasi->status_verifikasi !== 'disetujui', 404);

        $validated = $request->validate([
            'rating_umum'        => 'required|integer|min:1|max:5',
            'rating_rasa'        => 'nullable|integer|min:1|max:5',
            'rating_harga'       => 'nullable|integer|min:1|max:5',
            'rating_keotentikan' => 'nullable|integer|min:1|max:5',
            'komentar'           => 'required|string|min:10|max:1000',
            'fotos'              => 'nullable|array|max:5',
            'fotos.*'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $destinasi, $validated) {
            $user = Auth::user();
            $ulasan = Ulasan::where('destinasi_id', $destinasi->id)
                ->where('user_id', $user->id)
                ->first();

            $payload = [
                'tipe_penilai'       => $user->tipe_penilai ?? 'wisatawan',
                'rating_umum'        => $validated['rating_umum'],
                'rating_rasa'        => $validated['rating_rasa'] ?? null,
                'rating_harga'       => $validated['rating_harga'] ?? null,
                'rating_keotentikan' => $validated['rating_keotentikan'] ?? null,
                'komentar'           => $validated['komentar'],
            ];

            if ($ulasan) {
                // Pertahankan status_moderasi yang ada agar pengguna tidak dapat membatalkan moderasi admin.
                $ulasan->update($payload);
            } else {
                $ulasan = Ulasan::create(array_merge($payload, [
                    'destinasi_id'    => $destinasi->id,
                    'user_id'         => $user->id,
                    'status_moderasi' => 'tampil',
                ]));
            }

            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $file) {
                    $path = $file->store('ulasan', 'public');
                    FotoUlasan::create([
                        'ulasan_id' => $ulasan->id,
                        'path_foto' => $path,
                    ]);
                }
            }
        });

        return redirect()->route('destinasi.show', $destinasi)
            ->with('success', 'Terima kasih! Ulasan dan rating Anda berhasil disimpan.');
    }

    public function edit(Ulasan $ulasan)
    {
        abort_if((int) $ulasan->user_id !== (int) Auth::id(), 403);
        $destinasi = $ulasan->destinasi;
        abort_if(!$destinasi, 404);

        return view('ulasan.create', compact('destinasi', 'ulasan'));
    }

    public function update(Request $request, Ulasan $ulasan)
    {
        abort_if((int) $ulasan->user_id !== (int) Auth::id(), 403);
        abort_if(!$ulasan->destinasi, 404);

        return $this->store($request, $ulasan->destinasi);
    }

    public function destroy(Ulasan $ulasan)
    {
        abort_if((int) $ulasan->user_id !== (int) Auth::id(), 403);

        $ulasan->load('fotos');
        foreach ($ulasan->fotos as $foto) {
            if (!empty($foto->path_foto)) {
                Storage::disk('public')->delete($foto->path_foto);
            }
        }

        $ulasan->delete();
        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}