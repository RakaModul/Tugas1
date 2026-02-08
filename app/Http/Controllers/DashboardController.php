<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        return match ($role) {
            'PMB' => redirect()->route('pmb.calon.index'),
            'LKM' => redirect()->route('lkm.verifikasi'),
            'KAPRODI' => redirect()->route('kaprodi.ranking'),
            default => abort(403),
        };
    }
}
