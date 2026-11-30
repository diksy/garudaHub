<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Halaman manajemen admin: kelola pengguna dan proyek
     */
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus administrator.');
        }

        $users = User::orderBy('id')->get();
        $projects = Project::with('client')->orderBy('id')->get();

        return view('admin.index', compact('users', 'projects'));
    }

    /**
     * Mengubah peran (role) pengguna
     */
    public function updateRole(Request $request, User $user)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat mengubah peran akun sendiri.');
        }

        $validated = $request->validate([
            'role' => 'required|in:klien,developer,admin',
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Peran pengguna ' . $user->name . ' berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna (cascade ke projects dan bids)
     */
    public function destroyUser(User $user)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', 'Pengguna ' . $name . ' berhasil dihapus.');
    }

    /**
     * Menghapus proyek (cascade ke bids)
     */
    public function destroyProject(Project $project)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $title = $project->judul;
        $project->delete();

        return back()->with('success', 'Proyek "' . $title . '" berhasil dihapus.');
    }
}
