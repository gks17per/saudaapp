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
        Schema::create('primary_tmt_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('party_id')->constrained('parties')->cascadeOnDelete();
            $table->foreignId('brand_id')->constrained('brands')->cascadeOnDelete();
            $table->string('brand_type');
            $table->timestamp('order_date');
            $table->decimal('basic_rate', 10, 3);
            $table->string('material_type');
            $table->string('order_by');

            $table->decimal('size_6_32mm', 10, 3)->default(0);
            $table->decimal('size_6mm', 10, 3)->default(0);
            $table->decimal('size_8mm', 10, 3)->default(0);
            $table->decimal('size_10mm', 10, 3)->default(0);
            $table->decimal('size_12mm', 10, 3)->default(0);
            $table->decimal('size_16mm', 10, 3)->default(0);
            $table->decimal('size_20mm', 10, 3)->default(0);
            $table->decimal('size_25mm', 10, 3)->default(0);
            $table->decimal('size_28mm', 10, 3)->default(0);
            $table->decimal('size_32mm', 10, 3)->default(0);

            // qty_booked = sum of all size columns
            $table->decimal('qty_booked', 10, 3)->storedAs('size_6_32mm + size_6mm + size_8mm + size_10mm + size_12mm + size_16mm + size_20mm + size_25mm + size_28mm + size_32mm');

            $table->string('status')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('primary_tmt_orders');
    }
};
