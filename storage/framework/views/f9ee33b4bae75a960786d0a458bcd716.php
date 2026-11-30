<?php $__env->startSection('heading', 'Extra Payments'); ?>
<?php $__env->startSection('title', 'Extra Payments | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --ep-radius: 16px;
            --ep-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ep-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--ep-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .ep-hero::after {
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

        .ep-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .ep-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .ep-hero-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--ep-transition);
        }

        .ep-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        .ep-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--ep-transition);
            height: 100%;
        }

        .ep-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .ep-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .ep-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .ep-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .ep-panel {
            background: #ffffff;
            border-radius: var(--ep-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ep-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ep-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .ep-filter-bar {
            padding: 16px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }

        .ep-filter-select {
            border-radius: 0 10px 10px 0 !important;
            border: 1px solid #cbd5e1 !important;
            height: 40px;
            font-size: 0.9rem;
        }

        .ep-table-wrap {
            padding: 20px 22px;
        }

        .ep-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .ep-table thead th {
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

        .ep-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .ep-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .ep-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--ep-transition);
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            margin-left: 8px;
        }

        @media (max-width: 767px) {
            .ep-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $currentMonth = \Carbon\Carbon::now()->format('F');
        $totalExtraAmount = $payments->sum('amount');
        $totalRentReduction = $payments->sum('rent_reduction');
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="ep-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="ep-hero-title">
                            <i class="fas fa-hand-holding-usd mr-2 text-success"></i> Member Extra Payments
                        </h3>
                        <p class="ep-hero-sub">
                            Track extra payments and corresponding rent reductions across members.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.extra_payment.create')); ?>" class="ep-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Extra Payment
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="ep-stat-card">
                        <div>
                            <div class="ep-stat-label">Total Extra Amount</div>
                            <div class="ep-stat-value text-success">Tk. <?php echo e(number_format($totalExtraAmount, 2)); ?></div>
                        </div>
                        <div class="ep-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="ep-stat-card">
                        <div>
                            <div class="ep-stat-label">Total Rent Reduction</div>
                            <div class="ep-stat-value text-primary">Tk. <?php echo e(number_format($totalRentReduction, 2)); ?></div>
                        </div>
                        <div class="ep-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-percentage"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="ep-stat-card">
                        <div>
                            <div class="ep-stat-label">Total Records</div>
                            <div class="ep-stat-value"><?php echo e($payments->count()); ?></div>
                        </div>
                        <div class="ep-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-list-alt"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Panel -->
            <div class="ep-panel">
                <div class="ep-panel-head">
                    <h5 class="ep-panel-title">
                        <i class="fas fa-list-ul text-primary mr-2"></i> Extra Payments List
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        <?php echo e($payments->count()); ?> Records
                    </span>
                </div>

                <!-- Month Filter -->
                <div class="ep-filter-bar">
                    <div class="row">
                        <div class="col-md-4 col-sm-7 col-12">
                            <form method="GET" action="<?php echo e(route('admin.extra_payment.index')); ?>">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark text-white font-weight-bold"
                                            style="border-radius: 10px 0 0 10px; border: none;">
                                            <i class="fas fa-calendar-alt mr-2"></i> Month
                                        </span>
                                    </div>
                                    <select name="month" class="form-control ep-filter-select" onchange="this.form.submit()">
                                        <option value="">All Months</option>
                                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($m); ?>" <?php echo e(($month ?? '') == $m ? 'selected' : ''); ?>>
                                                <?php echo e($m); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="ep-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table ep-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Member Name</th>
                                    <th>Amount</th>
                                    <th>Rent Reduction</th>
                                    <th>Payment Date</th>
                                    <th>Month</th>
                                    <th>Description</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold"><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <strong class="text-dark"><?php echo e($payment->member->full_name ?? 'N/A'); ?></strong>
                                            <?php if($payment->member && $payment->member->role_id == 2): ?>
                                                <span class="badge badge-warning ml-1 px-2 py-1" style="border-radius: 6px;">Manager</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-weight-bold text-success">Tk. <?php echo e(number_format($payment->amount, 2)); ?></td>
                                        <td class="font-weight-bold text-primary">Tk. <?php echo e(number_format($payment->rent_reduction, 2)); ?></td>
                                        <td><?php echo e($payment->payment_date ? date('d M Y', strtotime($payment->payment_date)) : 'N/A'); ?></td>
                                        <td><span class="badge badge-light border px-2 py-1" style="border-radius: 6px;"><?php echo e($payment->month); ?></span></td>
                                        <td class="text-muted"><?php echo e($payment->description ?? '-'); ?></td>
                                        <td class="text-center text-nowrap" style="width: 110px">
                                            <a href="<?php echo e(route('admin.extra_payment.edit', $payment->id)); ?>"
                                                class="btn btn-outline-info ep-action-btn mr-1" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.extra_payment.delete', $payment->id)); ?>"
                                                class="btn btn-outline-danger ep-action-btn" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this payment?')">
                                                <i class="fa fa-trash-alt"></i>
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
                    lengthChange: false,
                    autoWidth: false,
                    pageLength: 25
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/extra_payment/index.blade.php ENDPATH**/ ?>