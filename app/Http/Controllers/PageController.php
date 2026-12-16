<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function beranda(): View
    {
        return view('beranda');
    }

    public function mood(): View
    {
        return view('mood');
    }

    public function journal(): View
    {
        return view('journal');
    }

    public function relaxation(): View
    {
        return view('relaxation');
    }

    public function edukasi(): View
    {
        return view('edukasi');
    }

    public function bantuan(): View
    {
        return view('bantuan');
    }

    public function profile(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        if ($request->user()->role === 'pro') {
            return redirect('/tenaga-medis?tab=profil');
        }

        return view('profile');
    }

    public function tenagaMedis(): View
    {
        return view('tenaga-medis');
    }

    public function admin(): View
    {
        return view('admin');
    }
}
