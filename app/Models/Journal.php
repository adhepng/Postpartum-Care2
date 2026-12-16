<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Journal extends Model
{
    public const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'tags',
        'audio_path',
        'audio_duration',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'audio_duration' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function formatDuration(int $seconds): string
    {
        $seconds = max(0, $seconds);

        return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
    }

    public function toClientArray(): array
    {
        $created = $this->created_at;
        $date = $created->format('j') . ' ' . self::MONTHS_SHORT[(int) $created->format('n') - 1] . ' ' . $created->format('Y');
        if ($created->isToday()) {
            $date .= ' (Hari ini)';
        }

        $body = trim((string) $this->body);
        $hasAudio = !empty($this->audio_path);
        $duration = (int) ($this->audio_duration ?? 0);

        if ($body !== '') {
            $snippet = mb_strlen($body) > 100 ? mb_substr($body, 0, 97) . '...' : $body;
        } else {
            $snippet = $hasAudio ? 'Catatan suara ' . self::formatDuration($duration) : '';
        }

        return [
            'id' => $this->id,
            'createdAt' => $created->getTimestamp() * 1000,
            'date' => $date,
            'title' => $this->title,
            'tags' => $this->tags ?? [],
            'snippet' => $snippet,
            'full' => $body,
            'audioUrl' => $hasAudio ? '/uploads/journals/' . $this->audio_path : null,
            'audioDuration' => $duration,
        ];
    }
}
