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
        Schema::create('tmt_dispatch_section_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispatch_order_id')->constrained('tmt_dispatch_orders')->cascadeOnDelete();
            $table->string('section');
            $table->decimal('qty', 10, 3);
            $table->string('unit');
            $table->integer('gauge');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tmt_dispatch_section_details');
    }
};
