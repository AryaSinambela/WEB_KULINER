<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    const UPDATED_AT = null;
    protected $table = 'ulasan';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class);
    }

    public function fotos()
    {
        return $this->hasMany(FotoUlasan::class, 'ulasan_id');
    }

    public function balasans()
    {
        return $this->hasMany(UlasanBalasan::class, 'ulasan_id')->oldest();
    }

    public function reaksis()
    {
        return $this->hasMany(UlasanReaksi::class, 'ulasan_id');
    }
}