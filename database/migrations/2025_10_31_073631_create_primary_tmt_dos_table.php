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
        Schema::create('primary_tmt_dos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ptmt_sale_id')->constrained('primary_tmt_sales')->cascadeOnDelete();
            $table->foreignId('party_id')->constrained('parties')->cascadeOnDelete();
            $table->string('do_number')->nullable();
            $table->timestamp('do_date');
            $table->string('billing_via');
            $table->string('consignee_name');
            $table->string('consignee_gst');
            $table->string('consignee_address');
            $table->string('payment_term');
            $table->string('vehicle_detail');
            $table->decimal('freight', 10, 2)->nullable();
            $table->decimal('loading', 10, 2)->nullable();
            $table->decimal('insurance', 10, 2)->nullable();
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
        Schema::dropIfExists('primary_tmt_dos');
    }
};
