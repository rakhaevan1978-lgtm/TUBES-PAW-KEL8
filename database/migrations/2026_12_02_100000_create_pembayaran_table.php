<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Timestamp file ini sengaja SETELAH migration orders (2026_12_02_062105).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('nominal_diterima', 12, 2)->default(0);
            $table->date('tanggal_bayar')->nullable();
            $table->enum('metode', ['qris', 'transfer', 'ewallet'])->nullable();
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'ditahan'])->default('belum_bayar');
            $table->boolean('is_pengecualian')->default(false);
            $table->string('alasan_pengecualian')->nullable();
            $table->string('bukti_catatan')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
