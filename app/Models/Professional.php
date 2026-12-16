<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Professional extends Model
{
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public const SLOTS = ['09:00', '10:00', '11:00', '14:00', '16:30', '19:30'];

    protected $fillable = [
        'user_id',
        'name',
        'specialization',
        'license',
        'fee_label',
        'fee_amount',
        'verified',
        'availability',
    ];

    protected function casts(): array
    {
        return [
            'verified' => 'boolean',
            'fee_amount' => 'integer',
            'availability' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<int, array{day: string, active: bool, slots: array<int, string>}>
     */
    public static function defaultAvailability(): array
    {
        return array_map(function (string $day, int $index) {
            return [
                'day' => $day,
                'active' => $index < 5,
                'slots' => $index < 5 ? ['09:00', '14:00'] : [],
            ];
        }, self::DAYS, array_keys(self::DAYS));
    }

    /**
     * Normalisasi array ketersediaan agar selalu 7 hari dengan urutan tetap.
     *
     * @param  mixed  $stored
     * @return array<int, array{day: string, active: bool, slots: array<int, string>}>
     */
    public static function normalizeAvailability($stored): array
    {
        $defaults = self::defaultAvailability();
        if (!is_array($stored) || count($stored) === 0) {
            return $defaults;
        }

        return array_map(function (array $day) use ($stored) {
            $found = collect($stored)->first(fn ($item) => is_array($item) && ($item['day'] ?? null) === $day['day']);
            if (!$found) {
                return $day;
            }

            $slots = array_values(array_filter((array) ($found['slots'] ?? []), 'is_string'));

            return [
                'day' => $day['day'],
                'active' => (bool) ($found['active'] ?? false),
                'slots' => $slots,
            ];
        }, $defaults);
    }

    public static function parseRupiah($value): int
    {
        return (int) preg_replace('/[^\d]/', '', (string) $value);
    }

    public function toAdminArray(): array
    {
        $feeLabel = $this->fee_label ?: 'Menyesuaikan';

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'spec' => $this->specialization ?? '',
            'specialization' => $this->specialization ?? '',
            'license' => $this->license ?? '',
            'fee' => $feeLabel,
            'feeLabel' => $feeLabel,
            'feeAmount' => $this->fee_amount,
            'verified' => (bool) $this->verified,
        ];
    }

    public function toDirectoryArray(): array
    {
        $feeLabel = $this->fee_label ?: 'Menyesuaikan';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'spec' => $this->specialization ?? '',
            'specialization' => $this->specialization ?? '',
            'license' => $this->license ?? '',
            'fee' => $feeLabel,
            'feeLabel' => $feeLabel,
            'feeAmount' => $this->fee_amount,
            'verified' => true,
            'avatar' => $this->relationLoaded('user') ? ($this->user?->avatar ?? '') : '',
        ];
    }
}
