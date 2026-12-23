<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_LABELS = [
        'ibu' => 'Ibu Pascasalin',
        'pro' => 'Tenaga Medis',
        'admin' => 'Admin',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'phone',
        'birth_date',
        'delivery_date',
        'phase_day',
        'specialization',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'delivery_date' => 'date',
            'phase_day' => 'integer',
        ];
    }

    public function professional(): HasOne
    {
        return $this->hasOne(Professional::class);
    }

    public function moods(): HasMany
    {
        return $this->hasMany(Mood::class);
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->role] ?? ucfirst((string) $this->role);
    }

    public function dashboardPath(): string
    {
        return match ($this->role) {
            'admin' => '/admin',
            'pro' => '/tenaga-medis',
            default => '/beranda',
        };
    }

    /**
     * Bentuk data user yang dipakai oleh frontend (camelCase, sama seperti localStorage lama).
     *
     * @return array<string, mixed>
     */
    public function toClientArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'roleLabel' => $this->roleLabel(),
            'avatar' => $this->avatar ?? '',
            'bio' => $this->bio ?? '',
            'phone' => $this->phone ?? '',
            'birthDate' => $this->birth_date?->format('Y-m-d') ?? '',
            'deliveryDate' => $this->delivery_date?->format('Y-m-d') ?? '',
            'phaseDay' => $this->phase_day,
            'specialization' => $this->specialization ?? '',
        ];
    }
}
