<?php $__env->startSection('heading', 'Food Advance'); ?>
<?php $__env->startSection('title', 'Food Advance | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --fa-radius: 16px;
            --fa-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .fa-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--fa-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .fa-hero::after {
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

        .fa-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .fa-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .fa-hero-btn {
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
            transition: var(--fa-transition);
        }

        .fa-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        /* Summary Stat Cards */
        .fa-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--fa-transition);
            height: 100%;
        }

        .fa-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .fa-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .fa-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .fa-stat-icon {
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
        .fa-panel {
            background: #ffffff;
            border-radius: var(--fa-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .fa-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .fa-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .fa-filter-bar {
            padding: 16px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }

        .fa-filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 5px;
            display: block;
        }

        .fa-filter-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            height: 40px;
            font-size: 0.9rem;
        }

        .fa-table-wrap {
            padding: 20px 22px;
        }

        .fa-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .fa-table thead th {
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

        .fa-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .fa-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .fa-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--fa-transition);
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
            .fa-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $totalAdvanceCount = count($advances);
        $totalAdvanceAmount = collect($advances)->sum('amount');
        $approvedAdvanceCount = collect($advances)->where('status', 1)->count();
        $pendingAdvanceCount = collect($advances)->where('status', 0)->count();
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="fa-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="fa-hero-title">
                            <i class="fas fa-wallet mr-2 text-success"></i> Food Advance Deposits
                        </h3>
                        <p class="fa-hero-sub">
                            Track member meal advance deposits, approve pending requests, and filter by month or member.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.foodAdvance.create')); ?>" class="fa-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Food Advance
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="fa-stat-card">
                        <div>
                            <div class="fa-stat-label">Total Advance Amount</div>
                            <div class="fa-stat-value text-success">Tk. <?php echo e(number_format($totalAdvanceAmount, 2)); ?></div>
                        </div>
                        <div class="fa-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="fa-stat-card">
                        <div>
                            <div class="fa-stat-label">Approved Deposits</div>
                            <div class="fa-stat-value text-primary"><?php echo e($approvedAdvanceCount); ?></div>
                        </div>
                        <div class="fa-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="fa-stat-card">
                        <div>
                            <div class="fa-stat-label">Pending Requests</div>
                            <div class="fa-stat-value text-warning"><?php echo e($pendingAdvanceCount); ?></div>
                        </div>
                        <div class="fa-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Panel -->
            <div class="fa-panel">
                <div class="fa-panel-head">
                    <h5 class="fa-panel-title">
                        <i class="fas fa-list-ul text-primary mr-2"></i> Food Advance List
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        <?php echo e($totalAdvanceCount); ?> Records
                    </span>
                </div>

                <!-- Filter Bar -->
                <div class="fa-filter-bar">
                    <form method="GET" action="<?php echo e(route('admin.foodAdvance.index')); ?>" id="filterForm">
                        <div class="row align-items-end">
                            <div class="col-md-4 col-sm-6 mb-2 mb-md-0">
                                <label class="fa-filter-label"><i class="fas fa-calendar-alt text-info mr-1"></i> Filter by Month</label>
                                <select name="month" class="form-control fa-filter-select" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">All Months</option>
                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($month); ?>" <?php echo e($selectedMonth == $month ? 'selected' : ''); ?>>
                                            <?php echo e($month); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-2 mb-md-0">
                                <label class="fa-filter-label"><i class="fas fa-user text-primary mr-1"></i> Filter by Member</label>
                                <select name="member_id" class="form-control fa-filter-select" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">All Members</option>
                                    <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($member->id); ?>" <?php echo e($selectedMemberId == $member->id ? 'selected' : ''); ?>>
                                            <?php echo e($member->full_name); ?>

                                            <?php if($member->role_id == 2): ?>
                                                (Manager)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <?php if(!empty($selectedMonth) || !empty($selectedMemberId)): ?>
                                <div class="col-md-4 col-12">
                                    <a href="<?php echo e(route('admin.foodAdvance.index')); ?>" class="btn btn-outline-secondary" style="border-radius: 10px; height: 40px; line-height: 26px;">
                                        <i class="fas fa-times mr-1"></i> Clear Filters
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="fa-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table fa-table">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap;">SL NO</th>
                                    <th style="white-space: nowrap;">Member's Name</th>
                                    <th style="white-space: nowrap;">Amount</th>
                                    <th style="white-space: nowrap;">Date</th>
                                    <th style="white-space: nowrap;">Month</th>
                                    <th style="white-space: nowrap;">Status</th>
                                    <th class="text-center" style="white-space: nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php $__currentLoopData = $advances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold" style="white-space: nowrap;"><?php echo e($loop->iteration); ?></td>
                                        <td style="white-space: nowrap;">
                                            <strong class="text-dark"><?php echo e($item->full_name); ?></strong>
                                        </td>
                                        <td class="font-weight-bold text-success" style="white-space: nowrap;">
                                            Tk. <?php echo e(number_format($item->amount, 2)); ?>

                                        </td>
                                        <td style="white-space: nowrap;">
                                            <?php echo e($item->date ? date('d M Y', strtotime($item->date)) : '-'); ?>

                                        </td>
                                        <td style="white-space: nowrap;">
                                            <span class="badge badge-light border px-2 py-1" style="border-radius: 6px;"><?php echo e($item->month); ?></span>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <?php if($item->status == 1): ?>
                                                <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">Approved</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center" style="width: 150px; white-space: nowrap;">
                                            <?php if($item->status == 0): ?>
                                                <button type="button" class="btn btn-outline-success fa-action-btn approve-btn"
                                                    data-id="<?php echo e($item->id); ?>" title="Approve">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if(in_array(session('role'), [1, 2])): ?>
                                                <a href="<?php echo e(route('admin.foodAdvance.edit', $item->id)); ?>"
                                                    class="btn btn-outline-primary fa-action-btn ml-1" title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?php echo e(route('admin.foodAdvance.view', $item->id)); ?>"
                                                class="btn btn-outline-info fa-action-btn ml-1" title="View Details">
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
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmButton: false,
            timer: 3000
        });

        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#all-category')) {
                $("#all-category").DataTable({
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }

            $(document).on('click', '.approve-btn', function(e) {
                e.preventDefault();
                var id = $(this).attr('data-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to approve this food advance request?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed || result.value === true) {
                        $.ajax({
                            url: "<?php echo e(url('admin/foodAdvance/approve')); ?>/" + id,
                            type: 'GET',
                            dataType: 'json',
                            success: function(response) {
                                if (response && response.message == 'Success') {
                                    Toast.fire({
                                        type: 'success',
                                        title: 'Food advance successfully approved.'
                                    });
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1500);
                                } else {
                                    Toast.fire({
                                        type: 'error',
                                        title: (response && response.message) ? response.message : 'Something Error Found, Please try again.'
                                    });
                                }
                            },
                            error: function() {
                                Toast.fire({
                                    type: 'error',
                                    title: 'Something Error Found, Please try again.'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/foodAdvance/index.blade.php ENDPATH**/ ?>