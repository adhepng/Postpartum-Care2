<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class JournalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $journals = $request->user()->journals()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Journal $journal) => $journal->toClientArray())
            ->values();

        return response()->json($journals);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'body' => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['nullable', 'string', 'max:60'],
            'audio' => ['nullable', 'file', 'max:20480'],
            'audio_duration' => ['nullable', 'integer', 'min:0', 'max:7200'],
        ]);

        $body = trim((string) ($data['body'] ?? ''));
        $file = $request->file('audio');

        if ($body === '' && !$file) {
            return response()->json([
                'message' => 'Isi catatan atau rekam voice note terlebih dahulu.',
            ], 422);
        }

        $audioPath = null;
        if ($file) {
            $mime = strtolower((string) $file->getMimeType());
            $isAudio = str_starts_with($mime, 'audio/') || in_array($mime, ['video/webm', 'video/ogg'], true);

            if (!$isAudio) {
                return response()->json([
                    'message' => 'Format audio tidak didukung.',
                ], 422);
            }

            $ext = match (true) {
                str_contains($mime, 'webm') => 'webm',
                str_contains($mime, 'ogg') => 'ogg',
                str_contains($mime, 'mp4') || str_contains($mime, 'm4a') => 'm4a',
                str_contains($mime, 'mpeg') => 'mp3',
                str_contains($mime, 'wav') => 'wav',
                default => strtolower($file->getClientOriginalExtension() ?: 'webm'),
            };

            $dir = public_path('uploads/journals');
            File::ensureDirectoryExists($dir);

            $filename = $request->user()->id . '_' . time() . '_' . Str::lower(Str::random(10)) . '.' . $ext;
            $file->move($dir, $filename);
            $audioPath = $filename;
        }

        $tags = collect($data['tags'] ?? [])
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->values()
            ->all();

        $dateLabel = now()->format('j') . ' ' . Journal::MONTHS_SHORT[(int) now()->format('n') - 1] . ' ' . now()->format('Y');
        $title = trim((string) ($data['title'] ?? ''));

        if ($title === '') {
            $title = $file
                ? 'Catatan Suara ' . $dateLabel
                : 'Catatan ' . $dateLabel;
        }

        $journal = $request->user()->journals()->create([
            'title' => $title,
            'body' => $body !== '' ? $body : null,
            'tags' => $tags,
            'audio_path' => $audioPath,
            'audio_duration' => $file ? (int) ($data['audio_duration'] ?? 0) : null,
        ]);

        return response()->json($journal->fresh()->toClientArray(), 201);
    }

    public function destroy(Request $request, Journal $journal): JsonResponse
    {
        if ($journal->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Anda tidak dapat menghapus catatan ini.'], 403);
        }

        if ($journal->audio_path) {
            $path = public_path('uploads/journals/' . $journal->audio_path);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $journal->delete();

        return response()->json([
            'message' => 'Catatan jurnal telah dihapus.',
        ]);
    }
}
