@extends('admin.master')

@section('heading', 'Add Food Advance')
@section('title', 'add-food-advance')

@section('custom_css')
    <style>
        .advance-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .advance-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(250, 204, 21, 0.22) 0%, rgba(250, 204, 21, 0) 70%);
            pointer-events: none;
        }
        .advance-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .advance-hero-sub {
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
        .modern-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .modern-input {
            height: 44px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 8px 14px;
            font-size: 0.94rem;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .modern-textarea {
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 10px 14px;
            font-size: 0.94rem;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .modern-input:focus,
        .modern-textarea:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
            outline: none;
        }
        .submit-advance-btn {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: none;
            border-radius: 10px;
            padding: 11px 28px;
            font-weight: 700;
            font-size: 0.95rem;
            color: #fff;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.25);
            transition: all 0.2s ease;
        }
        .submit-advance-btn:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: #fff;
            transform: translateY(-1px);
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">
            <div class="advance-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="advance-hero-title">
                        <i class="fas fa-wallet mr-2 text-warning"></i> Request Food Advance
                    </h1>
                    <p class="advance-hero-sub">Submit a new food advance deposit request for manager approval.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('user.foodAdvance.index') }}" class="hero-action-btn">
                        <i class="fas fa-list"></i> Food Advance List
                    </a>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-hand-holding-usd text-primary"></i> Food Advance Request Form
                    </h3>
                </div>

                <div class="card-body p-4">
                    <form method="POST" id="form">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="amount" class="modern-label">
                                    <i class="fas fa-coins text-warning"></i> Amount <span class="text-danger">*</span>
                                </label>
                                <input class="form-control modern-input" type="number" id="amount" name="amount"
                                    step="0.01" min="1" placeholder="Enter Amount (৳)" required>
                                @if ($errors->has('amount'))
                                    <p class="text-danger small mt-1">{{ $errors->first('amount') }}</p>
                                @endif
                            </div>

                            <div class="form-group col-md-6">
                                <label for="date" class="modern-label">
                                    <i class="far fa-calendar-alt text-primary"></i> Date <span class="text-danger">*</span>
                                </label>
                                <input class="form-control modern-input" type="date" id="date" name="date"
                                    value="{{ date('Y-m-d') }}" required>
                                @if ($errors->has('date'))
                                    <p class="text-danger small mt-1">{{ $errors->first('date') }}</p>
                                @endif
                            </div>

                            <div class="form-group col-md-12">
                                <label for="notes" class="modern-label">
                                    <i class="far fa-sticky-note text-info"></i> Notes (Optional)
                                </label>
                                <textarea class="form-control modern-textarea" id="notes" name="notes" rows="3"
                                    placeholder="Add payment method or remarks..."></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3 pt-3 border-top">
                            <button type="submit" class="btn submit-advance-btn">
                                <i class="fas fa-paper-plane mr-2"></i> Submit Request
                            </button>
                        </div>
                    </form>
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
            $('#form').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('user.foodAdvance.store') }}",
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response == 'success') {
                            Toast.fire({
                                type: 'success',
                                title: 'Food advance request submitted successfully.',
                            });
                            setTimeout(function() {
                                window.location.href = "{{ route('user.foodAdvance.index') }}";
                            }, 1500);
                        } else {
                            Toast.fire({
                                type: 'error',
                                title: 'Something Error Found, Please try again.',
                            });
                        }
                    },
                    error: function() {
                        Toast.fire({
                            type: 'error',
                            title: 'Something Error Found, Please try again.',
                        });
                    }
                });
            });
        });
    </script>
@endsection
