<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiskusiJawaban extends Model
{
    protected $table = 'diskusi_jawaban';
    protected $guarded = ['id'];

    protected $casts = [
        'is_terbaik' => 'boolean',
        'votes_count' => 'integer',
    ];

    public function tanya()
    {
        return $this->belongsTo(DiskusiTanya::class, 'tanya_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
