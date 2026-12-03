<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'bengkel_id',
        'nama_layanan',
        'kategori',
        'deskripsi',
        'estimasi_waktu',
        'harga',
    ];

    public function bengkel(): BelongsTo
    {
        return $this->belongsTo(Bengkel::class, 'bengkel_id');
    }
}