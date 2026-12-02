<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HidanganPusaka extends Model
{
    protected $table = 'hidangan_pusaka';
    protected $guarded = ['id'];

    protected $casts = [
        'level_andaliman' => 'integer',
        'kisaran_harga' => 'integer',
        'anatomi_rempah' => 'array',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMakanan::class, 'kategori_id');
    }

    public function menus()
    {
        return $this->hasMany(MenuDestinasi::class, 'hidangan_pusaka_id');
    }

    public function jejakUsers()
    {
        return $this->hasMany(JejakRasaUser::class, 'hidangan_pusaka_id');
    }

    public function getUrlFotoAttribute(): ?string
    {
        return FotoDestinasi::resolveImageUrl($this->foto);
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

    public function getLabelAndalimanAttribute(): string
    {
        return match ((int) $this->level_andaliman) {
            3 => 'Getar Andaliman Kuat',
            2 => 'Getar Andaliman Sedang',
            default => 'Lembut / Tanpa Getar',
        };
    }
}
