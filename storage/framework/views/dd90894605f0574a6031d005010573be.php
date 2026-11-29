<?php $__env->startSection('heading', 'Total Summary'); ?>
<?php $__env->startSection('title', 'Total Summary | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --sm-radius: 16px;
            --sm-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sm-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--sm-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .sm-hero::after {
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

        .sm-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .sm-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .sm-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--sm-transition);
            height: 100%;
        }

        .sm-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .sm-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .sm-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .sm-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sm-panel {
            background: #ffffff;
            border-radius: var(--sm-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .sm-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sm-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .sm-table-wrap {
            padding: 20px 22px;
        }

        .sm-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .sm-table thead th {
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

        .sm-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .sm-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .sm-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--sm-transition);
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

        @media (max-width: 767px) {
            .sm-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $monthMap = [
            'Jan' => 'January', 'Feb' => 'February', 'Mar' => 'March', 'Apr' => 'April',
            'May' => 'May', 'Jun' => 'June', 'Jul' => 'July', 'Aug' => 'August',
            'Sep' => 'September', 'Oct' => 'October', 'Nov' => 'November', 'Dec' => 'December'
        ];
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="sm-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="sm-hero-title">
                            <i class="fas fa-chart-pie mr-2 text-success"></i> Total Meal & Expanse Summary
                        </h3>
                        <p class="sm-hero-sub">
                            Overall meal rate, member food consumption cost, advance payments, and net dues or cashback.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.report.downloadExcel', ['one' => date('Y-m-01'), 'two' => date('Y-m-t')])); ?>"
                            class="btn btn-success font-weight-bold"
                            style="border-radius: 10px; padding: 9px 18px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                            <i class="far fa-file-excel mr-1"></i> Download Excel (<?php echo e(date('F')); ?>)
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- 3 Summary KPI Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="sm-stat-card">
                        <div>
                            <div class="sm-stat-label">Total Meal</div>
                            <div class="sm-stat-value text-primary"><?php echo e(number_format((float)$total_meal, 2)); ?></div>
                        </div>
                        <div class="sm-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="sm-stat-card">
                        <div>
                            <div class="sm-stat-label">Total Expenses</div>
                            <div class="sm-stat-value text-danger">Tk. <?php echo e(number_format((float)$total_amount, 2)); ?></div>
                        </div>
                        <div class="sm-stat-icon" style="background: #fef2f2; color: #dc2626;">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="sm-stat-card">
                        <div>
                            <div class="sm-stat-label">Calculated Meal Rate</div>
                            <div class="sm-stat-value text-success">Tk. <?php echo e(number_format((float)$meal_rate, 2)); ?></div>
                        </div>
                        <div class="sm-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-calculator"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Member Summary Table Panel -->
            <div class="sm-panel">
                <div class="sm-panel-head">
                    <h5 class="sm-panel-title">
                        <i class="fas fa-users text-primary mr-2"></i> Member-Wise Food Summary
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        <?php echo e(count($summary)); ?> Records
                    </span>
                </div>

                <div class="sm-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table sm-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Member's Name</th>
                                    <th>Total Meal</th>
                                    <th>Total Amount</th>
                                    <th>Payment</th>
                                    <th>Dues / Cashback</th>
                                    <th>Month</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $foodCost = $total->total_meal * $meal_rate;
                                        $paidAmt = $total->payment_amount ? $total->payment_amount : 0;
                                        $diff = $paidAmt - $foodCost;
                                        $displayMonth = $monthMap[$total->month] ?? $total->month;
                                    ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold"><?php echo e($loop->iteration); ?></td>
                                        <td><strong class="text-dark"><?php echo e($total->full_name); ?></strong></td>
                                        <td><span class="font-weight-bold text-primary"><?php echo e(number_format((float)$total->total_meal, 2)); ?></span></td>
                                        <td class="font-weight-bold text-dark">Tk. <?php echo e(number_format($foodCost, 2)); ?></td>
                                        <td class="font-weight-bold text-success">Tk. <?php echo e(number_format($paidAmt, 2)); ?></td>
                                        <td>
                                            <?php if($diff >= 0): ?>
                                                <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">
                                                    +Tk. <?php echo e(number_format($diff, 2)); ?> (Cashback)
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-2 py-1" style="border-radius: 6px;">
                                                    -Tk. <?php echo e(number_format(abs($diff), 2)); ?> (Due)
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-light border px-2 py-1" style="border-radius: 6px;"><?php echo e($displayMonth); ?></span>
                                        </td>
                                        <td class="text-center" style="width: 80px">
                                            <a href="<?php echo e(route('admin.memberDetails', $total->id)); ?>"
                                                class="btn btn-outline-info sm-action-btn" title="View Member Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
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

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/summary/viewSummary.blade.php ENDPATH**/ ?>