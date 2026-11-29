@extends('admin.master')

@section('heading', 'All Food Items')
@section('title', 'All Food Items | MMS')

@section('custom_css')
    <style>
        :root {
            --vi-radius: 16px;
            --vi-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .vi-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--vi-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .vi-hero::after {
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

        .vi-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .vi-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .vi-hero-btn {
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
            transition: var(--vi-transition);
        }

        .vi-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        /* Summary Stat Cards */
        .vi-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--vi-transition);
            height: 100%;
        }

        .vi-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .vi-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .vi-stat-value {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .vi-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* Table Panel */
        .vi-panel {
            background: #ffffff;
            border-radius: var(--vi-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .vi-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .vi-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .vi-table-wrap {
            padding: 20px 22px;
        }

        .vi-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .vi-table thead th {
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

        .vi-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .vi-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .vi-thumb {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            background: #f1f5f9;
        }

        .vi-thumb-placeholder {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 1.05rem;
        }

        .vi-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: var(--vi-transition);
        }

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
            .vi-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
@endsection

@section('main-content')
    @php
        $totalItemsCount = count($items);
        $withPhotoCount = collect($items)->filter(function ($item) {
            return !empty($item->item_photo) && $item->item_photo !== 'null';
        })->count();
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="vi-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="vi-hero-title">
                            <i class="fas fa-shopping-basket mr-2 text-info"></i> Food Items Catalog
                        </h3>
                        <p class="vi-hero-sub">
                            Manage all bazar and food items available for daily mess expense entries.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.add.foodItem') }}" class="vi-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Item
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-6 col-sm-6 mb-3 mb-md-0">
                    <div class="vi-stat-card">
                        <div>
                            <div class="vi-stat-label">Total Food Items</div>
                            <div class="vi-stat-value">{{ $totalItemsCount }}</div>
                        </div>
                        <div class="vi-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6">
                    <div class="vi-stat-card">
                        <div>
                            <div class="vi-stat-label">Items With Photo</div>
                            <div class="vi-stat-value text-success">{{ $withPhotoCount }}</div>
                        </div>
                        <div class="vi-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-images"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table Panel -->
            <div class="vi-panel">
                <div class="vi-panel-head">
                    <h5 class="vi-panel-title">
                        <i class="fas fa-list-ul text-primary mr-2"></i> All Registered Food Items
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ $totalItemsCount }} Records
                    </span>
                </div>

                <div class="vi-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table vi-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Item Name</th>
                                    <th>Item Description</th>
                                    <th>Item Photo</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($items as $item)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td>
                                            <strong class="text-dark">{{ $item->item_name }}</strong>
                                        </td>
                                        <td class="text-muted">
                                            {{ $item->item_description ?: 'No description' }}
                                        </td>
                                        <td>
                                            @if (!empty($item->item_photo) && $item->item_photo !== 'null')
                                                <img class="vi-thumb"
                                                    src="{{ asset('uploads/foodItems/' . $item->item_photo) }}"
                                                    onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline-flex';"
                                                    alt="{{ $item->item_name }}">
                                                <span class="vi-thumb-placeholder" style="display: none;">
                                                    <i class="fas fa-utensils"></i>
                                                </span>
                                            @else
                                                <span class="vi-thumb-placeholder" title="No photo">
                                                    <i class="fas fa-utensils"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap" style="width: 110px">
                                            <a href="{{ route('admin.editFoodItem', $item->id) }}"
                                                class="btn btn-outline-info vi-action-btn mr-1" title="Edit Item">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="{{ route('admin.deleteFoodItem', $item->id) }}"
                                                class="btn btn-outline-danger vi-action-btn" title="Delete Item"
                                                onclick="return confirm('Are you sure you want to delete this item?')">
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
