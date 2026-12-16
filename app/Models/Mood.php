<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mood extends Model
{
    public const KEYS = ['senang', 'netral', 'lelah', 'cemas', 'sedih'];

    public const LABELS = [
        'senang' => 'Senang / Tenang',
        'netral' => 'Cukup Netral',
        'lelah' => 'Lelah / Kewalahan',
        'cemas' => 'Cemas / Khawatir',
        'sedih' => 'Sedih / Rapuh',
    ];

    public const COLORS = [
        'senang' => '#FBD9E5',
        'netral' => '#FBF4EB',
        'lelah' => '#F3CC97',
        'cemas' => '#F7C5D7',
        'sedih' => '#C43670',
    ];

    public const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public const DAY_NAMES = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    protected $fillable = [
        'user_id',
        'mood_key',
        'tags',
        'note',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'recorded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dateLabel(): string
    {
        $date = $this->recorded_at;
        $stamp = $date->format('j') . ' ' . self::MONTHS_SHORT[(int) $date->format('n') - 1];

        if ($date->isToday()) {
            return 'Hari ini, ' . $stamp;
        }

        if ($date->isYesterday()) {
            return 'Kemarin, ' . $stamp;
        }

        return self::DAY_NAMES[(int) $date->format('w')] . ', ' . $stamp;
    }

    public function toClientArray(): array
    {
        return [
            'id' => $this->id,
            'date' => $this->dateLabel(),
            'time' => $this->recorded_at->format('H:i') . ' WIB',
            'moodKey' => $this->mood_key,
            'tags' => implode(', ', $this->tags ?? []),
            'note' => $this->note ?: 'Tidak ada catatan tambahan.',
            'color' => self::COLORS[$this->mood_key] ?? '#C43670',
            'dayStamp' => $this->recorded_at->format('Y-m-d'),
        ];
    }
}
