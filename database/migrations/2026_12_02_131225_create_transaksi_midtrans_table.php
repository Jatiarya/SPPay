<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_midtrans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('order_id', 64)->unique();
            $table->unsignedBigInteger('jumlah');
            $table->string('snap_token')->nullable();
            $table->string('status', 30)->default('pending'); // pending, settlement, expire, cancel, deny
            $table->string('payment_type', 50)->nullable();
            $table->string('transaction_id', 100)->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->json('payload_webhook')->nullable();
            $table->timestamps();

            $table->index(['tagihan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_midtrans');
    }
};
