<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiskusiTanya extends Model
{
    protected $table = 'diskusi_tanya';
    protected $guarded = ['id'];

    protected $casts = [
        'is_terjawab' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function jawabans()
    {
        return $this->hasMany(DiskusiJawaban::class, 'tanya_id')
            ->orderByDesc('is_terbaik')
            ->orderByDesc('votes_count')
            ->oldest();
    }
}
