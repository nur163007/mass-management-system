@extends('admin.master')

@section('heading', 'Edit Food Advance')
@section('title', 'Edit Food Advance | MMS')

@section('custom_css')
    <style>
        :root {
            --fae-radius: 16px;
            --fae-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fae-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--fae-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .fae-hero::after {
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

        .fae-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .fae-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .fae-hero-btn {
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
            transition: var(--fae-transition);
        }

        .fae-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .fae-panel {
            background: #ffffff;
            border-radius: var(--fae-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .fae-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .fae-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .fae-panel-body {
            padding: 26px 24px;
        }

        .fae-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fae-input,
        .fae-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--fae-transition);
        }

        textarea.fae-input {
            height: auto;
            min-height: 100px;
            padding: 10px 14px;
        }

        .fae-input:focus,
        .fae-select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
            outline: none;
        }

        .fae-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .fae-submit-btn {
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
            transition: var(--fae-transition);
        }

        .fae-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .fae-cancel-btn {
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
            transition: var(--fae-transition);
        }

        .fae-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <div class="fae-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="fae-hero-title">
                            <i class="fas fa-edit mr-2 text-info"></i> Edit Food Advance
                        </h3>
                        <p class="fae-hero-sub">
                            Modify food advance member, deposit amount, date, or notes.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.foodAdvance.index') }}" class="fae-hero-btn">
                            <i class="fas fa-list"></i> Food Advance List
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="fae-panel">
                <div class="fae-panel-head">
                    <h5 class="fae-panel-title">
                        <i class="fas fa-wallet text-primary"></i> Advance Deposit Information
                    </h5>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        @if ($advance->status == 1)
                            <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">Approved</span>
                        @else
                            <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">Pending</span>
                        @endif
                        <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                            Advance #{{ $advance->id }}
                        </span>
                    </div>
                </div>

                <form method="POST" id="form">
                    @csrf
                    <input type="hidden" name="id" value="{{ $advance->id }}">

                    <div class="fae-panel-body">
                        <div class="row">
                            <div class="form-group col-md-4 mb-4">
                                <label for="member_id" class="fae-label">
                                    <i class="fas fa-user text-info"></i> Member's Name <span class="text-danger">*</span>
                                </label>
                                <select id="member_id" class="custom-select fae-select" name="member_id" required>
                                    <option value="">-- Select Member --</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" {{ $member->id == $advance->member_id ? 'selected' : '' }}>
                                            {{ $member->full_name }}
                                            @if ($member->role_id == 2)
                                                (Manager)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('member_id'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('member_id') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-4">
                                <label for="amount" class="fae-label">
                                    <i class="fas fa-coins text-success"></i> Amount (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input class="form-control fae-input" type="number" id="amount" name="amount"
                                    step="0.01" min="1" placeholder="Enter Amount" value="{{ old('amount', $advance->amount) }}" required>
                                @if ($errors->has('amount'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('amount') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-4">
                                <label for="date" class="fae-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Date <span class="text-danger">*</span>
                                </label>
                                <input class="form-control fae-input" type="date" id="date" name="date"
                                    value="{{ old('date', $advance->date ? \Carbon\Carbon::parse($advance->date)->format('Y-m-d') : '') }}" required>
                                @if ($errors->has('date'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('date') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-12 mb-2">
                                <label for="notes" class="fae-label">
                                    <i class="fas fa-sticky-note text-secondary"></i> Notes <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control fae-input" id="notes" name="notes" rows="3" placeholder="Enter notes...">{{ old('notes', $advance->notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="fae-panel-footer">
                        <a href="{{ route('admin.foodAdvance.index') }}" class="fae-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submitBtn" class="fae-submit-btn">
                            <i class="fas fa-save"></i> Update Advance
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
            $('#form').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                var $btn = $('#submitBtn');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: "{{ route('admin.foodAdvance.update') }}",
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response == 'success') {
                            Toast.fire({
                                type: 'success',
                                title: 'Food advance successfully updated.'
                            });
                            setTimeout(function() {
                                window.location.href = "{{ route('admin.foodAdvance.index') }}";
                            }, 1500);
                        } else {
                            $btn.prop('disabled', false).html(originalHtml);
                            Toast.fire({
                                type: 'error',
                                title: 'Something Error Found, Please try again.'
                            });
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalHtml);
                        var errorMsg = 'Something Error Found, Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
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
