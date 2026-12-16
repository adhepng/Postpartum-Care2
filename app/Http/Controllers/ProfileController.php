<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'avatar' => ['nullable', 'string'],
            'bio' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'phase_day' => ['nullable', 'integer', 'min:0', 'max:365'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $user->name = trim($data['name']);
        $user->avatar = $data['avatar'] ?? '';
        $user->bio = isset($data['bio']) ? trim($data['bio']) : null;
        $user->phone = isset($data['phone']) ? trim($data['phone']) : null;

        if ($user->role !== 'admin') {
            $user->phase_day = $data['phase_day'] ?? null;
            $user->birth_date = $data['birth_date'] ?? null;
        }

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user' => $user->fresh()->toClientArray(),
        ]);
    }
}
