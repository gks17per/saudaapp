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
        Schema::create('po_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('po_id')->constrained('pos')->onDelete('cascade');
            $table->string('item');
            $table->decimal('qty', 8, 2);
            $table->string('unit');
            $table->decimal('rate', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('po_products');
    }
};
