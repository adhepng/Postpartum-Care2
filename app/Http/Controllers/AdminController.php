<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Consultation;
use App\Models\Mood;
use App\Models\Professional;
use App\Models\RelaxationSession;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ------------------------------------------------------------
    // Overview
    // ------------------------------------------------------------
    public function overview(): JsonResponse
    {
        $mothers = User::where('role', 'ibu')->count();
        $validatedArticles = Article::where('is_validated', true)->count();
        $sessionsCount = RelaxationSession::count();
        $professionalsCount = Professional::count();

        $counts = Mood::selectRaw('mood_key, count(*) as total')
            ->groupBy('mood_key')
            ->pluck('total', 'mood_key');

        $totalMoods = (int) $counts->sum();
        $distribution = [];
        foreach (Mood::LABELS as $key => $label) {
            $count = (int) ($counts[$key] ?? 0);
            $distribution[] = [
                'key' => $key,
                'label' => $label,
                'percent' => $totalMoods > 0 ? (int) round($count / $totalMoods * 100) : 0,
            ];
        }

        return response()->json([
            'mothers' => $mothers,
            'validatedArticles' => $validatedArticles,
            'sessions' => $sessionsCount,
            'professionals' => $professionalsCount,
            'moodDistribution' => $distribution,
        ]);
    }

    // ------------------------------------------------------------
    // Articles
    // ------------------------------------------------------------
    public function articles(): JsonResponse
    {
        $articles = Article::orderByDesc('created_at')->orderByDesc('id')->get()
            ->map(fn (Article $article) => $article->toClientArray())
            ->values();

        return response()->json($articles);
    }

    public function toggleArticleValidation(Article $article): JsonResponse
    {
        $article->is_validated = !$article->is_validated;
        $article->save();

        return response()->json([
            'message' => $article->is_validated
                ? 'Artikel ditandai tervalidasi.'
                : 'Artikel dikembalikan ke draf.',
            'article' => $article->fresh()->toClientArray(),
        ]);
    }

    // ------------------------------------------------------------
    // Mothers
    // ------------------------------------------------------------
    public function mothers(): JsonResponse
    {
        $mothers = User::where('role', 'ibu')
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (User $user) => $user->toClientArray())
            ->values();

        return response()->json($mothers);
    }

    public function updateMother(Request $request, User $user): JsonResponse
    {
        if ($user->role !== 'ibu') {
            return response()->json([
                'message' => 'Hanya data akun ibu yang dapat diperbarui dari menu ini.',
            ], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'delivery_date' => ['nullable', 'date', 'before_or_equal:today'],
            'phase_day' => ['nullable', 'integer', 'min:0', 'max:365'],
            'bio' => ['nullable', 'string', 'max:160'],
        ]);

        $user->name = trim($data['name']);
        $user->email = strtolower(trim($data['email']));
        $user->phone = trim((string) ($data['phone'] ?? '')) ?: null;
        $user->birth_date = $data['birth_date'] ?? null;
        $user->delivery_date = $data['delivery_date'] ?? null;
        $user->phase_day = array_key_exists('phase_day', $data) && $data['phase_day'] !== null
            ? (int) $data['phase_day']
            : null;
        $user->bio = trim((string) ($data['bio'] ?? '')) ?: null;
        $user->save();

        return response()->json([
            'message' => 'Data ibu berhasil diperbarui.',
            'user' => $user->fresh()->toClientArray(),
        ]);
    }

    // ------------------------------------------------------------
    // Payment verification
    // ------------------------------------------------------------
    public function payments(): JsonResponse
    {
        $payments = Consultation::with('user')
            ->orderByRaw("CASE WHEN payment_status = 'Dibayar' THEN 1 ELSE 0 END")
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Consultation $consultation) => $consultation->toClientArray())
            ->values();

        return response()->json($payments);
    }

    public function togglePaymentVerification(Consultation $consultation): JsonResponse
    {
        $verified = $consultation->payment_status === 'Dibayar';

        if ($verified) {
            $consultation->payment_status = 'Menunggu Verifikasi';
            $consultation->paid_at = null;
        } else {
            $consultation->payment_status = 'Dibayar';
            $consultation->paid_at = now();
        }

        $consultation->save();

        return response()->json([
            'message' => $verified
                ? 'Verifikasi pembayaran dibatalkan.'
                : 'Pembayaran berhasil diverifikasi.',
            'payment' => $consultation->fresh()->load('user')->toClientArray(),
        ]);
    }

    // ------------------------------------------------------------
    // Relaxation sessions
    // ------------------------------------------------------------
    public function sessions(): JsonResponse
    {
        $sessions = RelaxationSession::orderBy('id')->get()
            ->map(fn (RelaxationSession $session) => $session->toClientArray())
            ->values();

        return response()->json($sessions);
    }

    public function storeSession(Request $request): JsonResponse
    {
        $data = $this->validateSession($request);
        $session = RelaxationSession::create($data);

        return response()->json($session->fresh()->toClientArray(), 201);
    }

    public function updateSession(Request $request, RelaxationSession $session): JsonResponse
    {
        $data = $this->validateSession($request);
        $session->update($data);

        return response()->json($session->fresh()->toClientArray());
    }

    public function destroySession(RelaxationSession $session): JsonResponse
    {
        $session->delete();

        return response()->json(['message' => 'Sesi relaksasi berhasil dihapus.']);
    }

    private function validateSession(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'duration' => ['nullable', 'integer', 'min:1', 'max:60'],
            'desc' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        return [
            'title' => trim($data['title']),
            'duration' => (int) ($data['duration'] ?? 3),
            'description' => trim((string) ($data['desc'] ?? $data['description'] ?? ''))
                ?: 'Sesi relaksasi terpandu untuk menenangkan pikiran.',
        ];
    }

    // ------------------------------------------------------------
    // Reminders
    // ------------------------------------------------------------
    public function reminders(): JsonResponse
    {
        $reminders = Reminder::orderBy('id')->get()
            ->map(fn (Reminder $reminder) => $reminder->toClientArray())
            ->values();

        return response()->json($reminders);
    }

    public function storeReminder(Request $request): JsonResponse
    {
        $data = $this->validateReminder($request);
        $reminder = Reminder::create($data);

        return response()->json($reminder->fresh()->toClientArray(), 201);
    }

    public function updateReminder(Request $request, Reminder $reminder): JsonResponse
    {
        $data = $this->validateReminder($request);
        $reminder->update($data);

        return response()->json($reminder->fresh()->toClientArray());
    }

    public function destroyReminder(Reminder $reminder): JsonResponse
    {
        $reminder->delete();

        return response()->json(['message' => 'Pengingat berhasil dihapus.']);
    }

    private function validateReminder(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'time' => ['required', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'active' => ['nullable', 'boolean'],
        ]);

        return [
            'title' => trim($data['title']),
            'time' => $data['time'],
            'active' => (bool) ($data['active'] ?? true),
        ];
    }

    // ------------------------------------------------------------
    // Professionals
    // ------------------------------------------------------------
    public function professionals(): JsonResponse
    {
        $professionals = Professional::orderBy('id')->get()
            ->map(fn (Professional $professional) => $professional->toAdminArray())
            ->values();

        return response()->json($professionals);
    }

    public function storeProfessional(Request $request): JsonResponse
    {
        $data = $this->validateProfessional($request);
        $professional = Professional::create($this->professionalAttributes($data));

        return response()->json($professional->fresh()->toAdminArray(), 201);
    }

    public function updateProfessional(Request $request, Professional $professional): JsonResponse
    {
        $data = $this->validateProfessional($request);
        $professional->update($this->professionalAttributes($data));

        if ($professional->user_id && $professional->user) {
            $professional->user->name = $professional->name;
            $professional->user->specialization = $professional->specialization;
            $professional->user->save();
        }

        return response()->json($professional->fresh()->toAdminArray());
    }

    public function destroyProfessional(Professional $professional): JsonResponse
    {
        $professional->delete();

        return response()->json(['message' => 'Mitra profesional berhasil dihapus.']);
    }

    public function toggleProfessionalVerification(Professional $professional): JsonResponse
    {
        $professional->verified = !$professional->verified;
        $professional->save();

        return response()->json([
            'message' => $professional->verified
                ? 'Mitra profesional terverifikasi.'
                : 'Verifikasi mitra dibatalkan.',
            'professional' => $professional->fresh()->toAdminArray(),
        ]);
    }

    private function validateProfessional(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'spec' => ['nullable', 'string', 'max:150'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'license' => ['nullable', 'string', 'max:100'],
            'fee' => ['nullable', 'string', 'max:60'],
            'verified' => ['nullable', 'boolean'],
        ]);
    }

    private function professionalAttributes(array $data): array
    {
        $spec = trim((string) ($data['spec'] ?? $data['specialization'] ?? ''));
        if ($spec === '') {
            abort(response()->json(['message' => 'Spesialisasi mitra wajib diisi.', 'errors' => ['spec' => ['Spesialisasi mitra wajib diisi.']]], 422));
        }

        $feeLabel = trim((string) ($data['fee'] ?? '')) ?: 'Menyesuaikan';

        return [
            'name' => trim($data['name']),
            'specialization' => $spec,
            'license' => trim((string) ($data['license'] ?? '')) ?: 'Belum terdaftar',
            'fee_label' => $feeLabel,
            'fee_amount' => Professional::parseRupiah($feeLabel),
            'verified' => (bool) ($data['verified'] ?? true),
        ];
    }
}
