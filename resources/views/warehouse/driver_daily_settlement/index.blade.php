@extends('warehouse.layouts.main')

@section('title', 'Driver Daily Settlement')
@section('breadcrumb-item', 'Reports')
@section('breadcrumb-item-active', 'Driver Daily Settlement')

@section('css')
    <style>
        .kpi-card {
            background: linear-gradient(135deg, rgba(16, 28, 76, 0.85), rgba(53, 66, 158, 0.75));
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 18px;
        }
        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .filter-panel {
            background: rgba(16, 28, 76, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 18px;
        }
        .filter-panel label {
            color: #ffffff !important;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .filter-panel .form-control,
        .filter-panel .form-select {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
        }
        .filter-panel .form-select option {
            background-color: #101C4C !important;
            color: #ffffff !important;
        }
        #staff-management thead th {
            color: #ffffff !important;
            font-weight: 700 !important;
            background: linear-gradient(180deg, #101C4C, #35429E) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            vertical-align: middle !important;
        }
        #staff-management tbody td {
            background-color: rgba(16, 28, 76, 0.45) !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            vertical-align: middle !important;
        }
        .modal-content {
            background: #ffffff !important;
            color: #111827 !important;
        }
        .challan-sheet {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            border: 2px solid #000;
            padding: 12px;
            background: #fff;
        }
        .challan-sheet table {
            width: 100%;
            border-collapse: collapse;
        }
        .challan-sheet th, .challan-sheet td {
            border: 1px solid #000;
            padding: 4px 6px;
        }
        .challan-sheet th {
            background: #f1f5f9;
            font-weight: 700;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            #challanPrintArea, #challanPrintArea * {
                visibility: visible;
            }
            #challanPrintArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error_msg'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-1"></i> {{ session('error_msg') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Filter Panel --}}
    <div class="filter-panel mb-4">
        <form method="GET" action="{{ route('warehouse-driver-daily-settlement') }}" id="settlementFilterForm">
            <div class="row align-items-end g-3">
                <div class="col-md-3">
                    <label for="filter_date"><i class="fa fa-calendar-day me-1"></i> Settlement Date</label>
                    <input type="date" name="date" id="filter_date" class="form-control" value="{{ $selectedDate }}" max="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-3">
                    <label for="filter_driver_id"><i class="fa fa-user me-1"></i> Filter by Driver</label>
                    <select name="driver_id" id="filter_driver_id" class="form-select">
                        <option value="">All Warehouse Drivers</option>
                        @foreach($warehouseDrivers as $d)
                            <option value="{{ $d->id }}" {{ (string)$selectedDriverId === (string)$d->id ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('warehouse-driver-daily-settlement', ['date' => date('Y-m-d')]) }}" class="btn btn-outline-light">
                        Today
                    </a>
                    <a href="{{ route('warehouse-driver-daily-settlement') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-rotate me-1"></i> Show All
                    </a>
                    <a href="{{ route('warehouse-driver-daily-settlement-challan-report', ['date' => $selectedDate ?: date('Y-m-d')]) }}" target="_blank" class="btn btn-warning fw-bold text-dark">
                        <i class="fa fa-print me-1"></i> Challan Report
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Summary KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Submissions</span>
                        <h3 class="mb-0 mt-1 fw-bold text-info">{{ $totalSubmissions }}</h3>
                    </div>
                    <div class="kpi-icon bg-info bg-opacity-25 text-info">
                        <i class="fa fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Grand Sold (A)</span>
                        <h3 class="mb-0 mt-1 fw-bold text-success">₹ {{ number_format($overallGrandSold, 2) }}</h3>
                    </div>
                    <div class="kpi-icon bg-success bg-opacity-25 text-success">
                        <i class="fa fa-indian-rupee-sign"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Cash Collected</span>
                        <h3 class="mb-0 mt-1 fw-bold text-primary">₹ {{ number_format($overallCashTotal, 2) }}</h3>
                    </div>
                    <div class="kpi-icon bg-primary bg-opacity-25 text-primary">
                        <i class="fa fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Online + Credit</span>
                        <h3 class="mb-0 mt-1 fw-bold text-warning">₹ {{ number_format($overallOnlineTotal + $overallCreditTotal, 2) }}</h3>
                    </div>
                    <div class="kpi-icon bg-warning bg-opacity-25 text-warning">
                        <i class="fa fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-sm-6">
            <div class="kpi-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Expenses</span>
                        <h3 class="mb-0 mt-1 fw-bold text-danger">₹ {{ number_format($overallExpenseTotal, 2) }}</h3>
                    </div>
                    <div class="kpi-icon bg-danger bg-opacity-25 text-danger">
                        <i class="fa fa-gas-pump"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Settlements Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 text-white fw-bold"><i class="fa fa-file-invoice-dollar me-2"></i>Driver Daily Settlements (Delivery Challan)</h4>
                <small class="text-white-50">
                    @if($selectedDate)
                        Showing submissions for <strong>{{ date('d F, Y', strtotime($selectedDate)) }}</strong>
                    @else
                        Showing all recorded driver daily settlements
                    @endif
                </small>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="staff-management">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Driver Name</th>
                            <th>Date</th>
                            <th>Sold Total</th>
                            <th>Old Receipt</th>
                            <th>Grand Sold (A)</th>
                            <th>Cash</th>
                            <th>Expense</th>
                            <th>Credit</th>
                            <th>Online</th>
                            <th>Grand Cash (B)</th>
                            <th>Difference (A-B)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($settlements as $idx => $item)
                            @php
                                $diff = (float) $item->difference;
                                $isApproved = ($item->approval_status ?? 'pending') === 'approved';
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong class="text-white">{{ $item->driver_name ?? ($item->driver->name ?? ($item->delivered_by ?? ('Driver #' . $item->driver_id))) }}</strong></td>
                                <td>{{ $item->settlement_date ? $item->settlement_date->format('d M, Y') : '-' }}</td>
                                <td>₹ {{ number_format((float)$item->sold_total, 2) }}</td>
                                <td>₹ {{ number_format((float)$item->old_receipt_total, 2) }}</td>
                                <td class="fw-bold text-success">₹ {{ number_format((float)$item->grand_sold_total, 2) }}</td>
                                <td>₹ {{ number_format((float)$item->cash_total, 2) }}</td>
                                <td>₹ {{ number_format((float)$item->total_expenditure, 2) }}</td>
                                <td>₹ {{ number_format((float)$item->total_credit, 2) }}</td>
                                <td>₹ {{ number_format((float)$item->online_receipt_total, 2) }}</td>
                                <td class="fw-bold text-primary">₹ {{ number_format((float)$item->grand_cash_total, 2) }}</td>
                                <td>
                                    @if(abs($diff) < 0.01)
                                        <span class="badge bg-success">₹ 0.00 (Tallied)</span>
                                    @else
                                        <span class="badge bg-danger">₹ {{ number_format($diff, 2) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isApproved)
                                        <span class="badge bg-success"><i class="fa fa-check-circle me-1"></i> Approved</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="fa fa-clock me-1"></i> Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <button type="button" class="btn btn-outline-info btn-sm btn-view-challan" data-id="{{ $item->id }}">
                                            <i class="fa fa-eye me-1"></i> View Challan
                                        </button>
                                        @if(!$isApproved)
                                            <form method="POST"
                                                  action="{{ route('warehouse-driver-daily-settlement-approve', $item->id) }}"
                                                  onsubmit="return confirm('Approve this driver daily settlement?');"
                                                  class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-check me-1"></i> Approve
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: rgba(53, 66, 158, 0.45); font-weight: bold;">
                            <td colspan="3" class="text-white text-uppercase">Overall Total</td>
                            <td>₹ {{ number_format($overallSoldTotal, 2) }}</td>
                            <td>₹ {{ number_format($overallOldReceiptTotal, 2) }}</td>
                            <td class="text-success">₹ {{ number_format($overallGrandSold, 2) }}</td>
                            <td>₹ {{ number_format($overallCashTotal, 2) }}</td>
                            <td>₹ {{ number_format($overallExpenseTotal, 2) }}</td>
                            <td>₹ {{ number_format($overallCreditTotal, 2) }}</td>
                            <td>₹ {{ number_format($overallOnlineTotal, 2) }}</td>
                            <td class="text-primary">₹ {{ number_format($overallGrandCash, 2) }}</td>
                            <td>
                                @if(abs($overallDifference) < 0.01)
                                    <span class="badge bg-success">₹ 0.00 (Tallied)</span>
                                @else
                                    <span class="badge bg-danger">₹ {{ number_format($overallDifference, 2) }}</span>
                                @endif
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Delivery Challan & Report Modal --}}
    <div class="modal fade" id="challanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title text-white"><i class="fa fa-file-invoice me-2"></i>Delivery Challan &amp; Report</h5>
                    <div class="ms-auto d-flex gap-2">
                        
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body" id="challanPrintArea">
                    <div id="challanLoading" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 mb-0">Loading Challan Report...</p>
                    </div>
                    <div id="challanContent" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
