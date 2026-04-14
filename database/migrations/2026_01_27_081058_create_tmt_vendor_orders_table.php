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
        Schema::create('tmt_vendor_orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('plant_id')->constrained('plants');
            $table->foreignId('brand_id')->constrained('brands');

            $table->date('purchase_date');

            $table->decimal('basic_rate', 10, 2);

            $table->decimal('qty_booked', 8, 2);

            $table->integer('division');
            $table->string('material_type');

            $table->tinyInteger('status')->default(1);

            $table->foreignId('user_id')->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tmt_vendor_orders');
    }
};
