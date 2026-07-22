<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Notifications\BookingCreatedNotification;

class BookingController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return response()->json(auth()->user()->bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'    => 'required|string',
            'room_type'      => 'required|string',
            'guest_name'     => 'nullable|string|max:255',
            'guest_count'    => 'nullable|integer|min:1',
            'check_in_date'  => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'total_price'    => 'required|numeric',
            'special_requests' => 'nullable|string|max:1000',
            'type'           => 'nullable|in:reserve,walk_in',
        ]);

        $room = Room::where('room_number', $validated['room_number'])->first();
        if (! $room) {
            return response()->json(['success' => false, 'message' => 'Room not found.'], 404);
        }

        if (isset($validated['guest_count']) && $room->roomType && $validated['guest_count'] > $room->roomType->max_occupancy) {
            return response()->json([
                'success' => false,
                'message' => "Max {$room->roomType->max_occupancy} guest(s) for this room type.",
            ], 422);
        }

        $overlap = Booking::where('room_id', $room->id)
            ->whereNotIn('status', ['cancelled', 'checked_out'])
            ->where('check_in_date', '<', $validated['check_out_date'])
            ->where('check_out_date', '>', $validated['check_in_date'])
            ->exists();

        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'This room is already booked for the selected dates.',
            ], 422);
        }

        $user = auth()->user();

        $validated['status'] = ($validated['type'] ?? 'reserve') === 'walk_in' ? 'pending' : 'reserved';
        $validated['user_id'] = $user->id;
        $validated['reservation_code'] = 'INK-' . now()->format('Y') . '-' . str_pad(
            (Booking::whereYear('created_at', now()->year)->count() + 1), 4, '0', STR_PAD_LEFT
        );

        $booking = $user->bookings()->create($validated);
        $room->update(['status' => 'occupied']);

        $user->notify(new BookingCreatedNotification($booking));

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully.',
            'data'    => $booking
        ], 201);
    }

    public function show(Booking $booking)
    {
        if (auth()->id() !== $booking->user_id && ! auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        return response()->json($booking);
    }

    public function update(Request $request, Booking $booking)
    {
        if (auth()->id() !== $booking->user_id && ! auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'room_number'    => 'sometimes|string',
            'room_type'      => 'sometimes|string',
            'guest_name'     => 'sometimes|string|max:255',
            'guest_count'    => 'sometimes|integer|min:1',
            'check_in_date'  => 'sometimes|date',
            'check_out_date' => 'sometimes|date|after:check_in_date',
            'total_price'    => 'sometimes|numeric',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        $booking->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Booking updated.',
            'data'    => $booking
        ]);
    }

    public function availability(Request $request)
    {
        $request->validate([
            'check_in_date'  => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $bookedRoomIds = Booking::whereNotIn('status', ['cancelled', 'checked_out'])
            ->where('check_in_date', '<', $request->check_out_date)
            ->where('check_out_date', '>', $request->check_in_date)
            ->pluck('room_id')
            ->unique()
            ->values()
            ->toArray();

        $allRooms = Room::with('roomType')
            ->where('status', 'available')
            ->orderBy('room_number')
            ->get();

        $availableRooms = $allRooms->filter(fn($room) => !in_array($room->id, $bookedRoomIds));
        $bookedRoomNumbers = Room::whereIn('id', $bookedRoomIds)
            ->orderBy('room_number')
            ->pluck('room_number')
            ->values()
            ->toArray();

        $grouped = $availableRooms->groupBy(fn($room) => $room->roomType->name ?? 'Unknown')
            ->map(fn($rooms, $typeName) => [
                'type'   => $typeName,
                'rooms'  => $rooms->map(fn($r) => [
                    'id'          => $r->id,
                    'room_number' => $r->room_number,
                    'floor'       => $r->floor,
                    'base_price'  => $r->roomType->base_price ?? 0,
                ])->values(),
            ])->values();

        return response()->json([
            'available_rooms' => $availableRooms->pluck('room_number')->values()->toArray(),
            'booked_rooms'    => $bookedRoomNumbers,
            'room_groups'     => $grouped,
        ]);
    }

    public function destroy(Booking $booking)
    {
        if (auth()->id() !== $booking->user_id && ! auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $room = $booking->room;
        $booking->delete();

        // Release room only if no other active bookings exist
        if ($room) {
            $hasActiveBooking = Booking::where('room_id', $room->id)
                ->whereIn('status', ['reserved', 'confirmed', 'checked_in'])
                ->exists();

            if (! $hasActiveBooking) {
                $room->update(['status' => 'available']);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted.'
        ]);
    }
}
