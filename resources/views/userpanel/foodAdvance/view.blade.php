@extends('admin.master')

@section('heading', 'Food Advance Details')
@section('title', 'Food Advance Details | MMS')

@section('custom_css')
    <style>
        :root {
            --fav-radius: 16px;
            --fav-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fav-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--fav-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .fav-hero::after {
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

        .fav-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .fav-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .fav-hero-btn {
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
            transition: var(--fav-transition);
        }

        .fav-hero-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .fav-hero-btn-edit {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            transition: var(--fav-transition);
        }

        .fav-hero-btn-edit:hover {
            color: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .fav-panel {
            background: #ffffff;
            border-radius: var(--fav-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .fav-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .fav-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .fav-amount-banner {
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .fav-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.94rem;
            gap: 12px;
        }

        .fav-info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .member-avatar-box {
            width: 112px;
            height: 112px;
            border-radius: 16px;
            overflow: hidden;
            border: 3px solid #e2e8f0;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .member-avatar-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info-grid-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            height: 100%;
        }

        .info-grid-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }

        .info-grid-value {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
        }
    </style>
@endsection

@section('main-content')
    @php
        $isPending = $advance->status == 0;
    @endphp

    <section class="content">
        <div class="container-fluid">

            <!-- Hero Header -->
            <div class="fav-hero">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h3 class="fav-hero-title">
                            <i class="fas fa-receipt mr-2 text-success"></i> Food Advance Details
                        </h3>
                        <p class="fav-hero-sub">
                            Deposit summary and verification status for <strong class="text-white">{{ $advance->full_name }}</strong>.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        @if ($isPending)
                            <a href="{{ route('user.foodAdvance.edit', $advance->id) }}" class="fav-hero-btn-edit">
                                <i class="fas fa-pencil-alt"></i> Edit Advance
                            </a>
                        @endif
                        <a href="{{ route('user.foodAdvance.index') }}" class="fav-hero-btn">
                            <i class="fas fa-list"></i> Food Advance List
                        </a>
                    </div>
                </div>
            </div>

            @include('admin.includes.message')

            <div class="row justify-content-center">
                <div class="col-lg-8 col-12">
                    <div class="fav-panel">
                        <div class="fav-panel-head">
                            <h5 class="fav-panel-title">
                                <i class="fas fa-wallet text-success mr-2"></i> Advance Deposit Receipt
                            </h5>
                            <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 50px;">
                                Advance #{{ $advance->id }}
                            </span>
                        </div>

                        <div class="p-4">
                            <div class="fav-amount-banner">
                                <div>
                                    <div class="text-muted text-uppercase font-weight-bold" style="font-size: 0.74rem; letter-spacing: 0.5px;">
                                        Deposit Amount
                                    </div>
                                    <div class="font-weight-bold text-success" style="font-size: 1.85rem; line-height: 1.2;">
                                        Tk. {{ number_format($advance->amount, 2) }}
                                    </div>
                                </div>
                                <div>
                                    @if ($advance->status == 1)
                                        <span class="badge badge-success px-3 py-2" style="border-radius: 50px; font-size: 0.85rem;">
                                            <i class="fas fa-check-circle mr-1"></i> Approved
                                        </span>
                                    @else
                                        <span class="badge badge-warning px-3 py-2" style="border-radius: 50px; font-size: 0.85rem;">
                                            <i class="fas fa-clock mr-1"></i> Pending
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="fav-info-row">
                                <span class="text-muted font-weight-bold"><i class="fas fa-user text-info mr-2"></i>Member's Name</span>
                                <strong class="text-dark">{{ $advance->full_name }}</strong>
                            </div>
                            <div class="fav-info-row">
                                <span class="text-muted font-weight-bold"><i class="fas fa-calendar-alt text-warning mr-2"></i>Date</span>
                                <strong class="text-dark">{{ $advance->date ? date('d M Y', strtotime($advance->date)) : '-' }}</strong>
                            </div>
                            <div class="fav-info-row">
                                <span class="text-muted font-weight-bold"><i class="fas fa-calendar-check text-primary mr-2"></i>Month</span>
                                <span class="badge badge-light border px-3 py-1 text-dark" style="border-radius: 50px;">{{ $advance->month }}</span>
                            </div>
                            @if ($advance->notes)
                                <div class="fav-info-row">
                                    <span class="text-muted font-weight-bold"><i class="fas fa-sticky-note text-secondary mr-2"></i>Notes</span>
                                    <strong class="text-dark text-right" style="max-width: 60%;">{{ $advance->notes }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
