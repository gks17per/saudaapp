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
        Schema::create('bpd_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('packaging')->nullable();
            $table->string('unit')->nullable();
            $table->text('description')->nullable();
            $table->decimal('rlp', 10, 2)->nullable();
            $table->decimal('mrp', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpd_products');
    }
};
