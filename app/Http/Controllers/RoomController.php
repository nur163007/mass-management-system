<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Member;
use App\Models\RoomMember;
use App\Services\RoomRentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    protected $roomRentService;

    public function __construct(RoomRentService $roomRentService)
    {
        $this->roomRentService = $roomRentService;
    }

    /**
     * View all rooms
     */
    public function index()
    {
        $this->roomRentService->syncRoomMembersRent();
        $rooms = Room::with(['roomMembers.member'])->get();
        return view('admin.room.index', compact('rooms'));
    }

    /**
     * Show form to assign member to room
     */
    public function assignForm()
    {
        $rooms = Room::with(['roomMembers.member'])->get();
        // Get Manager (2) and User (3) members only, exclude Super Admin (1)
        $members = Member::whereIn('role_id', [2, 3])
            ->where('status', 1)
            ->whereNull('current_room_id')
            ->get();
        return view('admin.room.assign', compact('rooms', 'members'));
    }

    /**
     * Assign member to room
     */
    public function assignMember(Request $request)
    {
        $this->validate($request, [
            'member_id' => 'required|exists:members,id',
            'room_id' => 'required|exists:rooms,id',
            'advance_amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        try {
            $this->roomRentService->assignMemberToRoom(
                $request->member_id,
                $request->room_id,
                $request->advance_amount,
                $request->payment_date
            );

            return redirect()->route('admin.room.index')
                ->with('success', 'Member assigned to room successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove member from room (with refund)
     */
    public function removeMember(Request $request, $memberId)
    {
        $this->validate($request, [
            'refund_amount' => 'required|numeric|min:0',
            'refund_date' => 'required|date',
        ]);

        try {
            $this->roomRentService->removeMemberFromRoom(
                $memberId,
                $request->refund_amount,
                $request->refund_date
            );

            return redirect()->route('admin.room.index')
                ->with('success', 'Member removed from room and refund processed.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * View room details
     */
    public function show($id)
    {
        $this->roomRentService->syncRoomMembersRent();
        $room = Room::with(['roomMembers.member', 'roomAdvances'])->findOrFail($id);
        return view('admin.room.show', compact('room'));
    }

    /**
     * Refund an advance payment (room advance) without removing the member.
     */
    public function refundAdvance(Request $request, $id)
    {
        $this->validate($request, [
            'refund_amount' => 'required|numeric|min:0',
            'refund_date' => 'required|date',
        ]);

        $advance = \App\Models\RoomAdvance::findOrFail($id);

        if ($advance->refunded) {
            return redirect()->back()->with('error', 'This advance has already been refunded.');
        }

        DB::transaction(function () use ($advance, $request) {
            $advance->update([
                'refunded' => 1,
                'refunded_date' => $request->refund_date,
                'refunded_amount' => $request->refund_amount,
            ]);

            // Reduce the member's recorded advance by the refunded amount (floored at 0)
            $roomMember = RoomMember::where('member_id', $advance->member_id)
                ->where('room_id', $advance->room_id)
                ->where('status', 1)
                ->first();

            if ($roomMember) {
                $newAdvancePaid = max(0, (float) $roomMember->advance_paid - (float) $request->refund_amount);
                $roomMember->update(['advance_paid' => $newAdvancePaid]);
            }
        });

        return redirect()->back()->with('success', 'Advance payment refunded successfully.');
    }

    /**
     * Edit and update a room advance payment (amount, date, notes).
     */
    public function updateAdvance(Request $request, $id)
    {
        $this->validate($request, [
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $advance = \App\Models\RoomAdvance::findOrFail($id);

        DB::transaction(function () use ($advance, $request) {
            $advance->update([
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
                // Reset any refund: updating the advance makes refund amount 0 again.
                'refunded' => 0,
                'refunded_amount' => 0,
                'refunded_date' => null,
            ]);

            // Keep the member's recorded advance in sync: whatever amount was entered is stored as-is.
            $roomMember = RoomMember::where('member_id', $advance->member_id)
                ->where('room_id', $advance->room_id)
                ->where('status', 1)
                ->first();

            if ($roomMember) {
                $roomMember->update(['advance_paid' => (float) $advance->amount]);
            }
        });

        return redirect()->back()->with('success', 'Room advance updated successfully.');
    }

    /**
     * Initialize default rooms (one-time setup)
     */
    public function initializeRooms()
    {
        try {
            $this->roomRentService->initializeDefaultRooms();
            return redirect()->route('admin.room.index')
                ->with('success', 'Default rooms initialized successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}

