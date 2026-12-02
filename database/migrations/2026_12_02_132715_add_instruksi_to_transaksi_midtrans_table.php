<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_midtrans', function (Blueprint $table) {
            $table->string('channel', 40)->nullable()->after('payment_type');
            $table->text('kode_bayar')->nullable()->after('channel');
            $table->text('qr_url')->nullable()->after('kode_bayar');
            $table->timestamp('kedaluwarsa_pada')->nullable()->after('qr_url');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_midtrans', function (Blueprint $table) {
            $table->dropColumn(['channel', 'kode_bayar', 'qr_url', 'kedaluwarsa_pada']);
        });
    }
};
