<?php $__env->startSection('heading', 'Bills Management'); ?>
<?php $__env->startSection('title', 'All Bills | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --bl-radius: 16px;
            --bl-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .bl-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--bl-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .bl-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.24) 0%, rgba(56, 189, 248, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .bl-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .bl-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .bl-hero-btn {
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
            transition: var(--bl-transition);
        }

        .bl-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        /* Stat Cards */
        .bl-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--bl-transition);
            height: 100%;
        }

        .bl-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .bl-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .bl-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .bl-stat-icon {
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
        .bl-panel {
            background: #ffffff;
            border-radius: var(--bl-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .bl-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bl-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .bl-filter-bar {
            padding: 16px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }

        .bl-filter-select {
            border-radius: 0 10px 10px 0 !important;
            border: 1px solid #cbd5e1 !important;
            height: 40px;
            font-size: 0.9rem;
        }

        .bl-table-wrap {
            padding: 20px 22px;
        }

        .bl-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .bl-table thead th {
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

        .bl-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .bl-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .bl-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--bl-transition);
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            margin-left: 8px;
        }

        @media (max-width: 767px) {
            .bl-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $totalBillsCount = count($bills);
        $totalBillsAmount = collect($bills)->sum('total_amount');
        $totalPerPersonSum = collect($bills)->sum('per_person_amount');
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="bl-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="bl-hero-title">
                            <i class="fas fa-file-invoice-dollar mr-2 text-info"></i> Utility Bills Management
                        </h3>
                        <p class="bl-hero-sub">
                            Manage monthly water, internet, electricity, gas, and bua & moyla bills across mess members.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.bill.create')); ?>" class="bl-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Bill
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="bl-stat-card">
                        <div>
                            <div class="bl-stat-label">Total Utility Bills</div>
                            <div class="bl-stat-value text-success">Tk. <?php echo e(number_format($totalBillsAmount, 2)); ?></div>
                        </div>
                        <div class="bl-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="bl-stat-card">
                        <div>
                            <div class="bl-stat-label">Per Person Total</div>
                            <div class="bl-stat-value text-primary">Tk. <?php echo e(number_format($totalPerPersonSum, 2)); ?></div>
                        </div>
                        <div class="bl-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-user-tag"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="bl-stat-card">
                        <div>
                            <div class="bl-stat-label">Active Bill Entries</div>
                            <div class="bl-stat-value"><?php echo e($totalBillsCount); ?></div>
                        </div>
                        <div class="bl-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Panel -->
            <div class="bl-panel">
                <div class="bl-panel-head">
                    <h5 class="bl-panel-title">
                        <i class="fas fa-list-ul text-primary mr-2"></i> All Bills
                    </h5>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <?php if(!empty($month)): ?>
                            <span class="badge badge-info px-3 py-1" style="border-radius: 50px;">
                                <i class="fas fa-calendar-alt mr-1"></i> <?php echo e($month); ?>

                            </span>
                        <?php endif; ?>
                        <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                            <?php echo e($totalBillsCount); ?> Records
                        </span>
                    </div>
                </div>

                <!-- Month Filter -->
                <div class="bl-filter-bar">
                    <div class="row">
                        <div class="col-md-4 col-sm-7 col-12">
                            <form method="GET" action="<?php echo e(route('admin.bill.index')); ?>">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark text-white font-weight-bold"
                                            style="border-radius: 10px 0 0 10px; border: none;">
                                            <i class="fas fa-calendar-alt mr-2"></i> Month
                                        </span>
                                    </div>
                                    <select name="month" class="form-control bl-filter-select" onchange="this.form.submit()">
                                        <option value="">Select Month</option>
                                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($m); ?>" <?php echo e($month == $m ? 'selected' : ''); ?>>
                                                <?php echo e($m); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="bl-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table bl-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Bill Type</th>
                                    <th>Total Amount</th>
                                    <th>Per Person</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold"><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <?php if($bill->bill_type == 'water'): ?>
                                                <span class="badge badge-primary px-2 py-1" style="border-radius: 6px;">Water Bill</span>
                                            <?php elseif($bill->bill_type == 'internet'): ?>
                                                <span class="badge badge-info px-2 py-1" style="border-radius: 6px;">Internet Bill</span>
                                            <?php elseif($bill->bill_type == 'electricity'): ?>
                                                <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">Electricity Bill</span>
                                            <?php elseif($bill->bill_type == 'gas'): ?>
                                                <span class="badge badge-danger px-2 py-1" style="border-radius: 6px;">Gas Bill</span>
                                            <?php elseif($bill->bill_type == 'bua_moyla' || $bill->bill_type == 'bua' || $bill->bill_type == 'moyla'): ?>
                                                <span class="badge badge-secondary px-2 py-1" style="border-radius: 6px;">Bua & Moyla Bill</span>
                                            <?php else: ?>
                                                <span class="badge badge-light border px-2 py-1" style="border-radius: 6px;"><?php echo e(ucfirst($bill->bill_type)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-weight-bold text-success">Tk. <?php echo e(number_format($bill->total_amount, 2)); ?></td>
                                        <td class="font-weight-bold text-dark">Tk. <?php echo e(number_format($bill->per_person_amount, 2)); ?></td>
                                        <td class="text-center text-nowrap" style="width: 150px">
                                            <a href="<?php echo e(route('admin.bill.view', $bill->id)); ?>"
                                                class="btn btn-outline-success bl-action-btn mr-1" title="View Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.bill.edit', $bill->id)); ?>"
                                                class="btn btn-outline-info bl-action-btn mr-1" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.bill.delete', $bill->id)); ?>"
                                                class="btn btn-outline-danger bl-action-btn"
                                                onclick="return confirm('Are you sure you want to delete this bill?')"
                                                title="Delete">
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

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/bill/index.blade.php ENDPATH**/ ?>