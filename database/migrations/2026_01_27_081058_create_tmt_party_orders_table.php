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
        Schema::create('tmt_party_orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('party_id')->constrained('parties');
            $table->foreignId('brand_id')->constrained('brands');

            $table->decimal('basic_rate', 10, 2);

            $table->decimal('qty_booked', 10, 3);

            $table->date('order_date');

            $table->string('booked_by');
            $table->string('tm_name');

            $table->integer('division');
            $table->string('material_type');

            $table->boolean('section')->default(0);
            $table->boolean('trade_type')->default(0);
            $table->boolean('status')->default(1);

            $table->foreignId('user_id')->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tmt_party_orders');
    }
};
