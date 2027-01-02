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
            ->get()
            ->map(function ($s) {
                $calc = $s->getComputedSummary();
                $s->sold_total = $calc['sold_total'];
                $s->old_receipt_total = $calc['old_receipt_total'];
                $s->grand_sold_total = $calc['grand_sold_total'];
                $s->total_expenditure = $calc['total_expenditure'];
                $s->total_credit = $calc['total_credit'];
                $s->online_receipt_total = $calc['online_receipt_total'];
                $s->cash_total = $calc['cash_total'];
                $s->grand_cash_total = $calc['grand_cash_total'];
                $s->difference = $calc['difference'];
                return $s;
            });

        $totalSubmissions = $settlements->count();
        $overallSoldTotal = $settlements->sum(fn ($s) => (float) $s->sold_total);
        $overallOldReceiptTotal = $settlements->sum(fn ($s) => (float) $s->old_receipt_total);
        $overallGrandSold = $settlements->sum(fn ($s) => (float) $s->grand_sold_total);
        $overallCashTotal = $settlements->sum(fn ($s) => (float) $s->cash_total);
        $overallOnlineTotal = $settlements->sum(fn ($s) => (float) $s->online_receipt_total);
        $overallExpenseTotal = $settlements->sum(fn ($s) => (float) $s->total_expenditure);
        $overallCreditTotal = $settlements->sum(fn ($s) => (float) $s->total_credit);
        $overallGrandCash = $settlements->sum(fn ($s) => (float) $s->grand_cash_total);
        $overallDifference = round($overallGrandSold - $overallGrandCash, 2);

        return view('warehouse.driver_daily_settlement.index', compact(
            'warehouseDrivers',
            'selectedDate',
            'selectedDriverId',
            'settlements',
            'totalSubmissions',
            'overallSoldTotal',
            'overallOldReceiptTotal',
            'overallGrandSold',
            'overallCashTotal',
            'overallOnlineTotal',
            'overallExpenseTotal',
            'overallCreditTotal',
            'overallGrandCash',
            'overallDifference'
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

        $calc = $settlement->getComputedSummary();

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
                'old_receipt_total'    => $calc['old_receipt_total'],
                'sold_total'           => $calc['sold_total'],
                'grand_sold_total'     => $calc['grand_sold_total'],
                'expenditures'         => $settlement->expenditures ?? [],
                'total_expenditure'    => $calc['total_expenditure'],
                'credits'              => $settlement->credits ?? [],
                'total_credit'         => $calc['total_credit'],
                'online_receipts'      => $settlement->online_receipts ?? [],
                'online_receipt_total' => $calc['online_receipt_total'],
                'cash_denominations'   => $settlement->cash_denominations ?? [],
                'cash_total'           => $calc['cash_total'],
                'grand_cash_total'     => $calc['grand_cash_total'],
                'difference'           => $calc['difference'],
                'remark'               => $settlement->remark ?? '',
                'delivered_by'         => $settlement->delivered_by ?? '',
                'approval_status'      => $settlement->approval_status ?? 'pending',
                'received_by'          => $settlement->received_by ?? '',
                'account_by'           => $settlement->account_by ?? '',
                'approved_at'                     => $settlement->approved_at ? $settlement->approved_at->format('d-m-Y h:i A') : '',
                'total_stock_given_cases'         => (int) ($settlement->total_stock_given_cases ?? 0),
                'total_stock_given_loose_bottles' => (int) ($settlement->total_stock_given_loose_bottles ?? 0),
                'total_sold_cases'                => (int) ($settlement->total_sold_cases ?? 0),
                'total_sold_loose_bottles'        => (int) ($settlement->total_sold_loose_bottles ?? 0),
                'total_replacement_cases'         => (int) ($settlement->total_replacement_cases ?? 0),
                'total_replacement_bottles'       => (int) ($settlement->total_replacement_bottles ?? 0),
                'total_unsold_cases'              => (int) ($settlement->total_unsold_cases ?? 0),
                'total_unsold_loose_bottles'      => (int) ($settlement->total_unsold_loose_bottles ?? 0),
                'total_shop_visit_count'          => (int) ($settlement->total_shop_visit_count ?? 0),
                'total_invoice_created_count'     => (int) ($settlement->total_invoice_created_count ?? 0),
                'total_closed_shop_count'         => (int) ($settlement->total_closed_shop_count ?? 0),
                'total_return_shop_count'         => (int) ($settlement->total_return_shop_count ?? 0),
            ],
        ]);
    }

    /**
     * Approve a driver's daily settlement from the Warehouse Panel.
     */
    public function approve(Request $request, $id)
    {
        $warehouseUser = Auth::guard('backend')->user();
        $warehouse_id = $warehouseUser->id;

        $settlement = DriverDailySettlement::find($id);
        if (!$settlement) {
            return redirect()->back()->with('error_msg', 'Settlement record not found.');
        }

        $isDriverAssigned = DriverWarehouse::where('warehouse_id', $warehouse_id)
            ->where('driver_id', $settlement->driver_id)
            ->exists();

        if (!$isDriverAssigned) {
            return redirect()->back()->with('error_msg', 'Driver is not assigned to your warehouse.');
        }

        if ($settlement->approval_status === 'approved') {
            return redirect()->back()->with('success', 'This daily settlement is already approved.');
        }

        $settlement->update([
            'warehouse_id'    => $settlement->warehouse_id ?: $warehouse_id,
            'approval_status' => 'approved',
            'received_by'     => $request->filled('received_by') ? trim($request->input('received_by')) : $warehouseUser->name,
            'account_by'      => $request->filled('account_by') ? trim($request->input('account_by')) : $warehouseUser->name,
            'approved_by'     => $warehouse_id,
            'approved_at'     => now(),
        ]);

        return redirect()->back()->with('success', 'Driver daily settlement approved successfully.');
    }

    /**
     * Consolidated Warehouse Challan Report across all drivers for a selected date.
     */
    public function challanReport(Request $request)
    {
        $warehouse = Auth::guard('backend')->user();
        $warehouse_id = $warehouse->id;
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

        // Today's category Cash & Crates
        $todayCategories = [
            'PET'   => ['cash' => 0.0, 'crates' => 0.0],
            'WATER' => ['cash' => 0.0, 'crates' => 0.0],
            'JUICE' => ['cash' => 0.0, 'crates' => 0.0],
            'MILK'  => ['cash' => 0.0, 'crates' => 0.0],
        ];

        // Consolidated Cash Denominations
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
            // Products -> crates & cash per category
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

            // Cash Denominations (using verified computed summary)
            $calc = $s->getComputedSummary();
            $cd = is_array($s->cash_denominations) ? $s->cash_denominations : [];
            $denomTotals['note_500'] += (int) ($cd['note_500'] ?? 0);
            $denomTotals['note_200'] += (int) ($cd['note_200'] ?? 0);
            $denomTotals['note_100'] += (int) ($cd['note_100'] ?? 0);
            $denomTotals['note_50'] += (int) ($cd['note_50'] ?? 0);
            $denomTotals['note_20'] += (int) ($cd['note_20'] ?? 0);
            $denomTotals['note_10'] += (int) ($cd['note_10'] ?? 0);
            $denomTotals['note_5'] += (int) ($cd['note_5'] ?? 0);
            $denomTotals['coins_amount'] += (float) ($cd['coins_amount'] ?? 0);
            $denomTotals['cash_total'] += $calc['cash_total'];
            $s->cash_total = $calc['cash_total'];

            // Expenses
            $exps = is_array($s->expenditures) ? $s->expenditures : [];
            foreach ($exps as $e) {
                $amt = (float) ($e['amount'] ?? 0);
                $allExpenses[] = [
                    'driver' => $s->driver_name ?? ($s->delivered_by ?? ('Driver #' . $s->driver_id)),
                    'type'   => $e['type'] ?? 'Expense',
                    'amount' => $amt,
                    'remark' => $e['remark'] ?? '',
                ];
            }
            $totalExpenses += $calc['total_expenditure'];
            $totalPending += $calc['total_credit'];
        }

        // Month-to-date ("Total Till Today") matrix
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
            $hasProdCash = false;
            foreach ($prods as $p) {
                $catKey = $normalizeCategory($p['category'] ?? '');
                $crates = (float) ($p['sold_cases'] ?? 0);
                $sub = (float) ($p['sub_total'] ?? 0);
                $mtdMatrix[$catKey]['crates'] += $crates;
                $mtdMatrix[$catKey]['cash'] += $sub;
                if ($sub > 0) {
                    $hasProdCash = true;
                }
            }
            if (!$hasProdCash && is_array($ms->category_totals)) {
                $mtdMatrix['PET']['cash'] += (float) ($ms->category_totals['csd_total'] ?? ($ms->category_totals['pet_total'] ?? 0));
                $mtdMatrix['WATER']['cash'] += (float) ($ms->category_totals['water_total'] ?? 0);
                $mtdMatrix['JUICE']['cash'] += (float) ($ms->category_totals['juice_total'] ?? 0);
                $mtdMatrix['MILK']['cash'] += (float) ($ms->category_totals['milk_total'] ?? 0);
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

        return view('warehouse.driver_daily_settlement.challan_report', compact(
            'warehouse',
            'reportDate',
            'settlements',
            'todayCategories',
            'denomTotals',
            'allExpenses',
            'totalExpenses',
            'totalPending',
            'mtdMatrix'
        ));
    }
}
