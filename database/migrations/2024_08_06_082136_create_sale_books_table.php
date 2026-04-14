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
        Schema::create('sale_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('party_id')->constrained('parties');
            $table->decimal('rate', 10, 2);
            $table->decimal('qty_booked', 10, 3);
            $table->date('order_date');
            $table->string('booked_by');
            $table->string('tm_name');
            $table->boolean('section');
            $table->boolean('trade_type');
            $table->boolean('status');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_books');
    }
};
