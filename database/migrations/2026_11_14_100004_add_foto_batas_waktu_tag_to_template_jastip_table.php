<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('template_jastip', function (Blueprint $table) {
            $table->string('foto')->nullable();
            $table->time('batas_waktu')->nullable(); // contoh: 19:00
            $table->string('tag')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('template_jastip', function (Blueprint $table) {
            $table->dropColumn(['foto', 'batas_waktu', 'tag']);
        });
    }
};
