<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\DriverDailySettlement;
use App\Models\DriverWarehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverDailySettlementController extends Controller
{
    /**
     * Display Driver Daily Settlements list for the logged-in warehouse.
     */
    public function index(Request $request)
    {
        $warehouse_id = Auth::guard('backend')->user()->id;
        $selectedDate = $request->filled('date') ? $request->date : null;
        $selectedDriverId = $request->filled('driver_id') ? (int) $request->driver_id : null;

        // Fetch drivers strictly assigned to this warehouse
        $warehouseDrivers = DriverWarehouse::join('admins', 'driver_warehouse.driver_id', '=', 'admins.id')
            ->where('driver_warehouse.warehouse_id', $warehouse_id)
            ->where('admins.is_hidden', 0)
            ->select(['admins.id', 'admins.name'])
            ->orderBy('admins.name', 'asc')
            ->get();

        $driverIds = $warehouseDrivers->pluck('id')->toArray();

        $query = DriverDailySettlement::with(['driver', 'vehicle', 'route'])
            ->leftJoin('admins', 'driver_daily_settlements.driver_id', '=', 'admins.id')
            ->select('driver_daily_settlements.*', 'admins.name as driver_name')
            ->whereIn('driver_daily_settlements.driver_id', $driverIds)
            ->where(function ($q) use ($warehouse_id) {
                $q->where('driver_daily_settlements.warehouse_id', $warehouse_id)
                  ->orWhereNull('driver_daily_settlements.warehouse_id');
            });

        if ($selectedDate) {
            $query->whereDate('driver_daily_settlements.settlement_date', $selectedDate);
        }

        if ($selectedDriverId) {
            $query->where('driver_daily_settlements.driver_id', $selectedDriverId);
        }

        $settlements = $query->orderBy('driver_daily_settlements.settlement_date', 'desc')
            ->orderBy('driver_daily_settlements.id', 'desc')
            ->get();

        $totalSubmissions = $settlements->count();
        $overallGrandSold = $settlements->sum(fn ($s) => (float) $s->grand_sold_total);
        $overallCashTotal = $settlements->sum(fn ($s) => (float) $s->cash_total);
        $overallOnlineTotal = $settlements->sum(fn ($s) => (float) $s->online_receipt_total);
        $overallExpenseTotal = $settlements->sum(fn ($s) => (float) $s->total_expenditure);
        $overallCreditTotal = $settlements->sum(fn ($s) => (float) $s->total_credit);

        return view('warehouse.driver_daily_settlement.index', compact(
            'warehouseDrivers',
            'selectedDate',
            'selectedDriverId',
            'settlements',
            'totalSubmissions',
            'overallGrandSold',
            'overallCashTotal',
            'overallOnlineTotal',
            'overallExpenseTotal',
            'overallCreditTotal'
        ));
    }

    /**
     * Fetch full Delivery Challan & Report details for modal view.
     */
    public function show($id)
    {
        $warehouse_id = Auth::guard('backend')->user()->id;

        $settlement = DriverDailySettlement::with(['driver', 'warehouse', 'vehicle', 'route'])->find($id);
        if (!$settlement) {
            return response()->json(['status' => 404, 'message' => 'Settlement not found.'], 404);
        }

        $isDriverAssigned = DriverWarehouse::where('warehouse_id', $warehouse_id)
            ->where('driver_id', $settlement->driver_id)
            ->exists();

        if (!$isDriverAssigned) {
            return response()->json(['status' => 403, 'message' => 'Driver is not assigned to your warehouse.'], 403);
        }

        return response()->json([
            'status' => 200,
            'data'   => [
                'id'                   => $settlement->id,
                'challan_no'           => $settlement->challan_no,
                'settlement_date'      => $settlement->settlement_date ? $settlement->settlement_date->format('d-m-Y') : '-',
                'driver_name'          => $settlement->driver->name ?? ('Driver #' . $settlement->driver_id),
                'vehicle_no'           => $settlement->vehicle->vehicle_no ?? ($settlement->vehicle->name ?? '-'),
                'route_name'           => $settlement->route->road_name ?? ($settlement->route->name ?? '-'),
                'products'             => $settlement->products ?? [],
                'category_totals'      => $settlement->category_totals ?? [],
                'old_receipts'         => $settlement->old_receipts ?? [],
                'old_receipt_total'    => (float) $settlement->old_receipt_total,
                'sold_total'           => (float) $settlement->sold_total,
                'grand_sold_total'     => (float) $settlement->grand_sold_total,
                'expenditures'         => $settlement->expenditures ?? [],
                'total_expenditure'    => (float) $settlement->total_expenditure,
                'credits'              => $settlement->credits ?? [],
                'total_credit'         => (float) $settlement->total_credit,
                'online_receipts'      => $settlement->online_receipts ?? [],
                'online_receipt_total' => (float) $settlement->online_receipt_total,
                'cash_denominations'   => $settlement->cash_denominations ?? [],
                'cash_total'           => (float) $settlement->cash_total,
                'grand_cash_total'     => (float) $settlement->grand_cash_total,
                'difference'           => (float) $settlement->difference,
                'remark'               => $settlement->remark ?? '',
                'delivered_by'         => $settlement->delivered_by ?? '',
            ],
        ]);
    }
}
