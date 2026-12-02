<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Portal;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();

    return redirect()->route($user ? $user->role->homeRoute() : 'login');
})->name('home');

// Webhook Notifikasi Pembayaran Midtrans (tanpa auth & tanpa CSRF)
Route::post('/webhook/midtrans', [MidtransController::class, 'webhook'])
    ->name('webhook.midtrans');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    // Kuitansi PDF / Cetak (Admin & Siswa pemilik tagihan)
    Route::get('/kuitansi/{pembayaran}', [KuitansiController::class, 'show'])
        ->middleware('password.changed')
        ->name('kuitansi.show');

    Route::middleware(['role:admin', 'password.changed'])
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::get('/', Admin\DashboardController::class)->name('dashboard');

            Route::resource('tahun-ajaran', Admin\TahunAjaranController::class)
                ->parameters(['tahun-ajaran' => 'tahunAjaran'])->except('show');
            Route::resource('kelas', Admin\KelasController::class)
                ->parameters(['kelas' => 'kelas'])->except('show');

            Route::get('siswa/impor', [Admin\SiswaController::class, 'importForm'])->name('siswa.import.form');
            Route::post('siswa/impor', [Admin\SiswaController::class, 'importStore'])->name('siswa.import.store');
            Route::get('siswa/impor/template', [Admin\SiswaController::class, 'importTemplate'])->name('siswa.import.template');
            Route::resource('siswa', Admin\SiswaController::class)
                ->parameters(['siswa' => 'siswa'])->except(['show', 'destroy']);
            Route::post('siswa/{siswa}/reset-password', [Admin\SiswaController::class, 'resetPassword'])
                ->name('siswa.reset-password');

            Route::get('tarif', [Admin\TarifSppController::class, 'index'])->name('tarif.index');
            Route::post('tarif', [Admin\TarifSppController::class, 'store'])->name('tarif.store');
            Route::delete('tarif/{tarif}', [Admin\TarifSppController::class, 'destroy'])->name('tarif.destroy');

            Route::get('tagihan', [Admin\TagihanController::class, 'index'])->name('tagihan.index');
            Route::post('tagihan', [Admin\TagihanController::class, 'store'])->name('tagihan.store');
            Route::get('tagihan/{tagihan}', [Admin\TagihanController::class, 'show'])->name('tagihan.show');
            Route::put('tagihan/{tagihan}/kebijakan', [Admin\TagihanController::class, 'updateKebijakan'])
                ->name('tagihan.kebijakan');

            Route::post('tagihan/{tagihan}/pembayaran', [Admin\PembayaranController::class, 'store'])
                ->name('pembayaran.store');
            Route::post('pembayaran/{pembayaran}/batalkan', [Admin\PembayaranController::class, 'cancel'])
                ->name('pembayaran.cancel');

            Route::get('laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/excel', [Admin\LaporanController::class, 'exportExcel'])->name('laporan.excel');
            Route::get('laporan/csv', [Admin\LaporanController::class, 'exportCsv'])->name('laporan.csv');
            Route::get('laporan/pdf', [Admin\LaporanController::class, 'printPdf'])->name('laporan.pdf');

            Route::get('pengaturan', [Admin\PengaturanController::class, 'edit'])->name('pengaturan.edit');
            Route::put('pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');

            Route::resource('admins', Admin\AdminController::class)
                ->parameters(['admins' => 'admin'])->except('show');

            Route::get('audit', Admin\AuditLogController::class)->name('audit.index');
        });

    Route::middleware(['role:siswa', 'password.changed'])
        ->prefix('siswa')->name('siswa.')
        ->group(function () {
            Route::get('/', Portal\DashboardController::class)->name('dashboard');
            Route::get('tagihan/{tagihan}', Portal\TagihanController::class)->name('tagihan.show');
            Route::post('tagihan/{tagihan}/midtrans/bayar', [MidtransController::class, 'charge'])
                ->name('midtrans.charge');
            Route::post('midtrans/{transaksi}/cek-status', [MidtransController::class, 'cekStatus'])
                ->name('midtrans.cek-status');
            Route::get('riwayat', Portal\RiwayatController::class)->name('riwayat');
        });
});
