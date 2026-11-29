@extends('admin.master')

@section('heading', 'Bill Details')
@section('title', 'Bill Details | MMS')

@section('custom_css')
    <style>
        :root {
            --bv-radius: 16px;
            --bv-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .bv-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--bv-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .bv-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.24) 0%, rgba(56, 189, 248, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .bv-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .bv-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .bv-hero-btn {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: var(--bv-transition);
        }

        .bv-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .bv-hero-btn-edit {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            transition: var(--bv-transition);
        }

        .bv-hero-btn-edit:hover {
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .bv-panel {
            background: #ffffff;
            border-radius: var(--bv-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 22px;
        }

        .bv-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bv-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .bv-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--bv-transition);
            height: 100%;
        }

        .bv-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .bv-stat-label {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .bv-stat-value {
            font-size: 1.32rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .bv-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .bv-meta-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            height: 100%;
        }

        .bv-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .bv-table thead th {
            background: #f1f5f9 !important;
            color: #334155 !important;
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 13px 14px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
        }

        .bv-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .bv-payment-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 12px;
            margin-bottom: 6px;
            font-size: 0.83rem;
        }

        .bv-payment-chip:last-child {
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

            <!-- Hero Header -->
            <div class="bv-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="bv-hero-title">
                            <i class="fas fa-file-invoice-dollar mr-2 text-info"></i> Bill Payment Details
                        </h3>
                        <p class="bv-hero-sub">
                            Monthly breakdown, member payment tracking, and due summary for <strong class="text-white">{{ $selectedMonthFull }}</strong>.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <a href="{{ route('admin.bill.edit', $bill->id) }}" class="bv-hero-btn-edit">
                            <i class="fas fa-edit"></i> Edit Bill
                        </a>
                        <a href="{{ route('admin.bill.index') }}" class="bv-hero-btn">
                            <i class="fas fa-list"></i> All Bills
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Month Filter + Bill Info -->
            <div class="bv-panel">
                <div class="bv-panel-head">
                    <h5 class="bv-panel-title">
                        <i class="fas fa-info-circle text-primary mr-2"></i> Bill Information ({{ $selectedMonthFull }})
                    </h5>
                    <form method="GET" action="{{ route('admin.bill.view', $bill->id) }}" id="monthFilterForm" class="form-inline">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark text-white font-weight-bold" style="border-radius: 8px 0 0 8px;">
                                    <i class="fas fa-calendar-alt mr-1"></i> Month
                                </span>
                            </div>
                            <select class="form-control" id="month_filter" name="month"
                                style="border-radius: 0 8px 8px 0;" onchange="document.getElementById('monthFilterForm').submit();">
                                @foreach ($allMonths as $month)
                                    <option value="{{ $month }}" {{ $selectedMonthFull == $month ? 'selected' : '' }}>
                                        {{ $month }}
                                        @if ($month == $currentMonth) (Current) @endif
                                        @if ($month == $billMonthFull) (Bill Month) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>

                <div class="p-4">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                            <div class="bv-meta-box">
                                <div class="bv-stat-label">Bill Type</div>
                                @if ($bill->bill_type == 'water')
                                    <span class="badge badge-primary px-3 py-1" style="border-radius: 6px; font-size: 0.88rem;">Water Bill</span>
                                @elseif ($bill->bill_type == 'internet')
                                    <span class="badge badge-info px-3 py-1" style="border-radius: 6px; font-size: 0.88rem;">Internet Bill</span>
                                @elseif ($bill->bill_type == 'electricity')
                                    <span class="badge badge-warning px-3 py-1" style="border-radius: 6px; font-size: 0.88rem;">Electricity Bill</span>
                                @elseif ($bill->bill_type == 'gas')
                                    <span class="badge badge-danger px-3 py-1" style="border-radius: 6px; font-size: 0.88rem;">Gas Bill</span>
                                @elseif ($bill->bill_type == 'bua_moyla')
                                    <span class="badge badge-secondary px-3 py-1" style="border-radius: 6px; font-size: 0.88rem;">Bua & Moyla Bill</span>
                                @else
                                    <span class="badge badge-light border px-3 py-1">{{ ucfirst($bill->bill_type) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                            <div class="bv-meta-box">
                                <div class="bv-stat-label">Total Amount</div>
                                <div class="font-weight-bold text-success" style="font-size: 1.2rem;">Tk. {{ number_format($bill->total_amount, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3 mb-sm-0">
                            <div class="bv-meta-box">
                                <div class="bv-stat-label">Per Person Amount</div>
                                <div class="font-weight-bold text-primary" style="font-size: 1.2rem;">Tk. {{ number_format($bill->per_person_amount, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="bv-meta-box">
                                <div class="bv-stat-label">Selected Month</div>
                                <div class="font-weight-bold text-dark" style="font-size: 1.1rem;">{{ $selectedMonthFull }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($bill->notes)
                        <div class="mt-3 p-3 rounded bg-light border">
                            <strong class="text-dark"><i class="fas fa-sticky-note text-warning mr-1"></i> Notes:</strong>
                            <span class="text-muted ml-1">{{ $bill->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
                    <div class="bv-stat-card">
                        <div>
                            <div class="bv-stat-label">Members Paid</div>
                            <div class="bv-stat-value text-info">{{ $uniquePaidMembers }}</div>
                        </div>
                        <div class="bv-stat-icon" style="background: #ecfeff; color: #0891b2;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
                    <div class="bv-stat-card">
                        <div>
                            <div class="bv-stat-label">Total Payments</div>
                            <div class="bv-stat-value text-primary">{{ $totalPaidCount }}</div>
                        </div>
                        <div class="bv-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-money-check-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3 mb-sm-0">
                    <div class="bv-stat-card">
                        <div>
                            <div class="bv-stat-label">Total Paid</div>
                            <div class="bv-stat-value text-success">Tk. {{ number_format($totalPaid, 2) }}</div>
                        </div>
                        <div class="bv-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="bv-stat-card">
                        <div>
                            <div class="bv-stat-label">Due Amount</div>
                            <div class="bv-stat-value text-danger">Tk. {{ number_format($bill->total_amount - $totalPaid, 2) }}</div>
                        </div>
                        <div class="bv-stat-icon" style="background: #fef2f2; color: #dc2626;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details Table -->
            <div class="bv-panel">
                <div class="bv-panel-head">
                    <h5 class="bv-panel-title">
                        <i class="fas fa-list text-success mr-2"></i> Payment Details by Member ({{ $selectedMonthFull }})
                    </h5>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <span class="badge badge-primary px-3 py-1" style="border-radius: 50px;">Total: {{ $paymentsByMember->count() }}</span>
                        <span class="badge badge-success px-3 py-1" style="border-radius: 50px;">
                            Paid: {{ $paymentsByMember->filter(function ($m) { return $m['total_paid'] > 0; })->count() }}
                        </span>
                        <span class="badge badge-danger px-3 py-1" style="border-radius: 50px;">
                            Unpaid: {{ $paymentsByMember->filter(function ($m) { return $m['total_paid'] == 0; })->count() }}
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <div class="table-responsive">
                        <table id="payment-table" class="table bv-table mb-0">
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
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td><strong class="text-dark">{{ $memberData['member_name'] }}</strong></td>
                                        <td>{{ $memberData['phone_no'] ?? 'N/A' }}</td>
                                        <td>
                                            @if ($memberData['total_paid'] > 0)
                                                <span class="badge badge-success px-2 py-1" style="font-size: 0.84rem; border-radius: 6px;">
                                                    Tk. {{ number_format($memberData['total_paid'], 2) }}
                                                </span>
                                            @else
                                                <span class="badge badge-danger px-2 py-1" style="font-size: 0.84rem; border-radius: 6px;">
                                                    Tk. 0.00
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($memberData['payment_count'] > 0)
                                                <span class="badge badge-info px-2 py-1" style="border-radius: 6px;">{{ $memberData['payment_count'] }} time(s)</span>
                                            @else
                                                <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">0 time(s)</span>
                                            @endif
                                        </td>
                                        <td>
                                            @forelse ($memberData['payments'] as $payment)
                                                @php $paymentMonth = $monthMap[$payment->month] ?? $payment->month; @endphp
                                                <div class="bv-payment-chip">
                                                    <strong>Date:</strong> {{ date('d M Y', strtotime($payment->date)) }} |
                                                    <strong>Amount:</strong> <span class="text-success font-weight-bold">Tk. {{ number_format($payment->payment_amount, 2) }}</span> |
                                                    <strong>Month:</strong> {{ $paymentMonth }}
                                                </div>
                                            @empty
                                                <span class="text-muted small">No payment yet</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> No members found for this bill.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="3" class="text-right">Total Collected:</td>
                                    <td>
                                        <span class="badge badge-success px-2 py-1" style="font-size: 0.85rem;">
                                            Tk. {{ number_format($paymentsByMember->sum('total_paid'), 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-info px-2 py-1">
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
