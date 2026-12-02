<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        $logVerifikasi = Destinasi::with(['wilayah', 'pemilik'])
            ->whereNotNull('diverifikasi_pada')
            ->orderByDesc('diverifikasi_pada')
            ->get();

        return view('admin.profil', compact('admin', 'logVerifikasi'));
    }

    public function exportLog()
    {
        $logs = Destinasi::with('wilayah')->whereNotNull('diverifikasi_pada')->get();

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['ID', 'Nama Toko', 'Wilayah', 'Status Verifikasi', 'Otentik Batak', 'Diverifikasi Pada']);

        foreach ($logs as $l) {
            $wil = trim(($l->wilayah?->nama_kecamatan ?? '') . ' - ' . ($l->wilayah?->kabupaten ?? ''), ' -');
            $ot = $l->is_otentik_batak ? 'Ya' : 'Tidak';

            fputcsv($stream, [
                $l->id,
                $this->sanitizeCsvCell($l->nama),
                $this->sanitizeCsvCell($wil),
                $this->sanitizeCsvCell($l->status_verifikasi),
                $ot,
                (string) $l->diverifikasi_pada,
            ]);
        }

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="log-kurasi-toba-kuliner.csv"',
        ]);
    }

    // Netralisir awalan formula spreadsheet agar nilai ekspor tidak dieksekusi di Excel/Calc.
    private function sanitizeCsvCell(?string $value): string
    {
        $text = (string) $value;
        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $text;
        }
        return $text;
    }
}
