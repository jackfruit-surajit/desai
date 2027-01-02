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
        if (Schema::hasTable('driver_daily_settlements')) {
            Schema::table('driver_daily_settlements', function (Blueprint $table) {
                if (!Schema::hasColumn('driver_daily_settlements', 'total_replacement_loose_bottles')) {
                    $table->integer('total_replacement_loose_bottles')
                        ->default(0)
                        ->after('total_replacement_cases');
                }

                if (!Schema::hasColumn('driver_daily_settlements', 'total_invoice_amount')) {
                    $table->decimal('total_invoice_amount', 12, 2)
                        ->default(0)
                        ->after('total_invoice_created_count');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('driver_daily_settlements')) {
            Schema::table('driver_daily_settlements', function (Blueprint $table) {
                $cols = ['total_replacement_loose_bottles', 'total_invoice_amount'];
                $existing = array_filter($cols, fn ($c) => Schema::hasColumn('driver_daily_settlements', $c));
                if (!empty($existing)) {
                    $table->dropColumn(array_values($existing));
                }
            });
        }
    }
};
