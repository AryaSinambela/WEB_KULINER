<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItineraryKomentar extends Model
{
    protected $table = 'itinerary_komentar';
    protected $guarded = ['id'];

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class, 'itinerary_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
