@extends('admin.master')

@section('heading', 'Add Extra Payment')
@section('title', 'Add Extra Payment | MMS')

@section('custom_css')
    <style>
        :root {
            --epc-radius: 16px;
            --epc-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .epc-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--epc-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .epc-hero::after {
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

        .epc-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .epc-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .epc-hero-btn {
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
            transition: var(--epc-transition);
        }

        .epc-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .epc-panel {
            background: #ffffff;
            border-radius: var(--epc-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .epc-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .epc-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .epc-panel-body {
            padding: 26px 24px;
        }

        .epc-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .epc-input,
        .epc-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--epc-transition);
        }

        textarea.epc-input {
            height: auto;
            min-height: 96px;
            padding: 10px 14px;
        }

        .epc-input:focus,
        .epc-select:focus {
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

        .epc-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .epc-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 10px 26px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--epc-transition);
        }

        .epc-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .epc-cancel-btn {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--epc-transition);
        }

        .epc-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    @php
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $currentMonth = \Carbon\Carbon::now()->format('F');
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="epc-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="epc-hero-title">
                            <i class="fas fa-hand-holding-usd mr-2 text-success"></i> Add Extra Payment
                        </h3>
                        <p class="epc-hero-sub">
                            Record a member's extra payment and specify the corresponding house rent reduction amount.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.extra_payment.index') }}" class="epc-hero-btn">
                            <i class="fas fa-list"></i> All Extra Payments
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="epc-panel">
                <div class="epc-panel-head">
                    <h5 class="epc-panel-title">
                        <i class="fas fa-plus-circle text-success"></i> Extra Payment Information
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        New Entry
                    </span>
                </div>

                <form action="{{ route('admin.extra_payment.store') }}" method="POST" id="form">
                    @csrf
                    <div class="epc-panel-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-4">
                                <label for="member_id" class="epc-label">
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

                            <div class="form-group col-md-6 mb-4">
                                <label for="amount" class="epc-label">
                                    <i class="fas fa-coins text-success"></i> Payment Amount (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control epc-input" id="amount" name="amount"
                                    placeholder="Enter payment amount" step="0.01" min="0" required autocomplete="off">
                                @if ($errors->has('amount'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('amount') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-4">
                                <label for="rent_reduction" class="epc-label">
                                    <i class="fas fa-percentage text-primary"></i> Rent Reduction (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control epc-input" id="rent_reduction" name="rent_reduction"
                                    placeholder="Enter rent reduction" step="0.01" min="0" required autocomplete="off">
                                <small class="text-muted d-block mt-1">Amount to be reduced from house rent</small>
                                @if ($errors->has('rent_reduction'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('rent_reduction') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-4">
                                <label for="payment_date" class="epc-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Payment Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control epc-input" id="payment_date" name="payment_date"
                                    value="{{ date('Y-m-d') }}" required autocomplete="off">
                                @if ($errors->has('payment_date'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('payment_date') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-4">
                                <label for="month" class="epc-label">
                                    <i class="fas fa-calendar-check text-info"></i> Month <span class="text-danger">*</span>
                                </label>
                                <select class="form-control epc-select" id="month" name="month" required autocomplete="off">
                                    <option value="">-- Select Month --</option>
                                    @foreach ($months as $m)
                                        <option value="{{ $m }}" {{ $currentMonth == $m ? 'selected' : '' }}>
                                            {{ $m }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('month'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('month') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-12 mb-2">
                                <label for="description" class="epc-label">
                                    <i class="fas fa-align-left text-secondary"></i> Description <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control epc-input" id="description" name="description" rows="3"
                                    placeholder="Add description about this payment" autocomplete="off"></textarea>
                                @if ($errors->has('description'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('description') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="epc-panel-footer">
                        <a href="{{ route('admin.extra_payment.index') }}" class="epc-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submitBtn" class="epc-submit-btn">
                            <i class="fas fa-check-circle"></i> Add Extra Payment
                        </button>
                    </div>
                </form>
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
                            title: 'Extra payment added successfully.'
                        });
                        setTimeout(function() {
                            window.location.href = '{{ route("admin.extra_payment.index") }}';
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
