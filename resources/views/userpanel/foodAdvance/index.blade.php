@extends('admin.master')

@section('heading', 'My Food Advances')
@section('title', 'My Food Advances')

@section('custom_css')
    <style>
        .advance-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .advance-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(250, 204, 21, 0.22) 0%, rgba(250, 204, 21, 0) 70%);
            pointer-events: none;
        }
        .advance-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .advance-hero-sub {
            color: #cbd5e1;
            font-size: 0.92rem;
            margin: 4px 0 0;
        }
        .hero-action-btn {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .hero-action-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
            text-decoration: none;
            transform: translateY(-1px);
        }
        .kpi-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
        }
        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .kpi-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 1.38rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .modern-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .modern-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #fff;
        }
        .modern-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .modern-select-sm {
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 4px 12px;
            font-size: 0.88rem;
            color: #0f172a;
        }
        .modern-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid #e2e8f0;
            padding: 13px 14px;
        }
        .modern-table tbody td {
            vertical-align: middle;
            padding: 13px 14px;
            color: #1e293b;
            border-color: #f1f5f9;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .status-approved {
            background: #dcfce7;
            color: #166534;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
        .action-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .action-view {
            background: #e0f2fe;
            color: #0369a1;
        }
        .action-view:hover {
            background: #0284c7;
            color: #fff;
            text-decoration: none;
        }
        .action-edit {
            background: #fef3c7;
            color: #b45309;
        }
        .action-edit:hover {
            background: #d97706;
            color: #fff;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    @php
        $advancesCollection = collect($advances ?? []);
        $totalDeposits = $advancesCollection->count();
        $totalAmount = $advancesCollection->sum('amount');
        $approvedAmount = $advancesCollection->where('status', 1)->sum('amount');
        $pendingCount = $advancesCollection->where('status', 0)->count();
    @endphp

    <section class="content">
        <div class="container-fluid">
            <div class="advance-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="advance-hero-title">
                        <i class="fas fa-wallet mr-2 text-warning"></i> My Food Advances ({{ $selectedMonth }})
                    </h1>
                    <p class="advance-hero-sub">Track your meal advance deposits, approval status, and edit pending requests.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('user.foodAdvance.create') }}" class="hero-action-btn">
                        <i class="fas fa-plus-circle"></i> Request Food Advance
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Submissions</div>
                            <h3 class="kpi-value">{{ $totalDeposits }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Submitted Amount</div>
                            <h3 class="kpi-value">{{ number_format($totalAmount, 2) }} ৳</h3>
                        </div>
                        <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Approved Balance</div>
                            <h3 class="kpi-value">{{ number_format($approvedAmount, 2) }} ৳
                                <small class="text-muted" style="font-size: 0.78rem;">({{ $pendingCount }} pending)</small>
                            </h3>
                        </div>
                        <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-list-alt text-primary"></i> Food Advance History
                    </h3>
                    <form action="{{ route('user.foodAdvance.index') }}" method="GET" class="d-flex align-items-center" style="gap: 8px;">
                        <label for="month" class="mb-0 font-weight-bold text-muted" style="font-size: 0.85rem;">Month:</label>
                        <select name="month" id="month" class="form-control modern-select-sm" onchange="this.form.submit()">
                            @foreach ($months as $m)
                                <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="all-category" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Month</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($advances as $item)
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bold text-dark">{{ number_format($item->amount, 2) }} ৳</td>
                                        <td>{{ \Carbon\Carbon::parse($item->date)->format('d M, Y') }}</td>
                                        <td>{{ $item->month }}</td>
                                        <td>
                                            @if ($item->status == 0)
                                                <span class="status-pill status-pending">
                                                    <i class="fas fa-clock"></i> Pending
                                                </span>
                                            @elseif ($item->status == 1)
                                                <span class="status-pill status-approved">
                                                    <i class="fas fa-check-circle"></i> Approved
                                                </span>
                                            @else
                                                <span class="status-pill status-rejected">
                                                    <i class="fas fa-times-circle"></i> Rejected
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                                @if ($item->status == 0)
                                                    <a href="{{ route('user.foodAdvance.edit', $item->id) }}"
                                                        class="action-icon-btn action-edit" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('user.foodAdvance.view', $item->id) }}"
                                                    class="action-icon-btn action-view" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        $(function() {
            if (!$.fn.DataTable.isDataTable('#all-category')) {
                $("#all-category").DataTable({
                    "responsive": false,
                    "lengthChange": true,
                    "autoWidth": false,
                    "pageLength": 10,
                    "order": [[0, "asc"]],
                    "language": {
                        "emptyTable": "No food advance records found for {{ $selectedMonth }}."
                    }
                });
            }
        });
    </script>
@endsection
