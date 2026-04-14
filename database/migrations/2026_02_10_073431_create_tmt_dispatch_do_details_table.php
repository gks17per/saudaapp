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
        Schema::create('tmt_dispatch_do_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispatch_order_id')->constrained('tmt_dispatch_orders')->cascadeOnDelete()->unique();
            $table->foreignId('plant_brand')->constrained('brands')->cascadeOnDelete();
            $table->string('do_number');
            $table->date('do_date');
            $table->decimal('loading', 10, 2);
            $table->decimal('insurance', 10, 2);
            $table->string('payment_terms');
            $table->string('vehicle_details');
            $table->string('consignee_name');
            $table->string('consignee_gst');
            $table->string('consignee_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tmt_dispatch_do_details');
    }
};
