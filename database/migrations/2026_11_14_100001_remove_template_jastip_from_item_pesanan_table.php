<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus kolom template_jastip_id (beserta foreign key-nya)
        Schema::table('item_pesanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('template_jastip_id');
            $table->dropForeign(['item_jastip_id']);
        });

        // Jadikan item_jastip_id wajib diisi.
        // FK dibuat ulang dengan cascade, karena SET NULL tidak bisa dipakai pada kolom NOT NULL.
        Schema::table('item_pesanan', function (Blueprint $table) {
            $table->unsignedBigInteger('item_jastip_id')->nullable(false)->change();
            $table->foreign('item_jastip_id')->references('id')->on('item_jastip')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('item_pesanan', function (Blueprint $table) {
            $table->dropForeign(['item_jastip_id']);
        });

        Schema::table('item_pesanan', function (Blueprint $table) {
            $table->unsignedBigInteger('item_jastip_id')->nullable()->change();
            $table->foreign('item_jastip_id')->references('id')->on('item_jastip')->nullOnDelete();
            $table->foreignId('template_jastip_id')->nullable()->constrained('template_jastip')->nullOnDelete();
        });
    }
};
