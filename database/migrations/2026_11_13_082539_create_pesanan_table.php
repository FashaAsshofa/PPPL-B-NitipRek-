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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('postingan_jastip_id')->constrained('postingan_jastip')->cascadeOnDelete();
            $table->foreignId('alamat_pengantaran_id')->constrained('alamat_pengantaran')->restrictOnDelete();
            $table->string('status')->default('menunggu'); 
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->dateTime('tgl_pesan')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
