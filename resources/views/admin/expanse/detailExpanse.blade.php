@extends('admin.master')

@section('heading', 'Expanse Details')
@section('title', 'Expanse Details | MMS')

@section('custom_css')
    <style>
        :root {
            --de-radius: 16px;
            --de-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .de-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--de-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .de-hero::after {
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

        .de-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .de-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .de-hero-btn {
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
            transition: var(--de-transition);
        }

        .de-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .de-panel {
            background: #ffffff;
            border-radius: var(--de-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .de-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .de-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .de-member-card {
            background: #ffffff;
            border-radius: var(--de-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            padding: 22px 24px;
            margin-bottom: 24px;
        }

        .member-avatar-box {
            width: 150px;
            height: 170px;
            border-radius: 14px;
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
            color: #475959;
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

        .action-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fef3c7;
            color: #b45309;
            transition: var(--de-transition);
        }

        .action-icon-btn:hover {
            background: #d97706;
            color: #ffffff;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    @php
        $detailsCollection = collect($all_details ?? []);
        $totalAmount = $detailsCollection->sum('amount');
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero -->
            <div class="de-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="de-hero-title">
                            <i class="fas fa-file-invoice mr-2 text-info"></i> Expanse Details
                        </h3>
                        <p class="de-hero-sub">Detailed breakdown of items, weights, prices, and member information.</p>
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <a href="{{ route('admin.view.expanse') }}" class="de-hero-btn">
                            <i class="far fa-money-bill-alt"></i> All Expanses
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Member Info -->
            <div class="de-member-card">
                <h4 class="de-panel-title mb-3">
                    <i class="fas fa-user-circle text-primary"></i> Member's Info.
                </h4>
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
                                    <div class="info-grid-label">Name</div>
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
                                    <div class="info-grid-label">Total Expanses</div>
                                    <div class="info-grid-value text-success">Tk. {{ number_format($members->total_amount, 2) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="info-grid-item">
                                    <div class="info-grid-label">Expanse's Date</div>
                                    <div class="info-grid-value">{{ $members->date ? date('d M, Y', strtotime($members->date)) : '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item Details -->
            <div class="de-panel">
                <div class="de-panel-head">
                    <h5 class="de-panel-title">
                        <i class="fas fa-shopping-basket text-success"></i> Item Details
                    </h5>
                    <span class="text-muted font-weight-bold" style="font-size: 0.86rem;">
                        {{ $detailsCollection->count() }} Item(s) &middot; Tk. {{ number_format($totalAmount, 2) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="all-category" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Item Name</th>
                                    <th>Description</th>
                                    <th>Weight</th>
                                    <th>Amount</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($all_details as $details)
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bold text-dark">{{ $details->item_name }}</td>
                                        <td>{{ $details->item_description ?? 'N/A' }}</td>
                                        <td>{{ $details->weight ?: '—' }}</td>
                                        <td class="font-weight-bold text-success">Tk. {{ number_format($details->amount, 2) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('edit.expanse', $details->id) }}"
                                                class="action-icon-btn" title="Edit Item">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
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
                    "order": [[0, "asc"]]
                });
            }
        });
    </script>
@endsection
