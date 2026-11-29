@extends('admin.master')

@section('heading', 'Service Charge Expenses')
@section('title', 'Service Charge Expenses | MMS')

@section('custom_css')
    <style>
        :root {
            --sce-radius: 16px;
            --sce-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sce-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--sce-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .sce-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(239, 68, 68, 0.22) 0%, rgba(239, 68, 68, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .sce-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .sce-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .sce-hero-btn {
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
            transition: var(--sce-transition);
        }

        .sce-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .sce-stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--sce-transition);
            height: 100%;
        }

        .sce-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
        }

        .sce-stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .sce-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .sce-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sce-panel {
            background: #ffffff;
            border-radius: var(--sce-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .sce-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .sce-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .sce-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sce-input,
        .sce-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--sce-transition);
        }

        textarea.sce-input {
            height: auto;
            min-height: 44px;
            padding: 10px 14px;
        }

        .sce-input:focus,
        .sce-select:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        .sce-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--sce-transition);
        }

        .sce-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }

        .sce-table-wrap {
            padding: 20px 22px;
        }

        .sce-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .sce-table thead th {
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

        .sce-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .sce-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .sce-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
        }
    </style>
@endsection

@section('main-content')
    @php
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $currentMonth = \Carbon\Carbon::now()->format('F');
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="sce-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="sce-hero-title">
                            <i class="fas fa-wrench mr-2 text-danger"></i> Service Charge Expenses
                        </h3>
                        <p class="sce-hero-sub">
                            Record house maintenance & repair expenses funded from the service charge balance.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.servicecharge.index') }}" class="sce-hero-btn">
                            <i class="fas fa-arrow-left"></i> Back to Service Charge
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Summary Stat Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="sce-stat-card">
                        <div>
                            <div class="sce-stat-label">Total Collected</div>
                            <div class="sce-stat-value text-success">Tk. {{ number_format($totalCollected, 2) }}</div>
                        </div>
                        <div class="sce-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <div class="sce-stat-card">
                        <div>
                            <div class="sce-stat-label">Total Spent</div>
                            <div class="sce-stat-value text-danger">Tk. {{ number_format($totalSpent, 2) }}</div>
                        </div>
                        <div class="sce-stat-icon" style="background: #fef2f2; color: #dc2626;">
                            <i class="fas fa-credit-card"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="sce-stat-card">
                        <div>
                            <div class="sce-stat-label">Available Balance</div>
                            <div class="sce-stat-value text-warning">Tk. {{ number_format($balance, 2) }}</div>
                        </div>
                        <div class="sce-stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Service Expense Form -->
            <div class="sce-panel">
                <div class="sce-panel-head">
                    <h5 class="sce-panel-title">
                        <i class="fas fa-plus-circle text-primary mr-2"></i> Add Service Expense
                    </h5>
                </div>

                <form action="{{ route('admin.servicecharge.expense.store') }}" method="POST" id="form">
                    @csrf
                    <div class="p-4">
                        <div class="row">
                            <div class="form-group col-md-4 mb-3">
                                <label for="expense_type" class="sce-label">
                                    <i class="fas fa-tag text-primary"></i> Expense Type <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control sce-input" id="expense_type" name="expense_type"
                                    placeholder="e.g., House Maintenance, Repair" required autocomplete="off">
                                @if ($errors->has('expense_type'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('expense_type') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label for="amount" class="sce-label">
                                    <i class="fas fa-coins text-success"></i> Amount (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control sce-input" id="amount" name="amount"
                                    placeholder="Enter expense amount" step="0.01" min="0" max="{{ max(0, $balance) }}" required autocomplete="off">
                                <small class="text-muted d-block mt-1">Available Balance: <strong class="text-success">Tk. {{ number_format(max(0, $balance), 2) }}</strong></small>
                                @if ($errors->has('amount'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('amount') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label for="expense_date" class="sce-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Expense Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control sce-input" id="expense_date" name="expense_date"
                                    value="{{ date('Y-m-d') }}" required autocomplete="off">
                                @if ($errors->has('expense_date'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('expense_date') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-4 mb-2">
                                <label for="month" class="sce-label">
                                    <i class="fas fa-calendar-check text-info"></i> Month <span class="text-danger">*</span>
                                </label>
                                <select class="form-control sce-select" id="month" name="month" required autocomplete="off">
                                    <option value="">-- Select Month --</option>
                                    @foreach ($months as $m)
                                        <option value="{{ $m }}" {{ ($month ?? $currentMonth) == $m ? 'selected' : '' }}>
                                            {{ $m }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('month'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('month') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-8 mb-2">
                                <label for="description" class="sce-label">
                                    <i class="fas fa-align-left text-secondary"></i> Description <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control sce-input" id="description" name="description" rows="1"
                                    placeholder="Add description about this expense" autocomplete="off"></textarea>
                                @if ($errors->has('description'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('description') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-light border-top text-right">
                        <button type="submit" id="submitBtn" class="sce-submit-btn">
                            <i class="fas fa-check-circle"></i> Add Expense
                        </button>
                    </div>
                </form>
            </div>

            <!-- Expense History -->
            <div class="sce-panel">
                <div class="sce-panel-head">
                    <h5 class="sce-panel-title">
                        <i class="fas fa-history text-danger mr-2"></i> Expense History
                    </h5>
                    <form method="GET" action="{{ route('admin.servicecharge.expenses') }}" class="form-inline">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark text-white font-weight-bold" style="border-radius: 8px 0 0 8px;">
                                    <i class="fas fa-calendar-alt mr-1"></i> Month
                                </span>
                            </div>
                            <select name="month" class="form-control" style="border-radius: 0 8px 8px 0;" onchange="this.form.submit()">
                                <option value="">All Months</option>
                                @foreach ($months as $m)
                                    <option value="{{ $m }}" {{ ($month ?? '') == $m ? 'selected' : '' }}>
                                        {{ $m }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>

                <div class="sce-table-wrap">
                    <div class="table-responsive">
                        <table id="expenseHistoryTable" class="table sce-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Expense Type</th>
                                    <th>Amount</th>
                                    <th>Expense Date</th>
                                    <th>Month</th>
                                    <th>Description</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td><strong class="text-dark">{{ $expense->expense_type }}</strong></td>
                                        <td class="font-weight-bold text-danger">Tk. {{ number_format($expense->amount, 2) }}</td>
                                        <td>{{ $expense->expense_date ? date('d M Y', strtotime($expense->expense_date)) : 'N/A' }}</td>
                                        <td><span class="badge badge-light border px-2 py-1" style="border-radius: 6px;">{{ $expense->month }}</span></td>
                                        <td class="text-muted">{{ $expense->description ?? '-' }}</td>
                                        <td class="text-center text-nowrap" style="width: 110px;">
                                            <button type="button" class="btn btn-outline-info sce-action-btn edit-expense-btn mr-1"
                                                title="Edit Expense"
                                                data-id="{{ $expense->id }}"
                                                data-type="{{ $expense->expense_type }}"
                                                data-amount="{{ $expense->amount }}"
                                                data-date="{{ $expense->expense_date ? date('Y-m-d', strtotime($expense->expense_date)) : '' }}"
                                                data-month="{{ $expense->month }}"
                                                data-description="{{ $expense->description ?? '' }}">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                            <a href="{{ route('admin.servicecharge.expense.delete', $expense->id) }}"
                                                class="btn btn-outline-danger sce-action-btn" title="Delete Expense"
                                                onclick="return confirm('Are you sure you want to delete this expense?')">
                                                <i class="fa fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Edit Expense Modal -->
    <div class="modal fade" id="editExpenseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit text-info mr-2"></i> Edit Service Expense
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="" method="POST" id="editExpenseForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="edit_expense_type" class="sce-label">
                                    <i class="fas fa-tag text-primary"></i> Expense Type <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control sce-input" id="edit_expense_type" name="expense_type" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="edit_amount" class="sce-label">
                                    <i class="fas fa-coins text-success"></i> Amount (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control sce-input" id="edit_amount" name="amount" step="0.01" min="0" required>
                                <small class="text-muted d-block mt-1">Max Allowed: <strong class="text-success" id="editMaxHint">Tk. 0.00</strong></small>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="edit_expense_date" class="sce-label">
                                    <i class="fas fa-calendar-alt text-warning"></i> Expense Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control sce-input" id="edit_expense_date" name="expense_date" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="edit_month" class="sce-label">
                                    <i class="fas fa-calendar-check text-info"></i> Month <span class="text-danger">*</span>
                                </label>
                                <select class="form-control sce-select" id="edit_month" name="month" required>
                                    @foreach ($months as $m)
                                        <option value="{{ $m }}">{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12 mb-0">
                                <label for="edit_description" class="sce-label">
                                    <i class="fas fa-align-left text-secondary"></i> Description (Optional)
                                </label>
                                <textarea class="form-control sce-input" id="edit_description" name="description" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" style="border-radius: 10px;" data-dismiss="modal">Cancel</button>
                        <button type="submit" id="editSubmitBtn" class="sce-submit-btn">
                            <i class="fas fa-save"></i> Update Expense
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
    <script>
        var availableBalance = {{ max(0, (float) $balance) }};

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmButton: false,
            timer: 3000
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function attachBalanceGuard($input, getMaxFn) {
            $input.data('prev-val', $input.val());
            $input.on('focus', function() {
                $(this).data('prev-val', $(this).val());
            });
            $input.on('input', function() {
                var raw = $(this).val();
                var prevVal = $(this).data('prev-val');
                if (prevVal === undefined) prevVal = '';
                var maxAllowed = getMaxFn();

                if (raw !== '') {
                    var num = parseFloat(raw);
                    if (!isNaN(num) && num > maxAllowed) {
                        Toast.fire({
                            type: 'warning',
                            title: 'Amount cannot exceed available balance (Tk. ' + maxAllowed.toFixed(2) + ').'
                        });
                        $(this).val(prevVal);
                        return;
                    }
                }
                $(this).data('prev-val', raw);
            });
        }

        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#expenseHistoryTable')) {
                $('#expenseHistoryTable').DataTable({
                    responsive: false,
                    autoWidth: false,
                    lengthChange: true,
                    pageLength: 25
                });
            }

            attachBalanceGuard($('#amount'), function() {
                return availableBalance;
            });

            var editMaxAllowed = availableBalance;
            attachBalanceGuard($('#edit_amount'), function() {
                return editMaxAllowed;
            });

            // Open Edit Modal
            $(document).on('click', '.edit-expense-btn', function() {
                var id = $(this).data('id');
                var oldAmount = parseFloat($(this).data('amount')) || 0;
                editMaxAllowed = availableBalance + oldAmount;

                $('#editExpenseForm').attr('action', '{{ url("servicecharge/expense") }}/' + id + '/update');
                $('#edit_expense_type').val($(this).data('type'));
                $('#edit_amount').val(oldAmount).data('prev-val', String(oldAmount)).attr('max', editMaxAllowed);
                $('#editMaxHint').text('Tk. ' + editMaxAllowed.toFixed(2));
                $('#edit_expense_date').val($(this).data('date'));
                $('#edit_month').val($(this).data('month'));
                $('#edit_description').val($(this).data('description'));

                $('#editExpenseModal').modal('show');
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var enteredAmount = parseFloat($('#amount').val()) || 0;
                if (enteredAmount > availableBalance) {
                    Toast.fire({
                        type: 'warning',
                        title: 'Amount cannot exceed available balance (Tk. ' + availableBalance.toFixed(2) + ').'
                    });
                    return;
                }

                var form = $(this);
                var formData = new FormData(this);
                var $btn = $('#submitBtn');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: form.attr('action'),
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function() {
                        Toast.fire({
                            type: 'success',
                            title: 'Expense added successfully.'
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalHtml);
                        var errorMsg = 'Something Error Found, Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        }
                        Toast.fire({
                            type: 'error',
                            title: errorMsg
                        });
                    }
                });
            });

            $('#editExpenseForm').on("submit", function(event) {
                event.preventDefault();
                var enteredAmount = parseFloat($('#edit_amount').val()) || 0;
                if (enteredAmount > editMaxAllowed) {
                    Toast.fire({
                        type: 'warning',
                        title: 'Amount cannot exceed available balance (Tk. ' + editMaxAllowed.toFixed(2) + ').'
                    });
                    return;
                }

                var form = $(this);
                var formData = new FormData(this);
                var $btn = $('#editSubmitBtn');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: form.attr('action'),
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function() {
                        Toast.fire({
                            type: 'success',
                            title: 'Expense updated successfully.'
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalHtml);
                        var errorMsg = 'Something Error Found, Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        }
                        Toast.fire({
                            type: 'error',
                            title: errorMsg
                        });
                    }
                });
            });
        });
    </script>
@endsection
