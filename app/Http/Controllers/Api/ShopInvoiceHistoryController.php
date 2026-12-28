<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceData;
use App\Models\InvoiceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ShopInvoiceHistoryController extends Controller
{
    /**
     * Get invoice history for a specific shop.
     *
     * GET|POST /api/shop-invoice-history?shop_id=7
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shop_id'   => 'required|integer|exists:customers,id',
            'driver_id' => 'nullable|integer',
            'from_date' => 'nullable|date',
            'to_date'   => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
                'data'    => [],
            ], 422);
        }

        $shopId = (int) $request->input('shop_id');
        $shop = Customer::find($shopId);

        $query = InvoiceHistory::leftJoin('invoice', 'invoice_history.invoice_id', '=', 'invoice.id')
            ->where('invoice_history.shop_id', $shopId)
            ->select([
                'invoice_history.id as history_id',
                'invoice_history.invoice_id',
                'invoice.invoice_no',
                'invoice_history.driver_id',
                'invoice_history.shop_id',
                'invoice.total_price',
                'invoice_history.invoice_grand_total',
                'invoice_history.file_name',
                'invoice_history.path as pdf_url',
                'invoice_history.created_at',
                'invoice_history.payment_status',
                'invoice_history.payment_mode',
            ])
            ->orderBy('invoice_history.created_at', 'desc')
            ->orderBy('invoice_history.id', 'desc');

        if ($request->filled('driver_id')) {
            $query->where('invoice_history.driver_id', (int) $request->input('driver_id'));
        }
        if ($request->filled('from_date')) {
            $query->whereDate('invoice_history.created_at', '>=', $request->input('from_date'));
        }
        if ($request->filled('to_date')) {
            $query->whereDate('invoice_history.created_at', '<=', $request->input('to_date'));
        }

        $invoices = $query->get();


        return response()->json([
            'status'  => 200,
            'message' => $invoices->isNotEmpty()
                ? 'Shop invoice history fetched successfully.'
                : 'No invoice history found for this shop.',
            'data'    => $invoices,
        ], 200);
    }

    /**
     * Update payment_mode and payment_status in invoice_history table.
     *
     * POST /api/shop-invoice-history/update-payment
     */
    public function updatePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invoice_history_id' => 'nullable|integer|required_without:invoice_id',
            'invoice_id'         => 'nullable|integer|required_without:invoice_history_id',
            'payment_mode'       => 'required|string|max:100',
            'payment_status'     => 'required|string|in:paid,pending,partial,Paid,Pending,Partial',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
                'data'    => [],
            ], 422);
        }

        $query = InvoiceHistory::query();
        if ($request->filled('invoice_history_id')) {
            $query->where('id', (int) $request->input('invoice_history_id'));
        } else {
            $query->where('invoice_id', (int) $request->input('invoice_id'));
        }

        $history = $query->first();
        if (!$history) {
            return response()->json([
                'status'  => 404,
                'message' => 'Invoice history record not found.',
                'data'    => [],
            ], 404);
        }

        $history->update([
            'payment_mode'   => trim($request->input('payment_mode')),
            'payment_status' => strtolower(trim($request->input('payment_status'))),
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Invoice payment details updated successfully.',
            'data'    => $history->fresh(),
        ], 200);
    }
}
