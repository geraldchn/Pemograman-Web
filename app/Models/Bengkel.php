<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bengkel extends Model
{
    protected $table = 'bengkels';

    protected $fillable = [
        'nama',
        'alamat',
        'jam_buka',
        'kuota_harian',
        'is_open',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'bengkel_id');
    }
}