$(document).ready(function () {
    $('#staff-management').DataTable({
        responsive: false,
        order: [[3, 'desc']],
        pageLength: 25,
        language: {
            emptyTable: "No driver daily settlements found."
        }
    });

    function fmt(val) {
        return parseFloat(val || 0).toFixed(2);
    }

    $(document).on('click', '.btn-view-challan', function () {
        let id = $(this).data('id');
        let url = '{{ route("warehouse-driver-daily-settlement-show", ":id") }}'.replace(':id', id);

        $('#challanLoading').show();
        $('#challanContent').hide().empty();
        $('#challanModal').modal('show');

        $.get(url, function (res) {
            $('#challanLoading').hide();
            if (res.status !== 200) {
                $('#challanContent').html('<div class="alert alert-danger">' + (res.message || 'Failed to load.') + '</div>').show();
                return;
            }
            let d = res.data;
            let prodRows = '';
            let sr = 1;
            let catTotals = { CSD: 0, WATER: 0, JUICE: 0, MILK: 0 };
            (d.products || []).forEach(function (p) {
                let cKey = (p.category || 'CSD').toUpperCase();
                if (cKey === 'PET') cKey = 'CSD';
                if (catTotals[cKey] !== undefined) {
                    catTotals[cKey] += parseFloat(p.sub_total || 0);
                }
                prodRows += `
                    <tr>
                        <td class="text-center">${sr++}</td>
                        <td>${p.product_name || '-'} <small class="text-muted">(${p.category || '-'})</small></td>
                        <td class="text-center">${p.delivered_cases || 0}c ${p.delivered_bottles || 0}b</td>
                        <td class="text-center">${p.returned_cases || 0}c ${p.returned_bottles || 0}b</td>
                        <td class="text-center fw-bold">${p.sold_cases || 0}c ${p.sold_bottles || 0}b</td>
                        <td class="text-end">${fmt(p.rate)}</td>
                        <td class="text-end fw-bold">${fmt(p.sub_total)}</td>
                    </tr>
                `;
            });
            let catSummaryRow = `
                <tr class="table-light fw-bold">
                    <td colspan="7" class="text-center">
                        CSD: ₹ ${fmt(catTotals.CSD)} &nbsp;|&nbsp;
                        WATER: ₹ ${fmt(catTotals.WATER)} &nbsp;|&nbsp;
                        JUICE: ₹ ${fmt(catTotals.JUICE)} &nbsp;|&nbsp;
                        MILK: ₹ ${fmt(catTotals.MILK)}
                    </td>
                </tr>
            `;

            let expRows = '';
            (d.expenditures || []).forEach(function (e) {
                expRows += `<tr><td>${e.type || 'Expense'}</td><td class="text-end">${fmt(e.amount)}</td></tr>`;
            });

            let denom = d.cash_denominations || {};
            let html = `
                <div class="challan-sheet">
                    <div class="text-center mb-2">
                        <h5 class="mb-0 fw-bold">DELIVERY CHALLAN &amp; REPORT</h5>
                        <div class="fw-bold">DESAI BEVERAGES PRIVATE LIMITED</div>
                    </div>
                    <table class="mb-2">
                        <tr>
                            <td><strong>Driver:</strong> ${d.driver_name}</td>
                            <td><strong>Vehicle No:</strong> ${d.vehicle_no}</td>
                            <td><strong>Sr. No.:</strong> ${d.challan_no}</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>To / Route:</strong> ${d.route_name}</td>
                            <td><strong>Date:</strong> ${d.settlement_date}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="background:#f8fafc;">
                                <strong>Given:</strong> ${d.total_stock_given_cases}c ${d.total_stock_given_loose_bottles}b &nbsp;|&nbsp;
                                <strong>Sold:</strong> ${d.total_sold_cases}c ${d.total_sold_loose_bottles}b &nbsp;|&nbsp;
                                <strong>Unsold:</strong> ${d.total_unsold_cases}c ${d.total_unsold_loose_bottles}b &nbsp;|&nbsp;
                                <strong>Visits:</strong> ${d.total_shop_visit_count} &nbsp;|&nbsp;
                                <strong>Invoices:</strong> ${d.total_invoice_created_count} &nbsp;|&nbsp;
                                <strong>Closed:</strong> ${d.total_closed_shop_count} &nbsp;|&nbsp;
                                <strong>Return:</strong> ${d.total_return_shop_count}
                            </td>
                        </tr>
                    </table>
                    <div class="row g-2">
                        <div class="col-md-7">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Sr.</th>
                                        <th>Product</th>
                                        <th>Del.</th>
                                        <th>Ret.</th>
                                        <th>Sold</th>
                                        <th class="text-end">Rate</th>
                                        <th class="text-end">Sub-Total</th>
                                    </tr>
                                </thead>
                                <tbody>${prodRows ? (prodRows + catSummaryRow) : '<tr><td colspan="7" class="text-center">No products</td></tr>'}</tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-end">SOLD TOTAL</th>
                                        <th class="text-end">₹ ${fmt(d.sold_total)}</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="mt-2 p-2 border border-dark">
                                <strong>REMARK:</strong> ${d.remark || '-'}
                            </div>
                        </div>
                        <div class="col-md-5">
                            <table>
                                <tr><th>OLD RECEIPT</th><td class="text-end">${fmt(d.old_receipt_total)}</td></tr>
                                <tr><th>SOLD TOTAL</th><td class="text-end">${fmt(d.sold_total)}</td></tr>
                                <tr><th>GRAND SOLD TOTAL = A</th><th class="text-end">₹ ${fmt(d.grand_sold_total)}</th></tr>
                                <tr><th colspan="2">EXPENDITURE</th></tr>
                                ${expRows || '<tr><td>None</td><td class="text-end">0.00</td></tr>'}
                                <tr><th>TOTAL EXPENDITURE</th><td class="text-end">${fmt(d.total_expenditure)}</td></tr>
                                <tr><th>CREDIT</th><td class="text-end">${fmt(d.total_credit)}</td></tr>
                                <tr><th>ONLINE RECEIPT</th><td class="text-end">${fmt(d.online_receipt_total)}</td></tr>
                                <tr><th colspan="2">CASH DENOMINATIONS</th></tr>
                                <tr><td>500 x ${denom.note_500 || 0}</td><td class="text-end">${fmt((denom.note_500 || 0) * 500)}</td></tr>
                                <tr><td>200 x ${denom.note_200 || 0}</td><td class="text-end">${fmt((denom.note_200 || 0) * 200)}</td></tr>
                                <tr><td>100 x ${denom.note_100 || 0}</td><td class="text-end">${fmt((denom.note_100 || 0) * 100)}</td></tr>
                                <tr><td>50 x ${denom.note_50 || 0}</td><td class="text-end">${fmt((denom.note_50 || 0) * 50)}</td></tr>
                                <tr><td>20 x ${denom.note_20 || 0}</td><td class="text-end">${fmt((denom.note_20 || 0) * 20)}</td></tr>
                                <tr><td>10 x ${denom.note_10 || 0}</td><td class="text-end">${fmt((denom.note_10 || 0) * 10)}</td></tr>
                                <tr><td>5 x ${denom.note_5 || 0}</td><td class="text-end">${fmt((denom.note_5 || 0) * 5)}</td></tr>
                                <tr><td>Coins</td><td class="text-end">${fmt(denom.coins_amount || 0)}</td></tr>
                                <tr><th>CASH TOTAL</th><th class="text-end">₹ ${fmt(d.cash_total)}</th></tr>
                                <tr><th>GRAND CASH TOTAL = B</th><th class="text-end">₹ ${fmt(d.grand_cash_total)}</th></tr>
                                <tr><th>DIFFERENCE = A - B</th><th class="text-end">₹ ${fmt(d.difference)}</th></tr>
                                <tr><th>DELIVERED BY</th><td>${d.delivered_by || '-'}</td></tr>
                                <tr><th>RECEIVED BY</th><td>${d.received_by || '-'}</td></tr>
                                <tr><th>ACCOUNT BY</th><td>${d.account_by || '-'}</td></tr>
                                <tr><th>STATUS</th><td>${d.approval_status === 'approved' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning text-dark">Pending</span>'}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            `;
            $('#challanContent').html(html).show();
        }).fail(function () {
            $('#challanLoading').hide();
            $('#challanContent').html('<div class="alert alert-danger">Failed to load challan details.</div>').show();
        });
    });
});
</script>
@endsection
