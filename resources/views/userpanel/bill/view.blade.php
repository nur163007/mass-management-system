@extends('admin.master')

@section('heading', 'Bill Details')
@section('title', 'bill-details')

@section('custom_css')
    <style>
        .bill-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .bill-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.24) 0%, rgba(99, 102, 241, 0) 70%);
            pointer-events: none;
        }
        .bill-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .bill-hero-sub {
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
            font-size: 0.76rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 1.32rem;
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
            margin-bottom: 24px;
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
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 4px 12px;
            font-size: 0.9rem;
            color: #0f172a;
        }
        .info-grid-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            height: 100%;
        }
        .info-grid-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 6px;
        }
        .info-grid-value {
            font-size: 1.05rem;
            font-weight: 700;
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
        .pill-paid {
            background: #dcfce7;
            color: #166534;
        }
        .pill-unpaid {
            background: #fee2e2;
            color: #991b1b;
        }
        .pill-info {
            background: #e0f2fe;
            color: #0369a1;
        }
        .pill-warn {
            background: #fef3c7;
            color: #92400e;
        }
        .payment-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 12px;
            margin-bottom: 6px;
            font-size: 0.85rem;
        }
        .payment-chip:last-child {
            margin-bottom: 0;
        }
    </style>
@endsection

@section('main-content')
    @php
        $allMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $currentMonth = \Carbon\Carbon::now()->format('F');
        $monthMap = [
            'Jan' => 'January', 'Feb' => 'February', 'Mar' => 'March', 'Apr' => 'April',
            'May' => 'May', 'Jun' => 'June', 'Jul' => 'July', 'Aug' => 'August',
            'Sep' => 'September', 'Oct' => 'October', 'Nov' => 'November', 'Dec' => 'December'
        ];
    @endphp

    <section class="content">
        <div class="container-fluid">
            <div class="bill-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="bill-hero-title">
                        <i class="fas fa-file-invoice-dollar mr-2 text-info"></i> Bill Payment Details ({{ $selectedMonthFull }})
                    </h1>
                    <p class="bill-hero-sub">Inspect utility bill breakdown, collection progress, and member-wise payments.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('user.bill.index') }}" class="hero-action-btn">
                        <i class="fas fa-list"></i> All Bills
                    </a>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Bill Information + Month Filter -->
            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-info-circle text-primary"></i> Bill Information ({{ $selectedMonthFull }})
                    </h3>
                    <form method="GET" action="{{ route('user.bill.view', $bill->id) }}" id="monthFilterForm"
                        class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <label for="month_filter" class="mb-0 font-weight-bold text-muted" style="font-size: 0.85rem;">Month:</label>
                        <select class="form-control modern-select-sm" id="month_filter" name="month"
                            onchange="document.getElementById('monthFilterForm').submit();">
                            @foreach ($allMonths as $month)
                                <option value="{{ $month }}" {{ $selectedMonthFull == $month ? 'selected' : '' }}>
                                    {{ $month }}
                                    @if ($month == $currentMonth) (Current) @endif
                                    @if ($month == $billMonthFull) (Bill Month) @endif
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                            <div class="info-grid-item">
                                <div class="info-grid-label">Bill Type</div>
                                <div class="info-grid-value">
                                    @if ($bill->bill_type == 'water')
                                        <span class="status-pill pill-info"><i class="fas fa-tint"></i> Water Bill</span>
                                    @elseif ($bill->bill_type == 'internet')
                                        <span class="status-pill pill-info"><i class="fas fa-wifi"></i> Internet Bill</span>
                                    @elseif ($bill->bill_type == 'electricity')
                                        <span class="status-pill pill-warn"><i class="fas fa-bolt"></i> Electricity Bill</span>
                                    @elseif ($bill->bill_type == 'gas')
                                        <span class="status-pill pill-unpaid"><i class="fas fa-fire"></i> Gas Bill</span>
                                    @elseif ($bill->bill_type == 'bua_moyla')
                                        <span class="status-pill" style="background: #f1f5f9; color: #334155;">
                                            <i class="fas fa-broom"></i> Bua & Moyla Bill
                                        </span>
                                    @else
                                        <span class="status-pill pill-info">{{ ucfirst($bill->bill_type) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                            <div class="info-grid-item">
                                <div class="info-grid-label">Total Amount</div>
                                <div class="info-grid-value text-success">{{ number_format($bill->total_amount, 2) }} ৳</div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3 mb-sm-0">
                            <div class="info-grid-item">
                                <div class="info-grid-label">Per Person Share</div>
                                <div class="info-grid-value text-primary">{{ number_format($bill->per_person_amount, 2) }} ৳</div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="info-grid-item">
                                <div class="info-grid-label">Selected Month</div>
                                <div class="info-grid-value">{{ $selectedMonthFull }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($bill->notes)
                        <div class="info-grid-item mt-3">
                            <div class="info-grid-label">Notes</div>
                            <div class="text-dark" style="font-size: 0.94rem;">{{ $bill->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payment Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Members Paid</div>
                            <h3 class="kpi-value">{{ $uniquePaidMembers }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #e0f2fe; color: #0284c7;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Payments</div>
                            <h3 class="kpi-value">{{ $totalPaidCount }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-money-check-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-sm-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Paid Amount</div>
                            <h3 class="kpi-value">{{ number_format($totalPaid, 2) }} ৳</h3>
                        </div>
                        <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Due Amount</div>
                            <h3 class="kpi-value text-danger">{{ number_format($bill->total_amount - $totalPaid, 2) }} ৳</h3>
                        </div>
                        <div class="kpi-icon" style="background: #fee2e2; color: #dc2626;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details Table -->
            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-list text-success"></i> Payment Details by Member ({{ $selectedMonthFull }})
                    </h3>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <span class="status-pill pill-info">{{ $paymentsByMember->count() }} Members</span>
                        <span class="status-pill pill-paid">{{ $paymentsByMember->filter(function ($m) { return $m['total_paid'] > 0; })->count() }} Paid</span>
                        <span class="status-pill pill-unpaid">{{ $paymentsByMember->filter(function ($m) { return $m['total_paid'] == 0; })->count() }} Unpaid</span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="payment-table" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Member Name</th>
                                    <th>Phone</th>
                                    <th>Total Paid</th>
                                    <th>Payment Count</th>
                                    <th>Payment Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($paymentsByMember as $memberId => $memberData)
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bold text-dark">{{ $memberData['member_name'] }}</td>
                                        <td>{{ $memberData['phone_no'] ?? 'N/A' }}</td>
                                        <td>
                                            @if ($memberData['total_paid'] > 0)
                                                <span class="status-pill pill-paid">
                                                    {{ number_format($memberData['total_paid'], 2) }} ৳
                                                </span>
                                            @else
                                                <span class="status-pill pill-unpaid">0.00 ৳</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($memberData['payment_count'] > 0)
                                                <span class="status-pill pill-info">{{ $memberData['payment_count'] }} time(s)</span>
                                            @else
                                                <span class="status-pill pill-warn">0 time(s)</span>
                                            @endif
                                        </td>
                                        <td>
                                            @forelse ($memberData['payments'] as $payment)
                                                @php
                                                    $paymentMonth = $monthMap[$payment->month] ?? $payment->month;
                                                @endphp
                                                <div class="payment-chip">
                                                    <span class="text-muted">Date:</span> <strong>{{ date('d M Y', strtotime($payment->date)) }}</strong> &middot;
                                                    <span class="text-muted">Amount:</span> <strong class="text-success">{{ number_format($payment->payment_amount, 2) }} ৳</strong> &middot;
                                                    <span class="text-muted">Month:</span> <strong>{{ $paymentMonth }}</strong>
                                                </div>
                                            @empty
                                                <span class="text-muted">No payment yet</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-info-circle mr-1"></i> No payments found for this bill.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="3" class="text-right">Total:</td>
                                    <td>
                                        <span class="status-pill pill-paid">
                                            {{ number_format($paymentsByMember->sum('total_paid'), 2) }} ৳
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-pill pill-info">
                                            {{ $paymentsByMember->sum('payment_count') }} time(s)
                                        </span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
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
            // Plain table kept intentionally without DataTables pagination
        });
    </script>
@endsection
