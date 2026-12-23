<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Professional;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'ibu') {
            return response()->json([
                'message' => 'Hanya akun ibu yang dapat membuat permintaan sesi.',
            ], 403);
        }

        $data = $request->validate([
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'string', 'max:30'],
            'media' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'payment_detail' => ['nullable', 'string', 'max:160'],
            'order_id' => ['nullable', 'string', 'max:40'],
        ]);

        $professional = Professional::with('user')->find($data['professional_id']);

        if (!$professional->verified) {
            return response()->json([
                'message' => 'Tenaga profesional ini belum terverifikasi.',
            ], 422);
        }

        $orderId = $this->resolveOrderId($data['order_id'] ?? null);
        $feeLabel = $professional->fee_label ?: 'Menyesuaikan';
        $feeAmount = (int) $professional->fee_amount;

        $consultation = Consultation::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'professional_id' => $professional->id,
            'pro_user_id' => $professional->user_id,
            'ibu_name' => $user->name,
            'pro_name' => $professional->name,
            'pro_specialization' => $professional->specialization,
            'date' => $data['date'],
            'time' => $data['time'],
            'media' => $data['media'] ?? 'Google Meet (Panggilan Video)',
            'notes' => trim((string) ($data['notes'] ?? '')) ?: 'Tidak ada catatan tambahan.',
            'status' => 'Menunggu',
            'fee_label' => $feeLabel,
            'fee_amount' => $feeAmount,
            'payment_method' => $data['payment_method'] ?? 'Transfer Bank BCA',
            'payment_detail' => $data['payment_detail'] ?? null,
            'payment_amount' => $feeAmount,
            'payment_status' => 'Menunggu Verifikasi',
            'paid_at' => null,
        ]);

        return response()->json($consultation->fresh()->toClientArray(), 201);
    }

    public function latest(Request $request): JsonResponse
    {
        $consultation = $request->user()->consultations()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        return response()->json($consultation?->toClientArray());
    }

    private function resolveOrderId(?string $requested): string
    {
        $pattern = '/^PC-\d{8}-\d{4}$/';

        if ($requested && preg_match($pattern, $requested) && !Consultation::where('order_id', $requested)->exists()) {
            return $requested;
        }

        do {
            $candidate = 'PC-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        } while (Consultation::where('order_id', $candidate)->exists());

        return $candidate;
    }
}
