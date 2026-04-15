<?php

declare(strict_types=1);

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
    Schema::create('labors', function (Blueprint $table) {
        $table->id();
        $table->string('brand');           
        $table->string('unit_category')->nullable(); 
        $table->string('unit_type')->nullable(); 
        // Hapus atau beri nullable pada product_type
        // $table->string('product_type')->nullable(); // Opsional jika ingin tetap ada
        $table->string('warranty_type')->nullable(); 
        $table->string('job_level');       

        $table->integer('price_brand')->default(0);      
        $table->integer('price_technician')->default(0); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('labors');
    }
};