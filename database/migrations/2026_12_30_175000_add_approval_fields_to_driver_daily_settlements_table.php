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
                if (!Schema::hasColumn('driver_daily_settlements', 'approval_status')) {
                    $table->string('approval_status', 50)->default('pending')->after('delivered_by');
                }
                if (!Schema::hasColumn('driver_daily_settlements', 'received_by')) {
                    $table->string('received_by', 255)->nullable()->after('approval_status');
                }
                if (!Schema::hasColumn('driver_daily_settlements', 'account_by')) {
                    $table->string('account_by', 255)->nullable()->after('received_by');
                }
                if (!Schema::hasColumn('driver_daily_settlements', 'approved_by')) {
                    $table->unsignedBigInteger('approved_by')->nullable()->after('account_by');
                }
                if (!Schema::hasColumn('driver_daily_settlements', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable()->after('approved_by');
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
                $cols = [];
                foreach (['approval_status', 'received_by', 'account_by', 'approved_by', 'approved_at'] as $col) {
                    if (Schema::hasColumn('driver_daily_settlements', $col)) {
                        $cols[] = $col;
                    }
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
