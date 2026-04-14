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
            $table->decimal('purchase_plus', 10, 2)->after('basic_plus')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_book_saudas', function (Blueprint $table) {
            $table->dropColumn('purchase_plus');
        });
    }
};
