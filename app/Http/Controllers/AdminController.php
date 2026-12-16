<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Mood;
use App\Models\Professional;
use App\Models\RelaxationSession;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

    public function storeArticle(Request $request): JsonResponse
    {
        $data = $this->validateArticle($request);
        $article = Article::create($this->articleAttributes($data));

        return response()->json($article->fresh()->toClientArray(), 201);
    }

    public function updateArticle(Request $request, Article $article): JsonResponse
    {
        $data = $this->validateArticle($request);
        $attributes = $this->articleAttributes($data);

        if (!array_key_exists('content', $data) || trim((string) $data['content']) === '') {
            unset($attributes['content']);
        }

        $article->update($attributes);

        return response()->json($article->fresh()->toClientArray());
    }

    public function destroyArticle(Article $article): JsonResponse
    {
        $article->delete();

        return response()->json(['message' => 'Artikel berhasil dihapus.']);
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

    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'in:Mental,Fisik,Laktasi,Nutrisi'],
            'author' => ['required', 'string', 'max:120'],
            'read_time' => ['nullable', 'string', 'max:30'],
            'snippet' => ['required', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'in:Tervalidasi,Draf'],
            'is_validated' => ['nullable', 'boolean'],
        ]);
    }

    private function articleAttributes(array $data): array
    {
        $category = $data['category'];
        $isValidated = array_key_exists('status', $data) && $data['status'] !== null
            ? $data['status'] === 'Tervalidasi'
            : (bool) ($data['is_validated'] ?? true);

        $snippet = trim($data['snippet']);
        $content = trim((string) ($data['content'] ?? '')) ?: '<p>' . e($snippet) . '</p>';

        return [
            'title' => trim($data['title']),
            'category' => $category,
            'cat_label' => Article::CATEGORY_LABELS[$category] ?? $category,
            'author' => trim($data['author']),
            'read_time' => trim((string) ($data['read_time'] ?? '')) ?: '3 mnt baca',
            'snippet' => $snippet,
            'content' => $content,
            'is_validated' => $isValidated,
        ];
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
