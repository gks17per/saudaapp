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
        Schema::create('payment_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sale_book_sauda_id');
            $table->boolean('billing')->default(0); // 0 = no, 1 = yes
            $table->boolean('sale')->default(0); // 0 = no, 1 = yes
            $table->boolean('account')->default(0); // 0 = no, 1 = yes
            $table->boolean('error')->default(0); // 0 = no, 1 = yes
            $table->timestamps();

            $table->foreign('sale_book_sauda_id')->references('id')->on('sale_book_saudas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_checks');
    }
};
