<?php $__env->startSection('heading', 'Add Meal'); ?>
<?php $__env->startSection('title', 'Add Meal | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --ml-radius: 16px;
            --ml-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .ml-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--ml-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .ml-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.24) 0%, rgba(245, 158, 11, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .ml-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .ml-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .ml-hero-btn {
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
            transition: var(--ml-transition);
        }

        .ml-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Form Panel */
        .ml-panel {
            background: #ffffff;
            border-radius: var(--ml-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ml-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ml-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ml-panel-body {
            padding: 26px 24px;
        }

        .ml-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ml-input,
        .ml-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--ml-transition);
        }

        .ml-input:focus,
        .ml-select:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        .ml-me-btn {
            border-radius: 0 10px 10px 0 !important;
            background: #0ea5e9;
            border-color: #0ea5e9;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 0 14px;
        }

        .ml-me-btn:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }

        .input-group > .ml-select {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        /* Meal Slot Cards */
        .ml-slot-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            transition: var(--ml-transition);
        }

        .ml-slot-box:focus-within {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .ml-total-pill {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.86rem;
            font-weight: 700;
        }

        .ml-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .ml-submit-btn {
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
            transition: var(--ml-transition);
        }

        .ml-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .ml-cancel-btn {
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
            transition: var(--ml-transition);
        }

        .ml-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="ml-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="ml-hero-title">
                            <i class="fas fa-utensils mr-2 text-warning"></i> Add Daily Meal
                        </h3>
                        <p class="ml-hero-sub">
                            Record daily breakfast, lunch, and dinner meal counts for any mess member.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.view.meal')); ?>" class="ml-hero-btn">
                            <i class="fas fa-hamburger"></i> All Meals
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="ml-panel">
                <div class="ml-panel-head">
                    <h5 class="ml-panel-title">
                        <i class="fas fa-clipboard-list text-success"></i> Meal Entry Form
                    </h5>
                    <span class="ml-total-pill">
                        Calculated Meal Count: <span id="liveMealTotal">0.00</span>
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="ml-panel-body">
                        <div class="row mb-3">
                            <div class="form-group col-md-6 mb-3">
                                <label for="members_id" class="ml-label">
                                    <i class="fas fa-user text-info"></i> Member's Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <select id="members_id" class="custom-select ml-select" name="members_id" autocomplete="off" required>
                                        <option value="">-- Select Member --</option>
                                        <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($member->id); ?>" <?php if(session('member_id') == $member->id): ?> selected <?php endif; ?>>
                                                <?php echo e($member->full_name); ?>

                                                <?php if($member->role_id == 2): ?>
                                                    (Manager)
                                                <?php endif; ?>
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php if(session('role') != 1): ?>
                                        <div class="input-group-append">
                                            <button type="button" class="btn ml-me-btn" id="selectMyselfMeal" title="Select Myself">
                                                <i class="fas fa-user mr-1"></i> Me
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if($errors->has('members_id')): ?>
                                    <small class="text-danger font-weight-bold d-block mt-1"><?php echo e($errors->first('members_id')); ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-group col-md-6 mb-3">
                                <label for="date" class="ml-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Meal Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" id="date" class="form-control ml-input" name="date"
                                    value="<?php echo e(date('Y-m-d')); ?>" autocomplete="off" required>
                                <?php if($errors->has('date')): ?>
                                    <small class="text-danger font-weight-bold d-block mt-1"><?php echo e($errors->first('date')); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="ml-slot-box">
                                    <label for="breakfast" class="ml-label">
                                        <i class="fas fa-coffee text-warning"></i> Breakfast <span class="text-muted font-weight-normal">(0.5x, max 10.5)</span>
                                    </label>
                                    <input class="form-control ml-input meal-count-input" type="number" step="0.5" min="0" max="10.5"
                                        id="breakfast" name="breakfast" value="0" placeholder="0" autocomplete="off" required>
                                    <small class="text-muted d-block mt-1">Whole number or .5 only (e.g. 2, 2.5)</small>
                                    <?php if($errors->has('breakfast')): ?>
                                        <small class="text-danger font-weight-bold d-block mt-1"><?php echo e($errors->first('breakfast')); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="ml-slot-box">
                                    <label for="lunch" class="ml-label">
                                        <i class="fas fa-sun text-primary"></i> Lunch <span class="text-muted font-weight-normal">(1.0x, max 10.5)</span>
                                    </label>
                                    <input class="form-control ml-input meal-count-input" type="number" step="0.5" min="0" max="10.5"
                                        id="lunch" name="lunch" value="0" placeholder="0" autocomplete="off" required>
                                    <small class="text-muted d-block mt-1">Whole number or .5 only (e.g. 2, 2.5)</small>
                                    <?php if($errors->has('lunch')): ?>
                                        <small class="text-danger font-weight-bold d-block mt-1"><?php echo e($errors->first('lunch')); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="ml-slot-box">
                                    <label for="dinner" class="ml-label">
                                        <i class="fas fa-moon text-indigo"></i> Dinner <span class="text-muted font-weight-normal">(1.0x, max 10.5)</span>
                                    </label>
                                    <input class="form-control ml-input meal-count-input" type="number" step="0.5" min="0" max="10.5"
                                        id="dinner" name="dinner" value="0" placeholder="0" autocomplete="off" required>
                                    <small class="text-muted d-block mt-1">Whole number or .5 only (e.g. 2, 2.5)</small>
                                    <?php if($errors->has('dinner')): ?>
                                        <small class="text-danger font-weight-bold d-block mt-1"><?php echo e($errors->first('dinner')); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ml-panel-footer">
                        <a href="<?php echo e(route('admin.view.meal')); ?>" class="ml-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submit" name="submit" class="ml-submit-btn">
                            <i class="fas fa-check-circle"></i> Save Meal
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
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function isValidMealValue(val) {
            if (val === '' || val === null) return false;
            var num = Number(val);
            if (isNaN(num) || num < 0 || num > 10.5) return false;
            return Math.round(num * 2) === num * 2;
        }

        function updateMealTotal() {
            var b = parseFloat($('#breakfast').val()) || 0;
            var l = parseFloat($('#lunch').val()) || 0;
            var d = parseFloat($('#dinner').val()) || 0;
            var total = (b * 0.5) + l + d;
            $('#liveMealTotal').text(total.toFixed(2));
        }

        $(document).ready(function() {
            $('.meal-count-input').each(function() {
                $(this).data('prev-val', $(this).val());
            });

            $(document).on('focus', '.meal-count-input', function() {
                $(this).data('prev-val', $(this).val());
            });

            $(document).on('input', '.meal-count-input', function() {
                var $input = $(this);
                var raw = $input.val();
                var prevVal = $input.data('prev-val');
                if (prevVal === undefined) prevVal = '';

                if (raw !== '') {
                    // Check invalid fraction (only .5 allowed after decimal)
                    if (raw.indexOf('.') !== -1) {
                        var parts = raw.split('.');
                        if (parts.length > 2 || parts[1].length > 1 || (parts[1] !== '' && parts[1] !== '5')) {
                            Toast.fire({
                                type: 'warning',
                                title: 'Fraction can only be .5 (e.g. 2.5, 3.5).'
                            });
                            $input.val(prevVal);
                            updateMealTotal();
                            return;
                        }
                    }
                    var num = parseFloat(raw);
                    if (!isNaN(num) && (num < 0 || num > 10.5)) {
                        Toast.fire({
                            type: 'warning',
                            title: 'Maximum allowed value is 10.5.'
                        });
                        $input.val(prevVal);
                        updateMealTotal();
                        return;
                    }
                }

                $input.data('prev-val', raw);
                updateMealTotal();
            });

            $('#selectMyselfMeal').on('click', function() {
                var myMemberId = '<?php echo e(session('member_id')); ?>';
                $('#members_id').val(myMemberId).trigger('change');
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();

                var fields = ['#breakfast', '#lunch', '#dinner'];
                for (var idx = 0; idx < fields.length; idx++) {
                    var $el = $(fields[idx]);
                    if (!isValidMealValue($el.val())) {
                        $el.focus();
                        Toast.fire({
                            type: 'error',
                            title: 'Meal count must be between 0 and 10.5 (whole number or .5 only, e.g. 2.5).'
                        });
                        return;
                    }
                }

                var form = new FormData(this);
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: "<?php echo e(route('store.meal')); ?>",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function() {
                        $btn.prop('disabled', false).html(originalHtml);
                        $("#form")[0].reset();
                        $('.meal-count-input').each(function() {
                            $(this).data('prev-val', $(this).val());
                        });
                        updateMealTotal();

                        Toast.fire({
                            type: 'success',
                            title: 'Meal Information successfully saved.'
                        });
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/meal/addMeal.blade.php ENDPATH**/ ?>