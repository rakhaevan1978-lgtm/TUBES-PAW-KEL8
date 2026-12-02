
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('kode_order', 30)->unique();

            $table->foreignId('klien_id')
                ->constrained('clients')
                ->restrictOnDelete();

            $table->foreignId('layanan_id')
                ->constrained('services')
                ->restrictOnDelete();

            $table->foreignId('desainer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('judul', 150);
            $table->string('subjudul', 255)->nullable();
            $table->string('warna_tema', 100)->nullable();
            $table->text('referensi')->nullable();
            $table->date('deadline');
            $table->text('catatan')->nullable();

            $table->decimal('harga_standar', 12, 2)->nullable();
            $table->decimal('harga_final', 12, 2)->nullable();

            $table->enum('status', [
                'menunggu_pembayaran',
                'antrian',
                'dikerjakan',
                'revisi',
                'selesai',
            ])->default('menunggu_pembayaran');

            $table->enum('tahap', [
                'sketsa',
                'finishing',
                'final_file',
            ])->nullable();

            $table->string('link_hasil', 2048)->nullable();

            $table->foreignId('dibuat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('selesai_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
