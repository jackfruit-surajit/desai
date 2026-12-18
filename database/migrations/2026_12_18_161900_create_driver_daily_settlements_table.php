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
        Schema::create('driver_daily_settlements', function (Blueprint $table) {
            $table->id();
            $table->integer('driver_id');
            $table->integer('warehouse_id')->nullable();
            $table->integer('vehicle_id')->nullable();
            $table->integer('route_id')->nullable();
            $table->date('settlement_date')->nullable();
            $table->string('challan_no', 555)->nullable();

            $table->longText('products')->nullable();
            $table->longText('category_totals')->nullable();
            $table->longText('old_receipts')->nullable();
            $table->string('old_receipt_total', 555)->nullable();
            $table->string('sold_total', 555)->nullable();
            $table->string('grand_sold_total', 555)->nullable();

            $table->longText('expenditures')->nullable();
            $table->string('total_expenditure', 555)->nullable();
            $table->longText('credits')->nullable();
            $table->string('total_credit', 555)->nullable();
            $table->longText('online_receipts')->nullable();
            $table->string('online_receipt_total',555)->nullable();

            $table->longText('cash_denominations',)->nullable();

            $table->string('cash_total',555)->nullable();
            $table->string('grand_cash_total',555)->nullable();
            $table->string('difference',555)->nullable();
            $table->longText('remark')->nullable();
            $table->string('delivered_by',555)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_daily_settlements');
    }
};
