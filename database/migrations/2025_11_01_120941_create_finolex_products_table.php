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
        Schema::create('finolex_products', function (Blueprint $table) {
        $table->id();
        $table->integer('material_code')->unique();
        $table->string('material_group')->nullable();
        $table->string('size_in_inch')->nullable();
        $table->string('size_in_mm')->nullable();
        $table->string('material_description');
        $table->string('uom')->nullable();
        $table->string('packaging')->nullable();
        $table->decimal('price_list', 10, 2)->nullable();
        $table->integer('stock_qty')->default(0)->after('price_list');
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
