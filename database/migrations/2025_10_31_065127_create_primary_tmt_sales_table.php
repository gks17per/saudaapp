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
        Schema::create('primary_tmt_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ptmt_order_id')->constrained('primary_tmt_orders')->cascadeOnDelete();
            $table->foreignId('party_id')->constrained('parties')->cascadeOnDelete();
            $table->timestamp('dispatch_date');
            $table->decimal('basic_extra', 10, 3)->default(0);

            $table->decimal('size_6mm', 10, 3)->default(0);
            $table->decimal('size_8mm', 10, 3)->default(0);
            $table->decimal('size_10mm', 10, 3)->default(0);
            $table->decimal('size_12mm', 10, 3)->default(0);
            $table->decimal('size_16mm', 10, 3)->default(0);
            $table->decimal('size_20mm', 10, 3)->default(0);
            $table->decimal('size_25mm', 10, 3)->default(0);
            $table->decimal('size_28mm', 10, 3)->default(0);
            $table->decimal('size_32mm', 10, 3)->default(0);

            // Auto-calculated total_qty
            $table->decimal('total_qty', 10, 3)->storedAs('size_6mm + size_8mm + size_10mm + size_12mm + size_16mm + size_20mm + size_25mm + size_28mm + size_32mm');

            $table->boolean('has_bill')->default(0);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('primary_tmt_sales');
    }
};
