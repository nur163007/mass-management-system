<?php $__env->startSection('heading', 'Monthly Bills'); ?>
<?php $__env->startSection('title', 'Monthly Bills'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        .bill-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
            position: relative;
            overflow: hidden;
        }

        .bill-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.24) 0%, rgba(99, 102, 241, 0) 70%);
            pointer-events: none;
        }

        .bill-hero-title {
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .bill-hero-sub {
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

        .bill-type-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eef2ff;
            color: #4338ca;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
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
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $billsCollection = collect($bills ?? []);
        $billCount = $billsCollection->count();
        $totalBillAmount = $billsCollection->sum('total_amount');
        $totalPerPerson = $billsCollection->sum('per_person_amount');
    ?>

    <section class="content">
        <div class="container-fluid">
            <div class="bill-hero d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                <div>
                    <h1 class="bill-hero-title">
                        <i class="fas fa-file-invoice-dollar mr-2 text-info"></i> Monthly Utility Bills (<?php echo e($month); ?>)
                    </h1>
                    <p class="bill-hero-sub">Review shared monthly utility bills and your per-person share.</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hero-action-btn">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Bill Items</div>
                            <h3 class="kpi-value"><?php echo e($billCount); ?></h3>
                        </div>
                        <div class="kpi-icon" style="background: #eef2ff; color: #4338ca;">
                            <i class="fas fa-bolt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Total Shared Bills</div>
                            <h3 class="kpi-value"><?php echo e(number_format($totalBillAmount, 2)); ?> ৳</h3>
                        </div>
                        <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="kpi-card d-flex align-items-center justify-content-between">
                        <div>
                            <div class="kpi-label">Your Total Share</div>
                            <h3 class="kpi-value"><?php echo e(number_format($totalPerPerson, 2)); ?> ৳</h3>
                        </div>
                        <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="modern-card">
                <div class="modern-card-header">
                    <h3 class="modern-card-title">
                        <i class="fas fa-list-alt text-primary"></i> Bills Breakdown
                    </h3>
                    <form action="<?php echo e(route('user.bill.index')); ?>" method="GET" class="d-flex align-items-center"
                        style="gap: 8px;">
                        <label for="month" class="mb-0 font-weight-bold text-muted"
                            style="font-size: 0.85rem;">Month:</label>
                        <select name="month" id="month" class="form-control modern-select-sm"
                            onchange="this.form.submit()">
                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m); ?>" <?php echo e($month == $m ? 'selected' : ''); ?>><?php echo e($m); ?>

                                </option>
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
                                    <th>Bill Type</th>
                                    <th>Total Amount</th>
                                    <th>Per Person Share</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="font-weight-bold text-muted"><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <?php if($bill->bill_type == 'water'): ?>
                                                <span class="badge badge-primary px-2 py-1"
                                                    style="border-radius: 6px;">Water Bill</span>
                                            <?php elseif($bill->bill_type == 'internet'): ?>
                                                <span class="badge badge-info px-2 py-1"
                                                    style="border-radius: 6px;">Internet Bill</span>
                                            <?php elseif($bill->bill_type == 'electricity'): ?>
                                                <span class="badge badge-warning px-2 py-1"
                                                    style="border-radius: 6px;">Electricity Bill</span>
                                            <?php elseif($bill->bill_type == 'gas'): ?>
                                                <span class="badge badge-danger px-2 py-1" style="border-radius: 6px;">Gas
                                                    Bill</span>
                                            <?php elseif($bill->bill_type == 'bua_moyla' || $bill->bill_type == 'bua' || $bill->bill_type == 'moyla'): ?>
                                                <span class="badge badge-secondary px-2 py-1"
                                                    style="border-radius: 6px;">Bua & Moyla Bill</span>
                                            <?php else: ?>
                                                <span class="badge badge-light border px-2 py-1"
                                                    style="border-radius: 6px;"><?php echo e(ucfirst($bill->bill_type)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-weight-bold text-dark"><?php echo e(number_format($bill->total_amount, 2)); ?>

                                            ৳</td>
                                        <td class="font-weight-bold text-success">
                                            <?php echo e(number_format($bill->per_person_amount, 2)); ?> ৳</td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('user.bill.view', $bill->id)); ?>" class="action-icon-btn"
                                                title="View Bill">
                                                <i class="fas fa-eye"></i>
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
                    "responsive": false,
                    "lengthChange": true,
                    "autoWidth": false,
                    "pageLength": 10,
                    "order": [
                        [0, "asc"]
                    ],
                    "language": {
                        "emptyTable": "No bills found for <?php echo e($month); ?>."
                    }
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/userpanel/bill/index.blade.php ENDPATH**/ ?>