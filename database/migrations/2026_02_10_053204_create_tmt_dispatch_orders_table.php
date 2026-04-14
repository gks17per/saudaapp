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
        Schema::create('tmt_dispatch_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('party_order_id')->constrained('tmt_party_orders')->cascadeOnDelete();
            $table->foreignId('vendor_order_id')->nullable()->constrained('tmt_vendor_orders')->cascadeOnDelete();
            $table->integer('billing_via');
            $table->date('dispatch_date');
            $table->decimal('sale_plus', 10, 2)->default(0);
            $table->decimal('purchase_plus', 10, 2)->default(0);
            $table->decimal('qty_booked', 10, 3);
            $table->string('freight');
            $table->tinyInteger('has_bill')->default(0);
            $table->tinyInteger('vendorChanged')->default(0);
            $table->foreignId('user_id')->constrained('users');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tmt_dispatch_orders');
    }
};
