<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CeritaKomunitas extends Model
{
    protected $table = 'cerita_komunitas';
    protected $guarded = ['id'];

    protected $casts = [
        'suka_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function hidanganPusaka()
    {
        return $this->belongsTo(HidanganPusaka::class, 'hidangan_pusaka_id');
    }
}
