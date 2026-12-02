<x-layouts.app title="Pengaturan Sekolah">
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Form Pengaturan (7 Kolom) --}}
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" enctype="multipart/form-data"
            class="card space-y-5 lg:col-span-7" x-data="{
                previewUrl: '{{ $logoUrl ?? '' }}',
                namaPreview: @js($namaSekolah),
                subjudulPreview: @js($subjudulSekolah),
                pilihLogo(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.previewUrl = URL.createObjectURL(file);
                }
            }">
            @csrf
            @method('PUT')

            <div class="border-b border-gray-100 pb-4 dark:border-gray-800">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Identitas &amp; Branding Sekolah</h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Nama dan logo sekolah akan tampil pada sidebar, header portal siswa, kuitansi, serta menjadi ikon
                    tab browser (favicon).
                </p>
            </div>

            <div>
                <label for="nama_sekolah" class="form-label">Nama Sekolah / Instansi <span
                        class="text-error-500">*</span></label>
                <input id="nama_sekolah" name="nama_sekolah" type="text" required maxlength="120"
                    x-model="namaPreview" value="{{ old('nama_sekolah', $namaSekolah) }}" class="form-input">
                @error('nama_sekolah')
                    <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subjudul_sekolah" class="form-label">Subjudul / Slogan Singkat</label>
                <input id="subjudul_sekolah" name="subjudul_sekolah" type="text" maxlength="120"
                    x-model="subjudulPreview" value="{{ old('subjudul_sekolah', $subjudulSekolah) }}"
                    placeholder="Contoh: Sistem Pembayaran SPP" class="form-input">
                @error('subjudul_sekolah')
                    <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="logo" class="form-label">Logo Sekolah (Sekaligus Favicon)</label>
                <input id="logo" name="logo" type="file"
                    accept="image/png,image/jpeg,image/webp,image/svg+xml" @change="pilihLogo($event)"
                    class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:cursor-pointer file:border-0 file:bg-brand-50 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-brand-600 hover:file:bg-brand-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-brand-500/15 dark:file:text-brand-400">
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                    Disarankan rasio persegi (1:1) format PNG transparan atau SVG agar tajam sebagai logo maupun favicon
                    (maks. 2 MB).
                </p>
                @error('logo')
                    <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                @enderror

                @if ($logoUrl)
                    <label
                        class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs text-error-600 dark:text-error-400">
                        <input type="checkbox" name="hapus_logo" value="1"
                            @change="if ($event.target.checked) previewUrl = ''; else previewUrl = '{{ $logoUrl }}'"
                            class="h-4 w-4 rounded border-gray-300 text-error-600 focus:ring-error-500">
                        <span>Hapus logo saat ini dan kembali ke ikon default</span>
                    </label>
                @endif
            </div>

            <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
            </div>
        </form>

        {{-- Kartu Pratinjau (5 Kolom) --}}
        <div class="space-y-4 lg:col-span-5">
            <div class="card space-y-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Pratinjau Tampilan Logo</h3>

                {{-- Simulasi Sidebar Brand --}}
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                    <span class="mb-2 block text-[11px] font-medium uppercase tracking-wider text-gray-400">Tampilan di
                        Sidebar &amp; Header</span>
                    <div
                        class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-3 dark:border-gray-800 dark:bg-gray-900">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logo Sekolah"
                                class="h-10 w-10 shrink-0 rounded-xl object-contain">
                        @else
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                </svg>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-gray-900 dark:text-white">{{ $namaSekolah }}</p>
                            <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $subjudulSekolah }}</p>
                        </div>
                    </div>
                </div>

                {{-- Simulasi Tab Browser (Favicon) --}}
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                    <span class="mb-2 block text-[11px] font-medium uppercase tracking-wider text-gray-400">Tampilan Tab
                        Browser (Favicon)</span>
                    <div
                        class="inline-flex max-w-full items-center gap-2 rounded-t-lg border border-b-0 border-gray-300 bg-white px-3 py-2 shadow-theme-xs dark:border-gray-700 dark:bg-gray-900">
                        <img src="{{ \App\Models\Pengaturan::faviconUrl() }}" alt="Favicon"
                            class="h-4 w-4 shrink-0 rounded object-contain">
                        <span class="truncate text-xs font-medium text-gray-700 dark:text-gray-200">
                            Dashboard — {{ $namaSekolah }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
