<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_template_jastip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_jastip_id')->constrained('template_jastip')->cascadeOnDelete();
            $table->string('nama_item');
            $table->decimal('harga', 12, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_template_jastip');
    }
};
