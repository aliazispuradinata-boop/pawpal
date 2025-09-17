<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penitipan extends Model
{
    protected $table = 'penitipan';
    protected $fillable = [
        'user_id',
        'nama_pemilik',
        'telepon_pemilik',
        'email_pemilik',
        'alamat_pemilik',
        'foto_pemilik',
        'ras_kucing',
        'nama_kucing',
        'usia_kucing',
        'berat_kucing',
        'gender_kucing',
        'foto_kucing',
        'status_penitipan',
        'status',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jadwalPenitipan()
    {
        return $this->hasOne(JadwalPenitipan::class, 'penitipan_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'penitipan_id');
    }
}
