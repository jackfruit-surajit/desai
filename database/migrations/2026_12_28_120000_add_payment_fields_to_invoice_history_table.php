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
        if (Schema::hasTable('invoice_history')) {
            Schema::table('invoice_history', function (Blueprint $table) {
                if (!Schema::hasColumn('invoice_history', 'payment_mode')) {
                    $table->string('payment_mode', 100)->nullable()->after('invoice_grand_total');
                }
                if (!Schema::hasColumn('invoice_history', 'payment_status')) {
                    $table->string('payment_status', 100)->default('pending')->after('payment_mode');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('invoice_history')) {
            Schema::table('invoice_history', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('invoice_history', 'payment_mode')) {
                    $cols[] = 'payment_mode';
                }
                if (Schema::hasColumn('invoice_history', 'payment_status')) {
                    $cols[] = 'payment_status';
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
