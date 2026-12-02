<x-layouts.base title="Masuk">
    <div class="relative min-h-screen bg-white lg:grid lg:grid-cols-2 dark:bg-gray-900">
        <main class="flex min-h-screen flex-col justify-center px-6 py-10 sm:px-12">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-brand-500 text-xl font-semibold text-white">S</span>
                    <p class="text-base font-semibold text-gray-800 dark:text-white/90">{{ config('spp.nama_sekolah') }}</p>
                </div>

                <h1 class="mb-2 text-3xl font-semibold text-gray-800 dark:text-white/90">Masuk</h1>
                <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">Sistem Pembayaran SPP. Siswa dan wali masuk dengan NIS.</p>

                <x-flash />

                <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-5" x-data="{ lihat: false, kirim: false }" x-on:submit="kirim = true">
                    @csrf
                    <x-field name="username" label="Username (siswa/wali: NIS)" required autofocus autocomplete="username" />
                    <div>
                        <label for="password" class="label">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" x-bind:type="lihat ? 'text' : 'password'"
                                   class="input pe-12" required autocomplete="current-password">
                            <button type="button" class="absolute end-3 top-1/2 -translate-y-1/2 p-1 text-gray-500 hover:text-gray-700 dark:text-gray-400"
                                    x-on:click="lihat = !lihat" x-bind:aria-pressed="lihat" aria-label="Tampilkan atau sembunyikan password">
                                <x-icon name="mata" />
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary h-11 w-full" x-bind:disabled="kirim">Masuk</button>
                </form>
            </div>
        </main>

        <aside class="relative hidden items-center justify-center overflow-hidden bg-brand-950 lg:flex dark:bg-white/5" aria-hidden="true">
            <div class="absolute inset-0 opacity-20" style="background-image: linear-gradient(to right, #fff 1px, transparent 1px), linear-gradient(to bottom, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="relative z-10 max-w-sm px-8 text-center">
                <span class="mx-auto mb-6 flex size-16 items-center justify-center rounded-2xl bg-brand-500 text-3xl font-semibold text-white">S</span>
                <h2 class="mb-3 text-2xl font-semibold text-white">Pengelolaan SPP yang tercatat dan mudah dipantau</h2>
                <p class="text-gray-400">Tagihan, pembayaran, dan riwayat transaksi dalam satu tempat.</p>
            </div>
        </aside>

        <button type="button" class="btn btn-primary fixed end-6 bottom-6 z-50 size-12 rounded-full px-0" x-data x-on:click="$store.tema.ganti()" aria-label="Ganti tema terang atau gelap">
            <x-icon name="matahari" x-show="$store.tema.gelap" x-cloak />
            <x-icon name="bulan" x-show="!$store.tema.gelap" />
        </button>
    </div>
</x-layouts.base>
