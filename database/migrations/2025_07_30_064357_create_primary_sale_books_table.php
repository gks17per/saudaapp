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
        Schema::create('primary_sale_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('party_id')->constrained('parties');
            $table->decimal('rate', 10, 2);
            $table->decimal('qty_booked', 10, 3);
            $table->date('order_date');
            $table->string('material_type');
            $table->boolean('status');
            $table->decimal('size_6mm', 10, 2)->default(0);
            $table->decimal('size_8mm', 10, 2)->default(0);
            $table->decimal('size_10mm', 10, 2)->default(0);
            $table->decimal('size_12mm', 10, 2)->default(0);
            $table->decimal('size_16mm', 10, 2)->default(0);
            $table->decimal('size_20mm', 10, 2)->default(0);
            $table->decimal('size_25mm', 10, 2)->default(0);
            $table->decimal('size_28mm', 10, 2)->default(0);
            $table->decimal('size_32mm', 10, 2)->default(0);
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('primary_sale_books');
    }
};
