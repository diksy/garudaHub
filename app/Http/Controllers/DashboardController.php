<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan dasbor pengguna sesuai perannya (Klien atau Developer)
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'klien') {
            $projects = $user->projects()
                ->withCount('bids')
                ->latest()
                ->get();

            return view('dashboard.index', compact('projects', 'user'));
        }

        if ($user->role === 'developer') {
            $bids = $user->bids()
                ->with('project')
                ->latest()
                ->get();

            return view('dashboard.index', compact('bids', 'user'));
        }

        return redirect()->route('admin.index');
    }
}
