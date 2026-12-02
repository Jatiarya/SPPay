<?php

namespace Tests\Feature;

use App\Enums\StatusTagihan;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\TagihanGenerator;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SppTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Siswa $satu;

    private Siswa $dua;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->satu = Siswa::where('nis', '2026001')->firstOrFail();
        $this->dua = Siswa::where('nis', '2026002')->firstOrFail();
    }

    private function tagihan(Siswa $siswa): Tagihan
    {
        return $siswa->tagihan()->orderBy('periode')->firstOrFail();
    }

    private function bayar(Tagihan $tagihan, int $jumlah, ?string $referensi = null)
    {
        return $this->actingAs($this->admin)->post(route('admin.pembayaran.store', $tagihan), [
            'jumlah' => $jumlah,
            'referensi' => $referensi ?? (string) Str::uuid(),
        ]);
    }

    public function test_login_mengarahkan_sesuai_role(): void
    {
        $this->post(route('login.store'), ['username' => '2026001', 'password' => 'siswa12345'])
            ->assertRedirect(route('siswa.dashboard'));
        $this->post(route('logout'));
        $this->post(route('login.store'), ['username' => 'admin', 'password' => 'admin12345'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['username' => 'admin', 'password' => 'salah']);
        }

        $this->post(route('login.store'), ['username' => 'admin', 'password' => 'admin12345'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $this->satu->user->forceFill(['is_active' => false])->save();

        $this->post(route('login.store'), ['username' => '2026001', 'password' => 'siswa12345'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_semua_halaman_admin_dapat_dibuka(): void
    {
        $tagihan = $this->tagihan($this->satu);
        $halaman = [
            route('admin.dashboard'), route('admin.tahun-ajaran.index'), route('admin.tahun-ajaran.create'),
            route('admin.tahun-ajaran.edit', TahunAjaran::first()), route('admin.kelas.index'),
            route('admin.kelas.create'), route('admin.kelas.edit', $this->satu->kelas), route('admin.siswa.index'),
            route('admin.siswa.create'), route('admin.siswa.edit', $this->satu), route('admin.tarif.index'),
            route('admin.tagihan.index', ['bulan' => '2026-10', 'status' => 'belum', 'cari' => 'Contoh']),
            route('admin.tagihan.show', $tagihan), route('admin.audit.index'), route('password.edit'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    public function test_siswa_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs($this->satu->user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->satu->user)->post(route('admin.pembayaran.store', $this->tagihan($this->satu)), [
            'jumlah' => 1000, 'referensi' => (string) Str::uuid(),
        ])->assertForbidden();
    }

    public function test_siswa_hanya_melihat_tagihan_sendiri(): void
    {
        $user = $this->satu->user;

        $this->actingAs($user)->get(route('siswa.dashboard'))->assertOk()->assertDontSee($this->dua->nama);
        $this->actingAs($user)->get(route('siswa.riwayat'))->assertOk();
        $this->actingAs($user)->get(route('siswa.tagihan.show', $this->tagihan($this->satu)))->assertOk();
        $this->actingAs($user)->get(route('siswa.tagihan.show', $this->tagihan($this->dua)))->assertForbidden();
    }

    public function test_generate_tidak_menggandakan_tagihan_dan_menghitung_potongan(): void
    {
        $jumlah = Tagihan::count();
        $bulan = Carbon::parse('2026-10-01');

        $hasil = app(TagihanGenerator::class)->buat(TahunAjaran::first(), $bulan, $bulan->copy()->day(10));

        $this->assertSame(0, $hasil['dibuat']);
        $this->assertSame(3, $hasil['sudah_ada']);
        $this->assertSame($jumlah, Tagihan::count());
        $this->assertSame(275000, $this->tagihan($this->dua)->total);
    }

    public function test_generate_menolak_bulan_di_luar_tahun_ajaran(): void
    {
        $this->actingAs($this->admin)->post(route('admin.tagihan.store'), [
            'tahun_ajaran_id' => TahunAjaran::first()->id, 'bulan' => '2028-01', 'jatuh_tempo' => '2028-01-10',
        ])->assertSessionHasErrors('bulan');
    }

    public function test_pembayaran_sebagian_lalu_lunas(): void
    {
        $tagihan = $this->tagihan($this->satu);

        $this->bayar($tagihan, 100000)->assertSessionHasNoErrors();
        $this->assertSame(StatusTagihan::Sebagian, $tagihan->fresh()->status);

        $this->bayar($tagihan, 250000)->assertSessionHasNoErrors();
        $this->assertSame(StatusTagihan::Lunas, $tagihan->fresh()->status);
        $this->assertSame(0, $tagihan->fresh()->sisa());
    }

    public function test_pembayaran_melebihi_sisa_ditolak(): void
    {
        $tagihan = $this->tagihan($this->satu);

        $this->bayar($tagihan, $tagihan->total + 1)->assertSessionHasErrors('jumlah');
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_kiriman_ganda_hanya_tercatat_sekali(): void
    {
        $tagihan = $this->tagihan($this->satu);
        $referensi = (string) Str::uuid();

        $this->bayar($tagihan, 100000, $referensi);
        $this->bayar($tagihan, 100000, $referensi);

        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertSame(100000, $tagihan->fresh()->terbayar);
    }

    public function test_pembatalan_wajib_alasan_dan_tidak_menghapus_data(): void
    {
        $tagihan = $this->tagihan($this->satu);
        $this->bayar($tagihan, 100000);
        $pembayaran = $tagihan->pembayaran()->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.pembayaran.cancel', $pembayaran), ['alasan' => ''])
            ->assertSessionHasErrors('alasan');

        $this->actingAs($this->admin)
            ->post(route('admin.pembayaran.cancel', $pembayaran), ['alasan' => 'Salah input nominal'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertSame(0, $tagihan->fresh()->terbayar);
        $this->assertSame(StatusTagihan::Belum, $tagihan->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'pembayaran.dibatalkan']);
    }

    public function test_siswa_baru_wajib_mengganti_password(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.siswa.store'), [
            'nis' => '2026099', 'nama' => 'Siswa Baru', 'kelas_id' => $this->satu->kelas_id,
            'potongan' => 0, 'aktif' => 1,
        ]);
        $response->assertSessionHasNoErrors()->assertSessionHas('akun');
        $sementara = session('akun')['password'];

        $user = User::where('username', '2026099')->firstOrFail();
        $this->assertTrue($user->must_change_password);
        // Ganti pengguna: buang sesi admin agar tidak ditolak pemeriksaan hash sesi.
        $this->flushSession();
        $this->actingAs($user)->get(route('siswa.dashboard'))->assertRedirect(route('password.edit'));

        $this->actingAs($user)->put(route('password.update'), [
            'current_password' => $sementara,
            'password' => 'rahasiaBaru123', 'password_confirmation' => 'rahasiaBaru123',
        ])->assertRedirect(route('siswa.dashboard'));
        $this->assertFalse($user->fresh()->must_change_password);
    }
}
