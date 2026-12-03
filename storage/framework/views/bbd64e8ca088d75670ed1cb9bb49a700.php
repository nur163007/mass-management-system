<?php $__env->startSection('heading', 'All Meals'); ?>
<?php $__env->startSection('title', 'All Meals | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --vm-radius: 16px;
            --vm-transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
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

        /* Panel */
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
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .vm-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .vm-toolbar {
            padding: 14px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .vm-filter-select {
            height: 38px;
            border: 1.5px solid #cbd5e1;
            border-radius: 9px;
            font-size: 0.88rem;
            color: #0f172a;
            padding: 4px 10px;
            background: #fff;
        }

        .vm-save-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .vm-save-status.is-saving {
            background: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .vm-save-status.is-saved {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        .vm-save-status.is-dirty {
            background: #e0f2fe;
            color: #0369a1;
            border-color: #bae6fd;
        }

        .vm-save-status.is-error {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        /* Excel-Style Editable Matrix Grid */
        .meal-grid-scroll {
            max-height: 68vh;
            overflow: auto;
            position: relative;
            border-top: 1px solid #e2e8f0;
        }

        .meal-grid-table {
            width: max-content;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
            font-size: 0.82rem;
        }

        .meal-grid-table th,
        .meal-grid-table td {
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 6px;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        /* Sticky Headers */
        .meal-grid-table thead tr.grid-head-members th {
            position: sticky;
            top: 0;
            z-index: 4;
            background: #1e293b;
            color: #ffffff;
            height: 46px;
            padding: 6px 10px;
            font-weight: 700;
            font-size: 0.84rem;
            border-bottom: 1px solid #334155;
            border-right: 1px solid #334155;
        }

        .meal-grid-table thead tr.grid-head-slots th {
            position: sticky;
            top: 46px;
            z-index: 4;
            height: 30px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            padding: 4px 4px;
            border-bottom: 2px solid #cbd5e1;
        }

        .sub-col-b {
            background: #fffbeb !important;
            color: #92400e !important;
            min-width: 64px;
        }

        .sub-col-l {
            background: #f0f9ff !important;
            color: #075985 !important;
            min-width: 64px;
        }

        .sub-col-d {
            background: #eef2ff !important;
            color: #3730a3 !important;
            min-width: 64px;
        }

        /* Sticky Date Column */
        .meal-grid-table .grid-sticky-left {
            position: sticky;
            left: 0;
            z-index: 3;
            background: #ffffff;
            min-width: 132px;
            text-align: left;
            padding: 6px 12px;
            border-right: 2px solid #cbd5e1 !important;
        }

        .meal-grid-table thead tr.grid-head-members th.grid-sticky-left {
            z-index: 6;
            background: #0f172a;
            color: #ffffff;
            text-align: center;
        }

        .meal-grid-table tfoot td.grid-sticky-left {
            z-index: 5;
            background: #0f172a !important;
            color: #ffffff !important;
            font-weight: 700;
        }

        /* Member Group Separator */
        .member-group-sep {
            border-left: 2px solid #94a3b8 !important;
        }

        .meal-grid-table thead tr.grid-head-members th.member-group-sep {
            border-left: 2px solid #475569 !important;
        }

        .member-head-badge {
            display: inline-block;
            margin-left: 4px;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.22);
            color: #6ee7b7;
            font-size: 0.72rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .btn-member-edit-toggle {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 7px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            font-size: 0.7rem;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }

        .btn-member-edit-toggle:hover {
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
        }

        .btn-member-edit-toggle.is-editing {
            background: #f59e0b;
            border-color: #fbbf24;
            color: #0f172a;
        }

        .btn-member-edit-toggle.is-editing:hover {
            background: #fbbf24;
            color: #0f172a;
        }

        .btn-member-approve {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3px 7px;
            border-radius: 7px;
            border: 1px solid rgba(16, 185, 129, 0.55);
            background: rgba(16, 185, 129, 0.24);
            color: #6ee7b7;
            font-size: 0.7rem;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }

        .btn-member-approve:hover {
            background: #10b981;
            color: #ffffff;
        }

        .meal-grid-table thead tr.grid-head-members th.is-own-member-head {
            background: #1d4ed8 !important;
        }

        .grid-meal-input.is-other-member {
            background: #f8fafc !important;
            border-color: #e2e8f0 !important;
            color: #94a3b8 !important;
            cursor: not-allowed !important;
        }

        .grid-meal-input.is-other-member.has-val {
            background: #f1f5f9 !important;
            color: #475569 !important;
        }

        /* Past vs Forward Date Rows */
        .meal-grid-table tbody tr.is-past td {
            background: #f8fafc;
        }

        .meal-grid-table tbody tr.is-past td.grid-sticky-left {
            background: #f1f5f9;
        }

        /* Today Row */
        .meal-grid-table tbody tr.is-today td {
            background: #f0fdf4;
        }

        .meal-grid-table tbody tr.is-today td.grid-sticky-left {
            background: #dcfce7;
        }

        .meal-grid-table tbody tr:hover td {
            background: #f1f5f9;
        }

        .meal-grid-table tbody tr:hover td.grid-sticky-left {
            background: #e2e8f0;
        }

        /* Editable Input Cells */
        .grid-meal-input {
            width: 58px;
            height: 31px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            text-align: center;
            font-size: 0.83rem;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            padding: 2px 4px;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .grid-meal-input[readonly] {
            background: #f1f5f9;
            border-color: #e2e8f0;
            color: #64748b;
            cursor: not-allowed;
        }

        .grid-meal-input[readonly].has-val {
            background: #e2f5ec;
            border-color: #a7f3d0;
            color: #047857;
        }

        .grid-meal-input[readonly].is-pending {
            background: #fef6d8;
            border-color: #fde68a;
            color: #92400e;
        }

        .grid-meal-input.is-edit-unlocked {
            background: #ffffff;
            border: 1.5px dashed #f59e0b;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.14);
        }

        .grid-meal-input::-webkit-outer-spin-button,
        .grid-meal-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .grid-meal-input[type=number] {
            -moz-appearance: textfield;
        }

        .grid-meal-input:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
        }

        .grid-meal-input.has-val {
            background: #ecfdf5;
            border-color: #34d399;
            color: #065f46;
        }

        .grid-meal-input.is-pending {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #92400e;
        }

        .grid-meal-input.is-dirty {
            border-color: #0284c7;
            box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
        }

        .grid-meal-input.just-saved {
            border-color: #16a34a;
            box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.25);
        }

        /* Day Total Column */
        .grid-day-total-head {
            background: #0f172a !important;
            color: #ffffff !important;
            min-width: 82px;
            border-left: 2px solid #475569 !important;
        }

        .grid-day-total-cell {
            font-weight: 800;
            color: #1d4ed8;
            background: #f8fafc;
            border-left: 2px solid #94a3b8 !important;
        }

        /* Sticky Footer Totals */
        .meal-grid-table tfoot tr.grid-foot-slots td {
            position: sticky;
            bottom: 34px;
            z-index: 4;
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
            height: 34px;
            border-top: 2px solid #94a3b8;
        }

        .meal-grid-table tfoot tr.grid-foot-members td {
            position: sticky;
            bottom: 0;
            z-index: 4;
            background: #e2e8f0;
            color: #0f172a;
            font-weight: 800;
            height: 34px;
            font-size: 0.86rem;
        }

        .grid-grand-total {
            background: #065f46 !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            border-left: 2px solid #047857 !important;
        }

        /* Summary Table below */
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

        .slot-short {
            display: none;
        }

        .date-cell-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }

        @media (max-width: 767px) {
            .vm-table-wrap {
                padding: 12px !important;
            }

            .meal-grid-table th,
            .meal-grid-table td {
                padding: 4px 3px;
                font-size: 0.75rem;
            }

            .meal-grid-table .grid-sticky-left {
                min-width: 74px;
                max-width: 78px;
                padding: 4px 6px;
            }

            .date-cell-wrap {
                flex-direction: column;
                align-items: flex-start;
                gap: 2px;
            }

            .date-main-txt {
                font-size: 0.71rem;
                line-height: 1.1;
            }

            .date-day-badge {
                font-size: 0.6rem !important;
                padding: 1px 5px !important;
            }

            .meal-grid-table thead tr.grid-head-members th {
                height: 38px;
                padding: 4px 6px;
                font-size: 0.74rem;
            }

            .meal-grid-table thead tr.grid-head-slots th {
                top: 38px;
                height: 26px;
                font-size: 0.62rem;
                padding: 2px 2px;
                letter-spacing: 0.2px;
            }

            .slot-full {
                display: none;
            }

            .slot-short {
                display: inline;
            }

            .sub-col-b,
            .sub-col-l,
            .sub-col-d {
                min-width: 44px !important;
            }

            .grid-meal-input {
                width: 40px;
                height: 26px;
                font-size: 0.74rem;
                padding: 1px 2px;
                border-radius: 5px;
            }

            .member-head-badge {
                font-size: 0.64rem;
                padding: 1px 5px;
            }

            .btn-member-edit-toggle,
            .btn-member-approve {
                font-size: 0.63rem;
                padding: 2px 5px;
            }

            .grid-day-total-head {
                min-width: 56px;
                font-size: 0.7rem !important;
            }

            .meal-grid-table tfoot tr.grid-foot-slots td,
            .meal-grid-table tfoot tr.grid-foot-members td {
                height: 28px;
                font-size: 0.73rem;
            }

            .meal-grid-table tfoot tr.grid-foot-slots td {
                bottom: 28px;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $isManager = $isManager ?? in_array((int) session('role'), [1, 2], true);
        $currentMemberId = $currentMemberId ?? (int) session('member_id');

        $gridMonthNumber = array_search($gridMonth, $months, true) + 1;
        $gridStartDate = sprintf('%04d-%02d-01', $year, $gridMonthNumber);
        $gridEndDate = date('Y-m-t', strtotime($gridStartDate));
        $todayStr = date('Y-m-d');
        $hasPastDates = collect($dates)->contains(fn ($d) => $d < $todayStr);

        // Initial grid totals
        $initialGridTotal = 0.0;
        $gridPendingCount = 0;
        $memberPendingCounts = [];
        $myTotalMeals = 0.0;
        $myApprovedCount = 0;
        $myPendingCount = 0;

        foreach ($dates as $dStr) {
            foreach ($activeMembers as $mem) {
                $cell = $mealGrid[$mem->id][$dStr] ?? null;
                if ($cell) {
                    $cellSum = (float) $cell['breakfast'] + (float) $cell['lunch'] + (float) $cell['dinner'];
                    $initialGridTotal += $cellSum;
                    if ((int) $cell['status'] === 0) {
                        $gridPendingCount++;
                        $memberPendingCounts[$mem->id] = ($memberPendingCounts[$mem->id] ?? 0) + 1;
                    }
                    if ((int) $mem->id === $currentMemberId) {
                        $myTotalMeals += $cellSum;
                        if ((int) $cell['status'] === 1) {
                            $myApprovedCount++;
                        } else {
                            $myPendingCount++;
                        }
                    }
                }
            }
        }
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="vm-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="vm-hero-title">
                            <i class="fas fa-hamburger mr-2 text-warning"></i>
                            <?php echo e($isManager ? "Monthly Meal Sheet ({$gridMonth} {$year})" : "My Meals ({$gridMonth} {$year})"); ?>

                        </h3>
                        <p class="vm-hero-sub">
                            <?php if($isManager): ?>
                                Enter daily Breakfast, Lunch &amp; Dinner counts directly per member — changes auto-save and match the Excel report sheet.
                            <?php else: ?>
                                Add or edit your own daily Breakfast, Lunch &amp; Dinner counts. Other members are read-only; pending entries can be edited until approved by manager.
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <?php if($isManager): ?>
                            <a href="<?php echo e(route('admin.report.downloadExcel', ['one' => $gridStartDate, 'two' => $gridEndDate])); ?>"
                                class="vm-hero-btn-alt">
                                <i class="far fa-file-excel text-success"></i> Download Excel
                            </a>
                            <a href="<?php echo e(route('admin.meal.downloadPdf')); ?>" class="vm-hero-btn-alt">
                                <i class="far fa-file-pdf text-danger"></i> Download PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <?php if($isManager): ?>
                    <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                        <div class="vm-stat-card">
                            <div>
                                <div class="vm-stat-label"><?php echo e($gridMonth); ?> <?php echo e($year); ?> Total Meals</div>
                                <div class="vm-stat-value text-success" id="kpiGridTotalMeals"><?php echo e(number_format($initialGridTotal, 1)); ?></div>
                            </div>
                            <div class="vm-stat-icon" style="background: #ecfdf5; color: #059669;">
                                <i class="fas fa-utensils"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                        <div class="vm-stat-card">
                            <div>
                                <div class="vm-stat-label">Active Members</div>
                                <div class="vm-stat-value text-primary"><?php echo e(count($activeMembers)); ?></div>
                            </div>
                            <div class="vm-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="vm-stat-card">
                            <div>
                                <div class="vm-stat-label">Pending Approval (<?php echo e($gridMonth); ?>)</div>
                                <div class="vm-stat-value text-warning" id="kpiGridPendingCount"><?php echo e($gridPendingCount); ?></div>
                            </div>
                            <div class="vm-stat-icon" style="background: #fffbeb; color: #d97706;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                        <div class="vm-stat-card">
                            <div>
                                <div class="vm-stat-label">My <?php echo e($gridMonth); ?> Total Meals</div>
                                <div class="vm-stat-value text-success" id="kpiMyTotalMeals"><?php echo e(number_format($myTotalMeals, 1)); ?></div>
                                <div class="small text-muted mt-1">Mess total: <strong id="kpiGridTotalMeals"><?php echo e(number_format($initialGridTotal, 1)); ?></strong></div>
                            </div>
                            <div class="vm-stat-icon" style="background: #ecfdf5; color: #059669;">
                                <i class="fas fa-utensils"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                        <div class="vm-stat-card">
                            <div>
                                <div class="vm-stat-label">My Approved Entries</div>
                                <div class="vm-stat-value text-primary"><?php echo e($myApprovedCount); ?></div>
                            </div>
                            <div class="vm-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="vm-stat-card">
                            <div>
                                <div class="vm-stat-label">My Pending Entries</div>
                                <div class="vm-stat-value text-warning" id="kpiMyPendingCount"><?php echo e($myPendingCount); ?></div>
                            </div>
                            <div class="vm-stat-icon" style="background: #fffbeb; color: #d97706;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Interactive Daily Meal Grid (Date x Member [Breakfast | Lunch | Dinner]) -->
            <div class="vm-panel">
                <div class="vm-panel-head">
                    <h5 class="vm-panel-title">
                        <i class="fas fa-th text-success mr-2"></i> Daily Meal Entry Grid &mdash; <?php echo e($gridMonth); ?> <?php echo e($year); ?>

                    </h5>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <span id="gridSaveStatus" class="vm-save-status">
                            <i class="fas fa-check-circle text-success"></i> Ready
                        </span>
                        <?php if($isManager && $gridPendingCount > 0): ?>
                            <button type="button" id="approveAllPendingBtn" class="btn btn-warning btn-sm font-weight-bold px-3"
                                style="border-radius: 9px; height: 34px; color: #0f172a;">
                                <i class="fas fa-check-double mr-1"></i> Approve Pending (<?php echo e($gridPendingCount); ?>)
                            </button>
                        <?php endif; ?>
                        <button type="button" id="saveAllGridBtn" class="btn btn-success btn-sm font-weight-bold px-3"
                            style="border-radius: 9px; height: 34px;">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </div>
                </div>

                <div class="vm-toolbar">
                    <form method="GET" action="<?php echo e(route('admin.view.meal')); ?>" id="monthFilterForm"
                        class="d-flex flex-wrap align-items-center mb-0" style="gap: 10px;">
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <label for="monthFilter" class="mb-0 font-weight-bold text-muted small">Month:</label>
                            <select name="month" id="monthFilter" class="vm-filter-select"
                                onchange="document.getElementById('monthFilterForm').submit()">
                                <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($m); ?>" <?php echo e(($gridMonth ?? '') === $m ? 'selected' : ''); ?>><?php echo e($m); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <label for="yearFilter" class="mb-0 font-weight-bold text-muted small">Year:</label>
                            <select name="year" id="yearFilter" class="vm-filter-select"
                                onchange="document.getElementById('monthFilterForm').submit()">
                                <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($yr); ?>" <?php echo e((int)$year === (int)$yr ? 'selected' : ''); ?>><?php echo e($yr); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <?php if($gridMonth === date('F') && (int)$year === (int)date('Y')): ?>
                            <button type="button" id="jumpToTodayBtn" class="btn btn-outline-primary btn-sm font-weight-bold"
                                style="border-radius: 9px; height: 38px;">
                                <i class="fas fa-crosshairs mr-1"></i> Today
                            </button>
                        <?php endif; ?>
                    </form>

                    <div class="text-muted small">
                        <?php if($isManager): ?>
                            <span class="mr-3"><i class="fas fa-lock text-secondary mr-1"></i>Past dates: Read-only (click member <strong>Edit</strong> to unlock)</span>
                        <?php else: ?>
                            <span class="mr-3"><i class="fas fa-user-check text-primary mr-1"></i>Only your column is editable until approved</span>
                        <?php endif; ?>
                        <span class="mr-3"><span style="display:inline-block;width:10px;height:10px;background:#ecfdf5;border:1px solid #34d399;border-radius:3px;"></span> Approved</span>
                        <span class="mr-3"><span style="display:inline-block;width:10px;height:10px;background:#fffbeb;border:1px solid #f59e0b;border-radius:3px;"></span> Pending</span>
                        <span>Step: <strong>0.5</strong> (max <strong>10.5</strong>)</span>
                    </div>
                </div>

                <?php if($activeMembers->count() > 0): ?>
                    <div class="meal-grid-scroll" id="mealGridScroll">
                        <table class="meal-grid-table" id="mealGridTable">
                            <thead>
                                <tr class="grid-head-members">
                                    <th rowspan="2" class="grid-sticky-left">Date</th>
                                    <?php $__currentLoopData = $activeMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $isOwnCol = ((int) $member->id === $currentMemberId);
                                            $canToggleEdit = $hasPastDates && ($isManager || $isOwnCol);
                                            $memPendingCnt = $memberPendingCounts[$member->id] ?? 0;
                                        ?>
                                        <th colspan="3"
                                            class="member-group-sep <?php echo e((!$isManager && $isOwnCol) ? 'is-own-member-head' : ''); ?>"
                                            title="<?php echo e($member->full_name); ?>">
                                            <div class="d-flex align-items-center justify-content-between" style="gap: 6px;">
                                                <div class="d-flex align-items-center" style="gap: 4px; min-width: 0;">
                                                    <?php if($isManager): ?>
                                                        <a href="<?php echo e(route('admin.mealDetails', $member->id)); ?>" class="text-white text-truncate"
                                                            style="text-decoration: none;" title="View <?php echo e($member->full_name); ?> meal details">
                                                            <?php echo e($member->full_name); ?>

                                                        </a>
                                                    <?php elseif($isOwnCol): ?>
                                                        <a href="<?php echo e(route('user.detailsMeal', [$member->id, $gridMonth])); ?>" class="text-white text-truncate"
                                                            style="text-decoration: none;" title="View my <?php echo e($gridMonth); ?> meal details">
                                                            <?php echo e($member->full_name); ?> (You)
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-truncate"><?php echo e($member->full_name); ?></span>
                                                    <?php endif; ?>
                                                    <span class="member-head-badge member-head-total" data-member="<?php echo e($member->id); ?>">0.0</span>
                                                </div>
                                                <div class="d-flex align-items-center" style="gap: 4px;">
                                                    <?php if($isManager && $memPendingCnt > 0): ?>
                                                        <button type="button"
                                                            class="btn-member-approve"
                                                            data-member="<?php echo e($member->id); ?>"
                                                            data-member-name="<?php echo e($member->full_name); ?>"
                                                            title="Approve <?php echo e($memPendingCnt); ?> pending meal(s) for <?php echo e($member->full_name); ?>">
                                                            <i class="fas fa-check"></i> (<?php echo e($memPendingCnt); ?>)
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if($canToggleEdit): ?>
                                                        <button type="button"
                                                            class="btn-member-edit-toggle"
                                                            data-member="<?php echo e($member->id); ?>"
                                                            data-member-name="<?php echo e($member->full_name); ?>"
                                                            data-editing="0"
                                                            title="Turn on edit mode for past dates (<?php echo e($member->full_name); ?>)">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </th>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <th rowspan="2" class="grid-day-total-head">Day Total</th>
                                </tr>
                                <tr class="grid-head-slots">
                                    <?php $__currentLoopData = $activeMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <th class="sub-col-b member-group-sep" title="Breakfast">
                                            <span class="slot-full">Breakfast</span><span class="slot-short">Brk</span>
                                        </th>
                                        <th class="sub-col-l" title="Lunch">
                                            <span class="slot-full">Lunch</span><span class="slot-short">Lun</span>
                                        </th>
                                        <th class="sub-col-d" title="Dinner">
                                            <span class="slot-full">Dinner</span><span class="slot-short">Din</span>
                                        </th>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dStr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $isToday = $dStr === $todayStr;
                                        $isPast = $dStr < $todayStr;
                                        $carbonDate = \Carbon\Carbon::parse($dStr);
                                    ?>
                                    <tr class="<?php echo e($isToday ? 'is-today' : ($isPast ? 'is-past' : '')); ?>" data-date="<?php echo e($dStr); ?>" id="<?php echo e($isToday ? 'todayGridRow' : ''); ?>">
                                        <td class="grid-sticky-left">
                                            <div class="date-cell-wrap">
                                                <span class="font-weight-bold text-dark date-main-txt"><?php echo e($carbonDate->format('d/m/Y')); ?></span>
                                                <span class="badge date-day-badge <?php echo e($isToday ? 'badge-success' : ($isPast ? 'badge-secondary' : 'badge-light border text-muted')); ?>"
                                                    style="font-size: 0.68rem;">
                                                    <?php if($isPast): ?>
                                                        <i class="fas fa-lock mr-1" style="font-size: 0.6rem;"></i>
                                                    <?php endif; ?>
                                                    <?php echo e($isToday ? 'Today' : $carbonDate->format('D')); ?>

                                                </span>
                                            </div>
                                        </td>

                                        <?php $__currentLoopData = $activeMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $isOwnCol = ((int) $member->id === $currentMemberId);
                                                $cell = $mealGrid[$member->id][$dStr] ?? null;
                                                $hasRow = $cell['has_row'] ?? false;
                                                $isPending = $cell && (int)$cell['status'] === 0;
                                                $isApproved = $cell && (int)$cell['status'] === 1;
                                                $bVal = $cell ? (float)$cell['breakfast'] : 0.0;
                                                $lVal = $cell ? (float)$cell['lunch'] : 0.0;
                                                $dVal = $cell ? (float)$cell['dinner'] : 0.0;

                                                if ($isManager) {
                                                    $isCellReadonly = $isPast;
                                                    $dataPast = $isPast ? '1' : '0';
                                                    $dataApprovedLock = '0';
                                                    $otherMemberClass = '';
                                                } elseif (!$isOwnCol) {
                                                    $isCellReadonly = true;
                                                    $dataPast = '0';
                                                    $dataApprovedLock = '1';
                                                    $otherMemberClass = 'is-other-member';
                                                } else {
                                                    $otherMemberClass = '';
                                                    if ($isApproved) {
                                                        $isCellReadonly = true;
                                                        $dataPast = '0';
                                                        $dataApprovedLock = '1';
                                                    } elseif ($isPending) {
                                                        // Pending own entries stay editable until approved by manager
                                                        $isCellReadonly = false;
                                                        $dataPast = $isPast ? '1' : '0';
                                                        $dataApprovedLock = '0';
                                                    } else {
                                                        $isCellReadonly = $isPast;
                                                        $dataPast = $isPast ? '1' : '0';
                                                        $dataApprovedLock = '0';
                                                    }
                                                }

                                                $lockHint = '';
                                                if (!$isManager && !$isOwnCol) {
                                                    $lockHint = ' (Read-only)';
                                                } elseif (!$isManager && $isApproved) {
                                                    $lockHint = ' (Approved — Locked)';
                                                } elseif ($isCellReadonly && $isPast) {
                                                    $lockHint = ' (Locked — click Edit on member column)';
                                                } elseif ($isPending) {
                                                    $lockHint = ' (Pending Approval)';
                                                }
                                            ?>
                                            <td class="member-group-sep">
                                                <input type="number" step="0.5" min="0" max="10.5"
                                                    class="grid-meal-input <?php echo e($otherMemberClass); ?> <?php echo e($isPending ? 'is-pending' : ($bVal > 0 ? 'has-val' : '')); ?>"
                                                    data-member="<?php echo e($member->id); ?>"
                                                    data-date="<?php echo e($dStr); ?>"
                                                    data-slot="breakfast"
                                                    data-past="<?php echo e($dataPast); ?>"
                                                    data-approved-lock="<?php echo e($dataApprovedLock); ?>"
                                                    value="<?php echo e(($hasRow || $bVal > 0) ? number_format($bVal, 1, '.', '') : ''); ?>"
                                                    placeholder="0"
                                                    <?php echo e($isCellReadonly ? 'readonly tabindex=-1' : ''); ?>

                                                    title="<?php echo e($member->full_name); ?> • <?php echo e($carbonDate->format('d M')); ?> • Breakfast<?php echo e($lockHint); ?>">
                                            </td>
                                            <td>
                                                <input type="number" step="0.5" min="0" max="10.5"
                                                    class="grid-meal-input <?php echo e($otherMemberClass); ?> <?php echo e($isPending ? 'is-pending' : ($lVal > 0 ? 'has-val' : '')); ?>"
                                                    data-member="<?php echo e($member->id); ?>"
                                                    data-date="<?php echo e($dStr); ?>"
                                                    data-slot="lunch"
                                                    data-past="<?php echo e($dataPast); ?>"
                                                    data-approved-lock="<?php echo e($dataApprovedLock); ?>"
                                                    value="<?php echo e(($hasRow || $lVal > 0) ? number_format($lVal, 1, '.', '') : ''); ?>"
                                                    placeholder="0"
                                                    <?php echo e($isCellReadonly ? 'readonly tabindex=-1' : ''); ?>

                                                    title="<?php echo e($member->full_name); ?> • <?php echo e($carbonDate->format('d M')); ?> • Lunch<?php echo e($lockHint); ?>">
                                            </td>
                                            <td>
                                                <input type="number" step="0.5" min="0" max="10.5"
                                                    class="grid-meal-input <?php echo e($otherMemberClass); ?> <?php echo e($isPending ? 'is-pending' : ($dVal > 0 ? 'has-val' : '')); ?>"
                                                    data-member="<?php echo e($member->id); ?>"
                                                    data-date="<?php echo e($dStr); ?>"
                                                    data-slot="dinner"
                                                    data-past="<?php echo e($dataPast); ?>"
                                                    data-approved-lock="<?php echo e($dataApprovedLock); ?>"
                                                    value="<?php echo e(($hasRow || $dVal > 0) ? number_format($dVal, 1, '.', '') : ''); ?>"
                                                    placeholder="0"
                                                    <?php echo e($isCellReadonly ? 'readonly tabindex=-1' : ''); ?>

                                                    title="<?php echo e($member->full_name); ?> • <?php echo e($carbonDate->format('d M')); ?> • Dinner<?php echo e($lockHint); ?>">
                                            </td>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <td class="grid-day-total-cell" data-date="<?php echo e($dStr); ?>">0.0</td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr class="grid-foot-slots">
                                    <td class="grid-sticky-left">TOTAL</td>
                                    <?php $__currentLoopData = $activeMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td class="member-group-sep slot-total" data-member="<?php echo e($member->id); ?>" data-slot="breakfast">0.0</td>
                                        <td class="slot-total" data-member="<?php echo e($member->id); ?>" data-slot="lunch">0.0</td>
                                        <td class="slot-total" data-member="<?php echo e($member->id); ?>" data-slot="dinner">0.0</td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <td class="grid-grand-total" id="gridGrandTotal">0.0</td>
                                </tr>
                                <tr class="grid-foot-members">
                                    <td class="grid-sticky-left">MEMBER TOTAL</td>
                                    <?php $__currentLoopData = $activeMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td colspan="3" class="member-group-sep member-foot-total" data-member="<?php echo e($member->id); ?>">0.0</td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <td class="grid-grand-total" id="gridGrandTotalMemberRow">0.0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        No active members found to display in the meal grid.
                    </div>
                <?php endif; ?>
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
            timer: 2500
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const IS_MANAGER = <?php echo json_encode($isManager, 15, 512) ?>;
        const CURRENT_MEMBER_ID = <?php echo json_encode((int) $currentMemberId, 15, 512) ?>;
        const GRID_MONTH = <?php echo json_encode($gridMonth, 15, 512) ?>;
        const GRID_YEAR = <?php echo json_encode((int) $year, 15, 512) ?>;

        var dirtyPairs = {};
        var isSaving = false;

        function setGridStatus(state, text) {
            var $el = $('#gridSaveStatus');
            $el.removeClass('is-saving is-saved is-dirty is-error');
            if (state === 'saving') {
                $el.addClass('is-saving').html('<i class="fas fa-spinner fa-spin"></i> ' + text);
            } else if (state === 'saved') {
                $el.addClass('is-saved').html('<i class="fas fa-check-circle"></i> ' + text);
            } else if (state === 'dirty') {
                $el.addClass('is-dirty').html('<i class="fas fa-pen"></i> ' + text);
            } else if (state === 'error') {
                $el.addClass('is-error').html('<i class="fas fa-exclamation-triangle"></i> ' + text);
            } else {
                $el.html('<i class="fas fa-check-circle text-success"></i> ' + text);
            }
        }

        function parseCellVal(raw) {
            if (raw === '' || raw === null || raw === undefined) return 0;
            var num = parseFloat(raw);
            return isNaN(num) ? 0 : num;
        }

        function recalculateGridTotals() {
            var slotTotals = {};     // slotTotals[memberId][slot]
            var memberTotals = {};   // memberTotals[memberId]
            var dayTotals = {};      // dayTotals[date]
            var grandTotal = 0;

            $('#mealGridTable .grid-meal-input').each(function() {
                var $inp = $(this);
                var memberId = $inp.data('member');
                var dateStr = $inp.data('date');
                var slot = $inp.data('slot');
                var val = parseCellVal($inp.val());

                if (!slotTotals[memberId]) {
                    slotTotals[memberId] = { breakfast: 0, lunch: 0, dinner: 0 };
                    memberTotals[memberId] = 0;
                }
                if (!dayTotals[dateStr]) {
                    dayTotals[dateStr] = 0;
                }

                slotTotals[memberId][slot] += val;
                memberTotals[memberId] += val;
                dayTotals[dateStr] += val;
                grandTotal += val;

                if (!$inp.hasClass('is-pending')) {
                    if (val > 0) {
                        $inp.addClass('has-val');
                    } else {
                        $inp.removeClass('has-val');
                    }
                }
            });

            // Update Day Totals
            $('#mealGridTable .grid-day-total-cell').each(function() {
                var d = $(this).data('date');
                $(this).text((dayTotals[d] || 0).toFixed(1));
            });

            // Update Footer Slot Totals
            $('#mealGridTable .slot-total').each(function() {
                var m = $(this).data('member');
                var s = $(this).data('slot');
                var t = (slotTotals[m] && slotTotals[m][s]) ? slotTotals[m][s] : 0;
                $(this).text(t.toFixed(1));
            });

            // Update Member Totals (header badge & footer row)
            $('#mealGridTable .member-head-total, #mealGridTable .member-foot-total').each(function() {
                var m = $(this).data('member');
                $(this).text((memberTotals[m] || 0).toFixed(1));
            });

            // Update Grand Totals & Top KPI card
            $('#gridGrandTotal').text(grandTotal.toFixed(1));
            $('#gridGrandTotalMemberRow').text(grandTotal.toFixed(1));
            $('#kpiGridTotalMeals').text(grandTotal.toFixed(1));
            if (!IS_MANAGER && $('#kpiMyTotalMeals').length) {
                $('#kpiMyTotalMeals').text((memberTotals[CURRENT_MEMBER_ID] || 0).toFixed(1));
            }
        }

        function collectPairEntry(memberId, dateStr) {
            var $rowInputs = $('#mealGridTable .grid-meal-input[data-member="' + memberId + '"][data-date="' + dateStr + '"]');
            var b = 0, l = 0, d = 0;
            $rowInputs.each(function() {
                var slot = $(this).data('slot');
                var val = parseCellVal($(this).val());
                if (slot === 'breakfast') b = val;
                if (slot === 'lunch') l = val;
                if (slot === 'dinner') d = val;
            });
            return {
                member_id: memberId,
                date: dateStr,
                breakfast: b,
                lunch: l,
                dinner: d
            };
        }

        function saveGridEntries(entries, $inputsToFlash) {
            if (!entries.length) return;
            isSaving = true;
            setGridStatus('saving', 'Saving...');

            $.ajax({
                url: "<?php echo e(route('admin.meal.gridSave')); ?>",
                method: "POST",
                data: { entries: entries },
                success: function(res) {
                    isSaving = false;
                    entries.forEach(function(e) {
                        var key = e.member_id + '|' + e.date;
                        delete dirtyPairs[key];
                        var $pairInputs = $('#mealGridTable .grid-meal-input[data-member="' + e.member_id + '"][data-date="' + e.date + '"]');
                        var rowSum = (parseFloat(e.breakfast) || 0) + (parseFloat(e.lunch) || 0) + (parseFloat(e.dinner) || 0);
                        $pairInputs.removeClass('is-dirty');
                        if (res.status === 0 && rowSum > 0) {
                            $pairInputs.addClass('is-pending').removeClass('has-val');
                        } else {
                            $pairInputs.removeClass('is-pending').addClass('just-saved');
                            setTimeout(function() {
                                $pairInputs.removeClass('just-saved');
                            }, 1200);
                        }
                    });

                    recalculateGridTotals();

                    if ($('#kpiMyPendingCount').length && !IS_MANAGER) {
                        var myPendingDates = {};
                        $('#mealGridTable .grid-meal-input.is-pending[data-member="' + CURRENT_MEMBER_ID + '"]').each(function() {
                            myPendingDates[$(this).data('date')] = true;
                        });
                        $('#kpiMyPendingCount').text(Object.keys(myPendingDates).length);
                    }

                    if (Object.keys(dirtyPairs).length === 0) {
                        setGridStatus('saved', res.status === 0 ? 'Saved (Pending Approval)' : 'All Saved');
                    } else {
                        setGridStatus('dirty', Object.keys(dirtyPairs).length + ' unsaved');
                    }

                    if ($inputsToFlash === true) {
                        Toast.fire({
                            type: 'success',
                            title: res.message || 'Meals saved successfully.'
                        });
                    }
                },
                error: function(xhr) {
                    isSaving = false;
                    setGridStatus('error', 'Save failed');
                    var msg = 'Failed to save meal entry.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.error) {
                        msg = xhr.responseJSON.error;
                    }
                    Toast.fire({
                        type: 'error',
                        title: msg
                    });
                }
            });
        }

        $(function() {
            // Initialize grid state
            $('#mealGridTable .grid-meal-input').each(function() {
                $(this).data('prev-val', $(this).val());
            });
            recalculateGridTotals();

            // Per-member Edit Mode toggle for past dates (never unlocks approved-locked cells)
            $(document).on('click', '.btn-member-edit-toggle', function() {
                var $btn = $(this);
                var memberId = $btn.data('member');
                var memberName = $btn.data('member-name');
                var isEditing = String($btn.attr('data-editing')) === '1';
                var $pastInputs = $('#mealGridTable .grid-meal-input[data-member="' + memberId + '"][data-past="1"][data-approved-lock="0"]');

                if (!isEditing) {
                    $btn.attr('data-editing', '1').addClass('is-editing')
                        .html('<i class="fas fa-unlock"></i> Done')
                        .attr('title', 'Lock past dates for ' + memberName);
                    $pastInputs.prop('readonly', false).removeAttr('tabindex').addClass('is-edit-unlocked');
                    if ($pastInputs.length) {
                        $pastInputs.first().focus();
                    }
                    Toast.fire({
                        type: 'info',
                        icon: 'info',
                        title: 'Edit mode enabled for ' + memberName + ' past dates.'
                    });
                } else {
                    $btn.attr('data-editing', '0').removeClass('is-editing')
                        .html('<i class="fas fa-edit"></i> Edit')
                        .attr('title', 'Turn on edit mode for past dates (' + memberName + ')');
                    $pastInputs.prop('readonly', true).attr('tabindex', '-1').removeClass('is-edit-unlocked');
                    Toast.fire({
                        type: 'success',
                        title: memberName + ' past dates locked.'
                    });
                }
            });

            // Manager approval (single member or all pending in displayed month)
            function approvePendingMeals(memberId, label) {
                Swal.fire({
                    title: 'Approve pending meals?',
                    text: 'Approve all pending entries for ' + label + ' in ' + GRID_MONTH + ' ' + GRID_YEAR + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, approve'
                }).then(function(result) {
                    if (result.isConfirmed || result.value === true) {
                        $.ajax({
                            url: "<?php echo e(route('admin.meal.gridApprove')); ?>",
                            method: "POST",
                            data: {
                                month: GRID_MONTH,
                                year: GRID_YEAR,
                                member_id: memberId || ''
                            },
                            success: function(res) {
                                Toast.fire({
                                    type: 'success',
                                    title: res.message || 'Pending meals approved.'
                                });
                                setTimeout(function() {
                                    window.location.reload();
                                }, 600);
                            },
                            error: function(xhr) {
                                Toast.fire({
                                    type: 'error',
                                    title: (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Approval failed.'
                                });
                            }
                        });
                    }
                });
            }

            $(document).on('click', '#approveAllPendingBtn', function() {
                approvePendingMeals(null, 'all members');
            });

            $(document).on('click', '.btn-member-approve', function() {
                approvePendingMeals($(this).data('member'), $(this).data('member-name'));
            });

            // Prevent mouse wheel from accidentally changing focused number inputs
            $(document).on('wheel', '#mealGridTable .grid-meal-input', function() {
                if (document.activeElement === this) {
                    $(this).blur();
                }
            });

            // Focus remembers previous valid value (skip selection when read-only)
            $(document).on('focus', '#mealGridTable .grid-meal-input', function() {
                if ($(this).prop('readonly')) {
                    $(this).blur();
                    return;
                }
                $(this).data('prev-val', $(this).val());
                $(this).select();
            });

            // Live input validation & calculation
            $(document).on('input', '#mealGridTable .grid-meal-input', function() {
                var $inp = $(this);
                if ($inp.prop('readonly')) return;
                var raw = $inp.val();
                var prevVal = $inp.data('prev-val');
                if (prevVal === undefined) prevVal = '';

                if (raw !== '') {
                    if (raw.indexOf('.') !== -1) {
                        var parts = raw.split('.');
                        if (parts.length > 2 || parts[1].length > 1 || (parts[1] !== '' && parts[1] !== '5')) {
                            Toast.fire({
                                type: 'warning',
                                title: 'Fraction can only be .5 (e.g. 0.5, 1.5, 2.5).'
                            });
                            $inp.val(prevVal);
                            recalculateGridTotals();
                            return;
                        }
                    }
                    var num = parseFloat(raw);
                    if (!isNaN(num) && (num < 0 || num > 10.5)) {
                        Toast.fire({
                            type: 'warning',
                            title: 'Meal count must be between 0 and 10.5.'
                        });
                        $inp.val(prevVal);
                        recalculateGridTotals();
                        return;
                    }
                }

                $inp.data('prev-val', raw);
                var key = $inp.data('member') + '|' + $inp.data('date');
                dirtyPairs[key] = true;
                $inp.addClass('is-dirty');
                setGridStatus('dirty', Object.keys(dirtyPairs).length + ' unsaved');
                recalculateGridTotals();
            });

            // Auto-save when cell loses focus / value commits
            $(document).on('change', '#mealGridTable .grid-meal-input', function() {
                var $inp = $(this);
                if ($inp.prop('readonly')) return;
                var memberId = $inp.data('member');
                var dateStr = $inp.data('date');

                if ($inp.val() !== '') {
                    var num = parseFloat($inp.val());
                    if (isNaN(num) || num < 0 || num > 10.5 || Math.round(num * 2) !== num * 2) {
                        return;
                    }
                    $inp.val(num.toFixed(1));
                }

                var entry = collectPairEntry(memberId, dateStr);
                saveGridEntries([entry], false);
            });

            // Enter key moves down to the next editable day for the same member & slot
            $(document).on('keydown', '#mealGridTable .grid-meal-input', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    var $inp = $(this);
                    var memberId = $inp.data('member');
                    var slot = $inp.data('slot');
                    var $nextRow = $inp.closest('tr').next('tr');
                    while ($nextRow.length) {
                        var $nextInp = $nextRow.find('.grid-meal-input[data-member="' + memberId + '"][data-slot="' + slot + '"]');
                        if ($nextInp.length && !$nextInp.prop('readonly')) {
                            $nextInp.focus();
                            return;
                        }
                        $nextRow = $nextRow.next('tr');
                    }
                    $inp.blur();
                }
            });

            // Explicit Save All Changes button
            $('#saveAllGridBtn').on('click', function() {
                var entries = [];
                var keys = Object.keys(dirtyPairs);
                if (keys.length === 0) {
                    Toast.fire({
                        type: 'info',
                        icon: 'info',
                        title: 'All meal entries are already saved.'
                    });
                    return;
                }
                keys.forEach(function(k) {
                    var parts = k.split('|');
                    entries.push(collectPairEntry(parts[0], parts[1]));
                });
                saveGridEntries(entries, true);
            });

            // Jump to Today row
            $('#jumpToTodayBtn').on('click', function() {
                var todayRow = document.getElementById('todayGridRow');
                var scrollBox = document.getElementById('mealGridScroll');
                if (todayRow && scrollBox) {
                    scrollBox.scrollTop = Math.max(0, todayRow.offsetTop - 90);
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/meal/viewMeal.blade.php ENDPATH**/ ?>