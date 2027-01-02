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
                $intFields = [
                    'total_stock_given_cases',
                    'total_stock_given_loose_bottles',
                    'total_sold_cases',
                    'total_sold_loose_bottles',
                    'total_replacement_bottles',
                    'total_replacement_cases',
                    'total_unsold_cases',
                    'total_unsold_loose_bottles',
                    'total_shop_visit_count',
                    'total_invoice_created_count',
                    'total_closed_shop_count',
                    'total_return_shop_count',
                ];

                foreach ($intFields as $col) {
                    if (!Schema::hasColumn('driver_daily_settlements', $col)) {
                        $table->integer($col)->default(0)->after('challan_no');
                    }
                }

                if (!Schema::hasColumn('driver_daily_settlements', 'total_cash_collection_amount')) {
                    $table->decimal('total_cash_collection_amount', 12, 2)->default(0)->after('total_return_shop_count');
                }
                if (!Schema::hasColumn('driver_daily_settlements', 'total_online_payment_amount')) {
                    $table->decimal('total_online_payment_amount', 12, 2)->default(0)->after('total_cash_collection_amount');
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
                $cols = [
                    'total_stock_given_cases',
                    'total_stock_given_loose_bottles',
                    'total_sold_cases',
                    'total_sold_loose_bottles',
                    'total_replacement_bottles',
                    'total_replacement_cases',
                    'total_unsold_cases',
                    'total_unsold_loose_bottles',
                    'total_shop_visit_count',
                    'total_invoice_created_count',
                    'total_closed_shop_count',
                    'total_return_shop_count',
                    'total_cash_collection_amount',
                    'total_online_payment_amount',
                ];
                $existing = array_filter($cols, fn ($c) => Schema::hasColumn('driver_daily_settlements', $c));
                if (!empty($existing)) {
                    $table->dropColumn(array_values($existing));
                }
            });
        }
    }
};
