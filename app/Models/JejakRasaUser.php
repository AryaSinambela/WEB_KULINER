<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JejakRasaUser extends Model
{
    protected $table = 'jejak_rasa_user';
    protected $guarded = ['id'];

    protected $casts = [
        'rating_pribadi' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hidanganPusaka()
    {
        return $this->belongsTo(HidanganPusaka::class, 'hidangan_pusaka_id');
    }
}
