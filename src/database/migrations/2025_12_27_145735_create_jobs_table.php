<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('jobId')->nullable();
            $table->string('technician')->default('ADMIN');
            $table->string('customer');
            $table->string('brand');
            $table->string('unit_category')->nullable(); // Contoh: AC, TV
            $table->string('product_type')->nullable();  // Menyimpan Level (Major/Minor)

            // Kolom Pengerjaan Detail
            $table->string('pengerjaan')->nullable();

            $table->string('status')->default('NEW');
            $table->string('is_complain')->default('tidak');
            $table->string('warranty_status')->nullable();   // WARRANTY / OUT WARRANTY
            $table->string('warranty_type')->nullable();     // Deskripsi Pekerjaan Master

            // --- BAGIAN KRUSIAL: DUA HARGA ---
            $table->bigInteger('price_buyer')->default(0); // Hak Teknisi / Modal
            $table->bigInteger('price_boss')->default(0);  // Klaim Brand / Omzet
            // ---------------------------------

            $table->bigInteger('transport')->default(0);
            $table->bigInteger('part_profit')->default(0);

            $table->date('date_input');
            $table->text('note')->nullable();

            // Kolom Riwayat Update (Service Note)
            $table->json('update_histories')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
