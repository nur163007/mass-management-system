<?php $__env->startSection('heading', 'All Expanses'); ?>
<?php $__env->startSection('title', 'All Expanses | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --ve-radius: 16px;
            --ve-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .ve-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--ve-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .ve-hero::after {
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

        .ve-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .ve-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .ve-hero-btn {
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
            transition: var(--ve-transition);
        }

        .ve-hero-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.45);
            text-decoration: none;
        }

        .ve-hero-btn-alt {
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
            transition: var(--ve-transition);
        }

        .ve-hero-btn-alt:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Summary Stat Cards */
        .ve-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--ve-transition);
            height: 100%;
        }

        .ve-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .ve-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .ve-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .ve-stat-icon {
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
        .ve-panel {
            background: #ffffff;
            border-radius: var(--ve-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ve-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ve-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .ve-filter-bar {
            padding: 16px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }

        .ve-filter-select {
            border-radius: 0 10px 10px 0 !important;
            border: 1px solid #cbd5e1 !important;
            height: 40px;
            font-size: 0.9rem;
        }

        .ve-table-wrap {
            padding: 20px 22px;
        }

        .ve-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .ve-table thead th {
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

        .ve-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .ve-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .ve-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            transition: var(--ve-transition);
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
            .ve-table-wrap {
                padding: 12px !important;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $totalEntries = count($bazars);
        $approvedCount = collect($bazars)->where('status', 1)->count();
        $pendingCount = collect($bazars)->where('status', 0)->count();
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="ve-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="ve-hero-title">
                            <i class="fas fa-shopping-bag mr-2 text-success"></i> Bazar & Food Expanses
                        </h3>
                        <p class="ve-hero-sub">
                            Review, filter by month, approve pending vouchers, and export PDF statements.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <a href="<?php echo e(route('admin.add.expanse')); ?>" class="ve-hero-btn">
                            <i class="fas fa-plus-circle"></i> Add Expanse
                        </a>
                        <a href="<?php echo e(route('admin.expanse.downloadPdf', ['month' => $month ?? ''])); ?>" class="ve-hero-btn-alt">
                            <i class="far fa-file-pdf text-danger"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="ve-stat-card">
                        <div>
                            <div class="ve-stat-label">Total Expanse Amount</div>
                            <div class="ve-stat-value text-success">Tk. <?php echo e(number_format($totalAmount ?? 0, 2)); ?></div>
                        </div>
                        <div class="ve-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="ve-stat-card">
                        <div>
                            <div class="ve-stat-label">Total Vouchers</div>
                            <div class="ve-stat-value"><?php echo e($totalEntries); ?></div>
                        </div>
                        <div class="ve-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="ve-stat-card">
                        <div>
                            <div class="ve-stat-label">Approval Status</div>
                            <div class="ve-stat-value" style="font-size: 1.15rem;">
                                <span class="text-success"><?php echo e($approvedCount); ?> Approved</span>
                                <?php if($pendingCount > 0): ?>
                                    <span class="text-warning ml-2">• <?php echo e($pendingCount); ?> Pending</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="ve-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Panel -->
            <div class="ve-panel">
                <div class="ve-panel-head">
                    <h5 class="ve-panel-title">
                        <i class="fas fa-list-alt text-primary mr-2"></i> All Expanse Records
                    </h5>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <?php if(!empty($month)): ?>
                            <span class="badge badge-info px-3 py-2" style="border-radius: 50px; font-size: 0.8rem;">
                                <i class="fas fa-filter mr-1"></i> <?php echo e($month); ?>

                            </span>
                        <?php endif; ?>
                        <span class="badge badge-light border text-muted px-3 py-2" style="border-radius: 50px; font-size: 0.8rem;">
                            <?php echo e($totalEntries); ?> Records
                        </span>
                    </div>
                </div>

                <!-- Month Filter -->
                <div class="ve-filter-bar">
                    <div class="row align-items-center">
                        <div class="col-md-5 col-sm-8 col-12">
                            <form method="GET" action="<?php echo e(route('admin.view.expanse')); ?>" id="monthFilterForm">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark text-white font-weight-bold"
                                            style="border-radius: 10px 0 0 10px; border: none;">
                                            <i class="fas fa-calendar-alt mr-2"></i> Month
                                        </span>
                                    </div>
                                    <select name="month" id="monthFilter" class="form-control ve-filter-select"
                                        onchange="document.getElementById('monthFilterForm').submit()">
                                        <option value="">All Months</option>
                                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($m); ?>" <?php echo e((isset($month) && $month == $m) ? 'selected' : ''); ?>>
                                                <?php echo e($m); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php if(!empty($month)): ?>
                                        <div class="input-group-append">
                                            <a href="<?php echo e(route('admin.view.expanse')); ?>" class="btn btn-outline-secondary"
                                                style="border-radius: 0 10px 10px 0;" title="Reset filter to all months">
                                                <i class="fas fa-times"></i> Clear
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="ve-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table ve-table">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap;">SL NO</th>
                                    <th style="white-space: nowrap;">Member's Name</th>
                                    <th style="white-space: nowrap;">Total Amount</th>
                                    <th style="white-space: nowrap;">Date</th>
                                    <th style="white-space: nowrap;">Status</th>
                                    <th class="text-center" style="white-space: nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php $__currentLoopData = $bazars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-muted font-weight-bold" style="white-space: nowrap;"><?php echo e($loop->iteration); ?></td>
                                        <td style="white-space: nowrap;">
                                            <strong class="text-dark"><?php echo e($item->full_name); ?></strong>
                                        </td>
                                        <td class="font-weight-bold text-success" style="white-space: nowrap;">
                                            Tk. <?php echo e(number_format($item->total, 2)); ?>

                                        </td>
                                        <td style="white-space: nowrap;">
                                            <?php echo e($item->expanse_date ? date('d M Y', strtotime($item->expanse_date)) : '-'); ?>

                                        </td>
                                        <td style="white-space: nowrap;">
                                            <?php if($item->status == 1): ?>
                                                <span class="badge badge-success px-2 py-1" style="border-radius: 6px;">Approved</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning px-2 py-1" style="border-radius: 6px;">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center" style="width: 150px; white-space: nowrap;">
                                            <a href="<?php echo e(route('details.expanse', $item->invoice_no)); ?>"
                                                class="btn btn-outline-info ve-action-btn" title="View Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <?php if(in_array(session('role'), [1, 2])): ?>
                                                <a href="<?php echo e(route('admin.edit.invoiceExpanse', $item->invoice_no)); ?>"
                                                    class="btn btn-outline-primary ve-action-btn ml-1" title="Edit Expanse">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if($item->status == 0): ?>
                                                <button type="button" class="btn btn-outline-success ve-action-btn approve-expanse-btn ml-1"
                                                    data-id="<?php echo e($item->id); ?>" title="Approve Expanse">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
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
        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#all-category')) {
                $("#all-category").DataTable({
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                icon: 'success',
                showConfirmButton: false,
                timer: 3000
            });

            $(document).on('click', '.approve-expanse-btn', function(e) {
                e.preventDefault();
                var id = $(this).attr('data-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to approve this expanse?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed || result.value === true) {
                        $.ajax({
                            url: "<?php echo e(url('admin/expanse/expanseStatus')); ?>/" + id + '/1',
                            type: 'GET',
                            dataType: 'json',
                            success: function(response) {
                                if (response && response.message == 'Success') {
                                    Toast.fire({
                                        type: 'success',
                                        title: 'Expanse successfully approved.'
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

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/expanse/viewExpanse.blade.php ENDPATH**/ ?>