<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'penitipan_id',
        'metode_pembayaran',
        'total_biaya',
        'is_paid',
        'paid_at',
        'transaction_id',
        'virtual_account_number',
        'virtual_account_bank',
        'virtual_account_expiry',
    ];

    protected $casts = [
        'total_biaya' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
        'virtual_account_expiry' => 'datetime',
    ];

    public function penitipan()
    {
        return $this->belongsTo(Penitipan::class, 'penitipan_id');
    }
}
