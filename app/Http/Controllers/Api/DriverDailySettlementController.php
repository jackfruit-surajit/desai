<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverDailySettlement;
use App\Models\Invoice;
use App\Models\InvoiceHistory;
use App\Models\Product;
use App\Models\ShopDeliveryHistory;
use App\Models\ShopProductReplacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DriverDailySettlementController extends Controller
{
    public function getByDriver(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
                'data'    => [],
            ], 422);
        }

        $settlements = DriverDailySettlement::where('driver_id', (int) $request->driver_id)
            // ->orderBy('settlement_date', 'desc')
            ->whereDate('settlement_date', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status'  => 200,
            'message' => $settlements->isNotEmpty()
                ? 'Driver daily settlements fetched successfully.'
                : 'No daily settlements found for this driver.',
            'data'    => $settlements,
        ], 200);
    }

    /**
     * Get driver's daily operational counts & payment collections.
     *
     * GET|POST /api/driver/daily-stats?driver_id=33
     */
    public function dailyStats(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|integer|exists:admins,id',
            'date'      => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
                'data'    => [],
            ], 422);
        }

        $driverId = (int) $request->input('driver_id');
        $reportDate = $request->filled('date')
            ? date('Y-m-d', strtotime($request->input('date')))
            : date('Y-m-d');

        $products = Product::where('status', '1')->get()->keyBy('id');

        // 1. Total stock given
        $assignedRows = DB::table('driver_products')
            ->join('driver_product_details', 'driver_products.id', '=', 'driver_product_details.driver_products_id')
            ->where('driver_products.driver_id', $driverId)
            ->where(function ($q) {
                $q->whereNull('driver_product_details.status')
                  ->orWhere('driver_product_details.status', '!=', '2');
            })
            ->where(function ($q) use ($reportDate) {
                $q->whereDate('driver_products.assign_date', $reportDate)
                  ->orWhere(function ($sub) use ($reportDate) {
                      $sub->whereNull('driver_products.assign_date')
                          ->whereDate('driver_products.created_at', $reportDate);
                  });
            })
            ->select([
                'driver_product_details.product_id',
                DB::raw('COALESCE(SUM(driver_product_details.quantity), 0) as total_cases'),
                DB::raw('COALESCE(SUM(driver_product_details.bottles), 0) as total_bottles'),
            ])
            ->groupBy('driver_product_details.product_id')
            ->get()
            ->keyBy('product_id');

        // 2. Total sold (from invoices)
        $soldRows = DB::table('invoice')
            ->join('invoice_data', 'invoice.id', '=', 'invoice_data.invoice_id')
            ->where('invoice.driver_id', $driverId)
            ->whereDate('invoice.created_at', $reportDate)
            ->select([
                'invoice_data.product_id',
                DB::raw('COALESCE(SUM(invoice_data.quantity), 0) as sold_bottles'),
            ])
            ->groupBy('invoice_data.product_id')
            ->get()
            ->keyBy('product_id');

        // 3. Total replacements
        $replacementRows = DB::table('shop_product_replacements')
            ->where('driver_id', $driverId)
            ->where(function ($q) use ($reportDate) {
                $q->whereDate('replace_date', $reportDate)
                  ->orWhere(function ($sub) use ($reportDate) {
                      $sub->whereNull('replace_date')
                          ->whereDate('created_at', $reportDate);
                  });
            })
            ->select([
                'product_id',
                DB::raw('COALESCE(SUM(cases), 0) as total_cases'),
                DB::raw('COALESCE(SUM(bottles), 0) as total_bottles'),
            ])
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $totalReplacementRecords = ShopProductReplacement::where('driver_id', $driverId)
            ->where(function ($q) use ($reportDate) {
                $q->whereDate('replace_date', $reportDate)
                  ->orWhere(function ($sub) use ($reportDate) {
                      $sub->whereNull('replace_date')
                          ->whereDate('created_at', $reportDate);
                  });
            })
            ->count();

        // 4. Calculate stock given, sold, replacement, unsold across involved products
        $allProductIds = $assignedRows->keys()
            ->merge($soldRows->keys())
            ->merge($replacementRows->keys())
            ->unique();

        $givenBottles = 0;
        $givenCases = 0;
        $givenLoose = 0;

        $soldBottles = 0;
        $soldCases = 0;
        $soldLoose = 0;

        $replacementBottles = 0;
        $replacementCases = 0;
        $replacementLoose = 0;

        $unsoldBottles = 0;
        $unsoldCases = 0;
        $unsoldLoose = 0;

        foreach ($allProductIds as $pid) {
            $p = $products->get($pid) ?? Product::find($pid);
            $bpc = ($p && $p->per_case_quantity > 0) ? (int) $p->per_case_quantity : 24;

            $aRow = $assignedRows->get($pid);
            $pGivenB = $aRow ? (((int) $aRow->total_cases * $bpc) + (int) $aRow->total_bottles) : 0;

            $sRow = $soldRows->get($pid);
            $pSoldB = $sRow ? (int) $sRow->sold_bottles : 0;

            $rRow = $replacementRows->get($pid);
            $pRepB = $rRow ? (((int) $rRow->total_cases * $bpc) + (int) $rRow->total_bottles) : 0;

            $pUnsoldB = max(0, $pGivenB - $pSoldB - $pRepB);

            $givenBottles += $pGivenB;
            $givenCases += intdiv($pGivenB, $bpc);
            $givenLoose += $pGivenB % $bpc;

            $soldBottles += $pSoldB;
            $soldCases += intdiv($pSoldB, $bpc);
            $soldLoose += $pSoldB % $bpc;

            $replacementBottles += $pRepB;
            $replacementCases += intdiv($pRepB, $bpc);
            $replacementLoose += $pRepB % $bpc;

            $unsoldBottles += $pUnsoldB;
            $unsoldCases += intdiv($pUnsoldB, $bpc);
            $unsoldLoose += $pUnsoldB % $bpc;
        }

        // 5, 7, 8. Shop visit, closed shop, and return shop counts
        $deliveryHistoryQuery = ShopDeliveryHistory::where('driver_id', $driverId)
            ->where(function ($q) use ($reportDate) {
                $q->whereDate('delivery_date', $reportDate)
                  ->orWhere(function ($sub) use ($reportDate) {
                      $sub->whereNull('delivery_date')
                          ->whereDate('created_at', $reportDate);
                  });
            });

        $totalShopVisitCount = (clone $deliveryHistoryQuery)->count();
        $totalClosedShopCount = (clone $deliveryHistoryQuery)->where('delivery_status', 2)->count();
        $totalReturnShopCount = (clone $deliveryHistoryQuery)->where('delivery_status', 0)->count();

        // 6. Total invoice created count
        $totalInvoiceCreatedCount = Invoice::where('driver_id', $driverId)
            ->whereDate('created_at', $reportDate)
            ->count();

        // 9 & 10. Cash & Online payment collections from invoice_history
        $invoiceHistories = InvoiceHistory::where('driver_id', $driverId)
            ->whereDate('created_at', $reportDate)
            ->get();

        $cashCollectionCount = 0;
        $cashCollectionAmount = 0.0;
        $onlineCollectionCount = 0;
        $onlineCollectionAmount = 0.0;
        $totalInvoiceAmount = 0.0;

        foreach ($invoiceHistories as $ih) {
            $mode = strtolower(trim((string) $ih->payment_mode));
            $status = strtolower(trim((string) $ih->payment_status));
            $amt = (float) ($ih->invoice_grand_total ?? 0);
            $totalInvoiceAmount += $amt;

            if ($status === 'paid') {
                if ($mode === 'cash') {
                    $cashCollectionCount++;
                    $cashCollectionAmount += $amt;
                } elseif (in_array($mode, ['online', 'upi', 'gpay', 'phonepe', 'paytm', 'bank', 'card'])) {
                    $onlineCollectionCount++;
                    $onlineCollectionAmount += $amt;
                }
            }
        }

        return response()->json([
            'status'  => 200,
            'message' => 'Driver daily stats fetched successfully.',
            'data'    => [
                'driver_id'                        => $driverId,
                'date'                             => $reportDate,
                // 'total_stock_given_count'          => $givenBottles,
                'total_stock_given_cases'          => $givenCases,
                'total_stock_given_loose_bottles'  => $givenLoose,
                // 'total_sold_count'                 => $soldBottles,
                'total_sold_cases'                 => $soldCases,
                'total_sold_loose_bottles'         => $soldLoose,
                // 'total_replacement_count'          => $totalReplacementRecords,
                // 'total_replacement_bottles'        => $replacementBottles,
                'total_replacement_cases'          => $replacementCases,
                'total_replacement_loose_bottles'  => $replacementLoose,
                // 'total_unsold_count'               => $unsoldBottles,
                'total_unsold_cases'               => $unsoldCases,
                'total_unsold_loose_bottles'       => $unsoldLoose,
                'total_shop_visit_count'           => $totalShopVisitCount,
                'total_invoice_created_count'      => $totalInvoiceCreatedCount,
                'total_invoice_amount'             => round($totalInvoiceAmount, 2),
                'total_closed_shop_count'          => $totalClosedShopCount,
                'total_return_shop_count'          => $totalReturnShopCount,
                // 'total_cash_collection_count'      => $cashCollectionCount,
                'total_cash_collection_amount'     => round($cashCollectionAmount, 2),
                // 'total_online_payment_count'       => $onlineCollectionCount,
                'total_online_payment_amount'      => round($onlineCollectionAmount, 2),
            ],
        ], 200);
    }

    /**
     * Get product-wise return, sold, and unsold case & bottle counts
     * for a driver's daily assigned products.
     *
     * GET|POST /api/driver/daily-product-summary?driver_id=33
     */
    public function dailyProductSummary(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|integer|exists:admins,id',
            'date'      => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
                'data'    => [],
            ], 422);
        }

        $driverId = (int) $request->input('driver_id');
        $reportDate = $request->filled('date')
            ? date('Y-m-d', strtotime($request->input('date')))
            : date('Y-m-d');

        $products = Product::where('status', '1')->get()->keyBy('id');

        // 1. Assigned Stock on this date
        $assignedRows = DB::table('driver_products')
            ->join('driver_product_details', 'driver_products.id', '=', 'driver_product_details.driver_products_id')
            ->where('driver_products.driver_id', $driverId)
            ->where(function ($q) {
                $q->whereNull('driver_product_details.status')
                  ->orWhere('driver_product_details.status', '!=', '2');
            })
            ->where(function ($q) use ($reportDate) {
                $q->whereDate('driver_products.assign_date', $reportDate)
                  ->orWhere(function ($sub) use ($reportDate) {
                      $sub->whereNull('driver_products.assign_date')
                          ->whereDate('driver_products.created_at', $reportDate);
                  });
            })
            ->select([
                'driver_product_details.product_id',
                DB::raw('COALESCE(SUM(driver_product_details.quantity), 0) as total_cases'),
                DB::raw('COALESCE(SUM(driver_product_details.bottles), 0) as total_bottles'),
            ])
            ->groupBy('driver_product_details.product_id')
            ->get()
            ->keyBy('product_id');

        // 2. Sold (from invoices)
        $soldRows = DB::table('invoice')
            ->join('invoice_data', 'invoice.id', '=', 'invoice_data.invoice_id')
            ->where('invoice.driver_id', $driverId)
            ->whereDate('invoice.created_at', $reportDate)
            ->select([
                'invoice_data.product_id',
                DB::raw('COALESCE(SUM(invoice_data.quantity), 0) as sold_bottles'),
            ])
            ->groupBy('invoice_data.product_id')
            ->get()
            ->keyBy('product_id');

        // 3. Returns & Carry Forward (from driver_returns)
        $returnRows = DB::table('driver_returns')
            ->where('driver_id', $driverId)
            ->whereDate('return_date', $reportDate)
            ->where(function ($q) {
                $q->where('is_return', 1)
                  ->orWhere('is_carry_forward', 0);
            })
            ->select([
                'product_id',
                DB::raw('COALESCE(SUM(cases), 0) as total_cases'),
                DB::raw('COALESCE(SUM(bottles), 0) as total_bottles'),
            ])
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $carryForwardRows = DB::table('driver_returns')
            ->where('driver_id', $driverId)
            ->whereDate('return_date', $reportDate)
            ->where('is_carry_forward', 1)
            ->where(function ($q) {
                $q->whereNull('is_return')
                  ->orWhere('is_return', 0);
            })
            ->select([
                'product_id',
                DB::raw('COALESCE(SUM(cases), 0) as total_cases'),
                DB::raw('COALESCE(SUM(bottles), 0) as total_bottles'),
            ])
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        // 4. Replacements (from shop_product_replacements)
        $replacementRows = DB::table('shop_product_replacements')
            ->where('driver_id', $driverId)
            ->where(function ($q) use ($reportDate) {
                $q->whereDate('replace_date', $reportDate)
                  ->orWhere(function ($sub) use ($reportDate) {
                      $sub->whereNull('replace_date')
                          ->whereDate('created_at', $reportDate);
                  });
            })
            ->select([
                'product_id',
                DB::raw('COALESCE(SUM(cases), 0) as total_cases'),
                DB::raw('COALESCE(SUM(bottles), 0) as total_bottles'),
            ])
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $allProductIds = $assignedRows->keys()
            ->merge($soldRows->keys())
            ->merge($returnRows->keys())
            ->merge($carryForwardRows->keys())
            ->merge($replacementRows->keys())
            ->unique();

        $productWise = [];

        foreach ($allProductIds as $pid) {
            $p = $products->get($pid) ?? Product::find($pid);
            if (!$p) {
                continue;
            }

            $bpc = ($p->per_case_quantity > 0) ? (int) $p->per_case_quantity : 24;

            $aRow = $assignedRows->get($pid);
            $pAssignedB = $aRow ? (((int) $aRow->total_cases * $bpc) + (int) $aRow->total_bottles) : 0;

            $sRow = $soldRows->get($pid);
            $pSoldB = $sRow ? (int) $sRow->sold_bottles : 0;

            $retRow = $returnRows->get($pid);

            $cfRow = $carryForwardRows->get($pid);
            $pCfB = $cfRow ? (((int) $cfRow->total_cases * $bpc) + (int) $cfRow->total_bottles) : 0;

            $repRow = $replacementRows->get($pid);
            $pRepB = $repRow ? (((int) $repRow->total_cases * $bpc) + (int) $repRow->total_bottles) : 0;

            $pUnsoldB = max(0, $pAssignedB - $pSoldB - $pRepB  - $pCfB);

            $productWise[] = [
                'product_id'          => (int) $pid,
                'product_name'        => $p->name,
                'per_case_quantity'   => $bpc,
                'assigned_cases'      => intdiv($pAssignedB, $bpc),
                'assigned_bottles'    => $pAssignedB % $bpc,

                'replacement_cases'   => intdiv($pRepB, $bpc),
                'replacement_bottles' => $pRepB % $bpc,
                'sold_cases'          => intdiv($pSoldB, $bpc),
                'sold_bottles'        => $pSoldB % $bpc,
                'unsold_cases'        => intdiv($pUnsoldB, $bpc),
                'unsold_bottles'      => $pUnsoldB % $bpc,
            ];
        }

        return response()->json([
            'status'  => 200,
            'message' => 'Driver daily product summary fetched successfully.',
            'data'    => [
                'driver_id' => $driverId,
                'date'      => $reportDate,
                'products'  => $productWise,
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id'            => 'required|integer',
            'warehouse_id'         => 'nullable|integer',
            'vehicle_id'           => 'nullable|integer',
            'route_id'             => 'nullable|integer',
            'settlement_date'                 => 'required|date',
            'challan_no'                      => 'nullable|string|max:255',
            'total_stock_given_cases'         => 'nullable|integer|min:0',
            'total_stock_given_loose_bottles' => 'nullable|integer|min:0',
            'total_sold_cases'                => 'nullable|integer|min:0',
            'total_sold_loose_bottles'        => 'nullable|integer|min:0',
            'total_replacement_bottles'       => 'nullable|integer|min:0',
            'total_replacement_cases'         => 'nullable|integer|min:0',
            'total_replacement_loose_bottles' => 'nullable|integer|min:0',
            'total_unsold_cases'              => 'nullable|integer|min:0',
            'total_unsold_loose_bottles'      => 'nullable|integer|min:0',
            'total_shop_visit_count'          => 'nullable|integer|min:0',
            'total_invoice_created_count'     => 'nullable|integer|min:0',
            'total_invoice_amount'            => 'nullable|numeric|min:0',
            'total_closed_shop_count'         => 'nullable|integer|min:0',
            'total_return_shop_count'         => 'nullable|integer|min:0',
            'total_cash_collection_amount'    => 'nullable|numeric|min:0',
            'total_online_payment_amount'     => 'nullable|numeric|min:0',

            'products'             => 'nullable|array',
            'category_totals'      => 'nullable|array',

            'old_receipts'         => 'nullable|array',
            'old_receipt_total'    => 'nullable|numeric|min:0',
            'sold_total'           => 'nullable|numeric|min:0',
            'grand_sold_total'     => 'nullable|numeric|min:0',

            'expenditures'         => 'nullable|array',
            'total_expenditure'    => 'nullable|numeric|min:0',

            'credits'              => 'nullable|array',
            'total_credit'         => 'nullable|numeric|min:0',

            'online_receipts'      => 'nullable|array',
            'online_receipt_total' => 'nullable|numeric|min:0',

            'cash_denominations'   => 'nullable|array',
            'cash_total'           => 'nullable|numeric|min:0',

            'grand_cash_total'     => 'nullable|numeric|min:0',
            'difference'           => 'nullable|numeric',
            'remark'               => 'nullable|string',
            'delivered_by'         => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
                'data'    => [],
            ], 422);
        }

        $settlementDate = date('Y-m-d', strtotime($request->settlement_date));

        if (DriverDailySettlement::where('driver_id', (int) $request->driver_id)->whereDate('settlement_date', $settlementDate)->exists()) {
            return response()->json([
                'status'  => 422,
                'message' => 'Daily settlement has already been submitted for this driver on ' . $settlementDate . '.',
                'data'    => [],
            ], 422);
        }

        DB::beginTransaction();
        try {
            $products = $request->input('products', []);
            $oldReceipts = $request->input('old_receipts', []);
            $expenditures = $request->input('expenditures', []);
            $credits = $request->input('credits', []);
            $onlineReceipts = $request->input('online_receipts', []);
            $cashDenom = $request->input('cash_denominations', []);

            // Server-side recalculation for accurate A vs B tally
            $soldTotal = !empty($products)
                ? collect($products)->sum(fn ($item) => (float) ($item['sub_total'] ?? 0))
                : (float) $request->input('sold_total', 0);
            if ($soldTotal == 0 && (float) $request->input('sold_total', 0) > 0) {
                $soldTotal = (float) $request->input('sold_total', 0);
            }
            if ($soldTotal == 0 && (float) $request->input('total_invoice_amount', 0) > 0) {
                $soldTotal = (float) $request->input('total_invoice_amount', 0);
            }

            $oldReceiptTotal = !empty($oldReceipts)
                ? collect($oldReceipts)->sum(fn ($item) => (float) ($item['amount'] ?? 0))
                : (float) $request->input('old_receipt_total', 0);

            $grandSoldTotal = round($soldTotal + $oldReceiptTotal, 2);

            $totalExpenditure = !empty($expenditures)
                ? collect($expenditures)->sum(fn ($item) => (float) ($item['amount'] ?? 0))
                : (float) $request->input('total_expenditure', 0);

            $totalCredit = !empty($credits)
                ? collect($credits)->sum(fn ($item) => (float) ($item['amount'] ?? 0))
                : (float) $request->input('total_credit', 0);

            $onlineReceiptTotal = !empty($onlineReceipts)
                ? collect($onlineReceipts)->sum(fn ($item) => (float) ($item['amount'] ?? 0))
                : (float) $request->input('online_receipt_total', 0);
            if ($onlineReceiptTotal == 0 && (float) $request->input('total_online_payment_amount', 0) > 0) {
                $onlineReceiptTotal = (float) $request->input('total_online_payment_amount', 0);
            }

            if (!empty($cashDenom)) {
                $cashTotal =
                    ((int) ($cashDenom['note_500'] ?? 0) * 500) +
                    ((int) ($cashDenom['note_200'] ?? 0) * 200) +
                    ((int) ($cashDenom['note_100'] ?? 0) * 100) +
                    ((int) ($cashDenom['note_50'] ?? 0) * 50) +
                    ((int) ($cashDenom['note_20'] ?? 0) * 20) +
                    ((int) ($cashDenom['note_10'] ?? 0) * 10) +
                    ((int) ($cashDenom['note_5'] ?? 0) * 5) +
                    (float) ($cashDenom['coins_amount'] ?? 0);
            } else {
                $cashTotal = (float) $request->input('cash_total', 0);
            }

            $grandCashTotal = round($cashTotal + $totalExpenditure + $totalCredit + $onlineReceiptTotal, 2);
            $difference = round($grandSoldTotal - $grandCashTotal, 2);

            $settlement = DriverDailySettlement::create([
                'driver_id'            => (int) $request->driver_id,
                'settlement_date'      => $settlementDate,
                'warehouse_id'         => $request->warehouse_id,
                'vehicle_id'           => $request->vehicle_id,
                'route_id'             => $request->route_id,
                'challan_no'                      => $request->challan_no ?: ('CH-' . date('Ymd', strtotime($settlementDate)) . '-' . $request->driver_id),
                'total_stock_given_cases'         => (int) $request->input('total_stock_given_cases', 0),
                'total_stock_given_loose_bottles' => (int) $request->input('total_stock_given_loose_bottles', 0),
                'total_sold_cases'                => (int) $request->input('total_sold_cases', 0),
                'total_sold_loose_bottles'        => (int) $request->input('total_sold_loose_bottles', 0),
                'total_replacement_bottles'       => (int) $request->input('total_replacement_bottles', 0),
                'total_replacement_cases'         => (int) $request->input('total_replacement_cases', 0),
                'total_replacement_loose_bottles' => (int) $request->input('total_replacement_loose_bottles', 0),
                'total_unsold_cases'              => (int) $request->input('total_unsold_cases', 0),
                'total_unsold_loose_bottles'      => (int) $request->input('total_unsold_loose_bottles', 0),
                'total_shop_visit_count'          => (int) $request->input('total_shop_visit_count', 0),
                'total_invoice_created_count'     => (int) $request->input('total_invoice_created_count', 0),
                'total_invoice_amount'            => number_format((float) $request->input('total_invoice_amount', 0), 2, '.', ''),
                'total_closed_shop_count'         => (int) $request->input('total_closed_shop_count', 0),
                'total_return_shop_count'         => (int) $request->input('total_return_shop_count', 0),
                'total_cash_collection_amount'    => number_format((float) $request->input('total_cash_collection_amount', 0), 2, '.', ''),
                'total_online_payment_amount'     => number_format((float) $request->input('total_online_payment_amount', 0), 2, '.', ''),
                'products'                        => $products,
                'category_totals'      => $request->input('category_totals', []),
                'old_receipts'         => $oldReceipts,
                'old_receipt_total'    => number_format($oldReceiptTotal, 2, '.', ''),
                'sold_total'           => number_format($soldTotal, 2, '.', ''),
                'grand_sold_total'     => number_format($grandSoldTotal, 2, '.', ''),
                'expenditures'         => $expenditures,
                'total_expenditure'    => number_format($totalExpenditure, 2, '.', ''),
                'credits'              => $credits,
                'total_credit'         => number_format($totalCredit, 2, '.', ''),
                'online_receipts'      => $onlineReceipts,
                'online_receipt_total' => number_format($onlineReceiptTotal, 2, '.', ''),
                'cash_denominations'   => $cashDenom,
                'cash_total'           => number_format($cashTotal, 2, '.', ''),
                'grand_cash_total'     => number_format($grandCashTotal, 2, '.', ''),
                'difference'           => number_format($difference, 2, '.', ''),
                'remark'               => $request->remark,
                'delivered_by'         => $request->delivered_by,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Driver daily settlement saved successfully.',
                'data'    => $settlement,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => 'Failed to save driver daily settlement: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }
}