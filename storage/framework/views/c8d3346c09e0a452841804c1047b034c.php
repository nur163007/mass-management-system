<?php $__env->startSection('heading', 'Reports'); ?>
<?php $__env->startSection('title', 'Reports | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --rp-radius: 16px;
            --rp-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rp-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--rp-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .rp-hero::after {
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

        .rp-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .rp-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .rp-panel {
            background: #ffffff;
            border-radius: var(--rp-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .rp-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rp-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rp-panel-body {
            padding: 26px 24px;
        }

        .rp-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .rp-input {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--rp-transition);
        }

        .rp-input:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        .select2-container--bootstrap4 .select2-selection--single {
            height: 44px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 10px !important;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 42px !important;
            color: #0f172a !important;
            font-size: 0.92rem;
            padding-left: 4px !important;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: 42px !important;
            right: 10px !important;
        }

        .rp-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .rp-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 10px 26px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--rp-transition);
        }

        .rp-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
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
            <div class="rp-hero">
                <div>
                    <h3 class="rp-hero-title">
                        <i class="fas fa-file-invoice mr-2 text-success"></i> Meal & Expanse Report Generator
                    </h3>
                    <p class="rp-hero-sub">
                        Select a month to auto-fill the date range, or pick custom start and end dates to generate the summary sheet.
                    </p>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="rp-panel" id="generatepanel">
                <div class="rp-panel-head">
                    <h5 class="rp-panel-title">
                        <i class="fas fa-sliders-h text-primary"></i> Report Criteria
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        Date Range Filter
                    </span>
                </div>

                <form action="<?php echo e(route('admin.view.report')); ?>" method="get">
                    <?php echo csrf_field(); ?>
                    <div class="rp-panel-body">
                        <div class="row">
                            <div class="form-group col-md-4 mb-3 mb-md-0">
                                <label for="month" class="rp-label">
                                    <i class="fas fa-calendar-check text-info"></i> Month <span class="text-danger">*</span>
                                </label>
                                <select class="form-control select2bs4" name="month" required id="month">
                                    <option value="">-- Select Month --</option>
                                    <?php $__currentLoopData = ($meals ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $displayMonth = $monthMap[$meal->month] ?? $meal->month;
                                        ?>
                                        <option value="<?php echo e($displayMonth); ?>" <?php echo e((($selectedMonth ?? '') === $displayMonth || ($month ?? '') === $displayMonth) ? 'selected' : ''); ?>><?php echo e($displayMonth); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="form-group col-md-4 mb-3 mb-md-0">
                                <label for="from_date" class="rp-label">
                                    <i class="fas fa-calendar-day text-success"></i> From Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" required name="from_date" id="from_date" class="form-control rp-input" value="<?php echo e($fromDate ?? \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')); ?>">
                            </div>

                            <div class="form-group col-md-4 mb-0">
                                <label for="to_date" class="rp-label">
                                    <i class="fas fa-calendar-day text-warning"></i> To Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" required id="to_date" class="form-control rp-input" name="to_date" value="<?php echo e($toDate ?? \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="rp-panel-footer">
                        <div class="text-muted small">
                            <i class="fas fa-info-circle text-info mr-1"></i>
                            Report calculates meals and expenses across the selected date range.
                        </div>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <?php if(in_array(session('role'), [1, 2])): ?>
                                <button type="button" id="downloadExcelBtn" class="btn btn-outline-success font-weight-bold"
                                    style="border-radius: 10px; padding: 10px 20px;">
                                    <i class="far fa-file-excel mr-1"></i> Download Excel
                                </button>
                            <?php endif; ?>
                            <button type="submit" id="generate" name="submit" class="rp-submit-btn">
                                <i class="fas fa-chart-bar"></i> Generate Report
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
    <script>
        $(document).ready(function() {
            $('.select2bs4').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            const monthMap = {
                'January': 1, 'February': 2, 'March': 3, 'April': 4,
                'May': 5, 'June': 6, 'July': 7, 'August': 8,
                'September': 9, 'October': 10, 'November': 11, 'December': 12
            };

            function getLastDayOfMonth(year, month) {
                return new Date(year, month, 0).getDate();
            }

            function setDatesForMonth(selectedMonth) {
                if (selectedMonth && monthMap[selectedMonth]) {
                    const currentYear = new Date().getFullYear();
                    const monthNumber = monthMap[selectedMonth];

                    const fromDate = currentYear + '-' + String(monthNumber).padStart(2, '0') + '-01';
                    $('#from_date').val(fromDate);

                    const lastDay = getLastDayOfMonth(currentYear, monthNumber);
                    const toDate = currentYear + '-' + String(monthNumber).padStart(2, '0') + '-' + String(lastDay).padStart(2, '0');
                    $('#to_date').val(toDate);
                } else {
                    $('#from_date').val('');
                    $('#to_date').val('');
                }
            }

            $('#month').on('change select2:select', function() {
                setDatesForMonth($(this).val());
            });

            // Prefill current month + range on load
            setDatesForMonth('<?php echo e($selectedMonth ?? $currentMonth ?? ''); ?>');

            $('#downloadExcelBtn').on('click', function() {
                var fromDate = $('#from_date').val();
                var toDate = $('#to_date').val();
                if (!fromDate || !toDate) {
                    alert('Please select a Month or both From Date and To Date first.');
                    return;
                }
                window.location.href = "<?php echo e(url('report/downloadExcel')); ?>/" + fromDate + "/" + toDate;
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/report/index.blade.php ENDPATH**/ ?>