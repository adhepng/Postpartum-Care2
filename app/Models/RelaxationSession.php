<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelaxationSession extends Model
{
    protected $fillable = [
        'title',
        'duration',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
        ];
    }

    public function toClientArray(): array
    {
        $description = $this->description ?: 'Sesi relaksasi terpandu untuk menenangkan pikiran.';

        return [
            'id' => $this->id,
            'title' => $this->title,
            'duration' => (int) $this->duration,
            'desc' => $description,
            'description' => $description,
        ];
    }
}
