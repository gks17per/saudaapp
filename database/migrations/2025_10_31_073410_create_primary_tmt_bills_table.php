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
        Schema::create('primary_tmt_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ptmt_sale_id')->constrained('primary_tmt_sales')->cascadeOnDelete();

            $table->decimal('sale_amount', 10, 2);
            $table->decimal('purchase_amount', 10, 2);
            $table->timestamp('invoice_date');
            $table->string('invoice_number');
            $table->timestamp('payment_date')->nullable();
            $table->decimal('payment_amount', 10, 2)->default(0);

            // Auto-calculated columns
            $table->decimal('balance_amount', 10, 2)->storedAs('sale_amount - payment_amount');
            $table->integer('invoice_month')->storedAs('MONTH(invoice_date)');
            $table->integer('invoice_year')->storedAs('YEAR(invoice_date)');

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('primary_tmt_bills');
    }
};
