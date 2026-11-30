@extends('admin.master')

@section('heading', 'Room Details')
@section('title', 'Room Details')

@section('custom_css')
<style>
/* ── Hero Banner ───────────────────────────────────────── */
.room-hero {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #1e40af 100%);
    border-radius: 18px;
    padding: 36px 36px 28px;
    margin-bottom: 28px;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(37,99,235,.22);
}
.room-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 220px; height: 220px;
    background: rgba(255,255,255,.07);
    border-radius: 50%;
}
.room-hero::after {
    content: '';
    position: absolute;
    bottom: -40px; left: -40px;
    width: 150px; height: 150px;
    background: rgba(255,255,255,.05);
    border-radius: 50%;
}
.room-hero .hero-icon {
    width: 60px; height: 60px;
    background: rgba(255,255,255,.18);
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
    margin-bottom: 14px;
}
.room-hero h2 {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: .3px;
    margin-bottom: 4px;
}
.room-hero .hero-sub {
    opacity: .82;
    font-size: .93rem;
}
.room-hero .hero-actions {
    position: absolute;
    top: 24px; right: 28px;
    display: flex; gap: 10px;
    z-index: 2;
}
.btn-hero-action {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 20px;
    border-radius: 10px;
    font-size: .88rem;
    font-weight: 600;
    border: 2px solid rgba(255,255,255,.55);
    color: #fff;
    background: rgba(255,255,255,.12);
    text-decoration: none;
    transition: background .2s, border-color .2s, transform .15s;
}
.btn-hero-action:hover {
    background: rgba(255,255,255,.25);
    border-color: #fff;
    color: #fff;
    transform: translateY(-1px);
    text-decoration: none;
}
.btn-hero-action.assign {
    background: rgba(255,255,255,.88);
    color: #1e3a5f;
    border-color: transparent;
}
.btn-hero-action.assign:hover {
    background: #fff;
    color: #1e3a5f;
}

/* ── KPI Summary Cards ─────────────────────────────────── */
.kpi-cards-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
@media (max-width: 991px) { .kpi-cards-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 575px) { .kpi-cards-row { grid-template-columns: 1fr; } }

