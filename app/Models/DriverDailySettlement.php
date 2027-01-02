<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverDailySettlement extends Model
{
    protected $table = 'driver_daily_settlements';

    protected $fillable = [
        'driver_id',
        'warehouse_id',
        'vehicle_id',
        'route_id',
        'settlement_date',
        'challan_no',
        'total_stock_given_cases',
        'total_stock_given_loose_bottles',
        'total_sold_cases',
        'total_sold_loose_bottles',
        'total_replacement_bottles',
        'total_replacement_cases',
        'total_replacement_loose_bottles',
        'total_unsold_cases',
        'total_unsold_loose_bottles',
        'total_shop_visit_count',
        'total_invoice_created_count',
        'total_invoice_amount',
        'total_closed_shop_count',
        'total_return_shop_count',
        'total_cash_collection_amount',
        'total_online_payment_amount',
        'products',
        'category_totals',
        'old_receipts',
        'old_receipt_total',
        'sold_total',
        'grand_sold_total',
        'expenditures',
        'total_expenditure',
        'credits',
        'total_credit',
        'online_receipts',
        'online_receipt_total',
        'cash_denominations',
        'cash_total',
        'grand_cash_total',
        'difference',
        'remark',
        'delivered_by',
        'approval_status',
        'received_by',
        'account_by',
        'approved_by',
        'approved_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'settlement_date'    => 'date',
        'approved_at'        => 'datetime',
        'products'           => 'array',
        'category_totals'    => 'array',
        'old_receipts'       => 'array',
        'expenditures'       => 'array',
        'credits'            => 'array',
        'online_receipts'    => 'array',
        'cash_denominations' => 'array',
    ];

    public function driver()
    {
        return $this->belongsTo(Admin::class, 'driver_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Admin::class, 'warehouse_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function route()
    {
        return $this->belongsTo(Road::class, 'route_id');
    }

    /**
     * Compute consistent, verified totals for Delivery Challan & Consolidated Challan Report.
     */
    public function getComputedSummary(): array
    {
        $products = is_array($this->products) ? $this->products : [];
        $oldReceipts = is_array($this->old_receipts) ? $this->old_receipts : [];
        $expenditures = is_array($this->expenditures) ? $this->expenditures : [];
        $credits = is_array($this->credits) ? $this->credits : [];
        $onlineReceipts = is_array($this->online_receipts) ? $this->online_receipts : [];
        $cd = is_array($this->cash_denominations) ? $this->cash_denominations : [];

        $soldTotal = !empty($products)
            ? collect($products)->sum(fn ($p) => (float) ($p['sub_total'] ?? 0))
            : (float) ($this->sold_total ?? 0);
        if ($soldTotal == 0 && (float) ($this->sold_total ?? 0) > 0) {
            $soldTotal = (float) $this->sold_total;
        }
        if ($soldTotal == 0 && (float) ($this->total_invoice_amount ?? 0) > 0) {
            $soldTotal = (float) $this->total_invoice_amount;
        }

        $oldReceiptTotal = !empty($oldReceipts)
            ? collect($oldReceipts)->sum(fn ($r) => (float) ($r['amount'] ?? 0))
            : (float) ($this->old_receipt_total ?? 0);
        if ($oldReceiptTotal == 0 && (float) ($this->old_receipt_total ?? 0) > 0) {
            $oldReceiptTotal = (float) $this->old_receipt_total;
        }

        $grandSoldTotal = round($soldTotal + $oldReceiptTotal, 2);

        $totalExpenditure = !empty($expenditures)
            ? collect($expenditures)->sum(fn ($e) => (float) ($e['amount'] ?? 0))
            : (float) ($this->total_expenditure ?? 0);
        if ($totalExpenditure == 0 && (float) ($this->total_expenditure ?? 0) > 0) {
            $totalExpenditure = (float) $this->total_expenditure;
        }

        $totalCredit = !empty($credits)
            ? collect($credits)->sum(fn ($c) => (float) ($c['amount'] ?? 0))
            : (float) ($this->total_credit ?? 0);
        if ($totalCredit == 0 && (float) ($this->total_credit ?? 0) > 0) {
            $totalCredit = (float) $this->total_credit;
        }

        $onlineReceiptTotal = !empty($onlineReceipts)
            ? collect($onlineReceipts)->sum(fn ($o) => (float) ($o['amount'] ?? 0))
            : (float) ($this->online_receipt_total ?? 0);
        if ($onlineReceiptTotal == 0 && (float) ($this->online_receipt_total ?? 0) > 0) {
            $onlineReceiptTotal = (float) $this->online_receipt_total;
        }
        if ($onlineReceiptTotal == 0 && (float) ($this->total_online_payment_amount ?? 0) > 0) {
            $onlineReceiptTotal = (float) $this->total_online_payment_amount;
        }

        if (!empty($cd)) {
            $cashTotal =
                ((int) ($cd['note_500'] ?? 0) * 500) +
                ((int) ($cd['note_200'] ?? 0) * 200) +
                ((int) ($cd['note_100'] ?? 0) * 100) +
                ((int) ($cd['note_50'] ?? 0) * 50) +
                ((int) ($cd['note_20'] ?? 0) * 20) +
                ((int) ($cd['note_10'] ?? 0) * 10) +
                ((int) ($cd['note_5'] ?? 0) * 5) +
                (float) ($cd['coins_amount'] ?? 0);
        } else {
            $cashTotal = (float) ($this->cash_total ?? 0);
        }
        if ($cashTotal == 0 && (float) ($this->cash_total ?? 0) > 0) {
            $cashTotal = (float) $this->cash_total;
        }

        $grandCashTotal = round($cashTotal + $totalExpenditure + $totalCredit + $onlineReceiptTotal, 2);
        $difference = round($grandSoldTotal - $grandCashTotal, 2);

        return [
            'sold_total'           => round($soldTotal, 2),
            'old_receipt_total'    => round($oldReceiptTotal, 2),
            'grand_sold_total'     => $grandSoldTotal,
            'total_expenditure'    => round($totalExpenditure, 2),
            'total_credit'         => round($totalCredit, 2),
            'online_receipt_total' => round($onlineReceiptTotal, 2),
            'cash_total'           => round($cashTotal, 2),
            'grand_cash_total'     => $grandCashTotal,
            'difference'           => $difference,
        ];
    }
}
