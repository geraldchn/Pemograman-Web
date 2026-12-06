<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'service_booking_id',
        'kode_referensi',
        'nama_pelanggan',
        'jumlah_tagihan',
        'metode_pembayaran',
        'status_pembayaran',
        'dibayar_pada',
    ];

    protected $casts = [
        'jumlah_tagihan' => 'decimal:2',
        'dibayar_pada' => 'datetime',
    ];

    public function serviceBooking(): BelongsTo
    {
        return $this->belongsTo(ServiceBooking::class, 'service_booking_id');
    }
}