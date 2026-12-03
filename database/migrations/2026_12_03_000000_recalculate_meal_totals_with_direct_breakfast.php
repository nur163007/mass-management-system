<?php

use App\Models\Meal;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Recalculate total_meal_count with breakfast counted directly (1x) as entered.
     */
    public function up(): void
    {
        Meal::query()->chunkById(200, function ($meals) {
            foreach ($meals as $meal) {
                $meal->total_meal_count = $meal->calculateTotalMealCount();
                $meal->saveQuietly();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Meal::query()->chunkById(200, function ($meals) {
            foreach ($meals as $meal) {
                $total = ($meal->breakfast * 0.5)
                    + $meal->lunch
                    + $meal->dinner
                    + (($meal->lunch_only_curry ?? 0) * 0.75)
                    + (($meal->dinner_only_curry ?? 0) * 0.75);
                $meal->total_meal_count = round($total, 2);
                $meal->saveQuietly();
            }
        });
    }
};
