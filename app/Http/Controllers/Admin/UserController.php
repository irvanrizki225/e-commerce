<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->trim()->toString(),
            'peran' => $request->string('peran')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        return view('admin.users.index', [
            'users' => User::withCount('orders')
                ->when($filters['q'], fn ($q, $keyword) => $q->where(function ($w) use ($keyword) {
                    $w->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                }))
                ->when($filters['peran'] === 'admin', fn ($q) => $q->where('is_admin', true))
                ->when($filters['peran'] === 'pelanggan', fn ($q) => $q->where('is_admin', false))
                ->when($filters['status'] === 'aktif', fn ($q) => $q->where('is_active', true))
                ->when($filters['status'] === 'nonaktif', fn ($q) => $q->where('is_active', false))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'user' => new User(['is_active' => true, 'is_admin' => false]),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = User::create($this->payload($request));

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $this->payload($request, $user);

        // Pengaman: akun sendiri tidak bisa diturunkan peran/dinonaktifkan,
        // dan admin aktif terakhir tidak boleh kehilangan akses admin.
        if ($user->is($request->user())) {
            $data['is_admin'] = true;
            $data['is_active'] = true;
        } elseif ($this->isLastActiveAdmin($user) && (! $data['is_admin'] || ! $data['is_active'])) {
            return back()->withInput()->with('error',
                'Ini adalah admin aktif terakhir. Buat admin lain dulu sebelum mengubah peran/status akun ini.');
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->name} berhasil diperbarui.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        if ($user->is_active && $this->isLastActiveAdmin($user)) {
            return back()->with('error',
                'Ini adalah admin aktif terakhir dan tidak bisa dinonaktifkan.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active
            ? "Akun {$user->name} diaktifkan kembali."
            : "Akun {$user->name} dinonaktifkan dan tidak bisa masuk.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if ($this->isLastActiveAdmin($user)) {
            return back()->with('error',
                'Ini adalah admin aktif terakhir dan tidak bisa dihapus.');
        }

        if ($user->orders()->exists()) {
            return back()->with('error',
                "{$user->name} memiliki {$user->orders()->count()} pesanan. Nonaktifkan akunnya saja agar riwayat pesanan tetap utuh.");
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$name} berhasil dihapus.");
    }

    private function payload(UserRequest $request, ?User $user = null): array
    {
        $data = $request->safe()->except(['password', 'password_confirmation']);
        $data['is_admin'] = $request->boolean('is_admin');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->string('password')->toString());
        }

        return $data;
    }

    private function isLastActiveAdmin(User $user): bool
    {
        return $user->is_admin && $user->is_active
            && User::where('is_admin', true)->where('is_active', true)->count() <= 1;
    }
}
