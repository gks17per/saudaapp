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
        Schema::create('sale_book_saudas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('sale_book_id');
            $table->date('dispatch_date');
            $table->decimal('sale_bill', 10, 2);
            $table->decimal('purchase_bill', 10, 2);
            $table->decimal('qty_booked', 10, 3);
            $table->boolean('payment_done')->default(0); // 0 = no, 1 = yes
            $table->boolean('recovery_done')->default(0); // 0 = no, 1 = yes
            $table->string('invoice_number');
            $table->boolean('including_above')->default(0); // 0 = no, 1 = yes
            $table->tinyInteger('status')->default(1); // 1 = active, 0 = inactive
            $table->tinyInteger('confirm_status')->default(0); // 0 = pending, 1 = confirmed, 2 = approved, 3 = rejected
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('purchase_id')->references('id')->on('purchases');
            $table->foreign('sale_book_id')->references('id')->on('sale_books');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_book_saudas');
    }
};
