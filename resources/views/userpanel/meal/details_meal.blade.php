@extends('admin.master')

@section('heading', 'Meal Details')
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
            background: radial-gradient(circle, rgba(16, 185, 129, 0.22) 0%, rgba(16, 185, 129, 0) 70%);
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
            height: 100%;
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
        .action-edit-btn {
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
        .action-edit-btn:hover {
            background: #d97706;
            color: #fff;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    @php
        $mealsCollection = collect($meals ?? []);
        $monthTitle = $month ?? (optional($mealsCollection->first())->month ?? 'Month');
        $approvedCount = $mealsCollection->where('status', 1)->count();
        $pendingCount = $mealsCollection->where('status', 0)->count();
        $totalMealsSum = $mealsCollection->sum(function ($m) {
            return (float) ($m->breakfast ?? 0) + (float) ($m->lunch ?? 0) + (float) ($m->dinner ?? 0);
        });
    @endphp

    <section class="content">
        <div class="container-fluid">
            <div class="meal-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="meal-hero-title">
                        <i class="fas fa-utensils mr-2 text-success"></i> Meal Details ({{ $monthTitle }})
                    </h1>
                    <p class="meal-hero-sub">Day-by-day breakdown of your breakfast, lunch, dinner, and approval status.</p>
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
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Meals ({{ $monthTitle }})</div>
                            <h3 class="kpi-value">{{ number_format($totalMealsSum, 1) }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Approved Entries</div>
                            <h3 class="kpi-value text-success">{{ $approvedCount }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #dcfce7; color: #16a34a;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Pending Entries</div>
                            <h3 class="kpi-value text-warning">{{ $pendingCount }}</h3>
                        </div>
                        <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-calendar-alt text-primary"></i> Daily Meal Records
                    </h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="all-category" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Date</th>
                                    <th>Breakfast</th>
                                    <th>Lunch</th>
                                    <th>Dinner</th>
                                    <th>Total</th>
                                    <th>Month</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($mealsCollection as $meal)
                                    @php
                                        $rowTotal = (float) ($meal->breakfast ?? 0) + (float) ($meal->lunch ?? 0) + (float) ($meal->dinner ?? 0);
                                    @endphp
                                    <tr>
                                        <td class="font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                        <td>{{ !empty($meal->date) ? \Carbon\Carbon::parse($meal->date)->format('d M, Y') : '—' }}</td>
                                        <td class="font-weight-bold">{{ number_format((float) $meal->breakfast, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format((float) $meal->lunch, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format((float) $meal->dinner, 1) }}</td>
                                        <td class="font-weight-bold text-dark">{{ number_format((float) $rowTotal, 1) }}</td>
                                        <td>{{ $meal->month }}</td>
                                        <td class="text-center">
                                            @if ($meal->status == 1)
                                                <span class="status-pill status-approved">
                                                    <i class="fas fa-check-circle"></i> Approved
                                                </span>
                                            @else
                                                <span class="status-pill status-pending">
                                                    <i class="fas fa-clock"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($meal->status == 0)
                                                <a href="{{ route('user.editMeal', $meal->id) }}"
                                                    class="action-edit-btn" title="Edit Pending Meal">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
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
                        "emptyTable": "No meal details found."
                    }
                });
            }
        });
    </script>
@endsection
