@extends('admin.master')

@section('heading', 'Add Bill')
@section('title', 'Add Bill | MMS')

@section('custom_css')
    <style>
        :root {
            --bc-radius: 16px;
            --bc-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .bc-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--bc-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .bc-hero::after {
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

        .bc-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .bc-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .bc-hero-btn {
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
            transition: var(--bc-transition);
        }

        .bc-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .bc-panel {
            background: #ffffff;
            border-radius: var(--bc-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .bc-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bc-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .bc-panel-body {
            padding: 26px 24px;
        }

        .bc-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .bc-input,
        .bc-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--bc-transition);
        }

        textarea.bc-input {
            height: auto;
            min-height: 96px;
            padding: 10px 14px;
        }

        .bc-input:focus,
        .bc-select:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        .bc-members-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            max-height: 290px;
            overflow-y: auto;
        }

        .bc-member-item {
            padding: 6px 10px;
            border-radius: 8px;
            transition: background 0.15s;
        }

        .bc-member-item:hover {
            background: #eef2ff;
        }

        .bc-calc-alert {
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 14px 18px;
            color: #065f46;
        }

        .bc-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .bc-submit-btn {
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
            transition: var(--bc-transition);
        }

        .bc-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .bc-cancel-btn {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--bc-transition);
        }

        .bc-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <div class="bc-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="bc-hero-title">
                            <i class="fas fa-plus-circle mr-2 text-success"></i> Add Utility Bill
                        </h3>
                        <p class="bc-hero-sub">
                            Create a monthly utility bill, select applicable members, and automatically calculate per-person shares.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.bill.index') }}" class="bc-hero-btn">
                            <i class="fas fa-list"></i> All Bills
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="bc-panel">
                <div class="bc-panel-head">
                    <h5 class="bc-panel-title">
                        <i class="fas fa-file-invoice-dollar text-success"></i> Bill Details & Distribution
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        New Utility Bill
                    </span>
                </div>

                <form action="{{ route('admin.bill.store') }}" method="POST" id="form">
                    @csrf
                    <div class="bc-panel-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-4">
                                <label for="bill_type" class="bc-label">
                                    <i class="fas fa-tag text-primary"></i> Bill Type <span class="text-danger">*</span>
                                </label>
                                <select class="form-control bc-select" id="bill_type" name="bill_type" required autocomplete="off">
                                    <option value="">-- Select Bill Type --</option>
                                    <option value="water">Water Bill</option>
                                    <option value="internet">Internet Bill</option>
                                    <option value="electricity">Electricity Bill</option>
                                    <option value="gas">Gas Bill</option>
                                    <option value="bua_moyla">Bua & Moyla Bill</option>
                                </select>
                                @if ($errors->has('bill_type'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('bill_type') }}</small>
                                @endif
                            </div>

                            <!-- Gas Bill Fields -->
                            <div class="form-group col-md-6 mb-4" id="gas_cylinder_count_field" style="display: none;">
                                <label for="cylinder_count" class="bc-label">
                                    <i class="fas fa-burn text-danger"></i> Number of Cylinders
                                </label>
                                <input type="number" class="form-control bc-input" id="cylinder_count" name="cylinder_count"
                                    placeholder="Enter number of cylinders" value="1" step="1" min="1" autocomplete="off">
                                @if ($errors->has('cylinder_count'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('cylinder_count') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4" id="gas_cylinder_cost_field" style="display: none;">
                                <label for="cylinder_cost" class="bc-label">
                                    <i class="fas fa-coins text-warning"></i> Cylinder Cost (Tk.)
                                </label>
                                <input type="number" class="form-control bc-input" id="cylinder_cost" name="cylinder_cost"
                                    placeholder="Enter cost per cylinder" value="1500" step="0.01" min="0" autocomplete="off">
                                @if ($errors->has('cylinder_cost'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('cylinder_cost') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4" id="total_amount_field">
                                <label for="total_amount" class="bc-label">
                                    <i class="fas fa-money-bill-wave text-success"></i> Total Amount (Tk.) <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control bc-input" id="total_amount" name="total_amount"
                                    placeholder="Enter total bill amount" step="0.01" min="0" required autocomplete="off">
                                @if ($errors->has('total_amount'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('total_amount') }}</small>
                                @endif
                            </div>

                            <div class="col-12 mb-3" id="total_amount_hint"></div>

                            <div class="form-group col-md-12 mb-4" id="extra_gas_users_field" style="display: none;">
                                <label class="bc-label">
                                    <i class="fas fa-fire text-danger"></i> Members Using Extra Gas (Pay 100tk extra)
                                </label>
                                <select class="form-control select2bs4" id="extra_gas_users" name="extra_gas_users[]" multiple autocomplete="off">
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" data-member-id="{{ $member->id }}">
                                            {{ $member->full_name }}
                                            @if ($member->role_id == 2) (Manager) @endif
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('extra_gas_users'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('extra_gas_users') }}</small>
                                @endif
                                <small class="text-muted d-block mt-1">Select members from applicable members who use extra gas and will pay 100tk extra.</small>
                            </div>

                            <div class="form-group col-md-12 mb-4">
                                <label class="bc-label">
                                    <i class="fas fa-users text-info"></i> Applicable Members <span class="text-danger">*</span>
                                </label>
                                <div class="bc-members-box">
                                    <div class="form-check mb-2 pb-2 border-bottom">
                                        <input class="form-check-input" type="checkbox" id="select_all_members">
                                        <label class="form-check-label font-weight-bold text-primary" for="select_all_members">
                                            Select All Members
                                        </label>
                                    </div>
                                    <div class="row">
                                        @foreach ($members as $member)
                                            <div class="col-md-4 col-sm-6">
                                                <div class="form-check bc-member-item">
                                                    <input class="form-check-input applicable_member_checkbox" type="checkbox"
                                                        name="applicable_member_ids[]" value="{{ $member->id }}" id="member_{{ $member->id }}">
                                                    <label class="form-check-label" for="member_{{ $member->id }}">
                                                        {{ $member->full_name }}
                                                        @if ($member->role_id == 2)
                                                            <span class="badge badge-info ml-1">Manager</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @if ($errors->has('applicable_member_ids'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('applicable_member_ids') }}</small>
                                @endif
                                <small class="text-muted d-block mt-1">Select members who will share this bill.</small>

                                <div id="per_person_calculation" class="mt-3" style="display: none;">
                                    <div class="bc-calc-alert">
                                        <strong style="font-size: 1rem;">
                                            <i class="fas fa-calculator mr-1"></i> Per Person Amount: <span id="calculated_per_person">Tk. 0.00</span>
                                        </strong>
                                        <div class="small mt-1">
                                            Total Amount: <span id="display_total_amount">Tk. 0.00</span> / <span id="selected_member_count">0</span> members
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-md-12 mb-2">
                                <label for="notes" class="bc-label">
                                    <i class="fas fa-sticky-note text-secondary"></i> Notes <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control bc-input" id="notes" name="notes" rows="3"
                                    placeholder="Add any notes about this bill" autocomplete="off"></textarea>
                                @if ($errors->has('notes'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('notes') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bc-panel-footer">
                        <a href="{{ route('admin.bill.index') }}" class="bc-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submitBtn" class="bc-submit-btn">
                            <i class="fas fa-check-circle"></i> Add Bill
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection

@section('custom_js')
    <script>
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

        $(document).ready(function() {
            $('.select2bs4').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            $('#bill_type').on('change', function() {
                var billType = $(this).val();

                if (billType === 'gas') {
                    $('#gas_cylinder_count_field').show();
                    $('#gas_cylinder_cost_field').show();
                    $('#extra_gas_users_field').show();

                    $('#total_amount_field').hide();
                    $('#total_amount').removeAttr('required');

                    $('#cylinder_count').attr('required', 'required');
                    $('#cylinder_cost').attr('required', 'required');

                    updateGasTotal();
                } else {
                    $('#gas_cylinder_count_field').hide();
                    $('#gas_cylinder_cost_field').hide();
                    $('#extra_gas_users_field').hide();

                    $('#total_amount_field').show();
                    $('#total_amount').attr('required', 'required');

                    $('#cylinder_count').removeAttr('required');
                    $('#cylinder_cost').removeAttr('required');

                    $('#total_amount_hint').html('');
                }
            });

            $('#cylinder_count, #cylinder_cost').on('input', function() {
                if ($('#bill_type').val() === 'gas') {
                    updateGasTotal();
                }
            });

            function updateGasTotal() {
                var cylinderCount = parseFloat($('#cylinder_count').val()) || 1;
                var cylinderCost = parseFloat($('#cylinder_cost').val()) || 1500;
                var total = cylinderCount * cylinderCost;

                var selectedMembers = $('.applicable_member_checkbox:checked').length;
                var extraUsersSelected = $('#extra_gas_users').val() || [];
                var extraUsersCount = extraUsersSelected.length;
                var memberCount = selectedMembers > 0 ? selectedMembers : 0;

                var extraAmount = extraUsersCount * 100;
                var remainingAmount = extraUsersCount > 0 ? (total - extraAmount) : total;

                var perPersonBase = 0;
                if (memberCount > 0) {
                    perPersonBase = remainingAmount / memberCount;
                } else if (extraUsersCount > 0) {
                    perPersonBase = remainingAmount / extraUsersCount;
                }

                var perPersonWithExtra = perPersonBase + 100;
                var normalUsersCount = Math.max(0, memberCount - extraUsersCount);
                var normalUsersTotal = normalUsersCount * perPersonBase;
                var extraUsersTotal = extraUsersCount * perPersonWithExtra;

                var warningMsg = '';
                if (memberCount === 0) {
                    warningMsg = '<div class="alert alert-warning p-2 mb-2"><i class="fas fa-exclamation-triangle"></i> <strong>Please select applicable members!</strong> Calculation will update when you select applicable members.</div>';
                }

                var calculationHtml = '<div class="alert alert-info p-3 mb-0" style="border-radius: 12px;">' +
                    '<strong>Total Bill Amount: Tk. ' + total.toFixed(2) + '</strong><br>' +
                    '<strong>Applicable Members Selected:</strong> ' + (memberCount > 0 ? memberCount : '0') + ' person(s)<br>';

                if (extraUsersCount > 0) {
                    calculationHtml += '<strong>Extra Gas Users:</strong> ' + extraUsersCount + ' × Tk. 100 = <span class="text-danger">Tk. ' + extraAmount.toFixed(2) + '</span><br>' +
                        '<strong>Remaining Amount:</strong> Tk. ' + remainingAmount.toFixed(2) + '<br>';

                    if (memberCount > 0) {
                        calculationHtml += '<strong>Base Per Person:</strong> <span class="text-success font-weight-bold">Tk. ' + perPersonBase.toFixed(2) + '</span><br>' +
                            '<strong>Normal Users (' + normalUsersCount + '):</strong> Tk. ' + perPersonBase.toFixed(2) + ' each (Total: Tk. ' + normalUsersTotal.toFixed(2) + ')<br>' +
                            '<strong>Extra Users (' + extraUsersCount + '):</strong> Tk. ' + perPersonWithExtra.toFixed(2) + ' each (Total: Tk. ' + extraUsersTotal.toFixed(2) + ')';
                    }
                } else if (memberCount > 0) {
                    calculationHtml += '<strong>Division:</strong> Tk. ' + total.toFixed(2) + ' ÷ ' + memberCount + ' members = <span class="text-success font-weight-bold">Tk. ' + perPersonBase.toFixed(2) + '</span> per person';
                }

                calculationHtml += '</div>';
                $('#total_amount_hint').html(warningMsg + calculationHtml);
                updatePerPersonCalculation();
            }

            $('#extra_gas_users').on('change', function() {
                updateExtraGasUsersDropdown();
                if ($('#bill_type').val() === 'gas') {
                    updateGasTotal();
                }
                updatePerPersonCalculation();
            });

            $('#select_all_members').on('change', function() {
                $('.applicable_member_checkbox').prop('checked', $(this).is(':checked'));
                updatePerPersonCalculation();
                updateExtraGasUsersDropdown();
            });

            $('.applicable_member_checkbox').on('change', function() {
                updateExtraGasUsersDropdown();
                if ($('#bill_type').val() === 'gas') {
                    updateGasTotal();
                }
                updatePerPersonCalculation();

                if (!$(this).is(':checked')) {
                    $('#select_all_members').prop('checked', false);
                } else {
                    var totalCheckboxes = $('.applicable_member_checkbox').length;
                    var checkedCheckboxes = $('.applicable_member_checkbox:checked').length;
                    if (totalCheckboxes === checkedCheckboxes) {
                        $('#select_all_members').prop('checked', true);
                    }
                }
            });

            function updateExtraGasUsersDropdown() {
                if ($('#bill_type').val() !== 'gas') {
                    return;
                }
                var selectedApplicableMemberIds = [];
                $('.applicable_member_checkbox:checked').each(function() {
                    selectedApplicableMemberIds.push($(this).val());
                });

                var currentSelected = $('#extra_gas_users').val() || [];
                var validSelected = [];

                if (selectedApplicableMemberIds.length > 0) {
                    currentSelected.forEach(function(memberId) {
                        if (selectedApplicableMemberIds.includes(memberId)) {
                            validSelected.push(memberId);
                        }
                    });
                } else {
                    validSelected = currentSelected;
                }

                if (validSelected.length !== currentSelected.length) {
                    $('#extra_gas_users').val(validSelected).trigger('change');
                }
                if ($('#bill_type').val() === 'gas') {
                    updateGasTotal();
                }
                updatePerPersonCalculation();
            }

            $('#total_amount, #cylinder_count, #cylinder_cost').on('input', function() {
                updatePerPersonCalculation();
            });

            function updatePerPersonCalculation() {
                var selectedMembers = $('.applicable_member_checkbox:checked').length;
                var totalAmount = 0;
                var perPerson = 0;

                if ($('#bill_type').val() === 'gas') {
                    var cylinderCount = parseFloat($('#cylinder_count').val()) || 1;
                    var cylinderCost = parseFloat($('#cylinder_cost').val()) || 1500;
                    totalAmount = cylinderCount * cylinderCost;
                    var extraUsersCount = ($('#extra_gas_users').val() || []).length;
                    var extraAmount = extraUsersCount * 100;
                    var remainingAmount = extraUsersCount > 0 ? (totalAmount - extraAmount) : totalAmount;

                    if (selectedMembers > 0) {
                        perPerson = remainingAmount / selectedMembers;
                    }

                    if (selectedMembers > 0 && totalAmount > 0) {
                        if (extraUsersCount > 0) {
                            $('#calculated_per_person').text('Tk. ' + perPerson.toFixed(2) + ' (base)');
                            $('#display_total_amount').html('Tk. ' + totalAmount.toFixed(2) + ' - Tk. ' + extraAmount.toFixed(2) + ' (extra) = Tk. ' + remainingAmount.toFixed(2));
                        } else {
                            $('#calculated_per_person').text('Tk. ' + perPerson.toFixed(2));
                            $('#display_total_amount').text('Tk. ' + totalAmount.toFixed(2));
                        }
                        $('#selected_member_count').text(selectedMembers);
                        $('#per_person_calculation').show();
                    } else {
                        $('#per_person_calculation').hide();
                    }
                } else {
                    totalAmount = parseFloat($('#total_amount').val()) || 0;
                    if (selectedMembers > 0 && totalAmount > 0) {
                        perPerson = totalAmount / selectedMembers;
                        $('#calculated_per_person').text('Tk. ' + perPerson.toFixed(2));
                        $('#display_total_amount').text('Tk. ' + totalAmount.toFixed(2));
                        $('#selected_member_count').text(selectedMembers);
                        $('#per_person_calculation').show();
                    } else {
                        $('#per_person_calculation').hide();
                    }
                }
            }

            $('#form').on("submit", function(event) {
                var billType = $('#bill_type').val();
                if (billType === 'gas') {
                    var cylinderCount = parseFloat($('#cylinder_count').val()) || 1;
                    var cylinderCost = parseFloat($('#cylinder_cost').val()) || 1500;
                    $('#total_amount').val(cylinderCount * cylinderCost);
                }

                event.preventDefault();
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
                            title: 'Bill added successfully.'
                        });
                        setTimeout(function() {
                            window.location.href = '{{ route("admin.bill.index") }}';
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
