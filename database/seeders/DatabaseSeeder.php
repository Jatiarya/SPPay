<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TarifSpp;
use App\Models\User;
use App\Services\TagihanGenerator;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /** Data CONTOH untuk pengembangan. Password di sini tidak boleh dipakai di server asli. */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Seeder data contoh tidak boleh dijalankan di production.');
        }

        if (User::where('username', 'admin')->exists()) {
            $this->command?->warn('Data contoh sudah ada. Gunakan migrate:fresh --seed untuk mengulang.');

            return;
        }

        $this->akun('Administrator', 'admin', 'admin12345', Role::Admin);

        $tahun = TahunAjaran::create([
            'nama' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'aktif' => true,
        ]);

        $contoh = [
            ['X-1', 10, 350000, '2026001', 'Siswa Contoh Satu', 0],
            ['XI-1', 11, 375000, '2026002', 'Siswa Contoh Dua', 100000],
            ['XII-1', 12, 400000, '2026003', 'Siswa Contoh Tiga', 0],
        ];

        foreach ($contoh as [$namaKelas, $tingkat, $nominal, $nis, $nama, $potongan]) {
            $kelas = Kelas::create(['nama' => $namaKelas, 'tingkat' => $tingkat]);
            TarifSpp::create(['tahun_ajaran_id' => $tahun->id, 'kelas_id' => $kelas->id, 'nominal' => $nominal]);

            $siswa = new Siswa([
                'kelas_id' => $kelas->id,
                'nis' => $nis,
                'nama' => $nama,
                'potongan' => $potongan,
                'keterangan_potongan' => $potongan ? 'Beasiswa contoh' : null,
                'aktif' => true,
            ]);
            $siswa->user()->associate($this->akun($nama, $nis, 'siswa12345', Role::Siswa));
            $siswa->save();
        }

        $generator = app(TagihanGenerator::class);

        foreach (['2026-10', '2026-11', '2026-12'] as $bulan) {
            $awal = Carbon::createFromFormat('!Y-m', $bulan);
            $generator->buat($tahun, $awal, $awal->copy()->day(10));
        }
    }

    private function akun(string $nama, string $username, string $password, Role $role): User
    {
        $user = new User(['name' => $nama, 'username' => $username, 'password' => $password]);
        $user->forceFill(['role' => $role, 'is_active' => true])->save();

        return $user;
    }
}
