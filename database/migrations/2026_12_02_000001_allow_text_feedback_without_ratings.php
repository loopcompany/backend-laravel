<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const RATINGS = ['app_rate', 'tech_rate', 'support_rate'];

    public function up(): void
    {
        $this->changeRatingColumns(true);
    }

    public function down(): void
    {
        foreach (self::RATINGS as $column) {
            if (DB::table('poll_applications')->whereNull($column)->exists()) {
                throw new RuntimeException('Cannot require ratings while text-only feedback exists.');
            }
        }

        $this->changeRatingColumns(false);
    }

    private function changeRatingColumns(bool $nullable): void
    {
        Schema::table('poll_applications', function (Blueprint $table) use ($nullable): void {
            foreach (self::RATINGS as $column) {
                $table->enum($column, ['خوب', 'متوسط', 'ضعیف'])->nullable($nullable)->change();
            }
        });
    }
};
