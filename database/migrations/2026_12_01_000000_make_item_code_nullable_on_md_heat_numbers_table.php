<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow md_heat_numbers.item_code to be NULL for Fitting PFKTR records without Master Item code.
     */
    public function up(): void
    {
        if (Schema::hasTable('md_heat_numbers') && Schema::hasColumn('md_heat_numbers', 'item_code')) {
            Schema::table('md_heat_numbers', function (Blueprint $table) {
                $table->string('item_code', 50)->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations safely if no NULL item_code records exist.
     */
    public function down(): void
    {
        if (Schema::hasTable('md_heat_numbers') && Schema::hasColumn('md_heat_numbers', 'item_code')) {
            $nullCount = DB::table('md_heat_numbers')
                ->whereNull('item_code')
                ->orWhere('item_code', '')
                ->count();

            if ($nullCount > 0) {
                throw new \RuntimeException(
                    "Rollback dibatalkan: terdapat {$nullCount} record pada md_heat_numbers dengan item_code NULL/kosong."
                );
            }

            Schema::table('md_heat_numbers', function (Blueprint $table) {
                $table->string('item_code', 50)->nullable(false)->change();
            });
        }
    }
};
