@extends('admin.master')

@section('heading', 'Meal Details')
@section('title', 'Meal Details | MMS')

@section('custom_css')
    <style>
        :root {
            --mld-radius: 16px;
            --mld-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .mld-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--mld-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .mld-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.24) 0%, rgba(245, 158, 11, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .mld-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .mld-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .mld-hero-btn {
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
            transition: var(--mld-transition);
        }

        .mld-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Panels & Cards */
        .mld-panel {
            background: #ffffff;
            border-radius: var(--mld-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .mld-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mld-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .mld-avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            background: #f1f5f9;
            flex-shrink: 0;
        }

        .mld-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--mld-transition);
            height: 100%;
        }

        .mld-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .mld-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .mld-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .mld-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* Table */
        .mld-table-wrap {
            padding: 20px 22px;
        }

        .mld-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .mld-table thead th {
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

        .mld-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .mld-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .mld-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--mld-transition);
        }

        /* Custom Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 64px;
            height: 28px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            border-radius: 28px;
            transition: 0.3s;
        }

        .toggle-slider::before {
            content: '';
            position: absolute;
            height: 20px;
            width: 20px;
            left: 4px;
            top: 4px;
            background-color: white;
            border-radius: 50%;
            transition: 0.3s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .toggle-switch input:checked + .toggle-slider {
            background-color: #10b981;
        }

        .toggle-switch input:checked + .toggle-slider::before {
            transform: translateX(36px);
        }

        .toggle-label {
            position: absolute;
            font-size: 0.6rem;
            font-weight: 700;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            letter-spacing: 0.3px;
        }

        .toggle-label-on {
            left: 7px;
            color: #fff;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .toggle-label-off {
            right: 7px;
            color: #64748b;
            transition: opacity 0.2s;
        }

        .toggle-switch input:checked ~ .toggle-label-on { opacity: 1; }
        .toggle-switch input:checked ~ .toggle-label-off { opacity: 0; }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 4px 8px;
        }

        @media (max-width: 767px) {
            .mld-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
@endsection

@section('main-content')
    @php
        $defaultAvatar = asset('assets/admin/dist/img/avatar5.png');
        $memberName = $members->full_name ?? 'Member';
        $memberMonth = $members->month ?? '-';
        $memberPhoto = (!empty($members->photo) && $members->photo !== 'null')
            ? asset('uploads/members/profile/' . $members->photo)
            : $defaultAvatar;

        $approvedTotal = 0;
        foreach ($total as $to) {
            $approvedTotal = $to->total_meal ? $to->total_meal : 0;
        }

        $entriesCount = count($meals);
        $pendingCount = collect($meals)->where('status', 0)->count();
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="mld-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="mld-hero-title">
                            <i class="fas fa-utensils mr-2 text-warning"></i> {{ $memberName }} — Meal Details
                        </h3>
                        <p class="mld-hero-sub">
                            Daily breakfast, lunch, and dinner records with status toggle and quick editing.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <a href="{{ route('admin.view.meal') }}" class="mld-hero-btn">
                            <i class="fas fa-arrow-left"></i> All Meals
                        </a>
                        @if ($members)
                            <a href="{{ route('admin.everymeal.downloadPdf', $members->id) }}" class="mld-hero-btn">
                                <i class="far fa-file-pdf text-danger"></i> Download PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Member Info & Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-5 col-12 mb-3 mb-lg-0">
                    <div class="mld-panel mb-0 h-100">
                        <div class="p-4 d-flex align-items-center" style="gap: 18px;">
                            <img class="mld-avatar"
                                src="{{ $memberPhoto }}"
                                onerror="this.onerror=null;this.src='{{ $defaultAvatar }}'"
                                alt="{{ $memberName }}">
                            <div>
                                <div class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                    Member Profile
                                </div>
                                <h5 class="font-weight-bold text-dark mb-1">{{ $memberName }}</h5>
                                <span class="badge badge-light border px-3 py-1 text-dark" style="border-radius: 50px;">
                                    <i class="fas fa-calendar-alt text-info mr-1"></i> Month: {{ $memberMonth }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 col-12">
                    <div class="row h-100">
                        <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                            <div class="mld-stat-card">
                                <div>
                                    <div class="mld-stat-label">Approved Meals</div>
                                    <div class="mld-stat-value text-success">{{ number_format((float)$approvedTotal, 1) }}</div>
                                </div>
                                <div class="mld-stat-icon" style="background: #ecfdf5; color: #059669;">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                            <div class="mld-stat-card">
                                <div>
                                    <div class="mld-stat-label">Total Entries</div>
                                    <div class="mld-stat-value text-primary">{{ $entriesCount }}</div>
                                </div>
                                <div class="mld-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                                    <i class="fas fa-list-ol"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="mld-stat-card">
                                <div>
                                    <div class="mld-stat-label">Pending</div>
                                    <div class="mld-stat-value text-warning">{{ $pendingCount }}</div>
                                </div>
                                <div class="mld-stat-icon" style="background: #fffbeb; color: #d97706;">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Meal Details Table -->
            <div class="mld-panel">
                <div class="mld-panel-head">
                    <h5 class="mld-panel-title">
                        <i class="fas fa-calendar-day text-primary mr-2"></i> Daily Meal Breakdown
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ $entriesCount }} Records
                    </span>
                </div>

                <div class="mld-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table mld-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Breakfast</th>
                                    <th>Lunch</th>
                                    <th>Dinner</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($meals as $details)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td><span class="font-weight-bold text-dark">{{ number_format((float) $details->breakfast, 1) }}</span></td>
                                        <td><span class="font-weight-bold text-dark">{{ number_format((float) $details->lunch, 1) }}</span></td>
                                        <td><span class="font-weight-bold text-dark">{{ number_format((float) $details->dinner, 1) }}</span></td>
                                        <td>{{ date('M d, Y', strtotime($details->date)) }}</td>
                                        <td>
                                            <label class="toggle-switch mb-0">
                                                <input type="checkbox" id="mealStatus" data-id="{{ $details->id }}"
                                                    {{ $details->status == 1 ? 'checked' : '' }}>
                                                <span class="toggle-slider"></span>
                                                <span class="toggle-label toggle-label-on">ON</span>
                                                <span class="toggle-label toggle-label-off">OFF</span>
                                            </label>
                                        </td>
                                        <td class="text-center text-nowrap" style="width: 150px">
                                            @if ($details->status == 0 && in_array(session('role'), [1, 2]))
                                                <button type="button" class="btn btn-outline-success mld-action-btn mr-1 approve-meal-btn"
                                                    data-id="{{ $details->id }}" title="Approve This Meal">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
                                            @endif
                                            <a href="{{ route('admin.editMeal', $details->id) }}"
                                                class="btn btn-outline-info mld-action-btn mr-1" title="Edit Meal">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="{{ route('admin.deleteMeal', $details->id) }}"
                                                class="btn btn-outline-danger mld-action-btn" title="Delete Meal"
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
        var base_url = window.location.origin;

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmButton: false,
            timer: 3000
        });

        $(document).ready(function() {
            // Line-item-wise approve (Super Admin / Manager)
            $('body').on('click', '.approve-meal-btn', function(e) {
                e.preventDefault();
                var id = $(this).attr('data-id');
                var $btn = $(this);

                Swal.fire({
                    title: 'Approve this meal?',
                    text: 'This line item will be marked approved.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed || result.value === true) {
                        $.ajax({
                            url: "{{ url('meal/mealStatus') }}/" + id + '/1',
                            method: 'get',
                            success: function() {
                                Toast.fire({ type: 'success', title: 'Meal approved.' });
                                setTimeout(function() { window.location.reload(); }, 600);
                            },
                            error: function() {
                                Toast.fire({ type: 'error', title: 'Failed to approve meal.' });
                            }
                        });
                    }
                });
            });

            $('body').on('change', '#mealStatus', function() {
                var id = $(this).attr('data-id');
                var $checkbox = $(this);
                var isChecked = this.checked;
                var status = isChecked ? 1 : 0;

                $.ajax({
                    url: "{{ url('meal/mealStatus') }}/" + id + '/' + status,
                    method: 'get',
                    success: function() {
                        Toast.fire({
                            type: 'success',
                            title: 'Meal status updated successfully.'
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 600);
                    },
                    error: function() {
                        $checkbox.prop('checked', !isChecked);
                        Toast.fire({
                            type: 'error',
                            title: 'Failed to update meal status.'
                        });
                    }
                });
            });
        });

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
