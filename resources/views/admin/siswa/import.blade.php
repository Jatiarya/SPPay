<x-layouts.app title="Impor Data Siswa">
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Form Unggah File --}}
        <div class="card lg:col-span-2">
            <div
                class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-800">
                <div>
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Unggah File Excel / CSV</h2>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        Mendukung format <strong>.xlsx</strong> dan <strong>.csv</strong> (maksimal 5 MB).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.siswa.import.template') }}" class="btn btn-secondary btn-sm">
                        Unduh Template Data Siswa
                    </a>
                    <a href="{{ route('admin.siswa.import.template', ['dengan_data' => 1]) }}"
                        class="btn btn-secondary btn-sm">
                        Unduh Data Siswa
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.siswa.import.store') }}" enctype="multipart/form-data"
                class="space-y-5">
                @csrf

                <div>
                    <label for="file" class="form-label">Pilih File Siswa (.xlsx / .csv)</label>
                    <input id="file" type="file" name="file" accept=".xlsx,.csv,.txt" required
                        class="form-input file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-brand-600 hover:file:bg-brand-100 dark:file:bg-brand-500/15 dark:file:text-brand-400">
                    @error('file')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-start gap-2.5">
                    <input id="update_jika_ada" type="checkbox" name="update_jika_ada" value="1"
                        {{ old('update_jika_ada') ? 'checked' : '' }}
                        class="mt-0.5 h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                    <label for="update_jika_ada" class="text-sm text-gray-700 dark:text-gray-300">
                        Perbarui data siswa jika <strong>NIS</strong> sudah terdaftar di sistem
                        <span class="block text-xs text-gray-500 dark:text-gray-400">
                            Jika tidak dicentang, baris dengan NIS yang sudah ada akan dilewati.
                        </span>
                    </label>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn btn-primary">Mulai Impor</button>
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">Kembali ke Daftar Siswa</a>
                </div>
            </form>
        </div>

        {{-- Panduan Kolom & Daftar Kelas --}}
        <div class="card space-y-4">
            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Format Kolom</h3>
            <ul class="space-y-2 text-xs text-gray-600 dark:text-gray-300">
                <li><code class="font-semibold text-brand-600">nis</code> <span class="badge badge-danger">Wajib</span>
                    — NIS unik (menjadi username &amp; password awal)</li>
                <li><code class="font-semibold text-brand-600">nama</code> <span class="badge badge-danger">Wajib</span>
                    — Nama lengkap siswa</li>
                <li><code class="font-semibold text-brand-600">kelas</code> <span
                        class="badge badge-danger">Wajib</span> — Nama kelas persis seperti master kelas</li>
                <li><code class="font-semibold">nama_wali</code> — Nama orang tua / wali</li>
                <li><code class="font-semibold">telepon_wali</code> — Nomor HP/WA wali</li>
                <li><code class="font-semibold">potongan</code> — Nominal potongan rupiah (angka saja, default 0)</li>
                <li><code class="font-semibold">keterangan_potongan</code> — Alasan potongan/beasiswa</li>
                <li><code class="font-semibold">aktif</code> — Isi <code>1</code> (Aktif) atau <code>0</code> (Nonaktif)
                </li>
            </ul>

            <p class="rounded-lg bg-brand-50 px-3 py-2 text-xs text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                <strong>Info Akun:</strong> Username &amp; password awal siswa baru otomatis menggunakan
                <strong>NIS</strong> masing-masing, dan siswa wajib mengganti password saat login pertama.
            </p>

            <div class="border-t border-gray-100 pt-3 dark:border-gray-800">
                <p class="mb-2 text-xs font-semibold text-gray-700 dark:text-gray-300">Nama Kelas Tersedia:</p>
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($daftarKelas as $kelas)
                        <span class="badge badge-gray">{{ $kelas->nama }}</span>
                    @empty
                        <span class="text-xs text-error-600">Belum ada data kelas. Buat kelas terlebih dahulu.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Hasil Impor: Akun Baru & Baris Dilewati --}}
    @if (session('hasil_impor'))
        @php $hasil = session('hasil_impor'); @endphp

        @if (!empty($hasil['akun']))
            <div class="card" x-data="{
                unduhKredensial() {
                    const data = @js($hasil['akun']);
                    const baris = [
                        ['NIS (Username)', 'Nama Siswa', 'Password Awal'],
                        ...data.map(a => [a.nis, a.nama, a.password])
                    ];
                    const csv = '\uFEFF' + baris.map(r => r.map(v => '&quot;' + String(v).replace(/&quot;/g, '&quot;&quot;') + '&quot;').join(',')).join('\n');
                    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'kredensial-siswa-baru.csv';
                    a.click();
                    URL.revokeObjectURL(url);
                }
            }">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                            Akun Siswa Baru Dibuat ({{ count($hasil['akun']) }} Siswa)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Username dan password awal masing-masing siswa adalah <strong>NIS</strong>.
                        </p>
                    </div>
                    <button type="button" @click="unduhKredensial()" class="btn btn-secondary btn-sm">
                        Unduh Daftar Akun (CSV)
                    </button>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>NIS (Username)</th>
                                <th>Nama Siswa</th>
                                <th>Password Awal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hasil['akun'] as $akun)
                                <tr>
                                    <td class="font-mono font-medium">{{ $akun['nis'] }}</td>
                                    <td>{{ $akun['nama'] }}</td>
                                    <td class="font-mono font-semibold text-brand-600 dark:text-brand-400">
                                        {{ $akun['password'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if (!empty($hasil['dilewati']))
            <div class="card border-warning-500/40">
                <h3 class="mb-2 text-base font-semibold text-warning-700 dark:text-warning-500">
                    Baris yang Dilewati ({{ count($hasil['dilewati']) }})
                </h3>
                <ul class="list-inside list-disc space-y-1 text-sm text-gray-700 dark:text-gray-300">
                    @foreach ($hasil['dilewati'] as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif
</x-layouts.app>
