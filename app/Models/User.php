<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'nomor_telepon',
        'role',
        'tipe_penilai',
        'is_aktif',
        'poin_kontribusi',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_aktif' => 'boolean',
            'poin_kontribusi' => 'integer',
        ];
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class, 'user_id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class, 'user_id');
    }

    public function usulanKontribusi()
    {
        return $this->hasMany(UsulanKontribusi::class, 'user_id');
    }

    public function jejakRasa()
    {
        return $this->hasMany(JejakRasaUser::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenjagaRasa(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $poin = (int) ($this->poin_kontribusi ?? 0);
        return $poin >= 3 || ($this->tipe_penilai === 'lokal' && $poin >= 1);
    }

    public function getLabelPangkatAttribute(): string
    {
        if ($this->isAdmin()) {
            return 'Admin / Moderator';
        }

        return $this->isPenjagaRasa() ? 'Kontributor Aktif' : 'Penjelajah Rasa';
    }
}