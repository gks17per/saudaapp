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
        Schema::table('sale_books', function (Blueprint $table) {
            $table->tinyInteger('division')->default(0)->after('tm_name');//0 For Raipur, 1 For Raighar, 2 for Lodha
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_books', function (Blueprint $table) {
            //
        });
    }
};
