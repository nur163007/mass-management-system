@extends('admin.master')

@section('heading', 'Member Meal Details')
@section('title', 'Member Meal Details | MMS')

@section('custom_css')
    <style>
        :root {
            --smd-radius: 16px;
            --smd-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .smd-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--smd-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .smd-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.24) 0%, rgba(16, 185, 129, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .smd-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .smd-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .smd-hero-btn {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: var(--smd-transition);
        }

        .smd-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .smd-panel {
            background: #ffffff;
            border-radius: var(--smd-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .smd-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .smd-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .smd-avatar {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            background: #f1f5f9;
            flex-shrink: 0;
        }

        .smd-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--smd-transition);
            height: 100%;
        }

        .smd-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .smd-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .smd-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .smd-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .smd-table-wrap {
            padding: 20px 22px;
        }

        .smd-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .smd-table thead th {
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

        .smd-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .smd-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .smd-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--smd-transition);
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            margin-left: 8px;
        }

        @media (max-width: 767px) {
            .smd-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
@endsection

@section('main-content')
    @php
        $monthMap = [
            'Jan' => 'January', 'Feb' => 'February', 'Mar' => 'March', 'Apr' => 'April',
            'May' => 'May', 'Jun' => 'June', 'Jul' => 'July', 'Aug' => 'August',
            'Sep' => 'September', 'Oct' => 'October', 'Nov' => 'November', 'Dec' => 'December'
        ];
        $defaultAvatar = asset('assets/admin/dist/img/avatar5.png');
        $memberName = $members->full_name ?? 'Member';
        $rawMonth = $members->month ?? '-';
        $displayMonth = $monthMap[$rawMonth] ?? $rawMonth;
        $memberPhoto = (!empty($members->photo) && $members->photo !== 'null')
            ? asset('uploads/members/profile/' . $members->photo)
            : $defaultAvatar;

        $totalMealsVal = 0;
        foreach ($total as $to) {
            $totalMealsVal = $to->total_meal ? $to->total_meal : 0;
        }
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="smd-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="smd-hero-title">
                            <i class="fas fa-user-chart mr-2 text-success"></i> {{ $memberName }} — Meal Details
                        </h3>
                        <p class="smd-hero-sub">
                            Complete daily meal history and quick edit/delete actions.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.total.summary') }}" class="smd-hero-btn">
                            <i class="fas fa-arrow-left"></i> Total Summary
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Member Profile + Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-5 col-12 mb-3 mb-lg-0">
                    <div class="smd-panel mb-0 h-100">
                        <div class="p-4 d-flex align-items-center" style="gap: 18px;">
                            <img class="smd-avatar"
                                src="{{ $memberPhoto }}"
                                onerror="this.onerror=null;this.src='{{ $defaultAvatar }}'"
                                alt="{{ $memberName }}">
                            <div>
                                <div class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                    Member Profile
                                </div>
                                <h5 class="font-weight-bold text-dark mb-1">{{ $memberName }}</h5>
                                <span class="badge badge-light border px-3 py-1 text-dark" style="border-radius: 50px;">
                                    <i class="fas fa-calendar-alt text-info mr-1"></i> Meal Month: {{ $displayMonth }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 col-12">
                    <div class="row h-100">
                        <div class="col-md-6 col-sm-6 mb-3 mb-md-0">
                            <div class="smd-stat-card">
                                <div>
                                    <div class="smd-stat-label">Total Meals</div>
                                    <div class="smd-stat-value text-success">{{ number_format((float)$totalMealsVal, 2) }}</div>
                                </div>
                                <div class="smd-stat-icon" style="background: #ecfdf5; color: #059669;">
                                    <i class="fas fa-utensils"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="smd-stat-card">
                                <div>
                                    <div class="smd-stat-label">Logged Days</div>
                                    <div class="smd-stat-value text-primary">{{ count($meals) }}</div>
                                </div>
                                <div class="smd-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Meal Details Table -->
            <div class="smd-panel">
                <div class="smd-panel-head">
                    <h5 class="smd-panel-title">
                        <i class="fas fa-list-ul text-success mr-2"></i> Daily Meal Breakdown
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ count($meals) }} Records
                    </span>
                </div>

                <div class="smd-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table smd-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Breakfast</th>
                                    <th>Lunch</th>
                                    <th>Dinner</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($meals as $details)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td><span class="font-weight-bold text-dark">{{ $details->breakfast }}</span></td>
                                        <td><span class="font-weight-bold text-dark">{{ $details->lunch }}</span></td>
                                        <td><span class="font-weight-bold text-dark">{{ $details->dinner }}</span></td>
                                        <td>{{ date('M d, Y', strtotime($details->date)) }}</td>
                                        <td class="text-center text-nowrap" style="width: 110px">
                                            <a href="{{ route('admin.editMeal', $details->id) }}"
                                                class="btn btn-outline-info smd-action-btn mr-1" title="Edit Meal">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.deleteMeal', $details->id) }}"
                                                class="btn btn-outline-danger smd-action-btn" title="Delete Meal"
                                                onclick="return confirm('Are you sure you want to delete this meal entry?')">
                                                <i class="fa fa-trash-alt"></i>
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
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }
        });
    </script>
@endsection
