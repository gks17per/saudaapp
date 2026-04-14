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
        Schema::create('ptmt_do_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ptmt_do_id')->constrained('primary_tmt_dos')->cascadeOnDelete();

            $table->integer('gauge_6mm')->default(0);
            $table->integer('gauge_8mm')->default(0);
            $table->integer('gauge_10mm')->default(0);
            $table->integer('gauge_12mm')->default(0);
            $table->integer('gauge_16mm')->default(0);
            $table->integer('gauge_20mm')->default(0);
            $table->integer('gauge_25mm')->default(0);
            $table->integer('gauge_28mm')->default(0);
            $table->integer('gauge_32mm')->default(0);

            $table->string('remark_6mm')->nullable();
            $table->string('remark_8mm')->nullable();
            $table->string('remark_10mm')->nullable();
            $table->string('remark_12mm')->nullable();
            $table->string('remark_16mm')->nullable();
            $table->string('remark_20mm')->nullable();
            $table->string('remark_25mm')->nullable();
            $table->string('remark_28mm')->nullable();
            $table->string('remark_32mm')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ptmt_do_extras');
    }
};
