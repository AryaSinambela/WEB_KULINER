<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanBalasan extends Model
{
    protected $table = 'ulasan_balasan';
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
