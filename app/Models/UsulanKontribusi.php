<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsulanKontribusi extends Model
{
    protected $table = 'usulan_kontribusi';
    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
        'jumlah_dukungan' => 'integer',
        'ditinjau_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function peninjau()
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function hidanganPusaka()
    {
        return $this->belongsTo(HidanganPusaka::class, 'hidangan_pusaka_id');
    }

    public function dukungans()
    {
        return $this->hasMany(DukunganKontribusi::class, 'usulan_id');
    }

    public function getLabelJenisAttribute(): string
    {
        return match ($this->jenis) {
            'tambah_kedai' => 'Usulan Kedai Baru',
            'tambah_menu' => 'Penambahan Menu Makanan',
            'sunting_kedai' => 'Sunting Info Kedai (Wiki-Edit)',
            'lengkapi_cerita' => 'Pelengkap Cerita & Istilah Adat',
            'nominasi_otentik' => 'Nominasi Label Otentik Batak',
            default => 'Kontribusi Komunitas',
        };
    }
}
