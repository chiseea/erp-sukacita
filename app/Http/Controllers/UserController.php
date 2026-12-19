<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Hanya Manager (Super Admin) yang boleh mengelola pengguna
    private function authorizeManager(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'manager',
            403,
            'Anda tidak memiliki akses untuk mengelola pengguna.'
        );
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $this->authorizeManager();

        $users = User::orderBy('created_at', 'desc')
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        $this->authorizeManager();

        return view('users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $this->authorizeManager();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => [
                'required',
                Rule::in(['admin', 'sales', 'purchasing', 'warehouse', 'manager']),
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan form edit pengguna
    public function edit(User $user)
    {
        $this->authorizeManager();

        return view('users.edit', compact('user'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $this->authorizeManager();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => [
                'required',
                Rule::in(['admin', 'sales', 'purchasing', 'warehouse', 'manager']),
            ],
        ]);

        $isActive = $request->boolean('is_active');

        // Manager tidak boleh menonaktifkan akun sendiri
        if ($user->id === auth()->id() && !$isActive) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        // Manager tidak boleh mengubah role akun sendiri
        if (
            $user->id === auth()->id()
            && $validated['role'] !== 'manager'
        ) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        // Mencegah hilangnya Manager aktif terakhir
        $removingActiveManager = $user->role === 'manager'
            && $user->is_active
            && ($validated['role'] !== 'manager' || !$isActive);

        if ($removingActiveManager) {
            $activeManagers = User::where('role', 'manager')
                ->where('is_active', true)
                ->count();

            if ($activeManagers <= 1) {
                return back()
                    ->withInput()
                    ->with('error', 'Minimal harus ada satu Manager aktif.');
            }
        }

        // Password hanya diperbarui jika diisi
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['is_active'] = $isActive;

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(User $user)
    {
        $this->authorizeManager();

        // Manager tidak boleh menghapus akun sendiri
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        // Mencegah penghapusan Manager aktif terakhir
        if ($user->role === 'manager' && $user->is_active) {
            $activeManagers = User::where('role', 'manager')
                ->where('is_active', true)
                ->count();

            if ($activeManagers <= 1) {
                return back()->with(
                    'error',
                    'Manager aktif terakhir tidak dapat dihapus.'
                );
            }
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
