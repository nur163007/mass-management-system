@extends('admin.master')

@section('heading', 'Edit Expanse')
@section('title', 'Edit Expanse | MMS')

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
            background: radial-gradient(circle, rgba(99, 102, 241, 0.28) 0%, rgba(99, 102, 241, 0) 70%);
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
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
            outline: none;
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
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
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
                            <i class="fas fa-edit mr-2 text-info"></i> Edit Expanse Voucher
                        </h3>
                        <p class="ae-hero-sub">
                            Update invoice <strong class="text-white">#{{ $expanse->invoice_no }}</strong> — modify member, payment source, date, or purchased items.
                        </p>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <a href="{{ route('admin.view.expanse') }}" class="ae-hero-btn">
                            <i class="fas fa-arrow-left"></i> All Expanses
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="ae-panel">
                <div class="ae-panel-head">
                    <h5 class="ae-panel-title">
                        <i class="fas fa-file-invoice-dollar text-primary"></i> Invoice #{{ $expanse->invoice_no }}
                        @if ($expanse->status == 1)
                            <span class="badge badge-success ml-2 px-2 py-1" style="border-radius: 6px; font-size: 0.74rem;">Approved</span>
                        @else
                            <span class="badge badge-warning ml-2 px-2 py-1" style="border-radius: 6px; font-size: 0.74rem;">Pending</span>
                        @endif
                    </h5>
                    <span class="ae-total-pill">
                        Total: Tk. <span id="liveTotalAmount">{{ number_format($expanse->total_amount, 2) }}</span>
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form" autocomplete="off">
                    @csrf
                    <input type="hidden" name="invoice_no" value="{{ $expanse->invoice_no }}">

                    <div class="ae-panel-body">
                        <div class="row mb-2">
                            <div class="form-group col-md-4 mb-3">
                                <label for="member_id" class="ae-label">
                                    <i class="fas fa-user text-info"></i> Member's Name <span class="text-danger">*</span>
                                </label>
                                <select id="member_id" class="custom-select ae-select" name="member_id" required>
                                    <option value="">-- Select Member Name --</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" {{ $expanse->member_id == $member->id ? 'selected' : '' }}>
                                            {{ $member->full_name }}
                                            @if ($member->role_id == 2)
                                                (Manager)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label for="cost_bearer" class="ae-label">
                                    <i class="fas fa-wallet text-primary"></i> Cost Paid By <span class="text-danger">*</span>
                                </label>
                                <select id="cost_bearer" class="custom-select ae-select" name="cost_bearer" required>
                                    <option value="food_advance" {{ ($expanse->cost_bearer ?? 'food_advance') == 'food_advance' ? 'selected' : '' }}>
                                        Food Advance (Meal Collection)
                                    </option>
                                    <option value="user" {{ ($expanse->cost_bearer ?? '') == 'user' ? 'selected' : '' }}>
                                        User Account (Deduct from user account)
                                    </option>
                                </select>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label for="date" class="ae-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Expanse Date <span class="text-danger">*</span>
                                </label>
                                <input class="form-control ae-input" type="date" id="date" name="date"
                                    value="{{ $expanse->date ? date('Y-m-d', strtotime($expanse->date)) : date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <!-- Item Rows Section -->
                        <div class="ae-items-section">
                            <div class="ae-items-header">
                                <span class="font-weight-bold text-dark" style="font-size: 0.92rem;">
                                    <i class="fas fa-list-ul text-success mr-2"></i> Purchased Food Items
                                </span>
                                <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addButton" style="border-radius: 8px;">
                                    <i class="fas fa-plus mr-1"></i> Add Item Row
                                </button>
                            </div>

                            <div id="voucher_details">
                                @foreach ($details as $idx => $detail)
                                    @php
                                        $unitStr = trim($detail->unit ?? '');
                                        $weightStr = trim($detail->weight ?? '');
                                        if ($unitStr !== '' && str_ends_with($weightStr, ' ' . $unitStr)) {
                                            $weightStr = trim(substr($weightStr, 0, -strlen(' ' . $unitStr)));
                                        }
                                        $rowNum = $idx + 1;
                                    @endphp
                                    <div class="row ae-item-row" id="row_{{ $rowNum }}">
                                        <div class="form-group col-md-4">
                                            <label class="ae-label">Item Name <span class="text-danger">*</span></label>
                                            <select class="custom-select select2bs4 item-select" name="item_name_id[]" autocomplete="off" required>
                                                <option value="">----select item----</option>
                                                @foreach ($items as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-unit="{{ $item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '') }}"
                                                        {{ $detail->item_name_id == $item->id ? 'selected' : '' }}>
                                                        {{ $item->item_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="ae-label">Unit</label>
                                            <input class="form-control ae-input unit-input" type="text"
                                                name="unit[]" value="{{ $unitStr }}" placeholder="kg, pcs..." autocomplete="off">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="ae-label">Weight</label>
                                            <input class="form-control ae-input weight-input" type="text" inputmode="decimal"
                                                name="weight[]" value="{{ $weightStr }}" placeholder="e.g. 1.5" autocomplete="off">
                                        </div>

                                        <div class="form-group col-md-3 col-10">
                                            <label class="ae-label">Price (Tk.) <span class="text-danger">*</span></label>
                                            <input class="form-control ae-input amount-input" type="number" step="any" min="0"
                                                name="amount[]" value="{{ $detail->amount }}" placeholder="Enter Price" autocomplete="off" required>
                                        </div>

                                        <div class="col-md-1 col-2 text-center d-flex align-items-end pb-3 justify-content-center">
                                            @if ($loop->first)
                                                <button type="button" class="ae-row-action-btn ae-add-row-btn" id="addButtonInline" title="Add More Item">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            @else
                                                <button type="button" class="ae-row-action-btn ae-remove-row-btn btn_remove" id="{{ $rowNum }}" title="Remove Item">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="ae-panel-footer">
                        <div class="text-muted small">
                            <i class="fas fa-shield-alt text-primary mr-1"></i>
                            Only Super Admin & Manager can edit expanses (including approved vouchers).
                        </div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <a href="{{ route('admin.view.expanse') }}" class="ae-cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" id="submit" name="submit" class="ae-submit-btn">
                                <i class="fas fa-save"></i> Update Expanse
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

            // Handle quick-create new item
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
                                                $itemSelect.append(new Option(response.item.item_name, response.item.id, false, false));
                                            }
                                        });
                                        $select.val(response.item.id).trigger('change');
                                        Toast.fire({ type: 'success', title: 'Item created successfully!' });
                                    } else {
                                        $select.val('').trigger('change');
                                        Toast.fire({ type: 'error', title: 'Failed to create item.' });
                                    }
                                },
                                error: function() {
                                    $select.val('').trigger('change');
                                    Toast.fire({ type: 'error', title: 'Failed to create item.' });
                                }
                            });
                        } else {
                            $select.val('').trigger('change');
                        }
                    });
                }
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
                if (unit) {
                    $unitInput.val(unit);
                }
            });

            // Strict decimal enforcement for weight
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

            var i = {{ count($details) ?: 1 }};

            function appendNewRow() {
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
            }

            $('#addButton, #addButtonInline').on('click', function(e) {
                e.preventDefault();
                appendNewRow();
            });

            $(document).on('click', '.btn_remove', function() {
                var button_id = $(this).attr('id');
                $('#row_' + button_id).remove();
                updateLiveTotal();
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var form = new FormData(this);
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: "{{ route('admin.update.invoiceExpanse') }}",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        if (response == "success") {
                            Toast.fire({
                                type: 'success',
                                title: 'Expanse successfully updated.'
                            });
                            setTimeout(function() {
                                window.location.href = "{{ route('admin.view.expanse') }}";
                            }, 1200);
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
