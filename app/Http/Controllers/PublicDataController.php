<?php

namespace App\Http\Controllers;

use App\Models\Professional;
use App\Models\RelaxationSession;
use Illuminate\Http\JsonResponse;

class PublicDataController extends Controller
{
    public function sessions(): JsonResponse
    {
        $sessions = RelaxationSession::orderBy('id')
            ->get()
            ->map(fn (RelaxationSession $session) => $session->toClientArray())
            ->values();

        return response()->json($sessions);
    }

    public function professionals(): JsonResponse
    {
        $professionals = Professional::with('user')
            ->where('verified', true)
            ->orderBy('id')
            ->get()
            ->map(fn (Professional $professional) => $professional->toDirectoryArray())
            ->values();

        return response()->json($professionals);
    }
}
