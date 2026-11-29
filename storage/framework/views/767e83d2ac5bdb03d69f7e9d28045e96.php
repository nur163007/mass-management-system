<?php $__env->startSection('heading', 'My Expanses'); ?>
<?php $__env->startSection('title', 'My Expanses'); ?>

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
        .kpi-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
        }
        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .kpi-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 1.38rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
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
        .modern-select-sm {
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            padding: 4px 12px;
            font-size: 0.88rem;
            color: #0f172a;
        }
        .modern-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid #e2e8f0;
            padding: 13px 14px;
        }
        .modern-table tbody td {
            vertical-align: middle;
            padding: 13px 14px;
            color: #1e293b;
            border-color: #f1f5f9;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .status-approved {
            background: #dcfce7;
            color: #166534;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .action-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e0f2fe;
            color: #0369a1;
            transition: all 0.2s ease;
        }
        .action-icon-btn:hover {
            background: #0284c7;
            color: #fff;
            text-decoration: none;
        }
        .action-edit-btn {
            background: #fef3c7;
            color: #b45309;
        }
        .action-edit-btn:hover {
            background: #d97706;
            color: #fff;
            text-decoration: none;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $expanseCollection = collect($expanse ?? []);
        $totalExpanses = $expanseCollection->count();
        $totalAmount = $expanseCollection->sum('total');
        $approvedAmount = $expanseCollection->where('status', '!=', 0)->sum('total');
        $pendingCount = $expanseCollection->where('status', 0)->count();
        $monthLabel = !empty($month) ? $month : 'All Months';
    ?>

    <section class="content">
        <div class="container-fluid">
            <div class="expanse-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="expanse-hero-title">
                        <i class="fas fa-receipt mr-2 text-info"></i> My Expanses (<?php echo e($monthLabel); ?>)
                    </h1>
                    <p class="expanse-hero-sub">Review your monthly bazar submissions, approval statuses, and invoice details.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="<?php echo e(route('user.add.expanse')); ?>" class="hero-action-btn">
                        <i class="fas fa-plus-circle"></i> Add Expanse
                    </a>
                    <a href="<?php echo e(route('user.pending.expanse')); ?>" class="hero-action-btn">
                        <i class="far fa-clock"></i> Pending Expanse
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Invoices</div>
                            <h3 class="kpi-value"><?php echo e($totalExpanses); ?></h3>
                        </div>
                        <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Amount (<?php echo e($monthLabel); ?>)</div>
                            <h3 class="kpi-value"><?php echo e(number_format($totalAmount, 2)); ?> ৳</h3>
                        </div>
                        <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Approved / Pending</div>
                            <h3 class="kpi-value"><?php echo e(number_format($approvedAmount, 2)); ?> ৳
                                <small class="text-muted" style="font-size: 0.78rem;">(<?php echo e($pendingCount); ?> pending)</small>
                            </h3>
                        </div>
                        <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-list-alt text-primary"></i> Expanse History
                    </h3>
                    <form action="<?php echo e(route('admin.view.expanse')); ?>" method="GET" class="d-flex align-items-center" style="gap: 8px;">
                        <label for="month" class="mb-0 font-weight-bold text-muted" style="font-size: 0.85rem;">Month:</label>
                        <select name="month" id="month" class="form-control modern-select-sm" onchange="this.form.submit()">
                            <option value="">All Months</option>
                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m); ?>" <?php echo e($month == $m ? 'selected' : ''); ?>><?php echo e($m); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="all-category" class="table table-hover modern-table w-100">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Total Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $expanse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="font-weight-bold text-muted"><?php echo e($loop->iteration); ?></td>
                                        <td class="font-weight-bold text-dark"><?php echo e(number_format($item->total, 2)); ?> ৳</td>
                                        <td><?php echo e(\Carbon\Carbon::parse($item->date)->format('d M, Y')); ?></td>
                                        <td>
                                            <?php if($item->status == 0): ?>
                                                <span class="status-pill status-pending">
                                                    <i class="fas fa-clock"></i> Pending
                                                </span>
                                            <?php else: ?>
                                                <span class="status-pill status-approved">
                                                    <i class="fas fa-check-circle"></i> Approved
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                                <?php if($item->status == 0 && !empty($item->first_detail_id)): ?>
                                                    <a href="<?php echo e(route('user.edit.expanse', $item->first_detail_id)); ?>"
                                                        class="action-icon-btn action-edit-btn" title="Edit Pending Expanse">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="<?php echo e(route('user.details.expanse', [$item->invoice_no, $item->id])); ?>"
                                                    class="action-icon-btn" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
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
                    "responsive": false,
                    "lengthChange": true,
                    "autoWidth": false,
                    "pageLength": 10,
                    "order": [[0, "asc"]],
                    "language": {
                        "emptyTable": "No expanses found for <?php echo e($monthLabel); ?>."
                    }
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/userpanel/expanse/user_expanse.blade.php ENDPATH**/ ?>