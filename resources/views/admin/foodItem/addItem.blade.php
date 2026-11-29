@extends('admin.master')

@section('heading', 'Add Food Item')
@section('title', 'Add Food Item | MMS')

@section('custom_css')
    <style>
        :root {
            --fi-radius: 16px;
            --fi-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero Banner */
        .fi-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--fi-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .fi-hero::after {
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

        .fi-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .fi-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .fi-hero-btn {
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
            transition: var(--fi-transition);
        }

        .fi-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        /* Form Panel */
        .fi-panel {
            background: #ffffff;
            border-radius: var(--fi-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .fi-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .fi-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .fi-panel-body {
            padding: 26px 24px;
        }

        .fi-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .fi-input {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--fi-transition);
        }

        textarea.fi-input {
            height: auto;
            min-height: 108px;
            padding: 10px 14px;
        }

        .fi-input:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14) !important;
            outline: none;
        }

        /* File Upload Box */
        .fi-upload-box {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 18px;
            transition: var(--fi-transition);
        }

        .fi-upload-box:hover {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .fi-preview-img {
            width: 76px;
            height: 76px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            display: none;
        }

        .fi-panel-footer {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .fi-submit-btn {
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
            transition: var(--fi-transition);
        }

        .fi-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .fi-cancel-btn {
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
            transition: var(--fi-transition);
        }

        .fi-cancel-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="fi-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="fi-hero-title">
                            <i class="fas fa-utensils mr-2 text-success"></i> Add Food Item
                        </h3>
                        <p class="fi-hero-sub">
                            Create a new bazar or food item to track daily mess expenses accurately.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.view.foodItem') }}" class="fi-hero-btn">
                            <i class="fas fa-list"></i> All Items
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="fi-panel">
                <div class="fi-panel-head">
                    <h5 class="fi-panel-title">
                        <i class="fas fa-plus-circle text-success"></i> Item Information
                    </h5>
                    <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                        Food Catalog
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="form">
                    @csrf
                    <div class="fi-panel-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-4">
                                <label for="item_name" class="fi-label">
                                    <i class="fas fa-tag text-primary"></i> Item Name <span class="text-danger">*</span>
                                </label>
                                <input class="form-control fi-input" type="text" id="item_name" name="item_name"
                                    placeholder="e.g. Rice, Chicken, Onion" value="{{ old('item_name') }}" required>
                                @if ($errors->has('item_name'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('item_name') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label for="item_photo" class="fi-label">
                                    <i class="fas fa-camera text-success"></i> Item Photo <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <div class="fi-upload-box d-flex align-items-center justify-content-between">
                                    <div class="flex-grow-1 pr-3">
                                        <input class="form-control-file" type="file" id="item_photo" name="item_photo" accept="image/*">
                                        <small class="text-muted d-block mt-1">JPG, PNG, GIF up to 2MB</small>
                                    </div>
                                    <img id="itemPhotoPreview" class="fi-preview-img" src="#" alt="Preview">
                                </div>
                                @if ($errors->has('item_photo'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('item_photo') }}</small>
                                @endif
                            </div>

                            <div class="form-group col-12 mb-2">
                                <label for="item_description" class="fi-label">
                                    <i class="fas fa-align-left text-info"></i> Item Description <span class="text-muted font-weight-normal">(Optional)</span>
                                </label>
                                <textarea rows="3" class="form-control fi-input" id="item_description" name="item_description"
                                    placeholder="Enter notes, quality details, or unit information...">{{ old('item_description') }}</textarea>
                                @if ($errors->has('item_description'))
                                    <small class="text-danger font-weight-bold d-block mt-1">{{ $errors->first('item_description') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="fi-panel-footer">
                        <a href="{{ route('admin.view.foodItem') }}" class="fi-cancel-btn">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" id="submit" name="submit" class="fi-submit-btn">
                            <i class="fas fa-check-circle"></i> Save Item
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
            // Live photo preview
            $('#item_photo').on('change', function() {
                var input = this;
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#itemPhotoPreview').attr('src', e.target.result).show();
                    };
                    reader.readAsDataURL(input.files[0]);
                } else {
                    $('#itemPhotoPreview').hide().attr('src', '#');
                }
            });

            $('#form').on("submit", function(event) {
                event.preventDefault();
                var formData = new FormData(this);
                var $btn = $('#submit');
                var originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: "{{ route('store.foodItem') }}",
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    method: "POST",
                    success: function(response) {
                        $btn.prop('disabled', false).html(originalHtml);
                        if (response && response.success === false) {
                            Toast.fire({
                                type: 'error',
                                title: response.message || 'Failed to save item.'
                            });
                            return;
                        }
                        $("#form")[0].reset();
                        $('#itemPhotoPreview').hide().attr('src', '#');

                        Toast.fire({
                            type: 'success',
                            title: 'Item successfully saved.'
                        });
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
