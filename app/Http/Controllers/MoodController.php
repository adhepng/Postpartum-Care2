<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MoodController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $moods = $request->user()->moods()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->limit(500)
            ->get()
            ->map(fn (Mood $mood) => $mood->toClientArray())
            ->values();

        return response()->json($moods);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mood_key' => ['required', 'in:senang,netral,lelah,cemas,sedih'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['nullable', 'string', 'max:60'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $tags = collect($data['tags'] ?? [])
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->values()
            ->all();

        $note = trim((string) ($data['note'] ?? ''));

        $mood = $request->user()->moods()->create([
            'mood_key' => $data['mood_key'],
            'tags' => $tags,
            'note' => $note !== '' ? $note : null,
            'recorded_at' => now(),
        ]);

        return response()->json($mood->fresh()->toClientArray(), 201);
    }
}
