@extends('admin.master')

@section('heading', 'Service Charge')
@section('title', 'Service Charge | MMS')

@section('custom_css')
    <style>
        :root {
            --sc-radius: 16px;
            --sc-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sc-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--sc-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .sc-hero::after {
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

        .sc-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .sc-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .sc-hero-btn {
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
            transition: var(--sc-transition);
        }

        .sc-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .sc-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--sc-transition);
            height: 100%;
        }

        .sc-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .sc-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .sc-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .sc-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sc-panel {
            background: #ffffff;
            border-radius: var(--sc-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .sc-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sc-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .sc-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sc-input {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--sc-transition);
        }

        textarea.sc-input {
            height: auto;
            min-height: 44px;
            padding: 10px 14px;
        }

        .sc-input:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        .select2-container--bootstrap4 .select2-selection--single {
            height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 10px !important;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 42px !important;
            color: #0f172a !important;
            font-size: 0.92rem;
            padding-left: 4px !important;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: 42px !important;
            right: 10px !important;
        }

        .sc-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--sc-transition);
        }

        .sc-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }

        .sc-table-wrap {
            padding: 20px 22px;
        }

        .sc-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .sc-table thead th {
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

        .sc-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .sc-table tbody tr:hover {
            background-color: #f8fafc !important;
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="sc-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="sc-hero-title">
                            <i class="fas fa-tools mr-2 text-info"></i> Service Charge Management
                        </h3>
                        <p class="sc-hero-sub">
                            Standard new member service charge is <strong class="text-white">Tk. 1,000 (Non-refundable)</strong> — used for house maintenance and tracked separately.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.servicecharge.expenses') }}" class="sc-hero-btn">
                            <i class="fas fa-list"></i> View Expenses
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="sc-stat-card">
                        <div>
                            <div class="sc-stat-label">Total Collected</div>
                            <div class="sc-stat-value text-success">Tk. {{ number_format($totalCollected, 2) }}</div>
                        </div>
                        <div class="sc-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="sc-stat-card">
                        <div>
                            <div class="sc-stat-label">Total Spent</div>
                            <div class="sc-stat-value text-danger">Tk. {{ number_format($totalSpent, 2) }}</div>
                        </div>
                        <div class="sc-stat-icon" style="background: #fef2f2; color: #dc2626;">
                            <i class="fas fa-credit-card"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="sc-stat-card">
                        <div>
                            <div class="sc-stat-label">Available Balance</div>
                            <div class="sc-stat-value text-warning">Tk. {{ number_format($balance, 2) }}</div>
                        </div>
                        <div class="sc-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Service Charge Payment Form -->
            <div class="sc-panel">
                <div class="sc-panel-head">
                    <h5 class="sc-panel-title">
                        <i class="fas fa-plus-circle text-success mr-2"></i> Add Service Charge Payment
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        Default: Tk. 1,000
                    </span>
                </div>

                <form action="{{ route('admin.servicecharge.store') }}" method="POST" id="form">
                    @csrf
                    <div class="p-4">
                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                <label for="member_id" class="sc-label">
                                    <i class="fas fa-user text-info"></i> Member <span class="text-danger">*</span>
                                </label>
                                <select class="form-control select2bs4" id="member_id" name="member_id" required autocomplete="off">
                                    <option value="">-- Select Member --</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}">
                                            {{ $member->full_name }}
                                            @if ($member->role_id == 2) (Manager) @endif
                                            — {{ $member->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('member_id'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('member_id') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-3">
                                <label for="amount" class="sc-label">
                                    <i class="fas fa-coins text-success"></i> Service Charge Amount (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control sc-input" id="amount" name="amount"
                                    placeholder="Enter service charge amount" value="1000" step="0.01" min="0" required autocomplete="off">
                                @if ($errors->has('amount'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('amount') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-2">
                                <label for="payment_date" class="sc-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Payment Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control sc-input" id="payment_date" name="payment_date"
                                    value="{{ date('Y-m-d') }}" required autocomplete="off">
                                @if ($errors->has('payment_date'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('payment_date') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-2">
                                <label for="notes" class="sc-label">
                                    <i class="fas fa-sticky-note text-secondary"></i> Notes <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control sc-input" id="notes" name="notes" rows="1"
                                    placeholder="Add any notes about this payment" autocomplete="off"></textarea>
                                @if ($errors->has('notes'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('notes') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-end" style="gap: 10px;">
                        <a href="{{ route('admin.servicecharge.expenses') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
                            View Expenses
                        </a>
                        <button type="submit" id="submitBtn" class="sc-submit-btn">
                            <i class="fas fa-check-circle"></i> Add Service Charge
                        </button>
                    </div>
                </form>
            </div>

            <!-- Service Charge History -->
            <div class="sc-panel">
                <div class="sc-panel-head">
                    <h5 class="sc-panel-title">
                        <i class="fas fa-history text-primary mr-2"></i> Service Charge History
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ $serviceCharges->count() }} Records
                    </span>
                </div>

                <div class="sc-table-wrap">
                    <div class="table-responsive">
                        <table id="serviceChargeTable" class="table sc-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Member Name</th>
                                    <th>Amount</th>
                                    <th>Payment Date</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($serviceCharges as $charge)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td>
                                            <strong class="text-dark">{{ $charge->member->full_name ?? 'N/A' }}</strong>
                                            @if ($charge->member && $charge->member->role_id == 2)
                                                <span class="badge badge-warning ml-1 px-2 py-1" style="border-radius: 6px;">Manager</span>
                                            @endif
                                        </td>
                                        <td class="font-weight-bold text-success">Tk. {{ number_format($charge->amount, 2) }}</td>
                                        <td>{{ $charge->payment_date ? date('d M Y', strtotime($charge->payment_date)) : 'N/A' }}</td>
                                        <td class="text-muted">{{ $charge->notes ?? '-' }}</td>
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
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmButton: false,
            timer: 3000
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            $('.select2bs4').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            if (!$.fn.DataTable.isDataTable('#serviceChargeTable')) {
                $('#serviceChargeTable').DataTable({
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var form = $(this);
                var formData = new FormData(this);
                var $btn = $('#submitBtn');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: form.attr('action'),
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function() {
                        Toast.fire({
                            type: 'success',
                            title: 'Service charge added successfully.'
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalHtml);
                        var errorMsg = 'Something Error Found, Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        }
                        Toast.fire({
                            type: 'error',
                            title: errorMsg
                        });
                    }
                });
            });
        });
    </script>
@endsection
