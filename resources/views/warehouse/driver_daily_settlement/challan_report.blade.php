<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challan Report - {{ date('d-m-Y', strtotime($reportDate)) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            background: #e2e8f0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            color: #111827;
            margin: 0;
            padding: 0;
        }
        .toolbar {
            background: #101C4C;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .report-sheet {
            background: #fff;
            width: calc(100% - 28px);
            max-width: 1420px;
            margin: 16px auto;
            padding: 14px;
            border: 2px solid #000;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }
        .title-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1.5px solid #000;
            background: #f1f5f9;
            padding: 6px 12px;
            margin-bottom: 10px;
        }
        .cat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 10px;
        }
        .cat-box {
            border: 1.5px solid #000;
            padding: 6px 10px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cat-box .cat-name {
            font-weight: 800;
            font-size: 12px;
            color: #0f172a;
        }
        .cat-box .cat-metrics {
            text-align: right;
            line-height: 1.4;
        }
        .main-grid {
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 10px;
            align-items: start;
        }
        table.challan-tbl {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }
        table.challan-tbl th,
        table.challan-tbl td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: middle;
            white-space: nowrap;
        }
        table.challan-tbl th {
            background: #e2e8f0;
            font-weight: 700;
            text-align: center;
            color: #000;
        }
        table.challan-tbl td.wrap-col {
            white-space: normal;
            min-width: 110px;
        }
        .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }
        .ctr {
            text-align: center;
        }
        .summary-strip {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 8px;
            margin-top: 10px;
        }
        .summary-box {
            border: 1.5px solid #000;
            padding: 7px 10px;
            background: #f8fafc;
            font-size: 12px;
        }
        .mtd-section {
            margin-top: 12px;
        }
        @media (max-width: 1100px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            .cat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .summary-strip {
                grid-template-columns: 1fr;
            }
        }
        @media print {
            body {
                background: #fff;
                font-size: 10px;
            }
            .no-print {
                display: none !important;
            }
            .report-sheet {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 8px;
                box-shadow: none;
            }
            .main-grid {
                grid-template-columns: 3fr 1fr !important;
            }
            .cat-grid {
                grid-template-columns: repeat(4, 1fr) !important;
            }
            .summary-strip {
                grid-template-columns: 1fr 1fr 1fr !important;
            }
            table.challan-tbl th,
            table.challan-tbl td {
                padding: 3px 4px;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar no-print">
        <div class="d-flex align-items-center gap-2">
            <strong><i class="fa fa-file-invoice me-1"></i> Consolidated Warehouse Challan Report</strong>
            <span class="badge bg-info text-dark">{{ $warehouse->name ?? 'Warehouse' }}</span>
        </div>
        <form method="GET" action="{{ $reportAction ?? route('warehouse-driver-daily-settlement-challan-report') }}" class="d-flex align-items-center gap-2">
            @if(!empty($isAdminView))
                <input type="hidden" name="warehouse_id" value="{{ $warehouse->id }}">
            @endif
            <label for="date" class="mb-0 small">Date:</label>
            <input type="date" name="date" id="date" class="form-control form-control-sm" value="{{ $reportDate }}" max="{{ date('Y-m-d') }}">
            <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-filter me-1"></i> Load</button>
            <button type="button" class="btn btn-sm btn-warning fw-bold" onclick="window.print()"><i class="fa fa-print me-1"></i> Print Challan Report</button>
            <a href="{{ $backUrl ?? route('warehouse-driver-daily-settlement') }}" class="btn btn-sm btn-outline-light">Back</a>
        </form>
    </div>

    <div class="report-sheet">
        {{-- Header Title & Date --}}
        <div class="title-bar">
            <div>
                <strong style="font-size: 16px; letter-spacing: 0.5px;">CHALLAN REPORT</strong>
                <span class="ms-2 text-muted small">DESAI BEVERAGES PRIVATE LIMITED</span>
            </div>
            <div><strong>Warehouse:</strong> {{ $warehouse->name ?? 'Warehouse' }}</div>
            <div><strong>Date:</strong> {{ date('d-m-Y', strtotime($reportDate)) }}</div>
        </div>

        {{-- Top Today's Category Cash & Crates Strip --}}
        <div class="cat-grid">
            <div class="cat-box">
                <span class="cat-name">PET</span>
                <div class="cat-metrics">
                    <div>Cash: <strong>₹ {{ number_format($todayCategories['PET']['cash'], 2) }}</strong></div>
                    <div>Crates: <strong>{{ number_format($todayCategories['PET']['crates'], 0) }}</strong></div>
                </div>
            </div>
            <div class="cat-box">
                <span class="cat-name">.WATER</span>
                <div class="cat-metrics">
                    <div>Cash: <strong>₹ {{ number_format($todayCategories['WATER']['cash'], 2) }}</strong></div>
                    <div>Crates: <strong>{{ number_format($todayCategories['WATER']['crates'], 0) }}</strong></div>
                </div>
            </div>
            <div class="cat-box">
                <span class="cat-name">.JUICE</span>
                <div class="cat-metrics">
                    <div>Cash: <strong>₹ {{ number_format($todayCategories['JUICE']['cash'], 2) }}</strong></div>
                    <div>Crates: <strong>{{ number_format($todayCategories['JUICE']['crates'], 0) }}</strong></div>
                </div>
            </div>
            <div class="cat-box">
                <span class="cat-name">.MILK</span>
                <div class="cat-metrics">
                    <div>Cash: <strong>₹ {{ number_format($todayCategories['MILK']['cash'], 2) }}</strong></div>
                    <div>Crates: <strong>{{ number_format($todayCategories['MILK']['crates'], 0) }}</strong></div>
                </div>
            </div>
        </div>

        {{-- Main 2-Column Area: Driver Denominations Table (Left 75%) + Cash & Expenses (Right 25%) --}}
        <div class="main-grid">
            <div>
                <div class="table-responsive">
                    <table class="challan-tbl">
                        <thead>
                            <tr>
                                <th>C.NO</th>
                                <th>Driver Name</th>
                                <th>Sign</th>
                                <th>500</th>
                                <th>200</th>
                                <th>100</th>
                                <th>50</th>
                                <th>20</th>
                                <th>10</th>
                                <th>5</th>
                                <th>Coins</th>
                                <th>Total Rs.</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($settlements as $s)
                                @php $cd = is_array($s->cash_denominations) ? $s->cash_denominations : []; @endphp
                                <tr>
                                    <td class="ctr">{{ $s->challan_no }}</td>
                                    <td><strong>{{ $s->driver_name ?? ($s->delivered_by ?? ('Driver #' . $s->driver_id)) }}</strong></td>
                                    <td class="ctr">{{ $s->delivered_by ?? '' }}</td>
                                    <td class="num">{{ (int) ($cd['note_500'] ?? 0) }}</td>
                                    <td class="num">{{ (int) ($cd['note_200'] ?? 0) }}</td>
                                    <td class="num">{{ (int) ($cd['note_100'] ?? 0) }}</td>
                                    <td class="num">{{ (int) ($cd['note_50'] ?? 0) }}</td>
                                    <td class="num">{{ (int) ($cd['note_20'] ?? 0) }}</td>
                                    <td class="num">{{ (int) ($cd['note_10'] ?? 0) }}</td>
                                    <td class="num">{{ (int) ($cd['note_5'] ?? 0) }}</td>
                                    <td class="num">{{ number_format((float) ($cd['coins_amount'] ?? 0), 0) }}</td>
                                    <td class="num fw-bold">{{ number_format((float) $s->cash_total, 2) }}</td>
                                    <td class="wrap-col">{{ $s->remark ?? '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="ctr py-3 text-muted">No driver settlements recorded for {{ date('d-m-Y', strtotime($reportDate)) }}.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold" style="background: #f1f5f9;">
                                <td colspan="3" class="ctr">Total</td>
                                <td class="num">{{ $denomTotals['note_500'] }}</td>
                                <td class="num">{{ $denomTotals['note_200'] }}</td>
                                <td class="num">{{ $denomTotals['note_100'] }}</td>
                                <td class="num">{{ $denomTotals['note_50'] }}</td>
                                <td class="num">{{ $denomTotals['note_20'] }}</td>
                                <td class="num">{{ $denomTotals['note_10'] }}</td>
                                <td class="num">{{ $denomTotals['note_5'] }}</td>
                                <td class="num">{{ number_format($denomTotals['coins_amount'], 0) }}</td>
                                <td class="num">₹ {{ number_format($denomTotals['cash_total'], 2) }}</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="3"><strong>Pending (Credit) :</strong></td>
                                <td colspan="8"></td>
                                <td class="num fw-bold">₹ {{ number_format($totalPending, 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Cash Received & Statement Strip --}}
                <div class="summary-strip">
                    <div class="summary-box">
                        <strong>Cash Received :</strong><br>
                        <span style="font-size: 14px; font-weight: 700;">₹ {{ number_format($denomTotals['cash_total'], 2) }}</span>
                    </div>
                    <div class="summary-box">
                        <strong>Total Expenses :</strong><br>
                        <span style="font-size: 14px; font-weight: 700;">₹ {{ number_format($totalExpenses, 2) }}</span>
                    </div>
                    <div class="summary-box">
                        <strong>Cash in Cash Statement Rs. :</strong><br>
                        <span style="font-size: 14px; font-weight: 700;">₹ {{ number_format($denomTotals['cash_total'], 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Right: Consolidated Cash Denominations & Expenses --}}
            <div>
                <table class="challan-tbl mb-2">
                    <thead>
                        <tr>
                            <th colspan="3">Cash</th>
                        </tr>
                        <tr>
                            <th>Note</th>
                            <th>Count</th>
                            <th>Amount (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>500x</td><td class="num">{{ $denomTotals['note_500'] }}</td><td class="num">{{ number_format($denomTotals['note_500'] * 500, 2) }}</td></tr>
                        <tr><td>200x</td><td class="num">{{ $denomTotals['note_200'] }}</td><td class="num">{{ number_format($denomTotals['note_200'] * 200, 2) }}</td></tr>
                        <tr><td>100x</td><td class="num">{{ $denomTotals['note_100'] }}</td><td class="num">{{ number_format($denomTotals['note_100'] * 100, 2) }}</td></tr>
                        <tr><td>50x</td><td class="num">{{ $denomTotals['note_50'] }}</td><td class="num">{{ number_format($denomTotals['note_50'] * 50, 2) }}</td></tr>
                        <tr><td>20x</td><td class="num">{{ $denomTotals['note_20'] }}</td><td class="num">{{ number_format($denomTotals['note_20'] * 20, 2) }}</td></tr>
                        <tr><td>10x</td><td class="num">{{ $denomTotals['note_10'] }}</td><td class="num">{{ number_format($denomTotals['note_10'] * 10, 2) }}</td></tr>
                        <tr><td>5x</td><td class="num">{{ $denomTotals['note_5'] }}</td><td class="num">{{ number_format($denomTotals['note_5'] * 5, 2) }}</td></tr>
                        <tr><td>Coins</td><td class="num">-</td><td class="num">{{ number_format($denomTotals['coins_amount'], 2) }}</td></tr>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold" style="background: #f1f5f9;">
                            <td colspan="2">Total</td>
                            <td class="num">₹ {{ number_format($denomTotals['cash_total'], 2) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <table class="challan-tbl">
                    <thead>
                        <tr>
                            <th colspan="3">Expenses</th>
                        </tr>
                        <tr>
                            <th>Driver</th>
                            <th>Type</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allExpenses as $exp)
                            <tr>
                                <td>{{ $exp['driver'] }}</td>
                                <td>{{ $exp['type'] }}</td>
                                <td class="num">{{ number_format($exp['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="ctr text-muted">No expenses</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold" style="background: #f1f5f9;">
                            <td colspan="2">Total</td>
                            <td class="num">₹ {{ number_format($totalExpenses, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Full-Width Bottom: Total Till Today (Month-to-Date Matrix) --}}
        <div class="mtd-section">
            <table class="challan-tbl">
                <thead>
                    <tr>
                        <th colspan="6">Total Till Today ({{ date('01 M', strtotime($reportDate)) }} &ndash; {{ date('d M, Y', strtotime($reportDate)) }})</th>
                    </tr>
                    <tr>
                        <th style="width: 18%;">Metric</th>
                        <th>Pet</th>
                        <th>Water</th>
                        <th>Juice</th>
                        <th>Milk</th>
                        <th>Grand Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Cash = A</strong></td>
                        @foreach(['PET', 'WATER', 'JUICE', 'MILK', 'GRAND_TOTAL'] as $k)
                            <td class="num {{ $k === 'GRAND_TOTAL' ? 'fw-bold' : '' }}">₹ {{ number_format($mtdMatrix[$k]['cash'], 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><strong>Crates = B</strong></td>
                        @foreach(['PET', 'WATER', 'JUICE', 'MILK', 'GRAND_TOTAL'] as $k)
                            <td class="num {{ $k === 'GRAND_TOTAL' ? 'fw-bold' : '' }}">{{ number_format($mtdMatrix[$k]['crates'], 0) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><strong>Rate = A / B</strong></td>
                        @foreach(['PET', 'WATER', 'JUICE', 'MILK', 'GRAND_TOTAL'] as $k)
                            <td class="num {{ $k === 'GRAND_TOTAL' ? 'fw-bold' : '' }}">₹ {{ number_format($mtdMatrix[$k]['rate'], 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><strong>B / Date x Month</strong></td>
                        @foreach(['PET', 'WATER', 'JUICE', 'MILK', 'GRAND_TOTAL'] as $k)
                            <td class="num {{ $k === 'GRAND_TOTAL' ? 'fw-bold' : '' }}">{{ number_format($mtdMatrix[$k]['projected'], 0) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
