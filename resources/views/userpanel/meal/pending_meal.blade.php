@extends('admin.master')

@section('heading', 'Pending Meals')
@section('title', 'user_meal')

@section('custom_css')
    <style>
        .meal-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .meal-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.24) 0%, rgba(245, 158, 11, 0) 70%);
            pointer-events: none;
        }
        .meal-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .meal-hero-sub {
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
        .month-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .status-pill-pending {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background: #fef3c7;
            color: #92400e;
        }
    </style>
@endsection

@section('main-content')
    @php
        $pendingCollection = collect($pending ?? []);
        $pendingCount = $pendingCollection->count();
        $totalPendingMeals = $pendingCollection->sum(function ($p) {
            return (float) ($p->breakfast ?? 0) + (float) ($p->lunch ?? 0) + (float) ($p->dinner ?? 0);
        });
    @endphp

    <section class="content">
        <div class="container-fluid">
            <div class="meal-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="meal-hero-title">
                        <i class="far fa-clock mr-2 text-warning"></i> Pending Meals
                    </h1>
                    <p class="meal-hero-sub">Daily meal entries waiting for manager approval.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('user.addMeal') }}" class="hero-action-btn">
                        <i class="fas fa-plus-circle"></i> Add Meal
                    </a>
                    <a href="{{ route('user.viewMeal') }}" class="hero-action-btn">
                        <i class="fas fa-list"></i> All Meals
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Pending Entries</div>
                            <h3 class="kpi-value">{{ $pendingCount }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Pending Meal Count</div>
                            <h3 class="kpi-value">{{ number_format($totalPendingMeals, 1) }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-list-alt text-primary"></i> Awaiting Approval
                    </h3>
                    <span class="status-pill-pending">
                        <i class="fas fa-clock"></i> {{ $pendingCount }} Pending
                    </span>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="all-category" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Breakfast</th>
                                    <th>Lunch</th>
                                    <th>Dinner</th>
                                    <th>Month</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($pending as $pen)
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bold">{{ $pen->breakfast }}</td>
                                        <td class="font-weight-bold">{{ $pen->lunch }}</td>
                                        <td class="font-weight-bold">{{ $pen->dinner }}</td>
                                        <td>
                                            <span class="month-pill">
                                                <i class="far fa-calendar-alt"></i> {{ $pen->month }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="status-pill-pending">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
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
                        "emptyTable": "No pending meal entries found."
                    }
                });
            }
        });
    </script>
@endsection
