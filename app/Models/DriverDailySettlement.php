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
}
