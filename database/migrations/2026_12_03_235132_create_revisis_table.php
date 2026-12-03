<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revisi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->text('isi_revisi');

            $table->enum('tahap_saat_ini', [
                'sketsa',
                'finishing',
                'final_file',
            ]);

            $table->enum('jenis', [
                'kecil',
                'perubahan_konsep',
            ])->nullable()->default(null);

            $table->enum('keputusan', [
                'menunggu',
                'diterima',
                'ditolak',
            ])->default('menunggu');

            $table->text('catatan_owner')->nullable()->default(null);

            $table->timestamp('dibaca_pada')->nullable()->default(null);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisi');
    }
};