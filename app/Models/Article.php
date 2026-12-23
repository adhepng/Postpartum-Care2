<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    public const CATEGORY_LABELS = [
        'Mental' => 'Kesehatan Mental',
        'Fisik' => 'Pemulihan Fisik',
        'Laktasi' => 'Menyusui & Bayi',
        'Nutrisi' => 'Perawatan Diri & Nutrisi',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'cat_label',
        'author',
        'read_time',
        'snippet',
        'content',
        'is_validated',
    ];

    protected function casts(): array
    {
        return [
            'is_validated' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function toClientArray(): array
    {
        $category = $this->category ?: 'Mental';
        $snippet = (string) $this->snippet;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $category,
            'catLabel' => $this->cat_label ?: (self::CATEGORY_LABELS[$category] ?? $category),
            'author' => $this->author,
            'readTime' => $this->read_time ?: '3 mnt baca',
            'snippet' => $snippet,
            'content' => $this->content ?: '<p>' . e($snippet) . '</p>',
            'status' => $this->is_validated ? 'Tervalidasi' : 'Draf',
            'createdAt' => $this->created_at?->toIso8601String(),
        ];
    }
}
