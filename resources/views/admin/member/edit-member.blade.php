@extends('admin.master')

@section('heading', 'Edit Member')
@section('title', 'Edit Member | MMS')

@section('custom_css')
    <style>
        :root {
            --em-radius: 16px;
            --em-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .em-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--em-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .em-hero::after {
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

        .em-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .em-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .em-hero-btn {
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
            transition: var(--em-transition);
        }

        .em-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Form Panel */
        .em-panel {
            background: #ffffff;
            border-radius: var(--em-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .em-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .em-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .em-panel-body {
            padding: 26px 24px;
        }

        .em-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .em-input {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--em-transition);
        }

        .em-input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
            outline: none;
        }

        /* File Upload Box */
        .em-upload-box {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 16px;
            transition: var(--em-transition);
        }

        .em-upload-box:hover {
            border-color: #6366f1;
            background: #eef2ff;
        }

        .em-preview-img {
            width: 68px;
            height: 68px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            flex-shrink: 0;
        }

        .em-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .em-submit-btn {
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
            transition: var(--em-transition);
        }

        .em-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .em-cancel-btn {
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
            transition: var(--em-transition);
        }

        .em-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    @php
        $defaultAvatar = asset('assets/admin/dist/img/avatar5.png');
        $photoSrc = (!empty($members->photo) && $members->photo !== 'null')
            ? asset('uploads/members/profile/' . $members->photo)
            : $defaultAvatar;
        $hasNid = !empty($members->nid_photo) && $members->nid_photo !== 'null';
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="em-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="em-hero-title">
                            <i class="fas fa-user-edit mr-2 text-info"></i> Edit Member Profile
                        </h3>
                        <p class="em-hero-sub">
                            Update personal information, contact details, and verification documents for
                            <strong class="text-white">{{ $members->full_name }}</strong>.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.view-member') }}" class="em-hero-btn">
                            <i class="fas fa-users"></i> All Members
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="em-panel">
                <div class="em-panel-head">
                    <h5 class="em-panel-title">
                        <i class="fas fa-id-card text-primary"></i> Member Information
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        Member #{{ $members->id }}
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form">
                    @csrf
                    <input type="hidden" value="{{ $members->id }}" id="memberID" name="memberID">

                    <div class="em-panel-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-4">
                                <label for="full_name" class="em-label">
                                    <i class="fas fa-user text-primary"></i> Full Name <span class="text-danger">*</span>
                                </label>
                                <input class="form-control em-input" type="text" id="full_name" name="full_name"
                                    value="{{ old('full_name', $members->full_name) }}" placeholder="Enter full name" required>
                                @if ($errors->has('full_name'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('full_name') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label for="phone_no" class="em-label">
                                    <i class="fas fa-phone-alt text-success"></i> Phone No <span class="text-danger">*</span>
                                </label>
                                <input class="form-control em-input" type="text" id="phone_no" name="phone_no"
                                    value="{{ old('phone_no', '0' . $members->phone_no) }}" placeholder="01XXXXXXXXX" required>
                                @if ($errors->has('phone_no'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('phone_no') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label for="address" class="em-label">
                                    <i class="fas fa-map-marker-alt text-danger"></i> Permanent Address
                                </label>
                                <input class="form-control em-input" type="text" id="address" name="address"
                                    value="{{ old('address', $members->address) }}" placeholder="Enter permanent address">
                                @if ($errors->has('address'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('address') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label for="email" class="em-label">
                                    <i class="fas fa-envelope text-info"></i> Email <span class="text-danger">*</span>
                                </label>
                                <input class="form-control em-input" type="email" id="email" name="email"
                                    value="{{ old('email', $members->email) }}" placeholder="member@example.com" required>
                                @if ($errors->has('email'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('email') }}</small>
                                @endif
                            </div>

                            <!-- Profile Photo -->
                            <div class="form-group col-md-6 mb-2">
                                <label for="photo" class="em-label">
                                    <i class="fas fa-camera text-primary"></i> Profile Photo <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <div class="em-upload-box d-flex align-items-center justify-content-between">
                                    <div class="flex-grow-1 pr-3">
                                        <input class="form-control-file" type="file" id="photo" name="photo" accept="image/*">
                                        <small class="text-muted d-block mt-1">Leave empty to keep current photo</small>
                                    </div>
                                    <img id="photoPreview" class="em-preview-img"
                                        src="{{ $photoSrc }}"
                                        onerror="this.onerror=null;this.src='{{ $defaultAvatar }}'"
                                        alt="Profile Photo">
                                </div>
                                @if ($errors->has('photo'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('photo') }}</small>
                                @endif
                            </div>

                            <!-- NID Photo -->
                            <div class="form-group col-md-6 mb-2">
                                <label for="nid_photo" class="em-label">
                                    <i class="fas fa-id-badge text-warning"></i> NID Photo <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <div class="em-upload-box d-flex align-items-center justify-content-between">
                                    <div class="flex-grow-1 pr-3">
                                        <input class="form-control-file" type="file" id="nid_photo" name="nid_photo" accept="image/*">
                                        <small class="text-muted d-block mt-1">Leave empty to keep current NID</small>
                                    </div>
                                    @if ($hasNid)
                                        <img id="nidPreview" class="em-preview-img"
                                            src="{{ asset('uploads/members/nid/' . $members->nid_photo) }}"
                                            onerror="this.onerror=null;this.style.display='none';document.getElementById('nidPlaceholder').style.display='inline-flex';"
                                            alt="NID Photo">
                                        <span id="nidPlaceholder" class="em-preview-img align-items-center justify-content-center bg-white text-muted" style="display: none;">
                                            <i class="fas fa-id-card fa-lg"></i>
                                        </span>
                                    @else
                                        <img id="nidPreview" class="em-preview-img" src="#" style="display: none;" alt="NID Preview">
                                        <span id="nidPlaceholder" class="em-preview-img d-inline-flex align-items-center justify-content-center bg-white text-muted">
                                            <i class="fas fa-id-card fa-lg"></i>
                                        </span>
                                    @endif
                                </div>
                                @if ($errors->has('nid_photo'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('nid_photo') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="em-panel-footer">
                        <a href="{{ route('admin.view-member') }}" class="em-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submit" name="submit" class="em-submit-btn">
                            <i class="fas fa-save"></i> Update Member
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        var base_url = window.location.origin;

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
            // Live image previews
            $('#photo').on('change', function() {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#photoPreview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            $('#nid_photo').on('change', function() {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#nidPlaceholder').hide();
                        $('#nidPreview').attr('src', e.target.result).show();
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var form = new FormData(this);
                var my_url = "{{ route('update.member') }}";
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: my_url,
                    data: form,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (response === "success") {
                            Toast.fire({
                                type: 'success',
                                title: 'Member information successfully updated.'
                            });
                        } else {
                            Toast.fire({
                                type: 'error',
                                title: 'Something Error Found, Please try again.'
                            });
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalHtml);
                        var errorMsg = 'Something Error Found, Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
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
