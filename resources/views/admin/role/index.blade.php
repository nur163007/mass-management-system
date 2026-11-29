@extends('admin.master')

@section('heading', 'Role Management')
@section('title', 'Roles | MMS')

@section('custom_css')
    <style>
        :root {
            --rl-radius: 16px;
            --rl-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rl-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--rl-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .rl-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.28) 0%, rgba(99, 102, 241, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .rl-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .rl-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .rl-hero-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--rl-transition);
        }

        .rl-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        .rl-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--rl-transition);
            height: 100%;
        }

        .rl-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .rl-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .rl-stat-value {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .rl-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .rl-panel {
            background: #ffffff;
            border-radius: var(--rl-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .rl-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rl-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .rl-table-wrap {
            padding: 20px 22px;
        }

        .rl-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .rl-table thead th {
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

        .rl-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .rl-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .rl-action-btn {
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 10px;
            transition: var(--rl-transition);
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            margin-left: 8px;
        }

        @media (max-width: 767px) {
            .rl-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
@endsection

@section('main-content')
    @php
        $totalRolesCount = count($roles);
        $activeRolesCount = collect($roles)->where('status', 1)->count();
        $totalMembersAssigned = collect($roles)->sum('members_count');
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="rl-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="rl-hero-title">
                            <i class="fas fa-user-shield mr-2 text-info"></i> User Roles & Access
                        </h3>
                        <p class="rl-hero-sub">
                            Manage system roles, custom access tiers, and member counts across the platform.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.role.create') }}" class="rl-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Role
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="rl-stat-card">
                        <div>
                            <div class="rl-stat-label">Total Roles</div>
                            <div class="rl-stat-value">{{ $totalRolesCount }}</div>
                        </div>
                        <div class="rl-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-id-badge"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="rl-stat-card">
                        <div>
                            <div class="rl-stat-label">Active Roles</div>
                            <div class="rl-stat-value text-success">{{ $activeRolesCount }}</div>
                        </div>
                        <div class="rl-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="rl-stat-card">
                        <div>
                            <div class="rl-stat-label">Total Members</div>
                            <div class="rl-stat-value text-primary">{{ $totalMembersAssigned }}</div>
                        </div>
                        <div class="rl-stat-icon" style="background: #ecfeff; color: #0891b2;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Roles Table Panel -->
            <div class="rl-panel">
                <div class="rl-panel-head">
                    <h5 class="rl-panel-title">
                        <i class="fas fa-list-ul text-primary mr-2"></i> All User Roles
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ $totalRolesCount }} Records
                    </span>
                </div>

                <div class="rl-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table rl-table">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">ID</th>
                                    <th>Role Name</th>
                                    <th>Slug</th>
                                    <th>Description</th>
                                    <th style="width: 120px;">Members</th>
                                    <th style="width: 100px;">Status</th>
                                    <th class="text-center" style="width: 130px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $role->id }}</td>
                                        <td>
                                            <strong class="text-dark">{{ $role->name }}</strong>
                                            @if (in_array($role->id, [1, 2, 3]))
                                                <span class="badge badge-primary ml-1 px-2 py-1" style="border-radius: 6px; font-size: 0.72rem;">System Role</span>
                                            @endif
                                        </td>
                                        <td><code class="px-2 py-1 bg-light rounded">{{ $role->slug }}</code></td>
                                        <td class="text-muted">{{ $role->description ?? '—' }}</td>
                                        <td>
                                            <span class="badge badge-info px-2 py-1" style="border-radius: 6px;">{{ $role->members_count }} Members</span>
                                        </td>
                                        <td>
                                            @if ($role->status == 1)
                                                <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">Active</span>
                                            @else
                                                <span class="badge badge-secondary px-2 py-1" style="border-radius: 6px;">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <a href="{{ route('admin.role.edit', $role->id) }}"
                                                class="btn btn-outline-info rl-action-btn" title="Edit">
                                                <i class="fas fa-pencil-alt mr-1"></i> Edit
                                            </a>
                                            @if (!in_array($role->id, [1, 2, 3]))
                                                <a href="{{ route('admin.role.delete', $role->id) }}"
                                                    class="btn btn-outline-danger rl-action-btn ml-1"
                                                    onclick="return confirm('Are you sure you want to delete this role?')" title="Delete">
                                                    <i class="fa fa-trash-alt"></i>
                                                </a>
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
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }
        });
    </script>
@endsection
