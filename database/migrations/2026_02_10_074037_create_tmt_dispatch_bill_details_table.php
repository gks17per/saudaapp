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
        Schema::create('tmt_dispatch_bill_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispatch_order_id')->constrained('tmt_dispatch_orders')->cascadeOnDelete()->unique(); // one-to-one
            $table->decimal('sale_bill_amount', 12, 2);
            $table->decimal('purchase_bill_amount', 12, 2);
            $table->boolean('including_above');
            $table->date('invoice_date');
            $table->string('invoice_number');
            $table->integer('division')->nullable();
            $table->date('payment_date')->nullable();
            $table->decimal('payment_amount', 12, 2)->default(0);
            $table->boolean('transport_payment');
            $table->decimal('transport_bill_amount', 12, 2);
            $table->boolean('transport_bill_paid');
            $table->foreignId('bill_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('payment_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('transport_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tmt_dispatch_bill_details');
    }
};
