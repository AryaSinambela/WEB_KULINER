<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanReaksi extends Model
{
    const UPDATED_AT = null;
    protected $table = 'ulasan_reaksi';
    protected $guarded = ['id'];

    public function ulasan()
    {
        return $this->belongsTo(Ulasan::class, 'ulasan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
