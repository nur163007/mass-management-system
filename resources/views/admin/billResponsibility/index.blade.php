@extends('admin.master')

@section('heading', 'Bill Type Responsibilities')
@section('title', 'Bill Responsibilities | MMS')

@section('custom_css')
    <style>
        :root {
            --br-radius: 16px;
            --br-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .br-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--br-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .br-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.28) 0%, rgba(99, 102, 241, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .br-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .br-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .br-hero-btn {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: var(--br-transition);
        }

        .br-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .br-panel {
            background: #ffffff;
            border-radius: var(--br-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .br-panel-head {
            padding: 16px 22px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .br-panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .br-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .br-input,
        .br-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--br-transition);
        }

        .br-input:focus,
        .br-select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
            outline: none;
        }

        .br-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--br-transition);
        }

        .br-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }

        .br-table-wrap {
            padding: 20px 22px;
        }

        .br-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .br-table thead th {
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

        .br-table tbody td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 0.89rem;
            color: #1e293b;
        }

        .br-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .br-action-btn {
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 12px;
            transition: var(--br-transition);
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="br-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="br-hero-title">
                            <i class="fas fa-user-shield mr-2 text-info"></i> Bill Type Responsibilities
                        </h3>
                        <p class="br-hero-sub">
                            Assign which member is responsible for managing and collecting each monthly utility bill.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.bill.index') }}" class="br-hero-btn">
                            <i class="fas fa-file-invoice-dollar"></i> View Bills
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <!-- Assign Form Panel -->
            <div class="br-panel">
                <div class="br-panel-head">
                    <h5 class="br-panel-title">
                        <i class="fas fa-plus-circle text-success mr-2"></i> Assign Bill Responsibility
                    </h5>
                </div>
                <form action="{{ route('admin.billResponsibility.store') }}" method="POST">
                    @csrf
                    <div class="p-4">
                        <div class="row">
                            <div class="form-group col-md-6 mb-3 mb-md-0">
                                <label for="bill_type" class="br-label">
                                    <i class="fas fa-file-invoice text-primary"></i> Bill Type <span class="text-danger">*</span>
                                </label>
                                <select class="form-control br-select" id="bill_type" name="bill_type" required>
                                    <option value="">-- Select Bill Type --</option>
                                    @foreach ($billTypes as $key => $label)
                                        @php $existing = $responsibilities->where('bill_type', $key)->first(); @endphp
                                        @if (!$existing)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @if ($errors->has('bill_type'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('bill_type') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-0">
                                <label for="member_id" class="br-label">
                                    <i class="fas fa-user-check text-info"></i> Responsible Member <span class="text-danger">*</span>
                                </label>
                                <select class="form-control br-select" id="member_id" name="member_id" required>
                                    <option value="">-- Select Member --</option>
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}">
                                            {{ $member->full_name }} @if ($member->role_id == 2) (Manager) @endif
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('member_id'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('member_id') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-light border-top text-right">
                        <button type="submit" class="br-submit-btn">
                            <i class="fas fa-save"></i> Assign Responsibility
                        </button>
                    </div>
                </form>
            </div>

            <!-- Responsibilities Table Panel -->
            <div class="br-panel">
                <div class="br-panel-head">
                    <h5 class="br-panel-title">
                        <i class="fas fa-list text-primary mr-2"></i> Assigned Responsibilities
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        {{ count($responsibilities) }} Records
                    </span>
                </div>

                <div class="br-table-wrap">
                    <div class="table-responsive">
                        <table id="all-category" class="table br-table">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Bill Type</th>
                                    <th>Responsible Member</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($responsibilities as $responsibility)
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td>
                                            <strong class="text-dark">{{ $billTypes[$responsibility->bill_type] ?? $responsibility->bill_type }}</strong>
                                        </td>
                                        <td>
                                            <strong class="text-dark">{{ $responsibility->member->full_name }}</strong>
                                            @if ($responsibility->member->role_id == 2)
                                                <span class="badge badge-warning ml-1 px-2 py-1" style="border-radius: 6px;">Manager</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap" style="width: 200px;">
                                            <button type="button" class="btn btn-outline-warning br-action-btn edit-responsibility mr-1"
                                                data-id="{{ $responsibility->id }}"
                                                data-member-id="{{ $responsibility->member_id }}"
                                                data-bill-type="{{ $responsibility->bill_type }}">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </button>
                                            <a href="{{ route('admin.billResponsibility.destroy', $responsibility->id) }}"
                                                class="btn btn-outline-danger br-action-btn"
                                                onclick="return confirm('Are you sure you want to remove this responsibility?')">
                                                <i class="fas fa-trash mr-1"></i> Remove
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

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit text-warning mr-2"></i> Edit Bill Responsibility
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="" method="POST" id="editForm">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="modal-body p-4">
                        <div class="form-group">
                            <label for="edit_bill_type" class="br-label">Bill Type</label>
                            <input type="text" class="form-control br-input bg-light" id="edit_bill_type" readonly>
                        </div>
                        <div class="form-group mb-0">
                            <label for="edit_member_id" class="br-label">Responsible Member <span class="text-danger">*</span></label>
                            <select class="form-control br-select" id="edit_member_id" name="member_id" required>
                                <option value="">-- Select Member --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}">
                                        {{ $member->full_name }} @if ($member->role_id == 2) (Manager) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" style="border-radius: 8px;" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="br-submit-btn">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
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

            $(document).on('click', '.edit-responsibility', function() {
                var id = $(this).data('id');
                var memberId = $(this).data('member-id');

                $('#editForm').attr('action', '{{ url("bill-responsibility") }}/' + id);
                $('#edit_bill_type').val($(this).closest('tr').find('td:eq(1)').text().trim());
                $('#edit_member_id').val(memberId);
                $('#editModal').modal('show');
            });
        });
    </script>
@endsection
