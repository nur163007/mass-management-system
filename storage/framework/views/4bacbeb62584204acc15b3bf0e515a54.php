<?php $__env->startSection('heading', 'Edit Expanse'); ?>
<?php $__env->startSection('title', 'Expanse'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        .expanse-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .expanse-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, rgba(56, 189, 248, 0) 70%);
            pointer-events: none;
        }
        .expanse-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .expanse-hero-sub {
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
        .live-total-pill {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 999px;
            padding: 7px 16px;
            font-weight: 700;
            font-size: 0.92rem;
            display: inline-flex;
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
        .modern-input,
        .modern-select {
            height: 44px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 8px 14px;
            font-size: 0.92rem;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            background-color: #fff;
        }
        .modern-input:focus,
        .modern-select:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
            outline: none;
        }
        .item-row-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 16px 6px;
            margin-bottom: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .item-row-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .row-action-btn {
            height: 44px;
            width: 44px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .row-add-btn {
            background: #0284c7;
            color: #fff;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.25);
        }
        .row-add-btn:hover {
            background: #0369a1;
            transform: translateY(-1px);
        }
        .row-remove-btn {
            background: #fee2e2;
            color: #dc2626;
        }
        .row-remove-btn:hover {
            background: #fecaca;
            color: #b91c1c;
        }
        .submit-expanse-btn {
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
        .submit-expanse-btn:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: #fff;
            transform: translateY(-1px);
        }
        .select2-container--bootstrap4 .select2-selection--single {
            height: 44px !important;
            border-radius: 10px !important;
            border: 1.5px solid #cbd5e1 !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 42px !important;
            padding-left: 12px !important;
            color: #0f172a !important;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: 42px !important;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $rows = isset($invoiceDetails) && count($invoiceDetails) > 0 ? collect($invoiceDetails) : collect([$expanses]);
        $initialTotal = $rows->sum('amount');
    ?>

    <section class="content">
        <div class="container-fluid">
            <div class="expanse-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="expanse-hero-title">
                        <i class="fas fa-shopping-basket mr-2 text-info"></i> Edit Expanse
                    </h1>
                    <p class="expanse-hero-sub">Edit pending bazar items, units, weights, or add more items before approval.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="<?php echo e(route('user.viewExpanse')); ?>" class="hero-action-btn">
                        <i class="fas fa-list"></i> All Expanse
                    </a>
                    <a href="<?php echo e(route('user.pending.expanse')); ?>" class="hero-action-btn">
                        <i class="far fa-clock"></i> Pending Expanse
                    </a>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-receipt text-primary"></i> Expanse Edit Form
                    </h3>
                    <div class="live-total-pill">
                        <i class="fas fa-calculator"></i>
                        <span>Total:</span>
                        <span id="live-total-amount"><?php echo e(number_format((float) $initialTotal, 2)); ?> ৳</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data" id="form">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" value="<?php echo e($expanses->id); ?>" id="exDetailID" name="exDetailID">

                        <div class="row mb-3">
                            <div class="form-group col-md-6">
                                <label for="cost_bearer" class="modern-label">
                                    <i class="fas fa-wallet text-primary"></i>
                                    Expanse Cost Will Be Paid By <span class="text-danger">*</span>
                                </label>
                                <select id="cost_bearer" class="custom-select modern-select" name="cost_bearer" required>
                                    <option value="">--select payment source--</option>
                                    <option value="food_advance"
                                        <?php echo e(($expanses->cost_bearer ?? '') == 'food_advance' ? 'selected' : ''); ?>>
                                        Food Advance (Meal Collection)
                                    </option>
                                    <option value="user"
                                        <?php echo e(($expanses->cost_bearer ?? '') == 'user' ? 'selected' : ''); ?>>
                                        User Account (Will be deducted from my account)
                                    </option>
                                </select>
                                <?php if($errors->has('cost_bearer')): ?>
                                    <p class="text-danger small mt-1"><?php echo e($errors->first('cost_bearer')); ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="date" class="modern-label">
                                    <i class="far fa-calendar-alt text-primary"></i> Date
                                </label>
                                <input class="form-control modern-input" type="date" id="date" name="date"
                                    value="<?php echo e($expanses->date); ?>">
                                <?php if($errors->has('date')): ?>
                                    <p class="text-danger small mt-1"><?php echo e($errors->first('date')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="modern-label mb-0">
                                <i class="fas fa-boxes text-info"></i> Expanse Items
                            </span>
                            <small class="text-muted">Tip: Type a new item name to quick-create it, or click + to add more items.</small>
                        </div>

                        <div id="voucher_details">
                            <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $rowNum = $idx + 1;
                                    $rawUnit = $row->unit ?? '';
                                    $rawWeight = trim((string) ($row->weight ?? ''));
                                    $numericWeight = $rawWeight;
                                    if ($rawWeight !== '' && preg_match('/^([0-9]+(?:\.[0-9]+)?)\s*(.*)$/', $rawWeight, $m)) {
                                        $numericWeight = $m[1];
                                        if ($rawUnit === '' && !empty(trim($m[2]))) {
                                            $rawUnit = trim($m[2]);
                                        }
                                    }
                                ?>
                                <div class="item-row-card" id="row_<?php echo e($rowNum); ?>">
                                    <div class="row align-items-end">
                                        <div class="form-group col-md-4">
                                            <label class="modern-label">
                                                Item Name <span class="text-danger">*</span>
                                            </label>
                                            <select class="custom-select select2bs4 item-select" name="item_name_id[]"
                                                autocomplete="off" required>
                                                <option value="">----select item----</option>
                                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($item->id); ?>"
                                                        data-unit="<?php echo e($item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '')); ?>"
                                                        <?php echo e($item->id == $row->item_name_id ? 'selected' : ''); ?>>
                                                        <?php echo e($item->item_name); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="modern-label">Unit</label>
                                            <input class="form-control modern-input unit-input" type="text"
                                                name="unit[]" value="<?php echo e($rawUnit); ?>" placeholder="kg, pcs..."
                                                autocomplete="off">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="modern-label">Weight</label>
                                            <input class="form-control modern-input weight-input" type="text"
                                                inputmode="decimal" name="weight[]" value="<?php echo e($numericWeight); ?>"
                                                placeholder="e.g. 1.5" autocomplete="off">
                                        </div>

                                        <div class="form-group col-md-3 col-10">
                                            <label class="modern-label">
                                                Price <span class="text-danger">*</span>
                                            </label>
                                            <input class="form-control modern-input amount-input" type="number"
                                                step="any" min="0" name="amount[]"
                                                value="<?php echo e($row->amount); ?>" placeholder="Enter Price"
                                                autocomplete="off" required>
                                        </div>

                                        <div class="form-group col-md-1 col-2 text-right">
                                            <?php if($loop->first): ?>
                                                <button type="button" class="row-action-btn row-add-btn" id="addButton"
                                                    title="Add More Item">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="row-action-btn row-remove-btn btn_remove"
                                                    id="<?php echo e($rowNum); ?>" title="Remove Item">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="d-flex justify-content-end mt-3 pt-3 border-top">
                            <button class="btn submit-expanse-btn" type="submit" id="submit" name="submit">
                                <i class="fas fa-check-circle mr-2"></i> Update Expanse
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
    <script>
        $('.select2').select2();

        var originalItems = <?php echo json_encode($items->pluck('item_name', 'id')->toArray()); ?>;
        var originalItemIds = <?php echo json_encode($items->pluck('id')->toArray()); ?>;
        var itemUnits = <?php echo json_encode(
            $items->mapWithKeys(function ($item) {
                return [$item->id => $item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '')];
            }),
        ); ?>;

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
            var total = 0;
            $('input[name="amount[]"]').each(function() {
                var val = parseFloat($(this).val());
                if (!isNaN(val) && val > 0) {
                    total += val;
                }
            });
            $('#live-total-amount').text(total.toFixed(2) + ' ৳');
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
            $(document).on('input change', 'input[name="amount[]"]', updateLiveTotal);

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
                                url: "<?php echo e(route('store.foodItem')); ?>",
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

                                        $('select[name="item_name_id[]"]').each(function() {
                                            var $itemSelect = $(this);
                                            if ($itemSelect.find('option[value="' + response.item.id + '"]').length === 0) {
                                                var newOption = new Option(
                                                    response.item.item_name,
                                                    response.item.id,
                                                    false,
                                                    false
                                                );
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

                $.ajax({
                    url: "<?php echo e(route('user.update.expanse')); ?>",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        if (response == "success") {
                            Toast.fire({
                                type: 'success',
                                title: 'Expanse successfully updated.',
                            });
                            setTimeout(function() {
                                window.location.href = "<?php echo e(route('user.viewExpanse')); ?>";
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

            var i = <?php echo e($rows->count()); ?>;

            $("#addButton").click(function(e) {
                e.preventDefault();
                i++;

                var itemsOptions = '<option value="">----select item----</option>';
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    itemsOptions +=
                        '<option value="<?php echo e($item->id); ?>" data-unit="<?php echo e($item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '')); ?>"><?php echo e($item->item_name); ?></option>';
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                var _dynamic_div = `<div class="item-row-card" id="row_` + i + `">
                    <div class="row align-items-end">
                        <div class="form-group col-md-4">
                            <label class="modern-label">Item Name <span class="text-danger">*</span></label>
                            <select class="custom-select select2bs4 item-select" name="item_name_id[]" autocomplete="off" required>
                                ` + itemsOptions + `
                            </select>
                        </div>

                        <div class="form-group col-md-2">
                            <label class="modern-label">Unit</label>
                            <input class="form-control modern-input unit-input" type="text" name="unit[]" placeholder="kg, pcs..." autocomplete="off">
                        </div>

                        <div class="form-group col-md-2">
                            <label class="modern-label">Weight</label>
                            <input class="form-control modern-input weight-input" type="text" inputmode="decimal" name="weight[]" placeholder="e.g. 1.5" autocomplete="off">
                        </div>

                        <div class="form-group col-md-3 col-10">
                            <label class="modern-label">Price <span class="text-danger">*</span></label>
                            <input class="form-control modern-input amount-input" type="number" step="any" min="0" name="amount[]" placeholder="Enter Price" autocomplete="off" required>
                        </div>

                        <div class="form-group col-md-1 col-2 text-right">
                            <button type="button" class="row-action-btn row-remove-btn btn_remove" id="` + i + `" title="Remove Item">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>`;

                $('#voucher_details').append(_dynamic_div);
                initializeItemSelect2('#row_' + i + ' .item-select');
            });

            $(document).on('click', '.btn_remove', function() {
                var button_id = $(this).attr("id");
                $('#row_' + button_id).remove();
                updateLiveTotal();
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/userpanel/expanse/edit_expanse.blade.php ENDPATH**/ ?>