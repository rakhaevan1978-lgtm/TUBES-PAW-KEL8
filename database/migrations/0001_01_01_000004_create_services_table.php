<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->string('nama_layanan', 100)->unique();
    $table->text('deskripsi')->nullable();
    $table->decimal('harga_standar', 12, 2);
    $table->string('satuan', 30)->nullable();
    $table->unsignedInteger('estimasi_hari')->nullable();
    $table->string('gambar', 255)->nullable();
    $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
