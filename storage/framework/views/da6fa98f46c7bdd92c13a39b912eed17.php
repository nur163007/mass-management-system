<?php $__env->startSection('heading', 'Report Sheet'); ?>
<?php $__env->startSection('title', 'Report Sheet | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --rpd-radius: 16px;
            --rpd-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rpd-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--rpd-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .rpd-hero::after {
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

        .rpd-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .rpd-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .rpd-hero-btn {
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
            transition: var(--rpd-transition);
        }

        .rpd-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .rpd-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            height: 100%;
            transition: var(--rpd-transition);
        }

        .rpd-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .rpd-stat-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .rpd-stat-value {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .rpd-panel {
            background: #ffffff;
            border-radius: var(--rpd-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .rpd-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rpd-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .rpd-table-wrap {
            padding: 20px 22px;
        }

        .rpd-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .rpd-table thead th {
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

        .rpd-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .rpd-table tbody tr:hover {
            background-color: #f8fafc !important;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <section class="content">
        <div class="container-fluid" id="printpanel">

            <!-- Hero Header -->
            <div class="rpd-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="rpd-hero-title">
                            <i class="fas fa-file-alt mr-2 text-info"></i> Meal Summary Sheet
                        </h3>
                        <p class="rpd-hero-sub">
                            Period: <strong class="text-white"><?php echo e(date('M d, Y', strtotime($start_month))); ?></strong>
                            &mdash;
                            <strong class="text-white"><?php echo e(date('M d, Y', strtotime($finish_month))); ?></strong>
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <a href="<?php echo e(route('admin.total.report')); ?>" class="rpd-hero-btn">
                            <i class="fas fa-sliders-h"></i> New Report
                        </a>
                        <?php if(in_array(session('role'), [1, 2])): ?>
                            <a href="<?php echo e(route('admin.report.downloadExcel', ['one' => $start_month, 'two' => $finish_month])); ?>"
                                class="rpd-hero-btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                                <i class="far fa-file-excel"></i> Download Excel
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('user.report.downloadPdf', ['one' => $start_month, 'two' => $finish_month])); ?>" class="rpd-hero-btn">
                            <i class="far fa-file-pdf text-danger"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- 5 KPI Cards -->
            <div class="row mb-4">
                <div class="col-lg col-sm-6 mb-3 mb-lg-0">
                    <div class="rpd-stat-card">
                        <div class="rpd-stat-label">Total Meal</div>
                        <div class="rpd-stat-value text-primary"><?php echo e(number_format((float)$total_meal, 2)); ?></div>
                    </div>
                </div>
                <div class="col-lg col-sm-6 mb-3 mb-lg-0">
                    <div class="rpd-stat-card">
                        <div class="rpd-stat-label">Total Collected</div>
                        <div class="rpd-stat-value text-success">Tk. <?php echo e(number_format((float)$fund, 2)); ?></div>
                    </div>
                </div>
                <div class="col-lg col-sm-6 mb-3 mb-lg-0">
                    <div class="rpd-stat-card">
                        <div class="rpd-stat-label">Total Expenses</div>
                        <div class="rpd-stat-value text-danger">Tk. <?php echo e(number_format((float)$total_amount, 2)); ?></div>
                    </div>
                </div>
                <div class="col-lg col-sm-6 mb-3 mb-sm-0">
                    <div class="rpd-stat-card">
                        <div class="rpd-stat-label">Meal Rate</div>
                        <div class="rpd-stat-value">Tk. <?php echo e(number_format((float)$meal_rate, 2)); ?></div>
                    </div>
                </div>
                <div class="col-lg col-12">
                    <div class="rpd-stat-card">
                        <div class="rpd-stat-label">Fund Balance</div>
                        <div class="rpd-stat-value <?php echo e($total_fund >= 0 ? 'text-success' : 'text-danger'); ?>">
                            Tk. <?php echo e(number_format((float)$total_fund, 2)); ?>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Report Table Panel -->
            <div class="rpd-panel">
                <div class="rpd-panel-head">
                    <h5 class="rpd-panel-title">
                        <i class="fas fa-table text-primary mr-2"></i> Member Breakdown
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        <?php echo e(count($data)); ?> Members
                    </span>
                </div>

                <div class="rpd-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table rpd-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Member's Name</th>
                                    <th>Total Meal</th>
                                    <th>Total Expenses</th>
                                    <th>Payment</th>
                                    <th>Dues / Cashback</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        if (isset($total->total_meal)) {
                                            $all_meal = (float) $total->total_meal;
                                        } else {
                                            $meal = \DB::select("SELECT meals.* FROM meals
                                                INNER JOIN members ON meals.members_id = members.id
                                                WHERE meals.status = '1' and members.role_id != 1 and meals.date BETWEEN ? and ? and meals.members_id = ?", [$start_month, $finish_month, $total->member_id]);
                                            $all_meal = 0.0;
                                            foreach ($meal as $ml) {
                                                $all_meal += ($ml->total_meal_count !== null)
                                                    ? (float) $ml->total_meal_count
                                                    : ($ml->breakfast * 0.5 + $ml->lunch + $ml->dinner + ($ml->lunch_only_curry ?? 0) * 0.75 + ($ml->dinner_only_curry ?? 0) * 0.75);
                                            }
                                        }
                                        $foodCost = $all_meal * $meal_rate;
                                        $paidAmt = $total->total_amount ? $total->total_amount : 0;
                                        $diff = $paidAmt - $foodCost;
                                    ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold"><?php echo e($loop->iteration); ?></td>
                                        <td><strong class="text-dark"><?php echo e($total->member_name); ?></strong></td>
                                        <td><span class="font-weight-bold text-primary"><?php echo e(number_format((float)$all_meal, 2)); ?></span></td>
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

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/report/report_details.blade.php ENDPATH**/ ?>