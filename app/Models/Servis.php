<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Servis extends Model
{
    protected $table = 'servis';

    protected $fillable = [
        'kode_servis',
        'nama_pelanggan',
        'jenis_layanan',
        'keluhan',
        'status',
    ];

    /** Admin melihat semua; user lain hanya servis dari booking laptop miliknya. */
    public function scopeUntuk($query, User $user)
    {
        return $query->when(! $user->hasRole('admin'), fn ($q) => $q->whereIn('kode_servis', ServiceBooking::query()
            ->whereHas('laptop', fn ($l) => $l->where('user_id', $user->id))
            ->get()
            ->map->code()));
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class, 'servis_id');
    }
}