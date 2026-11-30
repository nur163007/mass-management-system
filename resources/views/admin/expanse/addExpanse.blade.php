@extends('admin.master')

@section('heading', 'Add Expanse')
@section('title', 'Add Expanse | MMS')

@section('custom_css')
    <style>
        :root {
            --ae-radius: 16px;
            --ae-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .ae-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--ae-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .ae-hero::after {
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

        .ae-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .ae-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .ae-hero-btn {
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
            transition: var(--ae-transition);
        }

        .ae-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Main Panel */
        .ae-panel {
            background: #ffffff;
            border-radius: var(--ae-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ae-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ae-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ae-panel-body {
            padding: 26px 24px;
        }

        .ae-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ae-input,
        .ae-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--ae-transition);
        }

        .ae-input:focus,
        .ae-select:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        .ae-me-btn {
            border-radius: 0 10px 10px 0 !important;
            background: #0ea5e9;
            border-color: #0ea5e9;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 0 14px;
        }

        .ae-me-btn:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }

        .input-group > .ae-select {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        /* Select2 Bootstrap4 custom look */
        .select2-container--bootstrap4 .select2-selection--single {
            height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 10px !important;
            transition: var(--ae-transition);
        }

        .select2-container--bootstrap4.select2-container--focus .select2-selection--single,
        .select2-container--bootstrap4.select2-container--open .select2-selection--single {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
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
            top: 0 !important;
            bottom: auto !important;
            position: absolute !important;
        }

        /* Item Row Card */
        .ae-items-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            margin-top: 8px;
        }

        .ae-items-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .ae-item-row {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 14px 2px 14px;
            margin-bottom: 12px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            transition: var(--ae-transition);
        }

        .ae-item-row:last-child {
            margin-bottom: 0;
        }

        .ae-row-action-btn {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: var(--ae-transition);
        }

        .ae-add-row-btn {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .ae-add-row-btn:hover {
            background: #10b981;
            color: #ffffff;
        }

        .ae-remove-row-btn {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .ae-remove-row-btn:hover {
            background: #ef4444;
            color: #ffffff;
        }

        .ae-total-pill {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .ae-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .ae-submit-btn {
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
            transition: var(--ae-transition);
        }

        .ae-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .ae-cancel-btn {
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
            transition: var(--ae-transition);
        }

        .ae-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="ae-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="ae-hero-title">
                            <i class="fas fa-receipt mr-2 text-success"></i> Add Bazar / Food Expanse
                        </h3>
                        <p class="ae-hero-sub">
                            Record daily bazar purchases, assign cost bearer, and add multiple food items in one invoice.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.view.expanse') }}" class="ae-hero-btn">
                            <i class="fas fa-money-bill-alt"></i> All Expanses
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="ae-panel">
                <div class="ae-panel-head">
                    <h5 class="ae-panel-title">
                        <i class="fas fa-shopping-cart text-success"></i> Expanse Voucher Details
                    </h5>
                    <span class="ae-total-pill">
                        Total: Tk. <span id="liveTotalAmount">0.00</span>
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form" autocomplete="off">
                    @csrf
                    <div class="ae-panel-body">
                        <div class="row mb-2">
                            <div class="form-group col-md-4 mb-3">
                                <label for="member_id" class="ae-label">
                                    <i class="fas fa-user text-info"></i> Member's Name
                                </label>
                                <div class="input-group">
                                    <select id="member_id" class="custom-select ae-select" name="member_id" autocomplete="off">
                                        <option value="">-- Select Member Name --</option>
                                        @foreach ($members as $member)
                                            <option value="{{ $member->id }}"
                                                @if (session('member_id') == $member->id) selected @endif>{{ $member->full_name }}
                                                @if ($member->role_id == 2)
                                                    (Manager)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="input-group-append">
                                        <button type="button" class="btn ae-me-btn" id="selectMyselfExpanse" title="Select Myself">
                                            <i class="fas fa-user mr-1"></i> Me
                                        </button>
                                    </div>
                                </div>
                                @if ($errors->has('member_id'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('member_id') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label for="cost_bearer" class="ae-label">
                                    <i class="fas fa-wallet text-primary"></i> Cost Paid By <span class="text-danger">*</span>
                                </label>
                                <select id="cost_bearer" class="custom-select ae-select" name="cost_bearer" autocomplete="off" required>
                                    <option value="">-- Select Payment Source --</option>
                                    <option value="food_advance">Food Advance (Meal Collection)</option>
                                    <option value="user">User Account (Deduct from user account)</option>
                                </select>
                                @if ($errors->has('cost_bearer'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('cost_bearer') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label for="date" class="ae-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Expanse Date <span class="text-danger">*</span>
                                </label>
                                <input class="form-control ae-input" type="date" id="date" name="date"
                                    value="{{ date('Y-m-d') }}" autocomplete="off" required>
                                @if ($errors->has('date'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('date') }}</small>
                                @endif
                            </div>
                        </div>

                        <!-- Item Rows Section -->
                        <div class="ae-items-section">
                            <div class="ae-items-header">
                                <span class="font-weight-bold text-dark" style="font-size: 0.92rem;">
                                    <i class="fas fa-list-ul text-success mr-2"></i> Purchased Food Items
                                </span>
                                <small class="text-muted">Type a new item name to quick-create it</small>
                            </div>

                            <div id="voucher_details">
                                <div class="row ae-item-row" id="row_1">
                                    <div class="form-group col-md-4">
                                        <label for="item_name_id" class="ae-label">Item Name <span class="text-danger">*</span></label>
                                        <select id="item_name_id" class="custom-select select2bs4 item-select"
                                            name="item_name_id[]" autocomplete="off" required>
                                            <option value="">----select item----</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->id }}"
                                                    data-unit="{{ $item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '') }}">
                                                    {{ $item->item_name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('item_name_id'))
                                            <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('item_name_id') }}</small>
                                        @endif
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="unit" class="ae-label">Unit</label>
                                        <input class="form-control ae-input unit-input" type="text" id="unit"
                                            name="unit[]" placeholder="kg, pcs..." autocomplete="off">
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="weight" class="ae-label">Weight</label>
                                        <input class="form-control ae-input weight-input" type="text" inputmode="decimal"
                                            id="weight" name="weight[]" placeholder="e.g. 1.5" autocomplete="off">
                                        @if ($errors->has('weight'))
                                            <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('weight') }}</small>
                                        @endif
                                    </div>

                                    <div class="form-group col-md-3 col-10">
                                        <label for="amount" class="ae-label">Price (Tk.) <span class="text-danger">*</span></label>
                                        <input class="form-control ae-input amount-input" type="number" step="any" min="0"
                                            id="amount" name="amount[]" placeholder="Enter Price" autocomplete="off" required>
                                        @if ($errors->has('amount'))
                                            <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('amount') }}</small>
                                        @endif
                                    </div>

                                    <div class="col-md-1 col-2 text-center d-flex align-items-end pb-3 justify-content-center">
                                        <button type="button" class="ae-row-action-btn ae-add-row-btn" id="addButton" title="Add More Item">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ae-panel-footer">
                        <div class="text-muted small">
                            <i class="fas fa-info-circle text-info mr-1"></i>
                            Admin expenses are approved automatically upon submission.
                        </div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <a href="{{ route('admin.view.expanse') }}" class="ae-cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" id="submit" name="submit" class="ae-submit-btn">
                                <i class="fas fa-check-circle"></i> Save Expanse
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        $('.select2').select2();

        var originalItems = {!! json_encode($items->pluck('item_name', 'id')->toArray()) !!};
        var originalItemIds = {!! json_encode($items->pluck('id')->toArray()) !!};
        var itemUnits = {!! json_encode(
            $items->mapWithKeys(function ($item) {
                return [$item->id => $item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '')];
            }),
        ) !!};

        function initializeItemSelect2(selector) {
            if ($(selector).hasClass('select2-hidden-accessible')) {
                $(selector).select2('destroy');
            }
            $(selector).select2({
                theme: 'bootstrap4',
                tags: true,
                placeholder: '----select item----',
                allowClear: true
            });
        }

        function updateLiveTotal() {
            var sum = 0;
            $('input[name="amount[]"]').each(function() {
                var val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    sum += val;
                }
            });
            $('#liveTotalAmount').text(sum.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }));
        }

        $('select[name="item_name_id[]"]').each(function() {
            initializeItemSelect2(this);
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
            $(document).on('input', 'input[name="amount[]"]', updateLiveTotal);

            // Select myself (admin) for expanse entry
            $('#selectMyselfExpanse').on('click', function() {
                var myMemberId = '{{ session('member_id') }}';
                $('#member_id').val(myMemberId).trigger('change');
            });

            // Handle item selection/create for all item dropdowns
            $(document).on('select2:select', 'select[name="item_name_id[]"]', function(e) {
                var data = e.params.data;
                var itemId = data.id;
                var itemName = data.text;
                var $select = $(this);

                if (itemId && !originalItemIds.includes(parseInt(itemId))) {
                    Swal.fire({
                        title: 'Create New Item?',
                        text: 'Do you want to create "' + itemName + '" as a new item?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Create it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed || result.value === true) {
                            $.ajax({
                                url: "{{ route('store.foodItem') }}",
                                method: 'POST',
                                dataType: 'json',
                                data: {
                                    item_name: itemName,
                                    food_category_id: null
                                },
                                success: function(response) {
                                    if (response && response.success) {
                                        originalItems[response.item.id] = response.item.item_name;
                                        originalItemIds.push(response.item.id);
                                        if (response.item.unit) {
                                            itemUnits[response.item.id] = response.item.unit;
                                        }

                                        $('select[name="item_name_id[]"]').each(function() {
                                            var $itemSelect = $(this);
                                            if ($itemSelect.find('option[value="' + response.item.id + '"]').length === 0) {
                                                var newOption = new Option(response.item.item_name, response.item.id, false, false);
                                                $itemSelect.append(newOption);
                                            }
                                        });

                                        $select.val(response.item.id).trigger('change');

                                        Toast.fire({
                                            type: 'success',
                                            title: 'Item created successfully!'
                                        });
                                    } else {
                                        $select.val('').trigger('change');
                                        Toast.fire({
                                            type: 'error',
                                            title: response.message || 'Failed to create item. Please try again.'
                                        });
                                    }
                                },
                                error: function() {
                                    $select.val('').trigger('change');
                                    Toast.fire({
                                        type: 'error',
                                        title: 'Failed to create item. Please try again.'
                                    });
                                }
                            });
                        } else {
                            $select.val('').trigger('change');
                        }
                    });
                }
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var form = new FormData(this);
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: "{{ route('store.expanse') }}",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        if (response == "success") {
                            Toast.fire({
                                type: 'success',
                                title: 'Expanse successfully saved.'
                            });
                            setTimeout(function() {
                                window.location.href = "{{ route('admin.view.expanse') }}";
                            }, 1500);
                        } else {
                            $btn.prop('disabled', false).html(originalHtml);
                            $("#form")[0].reset();
                            updateLiveTotal();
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

            // Auto-fill Unit when item is selected
            $(document).on('change select2:select', 'select[name="item_name_id[]"]', function(e) {
                var itemId = (e.params && e.params.data) ? e.params.data.id : $(this).val();
                var $row = $(this).closest('.row');
                var $unitInput = $row.find('.unit-input');
                var unit = '';

                if (itemId) {
                    var $opt = $(this).find('option[value="' + itemId + '"]');
                    if ($opt.length && $opt.data('unit')) {
                        unit = $opt.data('unit');
                    } else if (itemUnits && itemUnits[itemId]) {
                        unit = itemUnits[itemId];
                    }
                }

                $unitInput.val(unit || '');
            });

            // Enforce strictly fraction numbers only in weight input
            $(document).on('input', '.weight-input', function() {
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

            $(document).on('keydown', '.weight-input', function(e) {
                if ([8, 9, 13, 27, 46, 110, 190].indexOf(e.keyCode) !== -1 ||
                    (e.ctrlKey === true || e.metaKey === true) ||
                    (e.keyCode >= 35 && e.keyCode <= 40)) {
                    if ((e.keyCode === 110 || e.keyCode === 190 || e.key === '.') && $(this).val().indexOf('.') !== -1) {
                        e.preventDefault();
                        return false;
                    }
                    return;
                }
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                    return false;
                }
            });

            $(document).on('paste', '.weight-input', function(e) {
                e.preventDefault();
                var clipboardData = e.originalEvent.clipboardData || window.clipboardData;
                var pastedData = clipboardData ? clipboardData.getData('text') : '';
                var clean = pastedData.replace(/[^0-9.]/g, '');
                var currentVal = $(this).val();
                if (currentVal.indexOf('.') !== -1) {
                    clean = clean.replace(/\./g, '');
                } else {
                    var parts = clean.split('.');
                    if (parts.length > 2) {
                        clean = parts[0] + '.' + parts.slice(1).join('');
                    }
                }
                document.execCommand('insertText', false, clean);
            });

            var i = 1;

            $("#addButton").click(function(e) {
                e.preventDefault();
                i++;

                var itemsOptions = '<option value="">----select item----</option>';
                @foreach ($items as $item)
                    itemsOptions +=
                        '<option value="{{ $item->id }}" data-unit="{{ $item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '') }}">{{ $item->item_name }}</option>';
                @endforeach

                var _dynamic_div = `
                <div class="row ae-item-row" id="row_` + i + `">
                    <div class="form-group col-md-4">
                        <label class="ae-label">Item Name <span class="text-danger">*</span></label>
                        <select class="custom-select select2bs4 item-select" name="item_name_id[]" autocomplete="off" required>
                            ` + itemsOptions + `
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label class="ae-label">Unit</label>
                        <input class="form-control ae-input unit-input" type="text" name="unit[]" placeholder="kg, pcs..." autocomplete="off">
                    </div>
                    <div class="form-group col-md-2">
                        <label class="ae-label">Weight</label>
                        <input class="form-control ae-input weight-input" type="text" inputmode="decimal" name="weight[]" placeholder="e.g. 1.5" autocomplete="off">
                    </div>
                    <div class="form-group col-md-3 col-10">
                        <label class="ae-label">Price (Tk.) <span class="text-danger">*</span></label>
                        <input class="form-control ae-input amount-input" type="number" step="any" min="0" name="amount[]" placeholder="Enter Price" autocomplete="off" required>
                    </div>
                    <div class="col-md-1 col-2 text-center d-flex align-items-end pb-3 justify-content-center">
                        <button type="button" class="ae-row-action-btn ae-remove-row-btn btn_remove" id="` + i + `" title="Remove Item">
                            <i class="far fa-trash-alt"></i>
                        </button>
                    </div>
                </div>`;

                $('#voucher_details').append(_dynamic_div);

                $('#row_' + i + ' .item-select').select2({
                    theme: 'bootstrap4',
                    tags: true,
                    placeholder: '----select item----',
                    allowClear: true
                });
            });

            $(document).on('click', '.btn_remove', function() {
                var button_id = $(this).attr("id");
                $('#row_' + button_id).remove();
                updateLiveTotal();
            });
        });
    </script>
@endsection
