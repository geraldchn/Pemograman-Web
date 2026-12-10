<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;

#[Fillable([
    'user_id',
    'nama',
    'alamat',
    'telepon',
    'link_maps',
    'foto',
    'jam_buka',
    'jam_tutup',
    'kuota_harian',
    'is_open',
])]
class Bengkel extends Model
{
    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'kuota_harian' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'bengkel_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ServiceBooking::class, 'bengkel_id');
    }

    public function fotoUrl(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }

        return asset('images/logo/favicon.png');
    }

    /**
     * Mengecek apakah bengkel sudah memiliki riwayat booking (untuk syarat hapus).
     */
    public function hasBookings(): bool
    {
        if (Schema::hasTable('service_bookings') && Schema::hasColumn('service_bookings', 'bengkel_id')) {
            return DB::table('service_bookings')->where('bengkel_id', $this->id)->exists();
        }

        return false;
    }

    /** Jumlah booking (selain yang batal) pada tanggal tertentu. */
    public function kuotaTerpakai(string $tanggal, ?int $kecualiBookingId = null): int
    {
        return $this->bookings()
            ->whereDate('scheduled_at', $tanggal)
            ->where('status', '!=', 'cancelled')
            ->when($kecualiBookingId, fn ($q) => $q->where('id', '!=', $kecualiBookingId))
            ->count();
    }

    public function kuotaTerpakaiHariIni(): int
    {
        return $this->kuotaTerpakai(now()->toDateString());
    }

    public function sisaKuotaHariIni(): int
    {
        return max(0, $this->kuota_harian - $this->kuotaTerpakaiHariIni());
    }

    public function penilaians()
    {
        $bookingIds = ServiceBooking::query()
            ->where('bengkel_id', $this->id)
            ->pluck('id');

        $servisCodes = ServiceBooking::query()
            ->where('bengkel_id', $this->id)
            ->get()
            ->map->code();

        $servisIds = Servis::query()
            ->whereIn('kode_servis', $servisCodes)
            ->pluck('id');

        return Penilaian::query()
            ->with(['serviceBooking.user', 'servis'])
            ->where(function ($query) use ($bookingIds, $servisIds) {
                $query->whereIn('service_booking_id', $bookingIds)
                    ->orWhereIn('servis_id', $servisIds);
            })
            ->latest();
    }
}