.kpi-card {
    background: #fff;
    border-radius: 14px;
    padding: 20px 22px;
    box-shadow: 0 2px 14px rgba(37,99,235,.08);
    border: 1.5px solid #e8f0fb;
    display: flex; align-items: center; gap: 16px;
    transition: transform .18s, box-shadow .18s;
}
.kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 24px rgba(37,99,235,.13);
}
.kpi-icon {
    width: 52px; height: 52px; border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
.kpi-icon.blue   { background: #eff6ff; color: #2563eb; }
.kpi-icon.green  { background: #f0fdf4; color: #16a34a; }
.kpi-icon.amber  { background: #fffbeb; color: #d97706; }
.kpi-icon.purple { background: #f5f3ff; color: #7c3aed; }

.kpi-label { font-size: .78rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; }
.kpi-value { font-size: 1.35rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.kpi-sub   { font-size: .77rem; color: #64748b; margin-top: 2px; }

/* ── Members Section ───────────────────────────────────── */
.section-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(37,99,235,.07);
    border: 1.5px solid #e8f0fb;
    overflow: hidden;
    margin-bottom: 24px;
}
.section-card .sc-header {
    background: linear-gradient(90deg, #1e3a5f 0%, #2563eb 100%);
    padding: 16px 24px;
    display: flex; align-items: center; gap: 10px;
}
.section-card .sc-header h5 {
    color: #fff; margin: 0; font-size: 1rem; font-weight: 700; letter-spacing: .3px;
}
.section-card .sc-body { padding: 20px 24px 24px; }

/* ── DataTable ─────────────────────────────────────────── */
.room-table thead th {
    background: #f1f5f9;
    color: #334155;
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
    padding: 11px 14px;
}
.room-table tbody tr {
    transition: background .15s;
}
.room-table tbody tr:hover { background: #f8faff; }
.room-table tbody td { vertical-align: middle; padding: 10px 14px; font-size: .9rem; color: #374151; }

/* ── Badges ────────────────────────────────────────────── */
.badge-pill-role {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .3px;
}
.badge-manager { background: #fef3c7; color: #92400e; }
.badge-refunded { background: #dcfce7; color: #166534; }

/* ── Action Buttons ────────────────────────────────────── */
.btn-room-action {
    display: inline-flex; align-items: center; justify-content: center;
    width: 34px; height: 34px;
    border-radius: 8px; border: none; cursor: pointer;
    transition: transform .15s, opacity .15s;
    text-decoration: none;
}
.btn-room-action:hover { transform: scale(1.1); opacity: .9; }
.btn-refund  { background: #dcfce7; color: #16a34a; }
.btn-remove  { background: #fee2e2; color: #dc2626; }

/* ── Empty State ───────────────────────────────────────── */
.empty-state {
    text-align: center;
    padding: 48px 20px;
}
.empty-state .empty-icon {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: #eff6ff;
    display: flex; align-items: center; justify-content: center;
    font-size: 30px; color: #93c5fd;
    margin: 0 auto 16px;
}
.empty-state h5 { color: #64748b; font-weight: 600; }
.empty-state p  { color: #94a3b8; font-size: .9rem; }

/* ── Occupancy Bar ─────────────────────────────────────── */
.occ-bar-wrap {
    background: rgba(255,255,255,.18);
    border-radius: 999px;
    height: 7px;
    margin-top: 8px;
    overflow: hidden;
    width: 120px;
}
.occ-bar {
    height: 100%; border-radius: 999px;
    background: #fff;
    transition: width .4s;
}
</style>
@endsection

@section('main-content')
<section class="content">
    <div class="container-fluid">

        @include('admin.includes.message')

        {{-- ── Hero Banner ── --}}
        <div class="room-hero">
            <div class="hero-icon"><i class="fas fa-door-open"></i></div>
            <h2>{{ $room->room_name }}</h2>
            <div class="hero-sub">
                Room Details &nbsp;•&nbsp; Capacity: {{ $room->roomMembers->count() }} / {{ $room->capacity }} members
                @php $pct = $room->capacity > 0 ? round($room->roomMembers->count() / $room->capacity * 100) : 0; @endphp
                <div class="occ-bar-wrap">
                    <div class="occ-bar" style="width:{{ $pct }}%"></div>
                </div>
            </div>
            <div class="hero-actions">
                <a href="{{ route('admin.room.index') }}" class="btn-hero-action">
                    <i class="fas fa-arrow-left"></i> Back to Rooms
                </a>
                <a href="{{ route('admin.room.assign') }}" class="btn-hero-action assign">
                    <i class="fas fa-user-plus"></i> Assign Member
                </a>
            </div>
        </div>

        {{-- ── KPI Cards ── --}}
        @php
            $memberCount  = $room->roomMembers->count();
            $totalAdvance = $room->roomMembers->sum('advance_paid');
            $available    = max(0, $room->capacity - $memberCount);
            $avgRent      = $memberCount > 0 ? $room->roomMembers->avg('monthly_rent') : $room->monthly_rent;
        @endphp
        <div class="kpi-cards-row">
            <div class="kpi-card">
                <div class="kpi-icon blue"><i class="fas fa-door-open"></i></div>
                <div>
                    <div class="kpi-label">Room Name</div>
                    <div class="kpi-value">{{ $room->room_name }}</div>
                    <div class="kpi-sub">{{ $pct }}% Occupied</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon green"><i class="fas fa-money-bill-wave"></i></div>
                <div>
                    <div class="kpi-label">Monthly Rent</div>
                    <div class="kpi-value">Tk. {{ number_format($room->monthly_rent, 0) }}</div>
                    <div class="kpi-sub">Per member default</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon amber"><i class="fas fa-users"></i></div>
                <div>
                    <div class="kpi-label">Occupancy</div>
                    <div class="kpi-value">{{ $memberCount }} / {{ $room->capacity }}</div>
                    <div class="kpi-sub">{{ $available }} slot(s) available</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon purple"><i class="fas fa-hand-holding-usd"></i></div>
                <div>
                    <div class="kpi-label">Total Advance</div>
                    <div class="kpi-value">Tk. {{ number_format($totalAdvance, 0) }}</div>
                    <div class="kpi-sub">Across all members</div>
                </div>
            </div>
        </div>

        {{-- ── Room Members Table ── --}}
        <div class="section-card">
            <div class="sc-header">
                <i class="fas fa-users" style="color:#93c5fd;font-size:1.1rem;"></i>
                <h5>Room Members</h5>
                <span style="margin-left:auto;background:rgba(255,255,255,.18);color:#fff;border-radius:20px;padding:2px 14px;font-size:.8rem;font-weight:600;">
                    {{ $memberCount }} Member{{ $memberCount != 1 ? 's' : '' }}
                </span>
            </div>
            <div class="sc-body">
                @if($memberCount > 0)
                <div class="table-responsive">
                    <table class="table room-table" id="roomMembersTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Member Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Assigned Date</th>
                                <th>Advance Paid</th>
                                <th>Monthly Rent</th>
                                <th style="text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($room->roomMembers as $index => $roomMember)
                            @php
                                $advance = $room->roomAdvances
                                    ->where('member_id', $roomMember->member_id)
                                    ->where('room_id', $room->id)
                                    ->sortByDesc('id')
                                    ->first();
                                $unrefundedAdvance = $room->roomAdvances
                                    ->where('member_id', $roomMember->member_id)
                                    ->where('room_id', $room->id)
                                    ->firstWhere('refunded', false);
                            @endphp
                            <tr>
                                <td><span style="font-weight:700;color:#2563eb;">{{ $loop->iteration }}</span></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
                                            {{ strtoupper(substr($roomMember->member->full_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600;color:#1e293b;">{{ $roomMember->member->full_name }}</div>
                                            @if($roomMember->member->role_id == 2)
                                                <span class="badge-pill-role badge-manager">Manager</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-family:monospace;color:#374151;">0{{ $roomMember->member->phone_no }}</span>
                                </td>
                                <td style="color:#64748b;">{{ $roomMember->member->email }}</td>
                                <td>
                                    <span style="color:#374151;">
                                        {{ $roomMember->assigned_date ? date('d M Y', strtotime($roomMember->assigned_date)) : '—' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#1e293b;">Tk. {{ number_format($roomMember->advance_paid, 2) }}</div>
                                    @if($advance && $advance->refunded)
                                        <span class="badge-pill-role badge-refunded" style="font-size:.7rem;">
                                            Refunded Tk. {{ number_format($advance->refunded_amount, 2) }}
                                            @if($advance->refunded_date) · {{ $advance->refunded_date->format('d M Y') }} @endif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-weight:600;color:#2563eb;">Tk. {{ number_format($roomMember->monthly_rent, 2) }}</span>
                                </td>
                                <td style="text-align:center;white-space:nowrap;">
                                    <div style="display:flex;gap:6px;justify-content:center;align-items:center;">
                                        {{-- Edit Advance Button --}}
                                        @if($advance)
                                        <button type="button"
                                            class="btn-room-action btn-refund"
                                            data-toggle="modal"
                                            data-target="#editAdvanceModal{{ $advance->id }}"
                                            title="Edit Room Advance"
                                            style="white-space:nowrap;">
                                            <i class="fas fa-edit" style="font-size:.85rem;"></i>
                                        </button>
                                        @endif

                                        {{-- Refund Button --}}
                                        @if($unrefundedAdvance && (float) $roomMember->advance_paid > 0)
                                        <button type="button"
                                            class="btn-room-action btn-refund"
                                            data-toggle="modal"
                                            data-target="#refundModal{{ $unrefundedAdvance->id }}"
                                            title="Refund Advance"
                                            style="white-space:nowrap;">
                                            <i class="fas fa-undo" style="font-size:.85rem;"></i>
                                        </button>
                                        @endif

                                        {{-- Remove Button --}}
                                        <form action="{{ route('admin.room.remove', $roomMember->member_id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="refund_amount" value="{{ $roomMember->advance_paid }}">
                                            <input type="hidden" name="refund_date" value="{{ date('Y-m-d') }}">
                                            <button type="submit"
                                                class="btn-room-action btn-remove"
                                                onclick="return confirm('Remove {{ $roomMember->member->full_name }} from this room?\nAdvance to refund: Tk. {{ number_format($roomMember->advance_paid, 2) }}')"
                                                title="Remove Member">
                                                <i class="fas fa-user-times" style="font-size:.82rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @else
                {{-- Empty State --}}
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-users-slash"></i></div>
                    <h5>No Members Assigned</h5>
                    <p>This room has no members yet. Assign a member to get started.</p>
                    <a href="{{ route('admin.room.assign') }}" class="btn btn-primary" style="border-radius:10px;padding:9px 24px;">
                        <i class="fas fa-user-plus mr-2"></i> Assign Member
                    </a>
                </div>
                @endif
            </div>
        </div>

    </div>
</section>

{{-- ── Refund Modals (outside table) ── --}}
@foreach($room->roomMembers as $roomMember)
@php
    $unrefundedAdvance = $room->roomAdvances
        ->where('member_id', $roomMember->member_id)
        ->where('room_id', $room->id)
        ->firstWhere('refunded', false);
@endphp
@if($unrefundedAdvance && (float) $roomMember->advance_paid > 0)
<div class="modal fade" id="refundModal{{ $unrefundedAdvance->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:16px;border:none;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.18);">
            <form action="{{ route('admin.room.refundAdvance', $unrefundedAdvance->id) }}" method="POST">
                @csrf
                <div class="modal-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);border:none;padding:20px 24px;">
                    <div>
                        <h5 class="modal-title" style="color:#fff;font-weight:700;font-size:1rem;">
                            <i class="fas fa-undo mr-2"></i>Refund Advance
                        </h5>
                        <div style="color:rgba(255,255,255,.75);font-size:.82rem;margin-top:3px;">
                            {{ $roomMember->member->full_name }}
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color:#fff;opacity:.8;text-shadow:none;">&times;</button>
                </div>
                <div class="modal-body" style="padding:24px;">
                    <div class="form-group mb-3">
                        <label style="font-size:.82rem;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.4px;">Refund Amount (Tk.)</label>
                        <input type="number" step="0.01" min="0" name="refund_amount"
                            class="form-control"
                            style="border-radius:10px;border:1.5px solid #cbd5e1;height:44px;"
                            value="{{ $roomMember->advance_paid }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label style="font-size:.82rem;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.4px;">Refund Date</label>
                        <input type="date" name="refund_date"
                            class="form-control"
                            style="border-radius:10px;border:1.5px solid #cbd5e1;height:44px;"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;font-size:.85rem;color:#166534;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Original advance paid: <strong>Tk. {{ number_format($roomMember->advance_paid, 2) }}</strong>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:16px 24px;background:#f8faff;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        style="border-radius:9px;padding:8px 20px;">Cancel</button>
                    <button type="submit" class="btn btn-success"
                        style="border-radius:9px;padding:8px 24px;font-weight:600;">
                        <i class="fas fa-undo mr-1"></i> Confirm Refund
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

{{-- ── Edit Advance Modals (outside table) ── --}}
@foreach($room->roomAdvances as $advance)
<div class="modal fade" id="editAdvanceModal{{ $advance->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:16px;border:none;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.18);">
            <form action="{{ route('admin.room.updateAdvance', $advance->id) }}" method="POST">
                @csrf
                <div class="modal-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);border:none;padding:20px 24px;">
                    <h5 class="modal-title" style="color:#fff;font-weight:700;font-size:1rem;">
                        <i class="fas fa-edit mr-2"></i>Edit Room Advance
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color:#fff;opacity:.8;text-shadow:none;">&times;</button>
                </div>
                <div class="modal-body" style="padding:24px;">
                    <div class="form-group mb-3">
                        <label style="font-size:.82rem;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.4px;">Advance Amount (Tk.)</label>
                        <input type="number" step="0.01" min="0" name="amount"
                            class="form-control"
                            style="border-radius:10px;border:1.5px solid #cbd5e1;height:44px;"
                            value="{{ $advance->amount }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label style="font-size:.82rem;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.4px;">Payment Date</label>
                        <input type="date" name="payment_date"
                            class="form-control"
                            style="border-radius:10px;border:1.5px solid #cbd5e1;height:44px;"
                            value="{{ $advance->payment_date ? $advance->payment_date->format('Y-m-d') : date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group mb-0">
                        <label style="font-size:.82rem;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.4px;">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"
                            style="border-radius:10px;border:1.5px solid #cbd5e1;">{{ $advance->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:16px 24px;background:#f8faff;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        style="border-radius:9px;padding:8px 20px;">Cancel</button>
                    <button type="submit" class="btn btn-success"
                        style="border-radius:9px;padding:8px 24px;font-weight:600;">
                        <i class="fas fa-save mr-1"></i> Update Advance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('custom_js')
<script>
$(function () {
    $('#roomMembersTable').DataTable({
        responsive: false,
        autoWidth: false,
        pageLength: 10,
        order: [[0, 'asc']],
        columnDefs: [
            { orderable: false, targets: [7] }
        ],
        language: {
            emptyTable: "No members found in this room.",
            search: "Search:",
            paginate: { next: "Next →", previous: "← Prev" }
        },
        dom: '<"row align-items-center mb-2"<"col-sm-6"l><"col-sm-6 text-right"f>>rtip'
    });
});
</script>
@endsection
