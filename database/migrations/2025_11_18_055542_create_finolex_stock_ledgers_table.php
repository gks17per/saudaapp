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
        Schema::create('finolex_stock_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finolex_product_id')->constrained('finolex_products')->onDelete('cascade');
            $table->enum('type', ['IN', 'OUT']);
            $table->integer('qty');
            $table->string('reference_no')->nullable();
            $table->string('remarks')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finolex_stock_ledgers');
    }
};
