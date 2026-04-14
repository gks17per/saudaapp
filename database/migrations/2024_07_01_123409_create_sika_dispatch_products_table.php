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
        Schema::create('sika_dispatch_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sika_dispatch_id')->constrained('sika_dispatches')->onDelete('cascade');
            $table->string('item');
            $table->decimal('qty', 8, 2);
            $table->string('unit');
            $table->decimal('rate', 10, 2);
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('sikaproducts');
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
