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
        Schema::create('local_dispatch_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('local_dispatch_id')->constrained()->onDelete('cascade');
            $table->decimal('ubasic', 10, 2)->nullable();
            $table->string('item');
            $table->decimal('qty', 8, 2);
            $table->decimal('gauge', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('local_dispatch_products');
    }
};
