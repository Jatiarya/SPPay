<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tagihan', function (Blueprint $table) {
            $table->string('keterangan_dispensasi')->nullable()->after('potongan');
            $table->unsignedTinyInteger('rencana_cicilan')->nullable()->after('jatuh_tempo');
            $table->string('catatan_cicilan')->nullable()->after('rencana_cicilan');
        });
    }

    public function down(): void
    {
        Schema::table('tagihan', function (Blueprint $table) {
            $table->dropColumn(['keterangan_dispensasi', 'rencana_cicilan', 'catatan_cicilan']);
        });
    }
};
