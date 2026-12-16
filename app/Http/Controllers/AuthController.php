<?php

namespace App\Http\Controllers;

use App\Models\Professional;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLanding(): View
    {
        return view('landing');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardPath());
        }

        return view('login');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardPath());
        }

        return view('register');
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
            'role' => ['nullable', 'in:ibu,pro,admin'],
        ]);

        $email = strtolower(trim($data['email']));
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau kata sandi salah.',
            ], 422);
        }

        if (!empty($data['role']) && $user->role !== $data['role']) {
            return response()->json([
                'message' => 'Peran akun tidak sesuai. Silakan pilih peran yang benar.',
            ], 422);
        }

        Auth::login($user, (bool) ($data['remember'] ?? false));
        $request->session()->regenerate();

        return response()->json([
            'user' => $user->fresh()->toClientArray(),
            'redirect' => $user->dashboardPath(),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:ibu,pro'],
            'delivery_date' => ['nullable', 'required_if:role,ibu', 'date', 'before_or_equal:today'],
            'specialization' => ['nullable', 'string', 'max:120'],
        ]);

        $role = $data['role'];
        $phaseDay = null;
        $deliveryDate = null;

        if ($role === 'ibu' && !empty($data['delivery_date'])) {
            $deliveryDate = Carbon::parse($data['delivery_date'])->startOfDay();
            $diff = (int) $deliveryDate->diffInDays(now()->startOfDay(), false);
            $phaseDay = $diff >= 0 ? $diff : null;
        }

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
            'role' => $role,
            'delivery_date' => $deliveryDate,
            'phase_day' => $phaseDay,
            'specialization' => $role === 'pro'
                ? (trim((string) ($data['specialization'] ?? '')) ?: 'Tenaga Profesional Perinatal')
                : null,
        ]);

        if ($role === 'pro') {
            $user->professional()->create([
                'name' => $user->name,
                'specialization' => $user->specialization,
                'fee_label' => 'Menyesuaikan',
                'fee_amount' => 0,
                'verified' => false,
                'availability' => Professional::defaultAvailability(),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'user' => $user->fresh()->toClientArray(),
            'redirect' => $user->dashboardPath(),
        ], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Anda telah keluar dari akun.',
            'redirect' => '/',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()->toClientArray(),
        ]);
    }
}
