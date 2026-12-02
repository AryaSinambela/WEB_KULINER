<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasarOnan extends Model
{
    protected $table = 'pasar_onan';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }
}
