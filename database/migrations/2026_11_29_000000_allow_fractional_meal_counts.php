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
        Schema::table('meals', function (Blueprint $table) {
            // Meal counts support one fractional digit, so integer columns truncate valid input.
            $table->decimal('breakfast', 5, 1)->default(0)->change();
            $table->decimal('lunch', 5, 1)->default(0)->change();
            $table->decimal('dinner', 5, 1)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meals', function (Blueprint $table) {
            $table->tinyInteger('breakfast')->default(0)->change();
            $table->tinyInteger('lunch')->default(0)->change();
            $table->tinyInteger('dinner')->default(0)->change();
        });
    }
};

