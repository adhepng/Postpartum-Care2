<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Professional;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProPanelController extends Controller
{
    private function professional(User $user): Professional
    {
        $professional = $user->professional;

        if (!$professional) {
            $professional = $user->professional()->create([
                'name' => $user->name,
                'specialization' => $user->specialization ?: 'Tenaga Profesional Perinatal',
                'fee_label' => 'Menyesuaikan',
                'fee_amount' => 0,
                'verified' => false,
                'availability' => Professional::defaultAvailability(),
            ]);
        }

        return $professional;
    }

    private function profileData(User $user, Professional $professional): array
    {
        return [
            'id' => $professional->id,
            'name' => $user->name,
            'email' => $user->email,
            'specialization' => $professional->specialization ?? '',
            'license' => $professional->license ?? '',
            'fee' => $professional->fee_label ?: 'Menyesuaikan',
            'feeAmount' => (int) $professional->fee_amount,
            'phone' => $user->phone ?? '',
            'bio' => $user->bio ?? '',
            'avatar' => $user->avatar ?? '',
            'verified' => (bool) $professional->verified,
        ];
    }

    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $professional = $this->professional($user);

        return response()->json($this->profileData($user, $professional));
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        $professional = $this->professional($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialization' => ['nullable', 'string', 'max:120'],
            'license' => ['nullable', 'string', 'max:80'],
            'fee' => ['nullable', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:200'],
            'avatar' => ['nullable', 'string'],
        ]);

        $name = trim($data['name']);
        $feeLabel = trim((string) ($data['fee'] ?? '')) ?: 'Menyesuaikan';
        $specialization = trim((string) ($data['specialization'] ?? '')) ?: null;

        $user->name = $name;
        $user->phone = trim((string) ($data['phone'] ?? '')) ?: null;
        $user->bio = trim((string) ($data['bio'] ?? '')) ?: null;
        $user->avatar = $data['avatar'] ?? '';
        $user->specialization = $specialization;
        $user->save();

        $professional->name = $name;
        $professional->specialization = $specialization;
        $professional->license = trim((string) ($data['license'] ?? '')) ?: null;
        $professional->fee_label = $feeLabel;
        $professional->fee_amount = Professional::parseRupiah($feeLabel);
        $professional->save();

        return response()->json([
            'message' => 'Profil tenaga medis berhasil diperbarui.',
            'profile' => $this->profileData($user->fresh(), $professional->fresh()),
            'user' => $user->fresh()->toClientArray(),
        ]);
    }

    public function availability(Request $request): JsonResponse
    {
        $user = $request->user();
        $professional = $this->professional($user);

        $days = Professional::normalizeAvailability($professional->availability);

        return response()->json(['days' => $days]);
    }

    public function updateAvailability(Request $request): JsonResponse
    {
        $user = $request->user();
        $professional = $this->professional($user);

        $data = $request->validate([
            'days' => ['required', 'array'],
            'days.*.day' => ['required', 'string', 'max:20'],
            'days.*.active' => ['required', 'boolean'],
            'days.*.slots' => ['nullable', 'array'],
            'days.*.slots.*' => ['nullable', 'string', 'max:10'],
        ]);

        $days = Professional::normalizeAvailability($data['days']);
        $professional->availability = $days;
        $professional->save();

        return response()->json([
            'message' => 'Ketersediaan berhasil diperbarui.',
            'days' => $days,
        ]);
    }

    public function consultations(Request $request): JsonResponse
    {
        $user = $request->user();
        $status = $request->query('status');

        $query = Consultation::with('user')
            ->where('pro_user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($status && $status !== 'Semua') {
            $query->where('status', $status);
        }

        $items = $query->get()
            ->map(fn (Consultation $consultation) => $consultation->toClientArray())
            ->values();

        return response()->json($items);
    }

    public function updateConsultationStatus(Request $request, Consultation $consultation): JsonResponse
    {
        $user = $request->user();

        if ($consultation->pro_user_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke permintaan ini.',
            ], 403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:Dikonfirmasi,Selesai,Dibatalkan'],
        ]);

        $target = $data['status'];

        if (in_array($consultation->status, ['Selesai', 'Dibatalkan'], true)) {
            return response()->json([
                'message' => 'Permintaan ini sudah selesai atau dibatalkan.',
            ], 422);
        }

        if ($target === 'Dikonfirmasi' && $consultation->status !== 'Menunggu') {
            return response()->json([
                'message' => 'Hanya permintaan berstatus Menunggu yang dapat dikonfirmasi.',
            ], 422);
        }

        if ($target === 'Selesai' && $consultation->status !== 'Dikonfirmasi') {
            return response()->json([
                'message' => 'Hanya sesi yang sudah dikonfirmasi yang dapat ditandai selesai.',
            ], 422);
        }

        $consultation->status = $target;
        $consultation->save();

        return response()->json([
            'message' => 'Status permintaan menjadi ' . $target . '.',
            'consultation' => $consultation->fresh()->toClientArray(),
        ]);
    }
}
