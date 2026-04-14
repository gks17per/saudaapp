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
        Schema::table('sale_book_saudas', function (Blueprint $table) {
            $table->date('upload_date')->nullable(); // Add upload_date column
            $table->date('payment_date')->nullable(); // Add payment_date column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_book_saudas', function (Blueprint $table) {
            $table->dropColumn('upload_date'); // Remove upload_date column
            $table->dropColumn('payment_date'); // Remove payment_date column
        });
    }
};
