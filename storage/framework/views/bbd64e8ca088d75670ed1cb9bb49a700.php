<?php $__env->startSection('heading', 'All Meals'); ?>
<?php $__env->startSection('title', 'All Meals | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --vm-radius: 16px;
            --vm-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .vm-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--vm-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .vm-hero::after {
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

        .vm-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .vm-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .vm-hero-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--vm-transition);
        }

        .vm-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        .vm-hero-btn-alt {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: var(--vm-transition);
        }

        .vm-hero-btn-alt:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Summary Stat Cards */
        .vm-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--vm-transition);
            height: 100%;
        }

        .vm-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .vm-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .vm-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .vm-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* Table Panel */
        .vm-panel {
            background: #ffffff;
            border-radius: var(--vm-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .vm-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .vm-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .vm-table-wrap {
            padding: 20px 22px;
        }

        .vm-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .vm-table thead th {
            background: #f1f5f9 !important;
            color: #334155 !important;
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 13px 14px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
        }

        .vm-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .vm-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .vm-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--vm-transition);
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 4px 8px;
        }

        .vm-filter-bar {
            padding: 16px 22px 0;
        }

        .vm-filter-select {
            height: 40px;
            border: 1.5px solid #cbd5e1;
            border-radius: 0 10px 10px 0;
            font-size: 0.9rem;
            color: #0f172a;
        }

        @media (max-width: 767px) {
            .vm-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $totalMealRecords = count($meals);
        $totalMealsSum = collect($meals)->sum('total_meal');
        $approvedMealsCount = collect($meals)->where('status', 1)->count();
        $pendingMealsCount = collect($meals)->where('status', 0)->count();
        $monthMap = [
            'Jan' => 'January', 'Feb' => 'February', 'Mar' => 'March', 'Apr' => 'April',
            'May' => 'May', 'Jun' => 'June', 'Jul' => 'July', 'Aug' => 'August',
            'Sep' => 'September', 'Oct' => 'October', 'Nov' => 'November', 'Dec' => 'December'
        ];
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="vm-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="vm-hero-title">
                            <i class="fas fa-hamburger mr-2 text-warning"></i> Monthly Meal Records
                        </h3>
                        <p class="vm-hero-sub">
                            Monitor member-wise monthly meal counts, approval status, and export meal summary PDFs.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <a href="<?php echo e(route('admin.add.meal')); ?>" class="vm-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Meal
                        </a>
                        <a href="<?php echo e(route('admin.meal.downloadPdf')); ?>" class="vm-hero-btn-alt">
                            <i class="far fa-file-pdf text-danger"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="vm-stat-card">
                        <div>
                            <div class="vm-stat-label">Total Meals Logged</div>
                            <div class="vm-stat-value text-success"><?php echo e(number_format($totalMealsSum, 2)); ?></div>
                        </div>
                        <div class="vm-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="vm-stat-card">
                        <div>
                            <div class="vm-stat-label">Approved Entries</div>
                            <div class="vm-stat-value text-primary"><?php echo e($approvedMealsCount); ?></div>
                        </div>
                        <div class="vm-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="vm-stat-card">
                        <div>
                            <div class="vm-stat-label">Pending Approval</div>
                            <div class="vm-stat-value text-warning"><?php echo e($pendingMealsCount); ?></div>
                        </div>
                        <div class="vm-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Meals Table Panel -->
            <div class="vm-panel">
                <div class="vm-panel-head">
                    <h5 class="vm-panel-title">
                        <i class="fas fa-table text-primary mr-2"></i> Member Meal Summary
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        <?php echo e($totalMealRecords); ?> Records
                    </span>
                </div>

                <div class="vm-filter-bar">
                    <form method="GET" action="<?php echo e(route('admin.view.meal')); ?>" id="monthFilterForm" class="mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-5 col-sm-8 col-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark text-white font-weight-bold"
                                            style="border-radius: 10px 0 0 10px; border: none;">
                                            <i class="fas fa-calendar-alt mr-2"></i> Month
                                        </span>
                                    </div>
                                    <select name="month" id="monthFilter" class="form-control vm-filter-select"
                                        onchange="document.getElementById('monthFilterForm').submit()">
                                        <option value="">All Months</option>
                                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($m); ?>" <?php echo e(($month ?? '') === $m ? 'selected' : ''); ?>><?php echo e($m); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php if(!empty($month)): ?>
                                        <div class="input-group-append">
                                            <a href="<?php echo e(route('admin.view.meal')); ?>" class="btn btn-outline-secondary"
                                                style="border-radius: 0 10px 10px 0;" title="Show all months">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="vm-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table vm-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Member's Name</th>
                                    <th>Total Meal</th>
                                    <th>Month</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php $__currentLoopData = $meals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $displayMonth = $monthMap[$details->month] ?? $details->month;
                                    ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold"><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <strong class="text-dark"><?php echo e($details->full_name); ?></strong>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold text-success"><?php echo e(number_format((float)$details->total_meal, 2)); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-light border px-2 py-1" style="border-radius: 6px;"><?php echo e($displayMonth); ?></span>
                                        </td>
                                        <td>
                                            <?php if($details->status == 1): ?>
                                                <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">Approved</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center text-nowrap" style="width: 110px">
                                            <a href="<?php echo e(route('admin.mealDetails', $details->members_id)); ?>"
                                                class="btn btn-outline-info vm-action-btn" title="View Meal Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if(in_array(session('role'), [1, 2])): ?>
                                                <a href="<?php echo e(route('admin.mealDetails', $details->members_id)); ?>"
                                                    class="btn btn-outline-primary vm-action-btn ml-1" title="Edit Meals">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
    <script>
        var base_url = window.location.origin;

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmButton: false,
            timer: 3000
        });

        $(function() {
            if (!$.fn.DataTable.isDataTable('#all-category')) {
                $("#all-category").DataTable({
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/meal/viewMeal.blade.php ENDPATH**/ ?>