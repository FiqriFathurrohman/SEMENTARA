<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            // Kita tambahkan kolom ini ke tabel jobs agar sinkron dengan labors
            $table->integer('price_brand')->default(0)->after('status');
            $table->integer('price_technician')->default(0)->after('price_brand');
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn(['price_brand', 'price_technician']);
        });
    }
};