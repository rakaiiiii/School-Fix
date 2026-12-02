<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'semua');
        $roleFilter = $request->query('role', 'semua');

        $totalCount = User::count();
        $activeCount = User::where('is_active', true)->count();
        $inactiveCount = User::where('is_active', false)->count();

        $users = User::with('managedRooms')
            ->when($statusFilter === 'aktif', fn ($q) => $q->where('is_active', true))
            ->when($statusFilter === 'nonaktif', fn ($q) => $q->where('is_active', false))
            ->when($roleFilter !== 'semua', fn ($q) => $q->where('role', $roleFilter))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact(
            'statusFilter',
            'roleFilter',
            'totalCount',
            'activeCount',
            'inactiveCount',
            'users'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:64', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['admin_sistem', 'admin_sarpras', 'pimpinan', 'petugas', 'guru', 'siswa'])],
            'kelas' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create($validated + ['is_active' => true]);

        return redirect()->route('users.index')->with('status', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggle(User $user): RedirectResponse
    {
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', "Status akun {$user->name} diperbarui.");
    }

    public function settings(): View
    {
        return view('users.settings');
    }
}
