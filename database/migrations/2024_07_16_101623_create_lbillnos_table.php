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
        Schema::create('lbillnos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('do_number_id'); // Foreign key to dispatches table
            $table->date('bill_date');
            $table->string('billno')->unique(); // Add unique constraint to billno
            $table->decimal('amount', 10, 2); // Optional: made amount nullable
            $table->decimal('received_amount', 10, 2)->default(0); // Default received_amount to 0
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('do_number_id')->references('id')->on('local_dispatches');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lbillnos');
    }
};
