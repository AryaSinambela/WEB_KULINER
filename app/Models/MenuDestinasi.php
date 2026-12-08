<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuDestinasi extends Model
{
    protected $table = 'menu_destinasi';
    protected $guarded = ['id'];
    public $timestamps = false;

    protected $casts = [
        'has_auto_cerita' => 'boolean',
    ];

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function kontributor()
    {
        return $this->belongsTo(User::class, 'kontributor_id');
    }

    public function hidanganPusaka()
    {
        return $this->belongsTo(HidanganPusaka::class, 'hidangan_pusaka_id');
    }

    public function ceritaBudaya()
    {
        return $this->hasOne(CeritaBudaya::class, 'menu_destinasi_id');
    }

    public function getUrlFotoAttribute(): ?string
    {
        return FotoDestinasi::resolveImageUrl($this->path_foto);
    }
}
