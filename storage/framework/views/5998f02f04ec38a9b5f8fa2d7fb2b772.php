<?php $__env->startSection('heading', 'Add Meal'); ?>
<?php $__env->startSection('title', 'Add Meal'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        .meal-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }
        .meal-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.22) 0%, rgba(16, 185, 129, 0) 70%);
            pointer-events: none;
        }
        .meal-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }
        .meal-hero-sub {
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
        .live-meal-pill {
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
        .modern-input {
            height: 44px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 8px 14px;
            font-size: 0.95rem;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .modern-input:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
            outline: none;
        }
        .meal-slot-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            height: 100%;
            transition: all 0.2s ease;
        }
        .meal-slot-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .meal-slot-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        .submit-meal-btn {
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
        .submit-meal-btn:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: #fff;
            transform: translateY(-1px);
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <section class="content">
        <div class="container-fluid">
            <div class="meal-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="meal-hero-title">
                        <i class="fas fa-utensils mr-2 text-success"></i> Add Daily Meal
                    </h1>
                    <p class="meal-hero-sub">Log your breakfast, lunch, and dinner counts in 0.5 increments (max 10.5 per slot).</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="<?php echo e(route('user.viewMeal')); ?>" class="hero-action-btn">
                        <i class="fas fa-list"></i> All Meals
                    </a>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-calendar-check text-primary"></i> Meal Entry Form
                    </h3>
                    <div class="live-meal-pill">
                        <i class="fas fa-calculator"></i>
                        <span>Total Meal:</span>
                        <span id="live-total-meal">0</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data" id="form">
                        <?php echo csrf_field(); ?>
                        <div class="row mb-4">
                            <div class="form-group col-md-4 mb-0">
                                <label for="date" class="modern-label">
                                    <i class="far fa-calendar-alt text-primary"></i> Meal Date
                                </label>
                                <input class="form-control modern-input" type="date" id="date" name="date"
                                    value="<?php echo e(date('Y-m-d')); ?>">
                                <?php if($errors->has('date')): ?>
                                    <p class="text-danger small mt-1"><?php echo e($errors->first('date')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="meal-slot-card">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="font-weight-bold text-dark">Breakfast</span>
                                        <span class="meal-slot-badge" style="background: #fef3c7; color: #d97706;">
                                            <i class="fas fa-coffee"></i>
                                        </span>
                                    </div>
                                    <label for="breakfast" class="modern-label">Count</label>
                                    <input class="form-control modern-input meal-input" type="number" step="0.5"
                                        min="0" max="10.5" id="breakfast" name="breakfast"
                                        placeholder="0 or 0.5" data-prev-val="">
                                    <?php if($errors->has('breakfast')): ?>
                                        <p class="text-danger small mt-1"><?php echo e($errors->first('breakfast')); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="meal-slot-card">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="font-weight-bold text-dark">Lunch</span>
                                        <span class="meal-slot-badge" style="background: #e0f2fe; color: #0284c7;">
                                            <i class="fas fa-sun"></i>
                                        </span>
                                    </div>
                                    <label for="lunch" class="modern-label">Count</label>
                                    <input class="form-control modern-input meal-input" type="number" step="0.5"
                                        min="0" max="10.5" id="lunch" name="lunch"
                                        placeholder="0 or 1" data-prev-val="">
                                    <?php if($errors->has('lunch')): ?>
                                        <p class="text-danger small mt-1"><?php echo e($errors->first('lunch')); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="meal-slot-card">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="font-weight-bold text-dark">Dinner</span>
                                        <span class="meal-slot-badge" style="background: #ede9fe; color: #7c3aed;">
                                            <i class="fas fa-moon"></i>
                                        </span>
                                    </div>
                                    <label for="dinner" class="modern-label">Count</label>
                                    <input class="form-control modern-input meal-input" type="number" step="0.5"
                                        min="0" max="10.5" id="dinner" name="dinner"
                                        placeholder="0 or 1" data-prev-val="">
                                    <?php if($errors->has('dinner')): ?>
                                        <p class="text-danger small mt-1"><?php echo e($errors->first('dinner')); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <button class="btn submit-meal-btn" type="submit" id="submit" name="submit">
                                <i class="fas fa-check-circle mr-2"></i> Submit Meal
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

        function updateLiveMealTotal() {
            var total = 0;
            $('.meal-input').each(function() {
                var val = parseFloat($(this).val());
                if (!isNaN(val) && val > 0) {
                    total += val;
                }
            });
            $('#live-total-meal').text(Number.isInteger(total) ? total : total.toFixed(1));
        }

        $(document).ready(function() {
            $('.meal-input').on('focus', function() {
                $(this).data('prev-val', $(this).val());
            });

            $('.meal-input').on('input change', function() {
                var raw = $(this).val();
                if (raw === '') {
                    $(this).data('prev-val', '');
                    updateLiveMealTotal();
                    return;
                }

                var val = parseFloat(raw);
                var prevVal = $(this).data('prev-val') !== undefined ? $(this).data('prev-val') : '';

                if (isNaN(val) || val < 0 || val > 10.5) {
                    $(this).val(prevVal);
                    Toast.fire({
                        type: 'warning',
                        icon: 'warning',
                        title: 'Meal count must be between 0 and 10.5.'
                    });
                    updateLiveMealTotal();
                    return;
                }

                if (Math.round(val * 2) !== val * 2) {
                    $(this).val(prevVal);
                    Toast.fire({
                        type: 'warning',
                        icon: 'warning',
                        title: 'Only whole numbers or .5 fractions are allowed.'
                    });
                    updateLiveMealTotal();
                    return;
                }

                $(this).data('prev-val', raw);
                updateLiveMealTotal();
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();

                var breakfastVal = $.trim($('#breakfast').val());
                var lunchVal = $.trim($('#lunch').val());
                var dinnerVal = $.trim($('#dinner').val());

                if (breakfastVal === '' && lunchVal === '' && dinnerVal === '') {
                    Toast.fire({
                        type: 'warning',
                        icon: 'warning',
                        title: 'Please fill at least one meal (Breakfast, Lunch, or Dinner).'
                    });
                    return false;
                }

                var form = new FormData(this);

                $.ajax({
                    url: "<?php echo e(route('store.user.meal')); ?>",
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        if (response == "success") {
                            Toast.fire({
                                type: 'success',
                                title: 'Meal successfully saved.',
                            });
                            setTimeout(function() {
                                window.location.href = "<?php echo e(route('user.viewMeal')); ?>";
                            }, 1500);
                        } else if (response == "empty_meal") {
                            Toast.fire({
                                type: 'warning',
                                icon: 'warning',
                                title: 'Please fill at least one meal (Breakfast, Lunch, or Dinner).'
                            });
                        } else if (response == "error") {
                            Toast.fire({
                                type: 'error',
                                title: 'This date meal has already been recorded for your account.',
                            });
                        } else {
                            $("#form")[0].reset();
                            updateLiveMealTotal();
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/userpanel/meal/add_meal.blade.php ENDPATH**/ ?>