<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DukunganKontribusi extends Model
{
    const UPDATED_AT = null;
    protected $table = 'dukungan_kontribusi';
    protected $guarded = ['id'];

    public function usulan()
    {
        return $this->belongsTo(UsulanKontribusi::class, 'usulan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
