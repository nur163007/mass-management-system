@extends('admin.master')

@section('heading', 'Expanse Details')
@section('title', 'user-expanse')

@section('custom_css')
    <style>
        .expanse-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .expanse-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, rgba(56, 189, 248, 0) 70%);
            pointer-events: none;
        }
        .expanse-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .expanse-hero-sub {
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
        .member-avatar-box {
            width: 112px;
            height: 112px;
            border-radius: 16px;
            overflow: hidden;
            border: 3px solid #e2e8f0;
            background: #f8fafc;
            flex-shrink: 0;
        }
        .member-avatar-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info-grid-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            height: 100%;
        }
        .info-grid-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .info-grid-value {
            font-size: 0.98rem;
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
        .status-approved {
            background: #dcfce7;
            color: #166534;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .source-pill-advance {
            background: #e0f2fe;
            color: #0369a1;
        }
        .source-pill-user {
            background: #fef3c7;
            color: #92400e;
        }
        .action-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fef3c7;
            color: #b45309;
            transition: all 0.2s ease;
        }
        .action-icon-btn:hover {
            background: #d97706;
            color: #fff;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    @php
        $detailsCollection = collect($all_details ?? []);
    @endphp

    <section class="content">
        <div class="container-fluid">
            <div class="expanse-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="expanse-hero-title">
                        <i class="fas fa-file-invoice mr-2 text-info"></i> Expanse Details
                    </h1>
                    <p class="expanse-hero-sub">Detailed breakdown of items, weights, prices, and payment source.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('user.viewExpanse') }}" class="hero-action-btn">
                        <i class="fas fa-list"></i> All Expanse
                    </a>

                </div>
            </div>

            @include('admin.includes.message')

            @if (isset($members))
                <div class="modern-card">
                    <div class="modern-card-header">
                        <h3 class="modern-card-title">
                            <i class="fas fa-user-circle text-primary"></i> Member & Invoice Summary
                        </h3>
                        <div class="d-inline-flex align-items-center flex-wrap" style="gap: 8px;">
                            @if (isset($expanse_status))
                                @if ($expanse_status->status == 0)
                                    <span class="status-pill status-pending">
                                        <i class="fas fa-clock"></i> Pending Approval
                                    </span>
                                @else
                                    <span class="status-pill status-approved">
                                        <i class="fas fa-check-circle"></i> Approved
                                    </span>
                                @endif
                            @endif

                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center" style="gap: 24px;">
                            <div class="member-avatar-box">
                                <img src="{{ asset('uploads/members/profile/' . $members->photo) }}"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/admin/dist/img/avatar5.png') }}';"
                                    alt="{{ $members->full_name }}">
                            </div>

                            <div class="flex-grow-1 w-100">
                                <div class="row">
                                    <div class="col-md-3 col-sm-6 mb-3">
                                        <div class="info-grid-item">
                                            <div class="info-grid-label">Member Name</div>
                                            <div class="info-grid-value">{{ $members->full_name }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-3">
                                        <div class="info-grid-item">
                                            <div class="info-grid-label">Phone</div>
                                            <div class="info-grid-value">0{{ $members->phone_no }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-3">
                                        <div class="info-grid-item">
                                            <div class="info-grid-label">Total Expanse</div>
                                            <div class="info-grid-value text-success">{{ number_format($members->total_amount, 2) }} ৳</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-3">
                                        <div class="info-grid-item">
                                            <div class="info-grid-label">Expanse Date</div>
                                            <div class="info-grid-value">{{ date('d M, Y', strtotime($members->date)) }}</div>
                                        </div>
                                    </div>

                                    @if (isset($expanse_status) && $expanse_status->cost_bearer)
                                        <div class="col-md-12">
                                            <div class="info-grid-item d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                                                <div class="info-grid-label mb-0">Cost Paid By</div>
                                                <div>
                                                    @if ($expanse_status->cost_bearer == 'food_advance')
                                                        <span class="status-pill source-pill-advance">
                                                            <i class="fas fa-wallet"></i> Food Advance (Meal Collection)
                                                        </span>
                                                    @elseif ($expanse_status->cost_bearer == 'user')
                                                        <span class="status-pill source-pill-user">
                                                            <i class="fas fa-user"></i> User Account (Deducted from my account)
                                                        </span>
                                                    @else
                                                        <span class="badge badge-secondary">N/A</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-shopping-basket text-success"></i> Item Details
                    </h3>
                    <span class="text-muted font-weight-bold" style="font-size: 0.86rem;">
                        {{ $detailsCollection->count() }} Item(s)
                    </span>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="all-category" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Item Name</th>
                                    <th>Description / Unit</th>
                                    <th>Weight</th>
                                    <th>Amount</th>
                                    @if (isset($expanse_status) && $expanse_status->status == 0)
                                        <th class="text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($all_details as $details)
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bold text-dark">{{ $details->item_name }}</td>
                                        <td>{{ $details->item_description ?? 'N/A' }}</td>
                                        <td>{{ $details->weight ?: '—' }}</td>
                                        <td class="font-weight-bold text-success">{{ number_format($details->amount, 2) }} ৳</td>
                                        @if (isset($expanse_status) && $expanse_status->status == 0)
                                            <td class="text-center">
                                                <a href="{{ route('user.edit.expanse', $details->id) }}"
                                                    class="action-icon-btn" title="Edit This Line Item">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        @endif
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
                        "emptyTable": "No expanse items found."
                    }
                });
            }
        });
    </script>
@endsection
