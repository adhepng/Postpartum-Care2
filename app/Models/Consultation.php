<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consultation extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'professional_id',
        'pro_user_id',
        'ibu_name',
        'pro_name',
        'pro_specialization',
        'date',
        'time',
        'media',
        'notes',
        'status',
        'fee_label',
        'fee_amount',
        'payment_method',
        'payment_detail',
        'payment_amount',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'fee_amount' => 'integer',
            'payment_amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function proUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pro_user_id');
    }

    public function toClientArray(): array
    {
        return [
            'id' => $this->id,
            'proKey' => (string) ($this->professional_id ?? ''),
            'proId' => $this->professional_id,
            'proName' => $this->pro_name,
            'proSpec' => $this->pro_specialization ?? '',
            'ibuName' => $this->ibu_name,
            'ibuEmail' => $this->user?->email ?? '',
            'date' => $this->date?->format('Y-m-d'),
            'time' => $this->time,
            'media' => $this->media,
            'notes' => $this->notes,
            'status' => $this->status,
            'fee' => $this->fee_label ?: 'Menyesuaikan',
            'feeAmount' => $this->fee_amount,
            'paymentMethod' => $this->payment_method,
            'paymentDetail' => $this->payment_detail,
            'paymentAmount' => $this->payment_amount,
            'paymentStatus' => $this->payment_status,
            'orderId' => $this->order_id,
            'paidAt' => $this->paid_at?->toIso8601String(),
            'createdAt' => $this->created_at?->toIso8601String(),
        ];
    }
}
