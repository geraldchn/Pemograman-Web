<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'address', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEKNISI = 'teknisi';
    public const ROLE_ADMIN_BENGKEL = 'admin_bengkel';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function laptops(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Laptop::class);
    }

    /**
     * Teknisi, technician, dan admin bengkel adalah peran yang sama (pengelola bengkel),
     * jadi saling dikenali apa pun nama yang dipakai di pengecekan.
     */
    public function hasRole(string ...$roles): bool
    {
        $roleUser = $this->role;

        if ($roleUser === 'teknisi' || $roleUser === 'technician') {
            $roleUser = 'admin_bengkel';
        }

        foreach ($roles as $roleDiminta) {
            if ($roleDiminta === 'teknisi' || $roleDiminta === 'technician') {
                $roleDiminta = 'admin_bengkel';
            }

            if ($roleUser === $roleDiminta) {
                return true;
            }
        }

        return false;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_TEKNISI, self::ROLE_ADMIN_BENGKEL => 'Technician',
            default => 'Customer',
        };
    }

    public function avatarUrl(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : asset('architectui/assets/images/avatars/1.jpg');
    }
}
