<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_ajaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 20)->unique();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 30)->unique();
            $table->unsignedTinyInteger('tingkat');
            $table->timestamps();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
            $table->string('nis', 30)->unique();
            $table->string('nama', 100);
            $table->string('nama_wali', 100)->nullable();
            $table->string('telepon_wali', 20)->nullable();
            $table->unsignedBigInteger('potongan')->default(0);
            $table->string('keterangan_potongan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('tarif_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
            $table->unsignedBigInteger('nominal');
            $table->timestamps();
            $table->unique(['tahun_ajaran_id', 'kelas_id']);
        });

        // Semua nominal disimpan sebagai bilangan bulat rupiah.
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->date('periode');
            $table->string('nama_kelas', 30);
            $table->unsignedBigInteger('nominal');
            $table->unsignedBigInteger('potongan')->default(0);
            $table->unsignedBigInteger('total');
            $table->unsignedBigInteger('terbayar')->default(0);
            $table->date('jatuh_tempo')->index();
            $table->string('status', 10)->default('belum')->index();
            $table->timestamps();
            $table->unique(['siswa_id', 'periode']);
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihan')->restrictOnDelete();
            $table->string('nomor', 40)->unique();
            $table->uuid('referensi')->unique();
            $table->unsignedBigInteger('jumlah');
            $table->string('metode', 10)->default('tunai');
            $table->dateTime('dibayar_pada')->index();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('dibatalkan_pada')->nullable();
            $table->foreignId('dibatalkan_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('alasan_batal')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('aksi', 50)->index();
            $table->string('subjek_tipe', 100)->nullable();
            $table->unsignedBigInteger('subjek_id')->nullable();
            $table->string('deskripsi');
            $table->json('data')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        foreach (['audit_logs', 'pembayaran', 'tagihan', 'tarif_spp', 'siswa', 'kelas', 'tahun_ajaran'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
