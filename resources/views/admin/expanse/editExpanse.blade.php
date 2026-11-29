@extends('admin.master')

@section('heading', 'Edit Expanse Item')
@section('title', 'Edit Expanse Item | MMS')

@section('custom_css')
    <style>
        :root {
            --ee-radius: 16px;
            --ee-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ee-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--ee-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .ee-hero::after {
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

        .ee-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .ee-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .ee-hero-btn {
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
            transition: var(--ee-transition);
        }

        .ee-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .ee-panel {
            background: #ffffff;
            border-radius: var(--ee-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ee-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ee-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ee-panel-body {
            padding: 26px 24px;
        }

        .ee-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ee-input {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--ee-transition);
        }

        .ee-input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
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

        .ee-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .ee-submit-btn {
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
            transition: var(--ee-transition);
        }

        .ee-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .ee-cancel-btn {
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
            transition: var(--ee-transition);
        }

        .ee-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <div class="ee-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="ee-hero-title">
                            <i class="fas fa-edit mr-2 text-info"></i> Edit Expanse Item
                        </h3>
                        <p class="ee-hero-sub">
                            Update food item, weight, price, or date for <strong class="text-white">{{ $expanses->item_name }}</strong>.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.view.expanse') }}" class="ee-hero-btn">
                            <i class="fas fa-arrow-left"></i> All Expanses
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="ee-panel">
                <div class="ee-panel-head">
                    <h5 class="ee-panel-title">
                        <i class="fas fa-utensils text-primary"></i> Expanse Item Details
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ $expanses->full_name }}
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form">
                    @csrf
                    <input type="hidden" value="{{ $expanses->id }}" id="exDetailID" name="exDetailID">

                    <div class="ee-panel-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-4">
                                <label for="item_name_id" class="ee-label">
                                    <i class="fas fa-tag text-primary"></i> Item Name
                                </label>
                                <select id="item_name_id" class="custom-select select2bs4" name="item_name_id">
                                    <option value="">----select item name----</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}" {{ $item->id == $expanses->item_name_id ? 'selected' : '' }}>
                                            {{ $item->item_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('item_name_id'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('item_name_id') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label for="date" class="ee-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Date
                                </label>
                                <input class="form-control ee-input" type="date" id="date" name="date" value="{{ $expanses->date }}">
                                @if ($errors->has('date'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('date') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-2">
                                <label for="weight" class="ee-label">
                                    <i class="fas fa-weight text-info"></i> Weight
                                </label>
                                <input class="form-control ee-input" type="text" id="weight" name="weight" value="{{ $expanses->weight }}">
                                @if ($errors->has('weight'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('weight') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-2">
                                <label for="amount" class="ee-label">
                                    <i class="fas fa-money-bill-wave text-success"></i> Price (Tk.)
                                </label>
                                <input class="form-control ee-input" type="number" step="any" min="0" id="amount" name="amount" value="{{ $expanses->amount }}">
                                @if ($errors->has('amount'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('amount') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="ee-panel-footer">
                        <a href="{{ route('admin.view.expanse') }}" class="ee-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submit" name="submit" class="ee-submit-btn">
                            <i class="fas fa-save"></i> Update Item
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        });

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
            $(document).on('input', '#weight', function() {
                var val = $(this).val();
                var clean = val.replace(/[^0-9.]/g, '');
                var parts = clean.split('.');
                if (parts.length > 2) {
                    clean = parts[0] + '.' + parts.slice(1).join('');
                }
                if (val !== clean) {
                    $(this).val(clean);
                }
            });

            $(document).on('keypress', '#weight', function(e) {
                var charCode = (e.which) ? e.which : e.keyCode;
                if (charCode === 46) {
                    if ($(this).val().indexOf('.') !== -1) {
                        e.preventDefault();
                    }
                    return true;
                }
                if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                    e.preventDefault();
                }
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var form = new FormData(this);
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: "{{ route('update.expanse') }}",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (response == "success") {
                            Toast.fire({
                                type: 'success',
                                title: 'Expanse successfully updated.'
                            });
                        } else {
                            Toast.fire({
                                type: 'error',
                                title: 'Something Error Found, Please try again.'
                            });
                        }
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(originalHtml);
                        Toast.fire({
                            type: 'error',
                            title: 'Something Error Found, Please try again.'
                        });
                    }
                });
            });
        });
    </script>
@endsection
