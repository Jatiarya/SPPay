<x-layouts.app title="Tambah Akun Admin">
    <div class="card max-w-2xl">
        <form method="POST" action="{{ route('admin.admins.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="form-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="form-input"
                    placeholder="Contoh: Bendahara Sekolah">
                @error('name')
                    <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="username" class="form-label">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required
                        class="form-input" placeholder="bendahara">
                    @error('username')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="form-label">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="form-input" placeholder="admin@sekolah.sch.id">
                    @error('email')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" required class="form-input"
                        placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="form-input" placeholder="Ulangi password">
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <input id="is_active" type="checkbox" name="is_active" value="1"
                    {{ old('is_active', true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    Aktifkan akun segera setelah dibuat
                </label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Admin</button>
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
