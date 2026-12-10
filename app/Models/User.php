<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_WISATAWAN = 'wisatawan';
    public const ROLE_MITRA = 'mitra';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isMitra(): bool
    {
        return $this->role === self::ROLE_MITRA;
    }

    public function isWisatawan(): bool
    {
        return $this->role === self::ROLE_WISATAWAN;
    }

    // Halaman awal setelah login, sesuai peran.
    public function homeRoute(): string
    {
        return $this->isMitra() ? 'mitra.dashboard' : 'dashboard';
    }

    // Data usaha mitra (hanya untuk user dengan role mitra).
    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    // Satu user punya banyak pesanan.
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? Storage::url($this->avatar) : null;
    }

    // Inisial nama untuk avatar default, contoh: "Budi Santoso" => "BS".
    public function initials(): string
    {
        return collect(explode(' ', trim($this->name)))->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
    }
}
