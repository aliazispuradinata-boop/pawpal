<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPenitipan extends Model
{
    protected $table = 'jadwal_penitipan';

    protected $fillable = [
        'penitipan_id',
        'tanggal_checkin',
        'tanggal_checkout',
        'durasi_hari',
    ];

    protected $casts = [
        'tanggal_checkin' => 'date',
        'tanggal_checkout' => 'date',
    ];

    public function penitipan()
    {
        return $this->belongsTo(Penitipan::class, 'penitipan_id');
    }
}
