<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Destinasi extends Model
{
    protected $table = 'destinasi';

    protected $fillable = [
        'pemilik_id',
        'wilayah_id',
        'kategori_id',
        'nama',
        'deskripsi',
        'alamat',
        'latitude',
        'longitude',
        'harga_min',
        'harga_max',
        'jam_buka',
        'jam_tutup',
        'is_otentik_batak',
        'status_halal',
        'status_verifikasi',
        'diverifikasi_oleh',
        'diverifikasi_pada',
        'catatan_verifikasi',
        'kabar_lapangan',
        'kabar_oleh',
        'kabar_pada',
    ];

    protected $casts = [
        'is_otentik_batak' => 'boolean',
        'diverifikasi_pada' => 'datetime',
        'kabar_pada' => 'datetime',
    ];

    public function pemilik()
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function kontributor()
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriMakanan::class, 'kategori_id');
    }

    public function fotos()
    {
        return $this->hasMany(FotoDestinasi::class, 'destinasi_id');
    }

    public function fotoUtama()
    {
        return $this->hasOne(FotoDestinasi::class, 'destinasi_id')->where('is_utama', true);
    }

    public function menus()
    {
        return $this->hasMany(MenuDestinasi::class, 'destinasi_id');
    }

    public function ceritaBudaya()
    {
        return $this->hasMany(CeritaBudaya::class, 'destinasi_id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class, 'destinasi_id')->where('status_moderasi', 'tampil');
    }

    public function pengajuanOtentik()
    {
        return $this->hasMany(PengajuanOtentik::class, 'destinasi_id');
    }

    public function usulanKontribusi()
    {
        return $this->hasMany(UsulanKontribusi::class, 'destinasi_id');
    }

    public function statistik()
    {
        return $this->hasMany(StatistikKunjungan::class, 'destinasi_id');
    }

    public function getRatingWisatawanAttribute(): ?float
    {
        $avg = $this->ulasans()->where('tipe_penilai', 'wisatawan')->avg('rating_umum');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getRatingLokalAttribute(): ?float
    {
        $avg = $this->ulasans()->where('tipe_penilai', 'lokal')->avg('rating_umum');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getSkorBerbobotAttribute(): ?float
    {
        $lokal = $this->ulasans()->where('tipe_penilai', 'lokal')->pluck('rating_umum');
        $wisatawan = $this->ulasans()->where('tipe_penilai', 'wisatawan')->pluck('rating_umum');

        $totalWeight = ($lokal->count() * 1.5) + ($wisatawan->count() * 1.0);
        if ($totalWeight <= 0) {
            return null;
        }

        $weightedSum = ($lokal->sum() * 1.5) + ($wisatawan->sum() * 1.0);
        return round($weightedSum / $totalWeight, 1);
    }

    public function getRatingRasaAttribute(): ?float
    {
        $avg = $this->ulasans()->avg('rating_rasa');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getRatingHargaAttribute(): ?float
    {
        $avg = $this->ulasans()->avg('rating_harga');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getRatingKeotentikanAttribute(): ?float
    {
        $avg = $this->ulasans()->avg('rating_keotentikan');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getLabelHalalAttribute(): string
    {
        return match ($this->status_halal) {
            'halal' => '100% Halal',
            'non_halal' => 'Non-Halal (Kuliner Adat)',
            default => 'Halal-Friendly (Bebas Babi/Lard)',
        };
    }

    public function getBadgeHalalClassAttribute(): string
    {
        return match ($this->status_halal) {
            'halal' => 'badge-halal-murni',
            'non_halal' => 'badge-non-halal',
            default => 'badge-halal-ramah',
        };
    }

    public function getBadgeHalalShortAttribute(): string
    {
        return match ($this->status_halal) {
            'halal' => '100% Halal',
            'non_halal' => 'Non-Halal',
            default => 'Halal-Friendly',
        };
    }

    public function getIsBukaSekarangAttribute(): ?bool
    {
        if (!$this->jam_buka || !$this->jam_tutup) {
            return null;
        }

        $now = Carbon::now('Asia/Jakarta')->format('H:i:s');
        return $now >= $this->jam_buka && $now <= $this->jam_tutup;
    }

    public function getUrlFotoUtamaAttribute(): ?string
    {
        $path = $this->fotoUtama?->path_foto ?? $this->fotos->first()?->path_foto;
        return FotoDestinasi::resolveImageUrl($path);
    }
}