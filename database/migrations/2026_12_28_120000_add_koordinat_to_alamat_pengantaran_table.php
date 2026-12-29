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
        Schema::table('alamat_pengantaran', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('detail_alamat');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alamat_pengantaran', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
