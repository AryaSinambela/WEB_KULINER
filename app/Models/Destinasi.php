<?php

namespace App\Models;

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
    ];

    protected $casts = [
        'is_otentik_batak' => 'boolean',
        'diverifikasi_pada' => 'datetime',
    ];

    public function pemilik()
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

    public function statistik()
    {
        return $this->hasMany(StatistikKunjungan::class, 'destinasi_id');
    }

    // Accessor Dual Rating System (Wisatawan vs Lokal)
    public function getRatingWisatawanAttribute()
    {
        return round($this->ulasans()->where('tipe_penilai', 'wisatawan')->avg('rating_umum') ?? 0, 1);
    }

    public function getRatingLokalAttribute()
    {
        return round($this->ulasans()->where('tipe_penilai', 'lokal')->avg('rating_umum') ?? 0, 1);
    }

    // Accessor Multi-Kriteria Rating (Rasa, Nilai/Harga, Keotentikan)
    public function getRatingRasaAttribute()
    {
        return round($this->ulasans()->avg('rating_rasa') ?? 0, 1);
    }

    public function getRatingHargaAttribute()
    {
        return round($this->ulasans()->avg('rating_harga') ?? 0, 1);
    }

    public function getRatingKeotentikanAttribute()
    {
        return round($this->ulasans()->avg('rating_keotentikan') ?? 0, 1);
    }

    // Status & Badge Halal
    public function getLabelHalalAttribute(): string
    {
        return match ($this->status_halal) {
            'halal' => '100% Halal / Muslim Friendly',
            'non_halal' => 'Non-Halal (Menu Tradisi)',
            default => 'Halal-Friendly (Bebas Babi/Lard)',
        };
    }

    public function getBadgeHalalClassAttribute(): string
    {
        return match ($this->status_halal) {
            'halal' => 'bg-success text-white',
            'non_halal' => 'bg-danger text-white',
            default => 'bg-info text-dark',
        };
    }

    public function getBadgeHalalShortAttribute(): string
    {
        return match ($this->status_halal) {
            'halal' => 'Halal',
            'non_halal' => 'Non-Halal',
            default => 'Halal-Friendly',
        };
    }

    public function getUrlFotoUtamaAttribute(): string
    {
        $path = $this->fotoUtama?->path_foto ?? $this->fotos->first()?->path_foto;
        return FotoDestinasi::resolveImageUrl($path, 'images/default/placeholder-toko.svg');
    }
}