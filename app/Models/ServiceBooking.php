<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'laptop_id',
    'bengkel_id',
    'workshop_name',
    'service_name',
    'service_method',
    'scheduled_at',
    'issue',
    'status',
    'total_cost',
    'created_at',
    'updated_at',
])]
class ServiceBooking extends Model
{
    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function laptop(): BelongsTo
    {
        return $this->belongsTo(Laptop::class);
    }

    public function bengkel(): BelongsTo
    {
        return $this->belongsTo(Bengkel::class);
    }

    /**
     * Samakan kolom status (modul Booking) dengan progres terakhir (modul Tracking),
     * lalu siapkan data servis untuk modul Penilaian jika servis sudah selesai.
     */
    public function syncStatus(): void
    {
        $current = $this->latestUpdate()->first()?->status ?? ServiceStatus::Booked;

        $this->update(['status' => match ($current) {
            ServiceStatus::Booked, ServiceStatus::Received => 'received',
            ServiceStatus::Diagnosing => 'diagnosing',
            ServiceStatus::WaitingParts, ServiceStatus::Repairing,
            ServiceStatus::Testing, ServiceStatus::ReadyForPickup => 'repairing',
            ServiceStatus::Completed => 'completed',
            ServiceStatus::Cancelled => 'cancelled',
        }]);

        if ($current === ServiceStatus::Completed) {
            Servis::updateOrCreate(['kode_servis' => $this->code()], [
                'nama_pelanggan' => $this->laptop->owner->name,
                'jenis_layanan' => $this->service_name ?: 'Servis laptop',
                'keluhan' => $this->issue,
                'status' => 'selesai',
            ]);
        } else {
            Servis::where('kode_servis', $this->code())->update(['status' => 'diproses']);
        }
    }

    /** Oldest first (chronological). */
    public function updates(): HasMany
    {
        return $this->hasMany(ServiceUpdate::class)->orderBy('id');
    }

    public function latestUpdate(): HasOne
    {
        return $this->hasOne(ServiceUpdate::class)->latestOfMany();
    }

    public function currentStatus(): ServiceStatus
    {
        return $this->latestUpdate?->status ?? ServiceStatus::Booked;
    }

    public function code(): string
    {
        return 'TC-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
