<?php $__env->startSection('heading', 'Edit Expanse Item'); ?>
<?php $__env->startSection('title', 'Edit Expanse Item | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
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
            flex-wrap: wrap;
            gap: 10px;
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

        .item-row-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 16px 6px;
            margin-bottom: 14px;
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
            transition: var(--ee-transition);
        }

        .row-add-btn { background: #0284c7; color: #fff; }
        .row-add-btn:hover { background: #0369a1; transform: translateY(-1px); }
        .row-remove-btn { background: #fee2e2; color: #dc2626; }
        .row-remove-btn:hover { background: #fecaca; color: #b91c1c; }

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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $rows = isset($invoiceDetails) && count($invoiceDetails) > 0 ? collect($invoiceDetails) : collect([$expanses]);
        $initialTotal = $rows->sum('amount');
    ?>

    <section class="content">
        <div class="container-fluid">

            <div class="ee-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="ee-hero-title">
                            <i class="fas fa-edit mr-2 text-info"></i> Edit Expanse Item
                        </h3>
                        <p class="ee-hero-sub">
                            Update food item, weight, price, or date for <strong class="text-white"><?php echo e($expanses->item_name); ?></strong>.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.view.expanse')); ?>" class="ee-hero-btn">
                            <i class="fas fa-arrow-left"></i> All Expanses
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="ee-panel">
                <div class="ee-panel-head">
                    <h5 class="ee-panel-title">
                        <i class="fas fa-utensils text-primary"></i> Expanse Item Details
                    </h5>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                            <?php echo e($expanses->full_name); ?>

                        </span>
                        <span class="badge badge-light border text-success px-3 py-1" style="border-radius: 50px;">
                            Total: Tk. <span id="live-total-amount"><?php echo e(number_format((float) $initialTotal, 2)); ?></span>
                        </span>
                    </div>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" value="<?php echo e($expanses->id); ?>" id="exDetailID" name="exDetailID">

                    <div class="ee-panel-body">
                        <div class="row mb-3">
                            <div class="form-group col-md-6 mb-2">
                                <label for="date" class="ee-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Date
                                </label>
                                <input class="form-control ee-input" type="date" id="date" name="date" value="<?php echo e($expanses->date); ?>">
                                <?php if($errors->has('date')): ?>
                                    <small class="text-danger font-weight-bold d-block mt-1"><?php echo e($errors->first('date')); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="ee-label mb-0"><i class="fas fa-boxes text-info"></i> Expanse Items</span>
                            <small class="text-muted">Add more items or remove extra rows.</small>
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
                                            <label class="ee-label">Item Name <span class="text-danger">*</span></label>
                                            <select class="custom-select select2bs4 item-select" name="item_name_id[]" autocomplete="off" required>
                                                <option value="">----select item name----</option>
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
                                            <label class="ee-label">Unit</label>
                                            <input class="form-control ee-input unit-input" type="text" name="unit[]" value="<?php echo e($rawUnit); ?>" placeholder="kg, pcs..." autocomplete="off">
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="ee-label">Weight</label>
                                            <input class="form-control ee-input weight-input" type="text" inputmode="decimal" name="weight[]" value="<?php echo e($numericWeight); ?>" placeholder="e.g. 1.5" autocomplete="off">
                                        </div>

                                        <div class="form-group col-md-3 col-10">
                                            <label class="ee-label">Price (Tk.) <span class="text-danger">*</span></label>
                                            <input class="form-control ee-input amount-input" type="number" step="any" min="0" name="amount[]" value="<?php echo e($row->amount); ?>" placeholder="Enter Price" autocomplete="off" required>
                                        </div>

                                        <div class="form-group col-md-1 col-2 text-right">
                                            <?php if($loop->first): ?>
                                                <button type="button" class="row-action-btn row-add-btn" id="addButton" title="Add More Item">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="row-action-btn row-remove-btn btn_remove" id="<?php echo e($rowNum); ?>" title="Remove Item">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="ee-panel-footer">
                        <a href="<?php echo e(route('admin.view.expanse')); ?>" class="ee-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submit" name="submit" class="ee-submit-btn">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmButton: false,
            timer: 3000
        });

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        function initializeItemSelect2(selector) {
            if ($(selector).hasClass('select2-hidden-accessible')) {
                $(selector).select2('destroy');
            }
            $(selector).select2({ theme: 'bootstrap4', placeholder: '----select item name----', allowClear: true });
        }

        function updateLiveTotal() {
            var total = 0;
            $('input[name="amount[]"]').each(function() {
                var val = parseFloat($(this).val());
                if (!isNaN(val) && val > 0) { total += val; }
            });
            $('#live-total-amount').text(total.toFixed(2));
        }

        $(document).ready(function() {
            $('select.item-select').each(function() { initializeItemSelect2(this); });

            $(document).on('input change', 'input[name="amount[]"]', updateLiveTotal);

            // Keep weight numeric with at most one dot.
            $(document).on('input', '.weight-input', function() {
                var val = $(this).val();
                var clean = val.replace(/[^0-9.]/g, '');
                var parts = clean.split('.');
                if (parts.length > 2) { clean = parts[0] + '.' + parts.slice(1).join(''); }
                if (val !== clean) { $(this).val(clean); }
            });

            var i = <?php echo e($rows->count()); ?>;

            $("#addButton").click(function(e) {
                e.preventDefault();
                i++;

                var itemsOptions = '<option value="">----select item name----</option>';
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    itemsOptions += '<option value="<?php echo e($item->id); ?>" data-unit="<?php echo e($item->unit ?? (strlen($item->item_description) <= 20 ? $item->item_description : '')); ?>"><?php echo e($item->item_name); ?></option>';
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                var dynamicDiv = `<div class="item-row-card" id="row_` + i + `">
                    <div class="row align-items-end">
                        <div class="form-group col-md-4">
                            <label class="ee-label">Item Name <span class="text-danger">*</span></label>
                            <select class="custom-select select2bs4 item-select" name="item_name_id[]" autocomplete="off" required>` + itemsOptions + `</select>
                        </div>
                        <div class="form-group col-md-2">
                            <label class="ee-label">Unit</label>
                            <input class="form-control ee-input unit-input" type="text" name="unit[]" placeholder="kg, pcs..." autocomplete="off">
                        </div>
                        <div class="form-group col-md-2">
                            <label class="ee-label">Weight</label>
                            <input class="form-control ee-input weight-input" type="text" inputmode="decimal" name="weight[]" placeholder="e.g. 1.5" autocomplete="off">
                        </div>
                        <div class="form-group col-md-3 col-10">
                            <label class="ee-label">Price (Tk.) <span class="text-danger">*</span></label>
                            <input class="form-control ee-input amount-input" type="number" step="any" min="0" name="amount[]" placeholder="Enter Price" autocomplete="off" required>
                        </div>
                        <div class="form-group col-md-1 col-2 text-right">
                            <button type="button" class="row-action-btn row-remove-btn btn_remove" id="` + i + `" title="Remove Item"><i class="far fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>`;

                $('#voucher_details').append(dynamicDiv);
                initializeItemSelect2('#row_' + i + ' .item-select');
                updateLiveTotal();
            });

            $(document).on('click', '.btn_remove', function() {
                var buttonId = $(this).attr("id");
                $('#row_' + buttonId).remove();
                updateLiveTotal();
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var form = new FormData(this);
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: "<?php echo e(route('update.expanse')); ?>",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (response == "success") {
                            Toast.fire({ type: 'success', title: 'Expanse successfully updated.' });
                        } else {
                            Toast.fire({ type: 'error', title: 'Something Error Found, Please try again.' });
                        }
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(originalHtml);
                        Toast.fire({ type: 'error', title: 'Something Error Found, Please try again.' });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/expanse/editExpanse.blade.php ENDPATH**/ ?>