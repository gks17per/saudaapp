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
        Schema::create('primary_sauda', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->foreignId('order_id')->constrained('primary_sale_books')->onDelete('cascade'); // Foreign key
            $table->date('dispatch_date');
            $table->decimal('sale_bill', 10, 2);
            $table->decimal('purchase_bill', 10, 2);
            $table->string('invoice_number', 255);
            $table->enum('payment_terms', ['invoice', 'advanced', '5-7 days']);
            $table->decimal('qty_booked', 10, 2)->default(0);
            $table->decimal('size_6mm', 10, 2)->default(0);
            $table->decimal('size_8mm', 10, 2)->default(0);
            $table->decimal('size_10mm', 10, 2)->default(0);
            $table->decimal('size_12mm', 10, 2)->default(0);
            $table->decimal('size_16mm', 10, 2)->default(0);
            $table->decimal('size_20mm', 10, 2)->default(0);
            $table->decimal('size_25mm', 10, 2)->default(0);
            $table->decimal('size_28mm', 10, 2)->default(0);
            $table->decimal('size_32mm', 10, 2)->default(0);
            $table->integer('status')->default(1); // Assuming status is an integer
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Foreign key for user
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('primary_sauda');
    }
};
