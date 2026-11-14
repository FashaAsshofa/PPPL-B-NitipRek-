<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_template_jastip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_jastip_id')->constrained('template_jastip')->cascadeOnDelete();
            $table->string('nama_lokasi');
        });

        Schema::create('lokasi_postingan_jastip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('postingan_jastip_id')->constrained('postingan_jastip')->cascadeOnDelete();
            $table->string('nama_lokasi');
        });

        // Kolom lokasi lama (satu string) diganti tabel di atas
        Schema::table('template_jastip', function (Blueprint $table) {
            $table->dropColumn('lokasi');
        });

        Schema::table('postingan_jastip', function (Blueprint $table) {
            $table->dropColumn('lokasi_warung');
        });
    }

    public function down(): void
    {
        Schema::table('template_jastip', function (Blueprint $table) {
            $table->string('lokasi')->nullable();
        });

        Schema::table('postingan_jastip', function (Blueprint $table) {
            $table->string('lokasi_warung')->nullable();
        });

        Schema::dropIfExists('lokasi_postingan_jastip');
        Schema::dropIfExists('lokasi_template_jastip');
    }
};
