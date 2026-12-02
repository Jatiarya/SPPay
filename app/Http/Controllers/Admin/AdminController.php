<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function kolomAktif(): ?string
    {
        foreach (['is_active', 'aktif', 'active'] as $kolom) {
            if (Schema::hasColumn('users', $kolom)) {
                return $kolom;
            }
        }

        return null;
    }

    public function index(Request $request): View
    {
        $kolomAktif = $this->kolomAktif();

        $admins = User::query()
            ->where('role', Role::Admin)
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "\%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($kolomAktif, fn($query) => $query->orderByDesc($kolomAktif))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.admins.index', [
            'admins' => $admins,
            'kolomAktif' => $kolomAktif,
        ]);
    }

    public function create(): View
    {
        return view('admin.admins.create', [
            'kolomAktif' => $this->kolomAktif(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => Role::Admin,
        ];

        if ($kolomAktif = $this->kolomAktif()) {
            $data[$kolomAktif] = $request->boolean('aktif', true);
        }

        if (Schema::hasColumn('users', 'must_change_password')) {
            $data['must_change_password'] = false;
        }

        $admin = User::create($data);

        $this->catatAudit('admin.create', $admin, "Menambahkan akun admin baru: {$admin->name} ({$admin->email})");

        return redirect()
            ->route('admin.admins.index')
            ->with('sukses', "Akun admin {$admin->name} berhasil ditambahkan.");
    }

    public function edit(User $admin): View
    {
        abort_unless($admin->isAdmin(), 404);

        return view('admin.admins.edit', [
            'admin' => $admin,
            'kolomAktif' => $this->kolomAktif(),
        ]);
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $kolomAktif = $this->kolomAktif();
        $akanAktif = $request->boolean('aktif', false);

        if ($kolomAktif) {
            if ($admin->id === $request->user()->id && !$akanAktif) {
                return back()
                    ->withInput()
                    ->with('galat', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            }

            if (! $akanAktif && (bool) $admin->{$kolomAktif} && $this->jumlahAdminAktif($kolomAktif) <= 1) {
                return back()
                    ->withInput()
                    ->with('galat', 'Minimal harus ada satu akun admin yang aktif di sistem.');
            }
        }

        $data = [
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
        ];

        if ($kolomAktif) {
            $data[$kolomAktif] = $akanAktif;
        }

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $admin->update($data);

        $this->catatAudit('admin.update', $admin, "Memperbarui akun admin: {$admin->name} ({$admin->email})");

        return redirect()
            ->route('admin.admins.index')
            ->with('sukses', "Data akun admin {$admin->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin(), 404);

        if ($admin->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $kolomAktif = $this->kolomAktif();
        $sedangAktif = $kolomAktif ? (bool) $admin->{$kolomAktif} : true;

        if ($sedangAktif && $this->jumlahAdminAktif($kolomAktif) <= 1) {
            return back()->with('galat', 'Tidak dapat menghapus satu-satunya admin aktif.');
        }

        $nama = $admin->name;
        $email = $admin->email;

        $this->catatAudit('admin.delete', $admin, "Menghapus akun admin: {$nama} ({$email})");

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('sukses', "Akun admin {$nama} berhasil dihapus.");
    }

    private function jumlahAdminAktif(?string $kolomAktif): int
    {
        return User::where('role', Role::Admin)
            ->when($kolomAktif, fn($q) => $q->where($kolomAktif, true))
            ->count();
    }

    private function catatAudit(string $aksi, User $target, string $keterangan): void
    {
        if (! class_exists(AuditLog::class)) {
            return;
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'model_type' => User::class,
            'model_id' => $target->id,
            'keterangan' => $keterangan,
            'ip_address' => request()->ip(),
        ]);
    }
}
