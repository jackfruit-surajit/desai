@extends('admin.layouts.main')

@section('title', 'Warehouse Settlements')
@section('breadcrumb-item', 'MIS & Reports')
@section('breadcrumb-item-active', 'Warehouse Settlements')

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
    </style>
@endsection

@section('content')

    @if (session('error_msg'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-1"></i> {{ session('error_msg') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Filter Panel --}}
    <div class="filter-panel mb-4">
        <form method="GET" action="{{ route('admin-warehouse-settlements') }}">
            <div class="row align-items-end g-3">
                <div class="col-md-3">
                    <label for="date"><i class="fa fa-calendar-day me-1"></i> Settlement Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ $selectedDate }}" max="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-4">
                    <label for="warehouse_id"><i class="fa fa-warehouse me-1"></i> Filter by Warehouse</label>
                    <select name="warehouse_id" id="warehouse_id" class="form-select">
                        <option value="">All Warehouses</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}" {{ (string)$selectedWarehouseId === (string)$w->id ? 'selected' : '' }}>
                                {{ $w->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin-warehouse-settlements', ['date' => date('Y-m-d')]) }}" class="btn btn-outline-light">
                        Today
                    </a>
                    <a href="{{ route('admin-warehouse-settlements') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-rotate me-1"></i> Show All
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
                        <span class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Challan Reports</span>
                        <h3 class="mb-0 mt-1 fw-bold text-info">{{ $totalReports }}</h3>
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
                        <h3 class="mb-0 mt-1 fw-bold text-warning">₹ {{ number_format($overallOnlineCredit, 2) }}</h3>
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
                        <h3 class="mb-0 mt-1 fw-bold text-danger">₹ {{ number_format($overallExpenses, 2) }}</h3>
                    </div>
                    <div class="kpi-icon bg-danger bg-opacity-25 text-danger">
                        <i class="fa fa-gas-pump"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Warehouse Settlements Table --}}
    <div class="card">
        <div class="card-header">
            <h4 class="mb-1 text-white fw-bold"><i class="fa fa-warehouse me-2"></i>Warehouse Daily Settlement List</h4>
            <small class="text-white-50">
                @if($selectedDate)
                    Consolidated Challan Reports for <strong>{{ date('d F, Y', strtotime($selectedDate)) }}</strong>
                @else
                    Consolidated Warehouse Challan Reports across all dates
                @endif
            </small>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="staff-management">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Warehouse Name</th>
                            <th>Drivers</th>
                            <th>Sold Total</th>
                            <th>Old Receipt</th>
                            <th>Grand Sold (A)</th>
                            <th>Cash</th>
                            <th>Expenses</th>
                            <th>Credit</th>
                            <th>Online</th>
                            <th>Grand Cash (B)</th>
                            <th>Difference (A-B)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($warehouseSettlements as $idx => $row)
                            @php $diff = (float) $row['difference']; @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>{{ $row['settlement_date_fmt'] }}</td>
                                <td><strong class="text-white">{{ $row['warehouse_name'] }}</strong></td>
                                <td><span class="badge bg-info text-dark">{{ $row['drivers_count'] }} Driver{{ $row['drivers_count'] != 1 ? 's' : '' }}</span></td>
                                <td>₹ {{ number_format($row['sold_total'], 2) }}</td>
                                <td>₹ {{ number_format($row['old_receipt_total'], 2) }}</td>
                                <td class="fw-bold text-success">₹ {{ number_format($row['grand_sold_total'], 2) }}</td>
                                <td>₹ {{ number_format($row['cash_total'], 2) }}</td>
                                <td>₹ {{ number_format($row['total_expenditure'], 2) }}</td>
                                <td>₹ {{ number_format($row['total_credit'], 2) }}</td>
                                <td>₹ {{ number_format($row['online_receipt_total'], 2) }}</td>
                                <td class="fw-bold text-primary">₹ {{ number_format($row['grand_cash_total'], 2) }}</td>
                                <td>
                                    @if(abs($diff) < 0.01)
                                        <span class="badge bg-success">₹ 0.00 (Tallied)</span>
                                    @else
                                        <span class="badge bg-danger">₹ {{ number_format($diff, 2) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin-warehouse-challan-report', ['warehouse_id' => $row['warehouse_id'], 'date' => $row['settlement_date']]) }}"
                                       target="_blank"
                                       class="btn btn-warning btn-sm fw-bold text-dark">
                                        <i class="fa fa-file-invoice me-1"></i> Challan Report
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
$(document).ready(function () {
    $('#staff-management').DataTable({
        responsive: false,
        order: [[1, 'desc']],
        pageLength: 25,
        language: {
            emptyTable: "No warehouse settlements found."
        }
    });
});
</script>
@endsection
