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
        Schema::create('finolex_dispatch_products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('finolex_dispatch_id')
                ->constrained('finolex_dispatches')
                ->onDelete('cascade');

            $table->foreignId('item_id')
                ->constrained('finolex_products')   // links to products table
                ->onDelete('cascade');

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
        Schema::dropIfExists('sika_dispatch_products');
    }
};
