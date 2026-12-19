<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\DriverDailySettlement;
use App\Models\DriverWarehouse;
use Illuminate\Http\Request;

class WarehouseSettlementController extends Controller
{
    /**
     * Display consolidated Warehouse Daily Settlement list for Super Admin.
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('date') ? $request->date : null;
        $selectedWarehouseId = $request->filled('warehouse_id') ? (int) $request->warehouse_id : null;

        $warehouses = Admin::where('role_id', 4)
            ->where('is_hidden', 0)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        $warehouseMap = $warehouses->keyBy('id');

        // Map driver_id -> warehouse_id for settlements that don't store warehouse_id explicitly
        $driverWarehouseMap = DriverWarehouse::pluck('warehouse_id', 'driver_id')->toArray();

        $query = DriverDailySettlement::leftJoin('admins as drivers', 'driver_daily_settlements.driver_id', '=', 'drivers.id')
            ->select('driver_daily_settlements.*', 'drivers.name as driver_name')
            ->orderBy('driver_daily_settlements.settlement_date', 'desc')
            ->orderBy('driver_daily_settlements.id', 'desc');

        if ($selectedDate) {
            $query->whereDate('driver_daily_settlements.settlement_date', $selectedDate);
        }

        $allSettlements = $query->get();

        // Group settlements by (warehouse_id, settlement_date)
        $grouped = [];
        foreach ($allSettlements as $s) {
            $wid = $s->warehouse_id ? (int) $s->warehouse_id : ($driverWarehouseMap[$s->driver_id] ?? null);
            if (!$wid) {
                continue;
            }
            if ($selectedWarehouseId && (int) $wid !== $selectedWarehouseId) {
                continue;
            }

            $dateStr = $s->settlement_date ? $s->settlement_date->format('Y-m-d') : 'unknown';
            $key = $wid . '_' . $dateStr;

            if (!isset($grouped[$key])) {
                $wObj = $warehouseMap->get($wid) ?? Admin::find($wid);
                $grouped[$key] = [
                    'warehouse_id'         => $wid,
                    'warehouse_name'       => $wObj->name ?? ('Warehouse #' . $wid),
                    'settlement_date'      => $dateStr,
                    'settlement_date_fmt'  => $s->settlement_date ? $s->settlement_date->format('d M, Y') : '-',
                    'drivers_count'        => 0,
                    'sold_total'           => 0.0,
                    'old_receipt_total'    => 0.0,
                    'grand_sold_total'     => 0.0,
                    'cash_total'           => 0.0,
                    'total_expenditure'    => 0.0,
                    'total_credit'         => 0.0,
                    'online_receipt_total' => 0.0,
                    'grand_cash_total'     => 0.0,
                    'difference'           => 0.0,
                ];
            }

            $grouped[$key]['drivers_count'] += 1;
            $grouped[$key]['sold_total'] += (float) $s->sold_total;
            $grouped[$key]['old_receipt_total'] += (float) $s->old_receipt_total;
            $grouped[$key]['grand_sold_total'] += (float) $s->grand_sold_total;
            $grouped[$key]['cash_total'] += (float) $s->cash_total;
            $grouped[$key]['total_expenditure'] += (float) $s->total_expenditure;
            $grouped[$key]['total_credit'] += (float) $s->total_credit;
            $grouped[$key]['online_receipt_total'] += (float) $s->online_receipt_total;
            $grouped[$key]['grand_cash_total'] += (float) $s->grand_cash_total;
            $grouped[$key]['difference'] += (float) $s->difference;
        }

        $warehouseSettlements = array_values($grouped);

        $totalReports = count($warehouseSettlements);
        $overallGrandSold = collect($warehouseSettlements)->sum('grand_sold_total');
        $overallCashTotal = collect($warehouseSettlements)->sum('cash_total');
        $overallOnlineCredit = collect($warehouseSettlements)->sum(fn ($r) => $r['online_receipt_total'] + $r['total_credit']);
        $overallExpenses = collect($warehouseSettlements)->sum('total_expenditure');

        return view('admin.warehouse_settlements.index', compact(
            'warehouses',
            'selectedDate',
            'selectedWarehouseId',
            'warehouseSettlements',
            'totalReports',
            'overallGrandSold',
            'overallCashTotal',
            'overallOnlineCredit',
            'overallExpenses'
        ));
    }

    /**
     * View consolidated Challan Report for a specific warehouse and date from Admin Panel.
     */
    public function challanReport(Request $request)
    {
        $warehouse_id = (int) $request->get('warehouse_id');
        $warehouse = Admin::find($warehouse_id);
        if (!$warehouse) {
            return redirect()->route('admin-warehouse-settlements')->with('error_msg', 'Invalid warehouse selected.');
        }

        $reportDate = $request->filled('date') ? $request->date : date('Y-m-d');

        $driverIds = DriverWarehouse::where('warehouse_id', $warehouse_id)
            ->pluck('driver_id')
            ->toArray();

        $settlements = DriverDailySettlement::leftJoin('admins', 'driver_daily_settlements.driver_id', '=', 'admins.id')
            ->select('driver_daily_settlements.*', 'admins.name as driver_name')
            ->whereIn('driver_daily_settlements.driver_id', $driverIds)
            ->where(function ($q) use ($warehouse_id) {
                $q->where('driver_daily_settlements.warehouse_id', $warehouse_id)
                  ->orWhereNull('driver_daily_settlements.warehouse_id');
            })
            ->whereDate('driver_daily_settlements.settlement_date', $reportDate)
            ->orderBy('driver_daily_settlements.id', 'asc')
            ->get();

        $todayCategories = [
            'PET'   => ['cash' => 0.0, 'crates' => 0.0],
            'WATER' => ['cash' => 0.0, 'crates' => 0.0],
            'JUICE' => ['cash' => 0.0, 'crates' => 0.0],
            'MILK'  => ['cash' => 0.0, 'crates' => 0.0],
        ];

        $denomTotals = [
            'note_500'     => 0,
            'note_200'     => 0,
            'note_100'     => 0,
            'note_50'      => 0,
            'note_20'      => 0,
            'note_10'      => 0,
            'note_5'       => 0,
            'coins_amount' => 0.0,
            'cash_total'   => 0.0,
        ];

        $allExpenses = [];
        $totalExpenses = 0.0;
        $totalPending = 0.0;

        $normalizeCategory = function ($cat) {
            $c = strtoupper(trim((string) $cat));
            if (in_array($c, ['CSD', 'PET', 'SODA', 'DRINKS', 'CAN'])) return 'PET';
            if (str_contains($c, 'WATER')) return 'WATER';
            if (str_contains($c, 'JUICE')) return 'JUICE';
            if (str_contains($c, 'MILK') || str_contains($c, 'LASSI')) return 'MILK';
            return 'PET';
        };

        foreach ($settlements as $s) {
            $products = is_array($s->products) ? $s->products : [];
            $hasProductCash = false;
            foreach ($products as $p) {
                $catKey = $normalizeCategory($p['category'] ?? '');
                $crates = (float) ($p['sold_cases'] ?? 0);
                $sub = (float) ($p['sub_total'] ?? 0);
                $todayCategories[$catKey]['crates'] += $crates;
                $todayCategories[$catKey]['cash'] += $sub;
                if ($sub > 0) $hasProductCash = true;
            }
            if (!$hasProductCash && is_array($s->category_totals)) {
                $todayCategories['PET']['cash'] += (float) ($s->category_totals['csd_total'] ?? ($s->category_totals['pet_total'] ?? 0));
                $todayCategories['WATER']['cash'] += (float) ($s->category_totals['water_total'] ?? 0);
                $todayCategories['JUICE']['cash'] += (float) ($s->category_totals['juice_total'] ?? 0);
                $todayCategories['MILK']['cash'] += (float) ($s->category_totals['milk_total'] ?? 0);
            }

            $cd = is_array($s->cash_denominations) ? $s->cash_denominations : [];
            $denomTotals['note_500'] += (int) ($cd['note_500'] ?? 0);
            $denomTotals['note_200'] += (int) ($cd['note_200'] ?? 0);
            $denomTotals['note_100'] += (int) ($cd['note_100'] ?? 0);
            $denomTotals['note_50'] += (int) ($cd['note_50'] ?? 0);
            $denomTotals['note_20'] += (int) ($cd['note_20'] ?? 0);
            $denomTotals['note_10'] += (int) ($cd['note_10'] ?? 0);
            $denomTotals['note_5'] += (int) ($cd['note_5'] ?? 0);
            $denomTotals['coins_amount'] += (float) ($cd['coins_amount'] ?? 0);
            $denomTotals['cash_total'] += (float) $s->cash_total;

            $exps = is_array($s->expenditures) ? $s->expenditures : [];
            foreach ($exps as $e) {
                $allExpenses[] = [
                    'driver' => $s->driver_name ?? ($s->delivered_by ?? ('Driver #' . $s->driver_id)),
                    'type'   => $e['type'] ?? 'Expense',
                    'amount' => (float) ($e['amount'] ?? 0),
                    'remark' => $e['remark'] ?? '',
                ];
            }
            $totalExpenses += (float) $s->total_expenditure;
            $totalPending += (float) $s->total_credit;
        }

        $monthStart = date('Y-m-01', strtotime($reportDate));
        $dayOfMonth = max(1, (int) date('j', strtotime($reportDate)));
        $daysInMonth = (int) date('t', strtotime($reportDate));

        $mtdSettlements = DriverDailySettlement::whereIn('driver_id', $driverIds)
            ->where(function ($q) use ($warehouse_id) {
                $q->where('warehouse_id', $warehouse_id)
                  ->orWhereNull('warehouse_id');
            })
            ->whereDate('settlement_date', '>=', $monthStart)
            ->whereDate('settlement_date', '<=', $reportDate)
            ->get();

        $mtdMatrix = [
            'PET'         => ['cash' => 0.0, 'crates' => 0.0, 'rate' => 0.0, 'projected' => 0.0],
            'WATER'       => ['cash' => 0.0, 'crates' => 0.0, 'rate' => 0.0, 'projected' => 0.0],
            'JUICE'       => ['cash' => 0.0, 'crates' => 0.0, 'rate' => 0.0, 'projected' => 0.0],
            'MILK'        => ['cash' => 0.0, 'crates' => 0.0, 'rate' => 0.0, 'projected' => 0.0],
            'GRAND_TOTAL' => ['cash' => 0.0, 'crates' => 0.0, 'rate' => 0.0, 'projected' => 0.0],
        ];

        foreach ($mtdSettlements as $ms) {
            $prods = is_array($ms->products) ? $ms->products : [];
            foreach ($prods as $p) {
                $catKey = $normalizeCategory($p['category'] ?? '');
                $mtdMatrix[$catKey]['crates'] += (float) ($p['sold_cases'] ?? 0);
                $mtdMatrix[$catKey]['cash'] += (float) ($p['sub_total'] ?? 0);
            }
        }

        foreach (['PET', 'WATER', 'JUICE', 'MILK'] as $k) {
            $mtdMatrix['GRAND_TOTAL']['cash'] += $mtdMatrix[$k]['cash'];
            $mtdMatrix['GRAND_TOTAL']['crates'] += $mtdMatrix[$k]['crates'];
        }

        foreach ($mtdMatrix as $k => &$m) {
            $m['rate'] = $m['crates'] > 0 ? ($m['cash'] / $m['crates']) : 0.0;
            $m['projected'] = ($m['crates'] / $dayOfMonth) * $daysInMonth;
        }
        unset($m);

        $reportAction = route('admin-warehouse-challan-report');
        $backUrl = route('admin-warehouse-settlements');
        $isAdminView = true;

        return view('warehouse.driver_daily_settlement.challan_report', compact(
            'warehouse',
            'reportDate',
            'settlements',
            'todayCategories',
            'denomTotals',
            'allExpenses',
            'totalExpenses',
            'totalPending',
            'mtdMatrix',
            'reportAction',
            'backUrl',
            'isAdminView'
        ));
    }
}
