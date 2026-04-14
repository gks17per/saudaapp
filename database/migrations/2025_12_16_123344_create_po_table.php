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
        Schema::create('pos', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->date('date');
            $table->string('order_book_by')->nullable();
            $table->unsignedBigInteger('poto_id'); // Foreign key to parties table (po_to)
            $table->unsignedBigInteger('buyer_id'); // Foreign key to parties table (buyers)
            $table->unsignedBigInteger('consignee_id'); // Foreign key to parties table (consignees)
            $table->string('delivery_address')->nullable();
            $table->string('contact_person_number')->nullable();
            $table->enum('type', ['odl', 'dpl', 'none'])->default('none');
            $table->enum('status', ['open', 'approved', 'canceled', 'closed'])->default('open');
            $table->string('brand_type')->nullable();
            $table->string('ptype')->nullable();
            $table->string('delivery_tc')->nullable();
            $table->text('description')->nullable();
            $table->text('remark')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('buyer_id')->references('id')->on('parties');
            $table->foreign('poto_id')->references('id')->on('parties');
            $table->foreign('consignee_id')->references('id')->on('parties');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos');
    }
};
