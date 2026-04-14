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
        Schema::create('local_dispatches', function (Blueprint $table) {
            $table->id();
            $table->string('do_number')->unique();
            $table->date('date');
            $table->string('order_book_by')->nullable();
            $table->unsignedBigInteger('buyer_id'); // Foreign key to parties table (buyers)
            $table->string('purchase_order_no')->nullable();
            $table->date('document_date')->nullable();
            $table->unsignedBigInteger('consignee_id'); // Foreign key to parties table (consignees)
            $table->string('delivery_address')->nullable();
            $table->string('contact_person_number')->nullable();
            $table->decimal('basic_rate', 10, 2); // Assuming basic rate as decimal
            $table->decimal('loading', 10, 2);
            $table->decimal('insurance', 10, 2);
            $table->string('brand');
            $table->enum('status', ['open', 'approved', 'canceled', 'closed'])->default('open');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('buyer_id')->references('id')->on('parties');
            $table->foreign('consignee_id')->references('id')->on('parties');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('local_dispatch');
    }
};
