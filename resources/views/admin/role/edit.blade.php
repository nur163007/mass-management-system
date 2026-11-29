@extends('admin.master')

@section('heading', 'Edit Role')
@section('title', 'Edit Role | MMS')

@section('custom_css')
    <style>
        :root {
            --rl-radius: 16px;
            --rl-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rl-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--rl-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .rl-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .rl-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .rl-hero-btn {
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
            transition: var(--rl-transition);
        }

        .rl-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .rl-panel {
            background: #ffffff;
            border-radius: var(--rl-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .rl-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .rl-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .rl-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .rl-input,
        .rl-select {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: var(--rl-transition);
        }

        textarea.rl-input {
            height: auto;
            min-height: 96px;
            padding: 10px 14px;
        }

        .rl-input:focus,
        .rl-select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
            outline: none;
        }

        .rl-submit-btn {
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
            transition: var(--rl-transition);
        }

        .rl-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }
    </style>
@endsection

@section('main-content')
    <section class="content">
        <div class="container-fluid">

            <div class="rl-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="rl-hero-title">
                            <i class="fas fa-edit mr-2 text-info"></i> Edit Role: {{ $role->name }}
                        </h3>
                        <p class="rl-hero-sub">
                            Update role name, description, and active status.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.role.index') }}" class="rl-hero-btn">
                            <i class="fas fa-arrow-left"></i> All Roles
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="row justify-content-center">
                <div class="col-lg-8 col-12">
                    <div class="rl-panel">
                        <div class="rl-panel-head">
                            <h5 class="rl-panel-title">
                                <i class="fas fa-user-shield text-primary mr-2"></i> Role Details
                            </h5>
                        </div>

                        <form action="{{ route('admin.role.update', $role->id) }}" method="POST">
                            @csrf
                            <div class="p-4">
                                <div class="form-group mb-3">
                                    <label for="name" class="rl-label">
                                        <i class="fas fa-tag text-primary"></i> Role Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control rl-input" id="name" name="name"
                                        value="{{ old('name', $role->name) }}" required>
                                    @error('name')
                                        <small class="text-danger font-weight-bold d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="slug" class="rl-label">
                                        <i class="fas fa-link text-info"></i> Slug
                                    </label>
                                    <input type="text" class="form-control rl-input {{ in_array($role->id, [1, 2, 3]) ? 'bg-light' : '' }}"
                                        id="slug" name="slug" value="{{ old('slug', $role->slug) }}"
                                        {{ in_array($role->id, [1, 2, 3]) ? 'readonly' : '' }}>
                                    @if (in_array($role->id, [1, 2, 3]))
                                        <small class="text-muted d-block mt-1">Slug cannot be changed for core system roles.</small>
                                    @endif
                                    @error('slug')
                                        <small class="text-danger font-weight-bold d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description" class="rl-label">
                                        <i class="fas fa-align-left text-secondary"></i> Description
                                    </label>
                                    <textarea class="form-control rl-input" id="description" name="description" rows="3">{{ old('description', $role->description) }}</textarea>
                                    @error('description')
                                        <small class="text-danger font-weight-bold d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <label for="status" class="rl-label">
                                        <i class="fas fa-toggle-on text-success"></i> Status <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control rl-select" id="status" name="status" required>
                                        <option value="1" {{ old('status', $role->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $role->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="px-4 py-3 bg-light border-top text-right">
                                <a href="{{ route('admin.role.index') }}" class="btn btn-outline-secondary mr-2" style="border-radius: 10px;">Cancel</a>
                                <button type="submit" class="rl-submit-btn"><i class="fas fa-save"></i> Update Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
