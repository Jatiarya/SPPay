<x-layouts.app title="Edit Akun Admin">
    <div class="card max-w-2xl">
        <form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="form-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" required
                    class="form-input">
                @error('name')
                    <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="username" class="form-label">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username', $admin->username) }}"
                        required class="form-input">
                    @error('username')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="form-label">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}"
                        required class="form-input">
                    @error('email')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                <p class="mb-3 text-xs font-medium text-gray-500 dark:text-gray-400">
                    Kosongkan bagian password di bawah jika tidak ingin mengubah password admin ini.
                </p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="form-label">Password Baru (Opsional)</label>
                        <input id="password" type="password" name="password" class="form-input"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="form-input" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <input id="is_active" type="checkbox" name="is_active" value="1"
                    {{ old('is_active', $admin->is_active) ? 'checked' : '' }}
                    {{ $admin->id === auth()->id() ? 'disabled' : '' }}
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                @if ($admin->id === auth()->id())
                    <input type="hidden" name="is_active" value="1">
                @endif
                <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    Status Akun Aktif
                    @if ($admin->id === auth()->id())
                        <span class="text-xs text-gray-400">(Tidak dapat menonaktifkan akun sendiri)</span>
                    @endif
                </label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Perbarui Admin</button>
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
