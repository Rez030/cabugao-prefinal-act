<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    // ============================================================
    // ADMIN DASHBOARD
    // ============================================================

    /**
     * Display the admin dashboard.
     */
    public function dashboard(): View
    {
        $this->requireAdmin();

        $activeBookingRoomIds = $this->activeBookingRoomIds();

        // Statistics
        $stats = [
            'available_rooms' => Room::where('status', 'available')
                ->whereNotIn('id', $activeBookingRoomIds)
                ->count(),
            'occupied_rooms' => Room::where('status', 'occupied')
                ->count() + count($activeBookingRoomIds),
            'total_rooms' => Room::count(),
            'today_checkins' => Booking::whereDate('check_in_date', today())
                ->whereIn('status', ['reserved', 'confirmed', 'checked_in'])
                ->count(),
            'today_checkouts' => Booking::whereDate('check_out_date', today())
                ->where('status', 'checked_in')
                ->count(),
            'active_bookings' => Booking::whereIn('status', ['reserved', 'confirmed', 'checked_in'])->count(),
            'pending_checkins' => Booking::whereDate('check_in_date', today())
                ->whereIn('status', ['reserved', 'confirmed'])
                ->count(),
            'revenue_month' => Booking::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->whereNotIn('status', ['cancelled'])
                ->sum('total_price'),
        ];

        // Calculate occupancy rate
        $occupancyRate = $stats['total_rooms'] > 0
            ? round(($stats['occupied_rooms'] / $stats['total_rooms']) * 100, 1)
            : 0;

        // Recent bookings
        $recentBookings = Booking::with('room.roomType')
            ->latest()
            ->take(10)
            ->get();

        // Active bookings for calendar and active bookings section
        $activeBookings = Booking::with('room.roomType', 'user')
            ->whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->where('check_in_date', '>=', now()->startOfMonth())
            ->where('check_out_date', '<=', now()->endOfMonth()->addMonth())
            ->get();

        // Available rooms for quick actions
        $availableRooms = Room::with('roomType')
            ->where('status', 'available')
            ->whereNotIn('id', $activeBookingRoomIds)
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'occupancyRate',
            'recentBookings',
            'activeBookings',
            'availableRooms'
        ));
    }

    // ============================================================
    // BOOKING MANAGEMENT
    // ============================================================

    /**
     * Display all bookings for admin management.
     */
    public function bookings(): View
    {
        $this->requireAdmin();

        $bookings = Booking::with('room.roomType', 'user')
            ->latest()
            ->get();

        return view('admin.bookings', compact('bookings'));
    }

    /**
     * Display booking statistics.
     */
    public function bookingStats(): View
    {
        $this->requireAdmin();

        $stats = [
            'total' => Booking::count(),
            'reserved' => Booking::where('status', 'reserved')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'checked_in' => Booking::where('status', 'checked_in')->count(),
            'checked_out' => Booking::where('status', 'checked_out')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        // Monthly revenue for the last 6 months
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyRevenue[] = [
                'month' => $month->format('M Y'),
                'revenue' => Booking::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->whereNotIn('status', ['cancelled'])
                    ->sum('total_price'),
            ];
        }

        return view('admin.booking-stats', compact('stats', 'monthlyRevenue'));
    }

    // ============================================================
    // ROOM MANAGEMENT
    // ============================================================

    /**
     * Display all rooms for admin management.
     */
    public function rooms(): View
    {
        $this->requireAdmin();

        $rooms = Room::with('roomType')->latest()->get();
        $activeBookingRoomIds = $this->activeBookingRoomIds();
        $roomTypes = RoomType::all();

        return view('admin.rooms', compact('rooms', 'roomTypes', 'activeBookingRoomIds'));
    }

    /**
     * Display room statistics.
     */
    public function roomStats(): View
    {
        $this->requireAdmin();

        $activeBookingRoomIds = $this->activeBookingRoomIds();

        $stats = [
            'total' => Room::count(),
            'available' => Room::where('status', 'available')
                ->whereNotIn('id', $activeBookingRoomIds)
                ->count(),
            'occupied' => Room::where('status', 'occupied')->count() + count($activeBookingRoomIds),
            'maintenance' => Room::where('status', 'maintenance')->count(),
        ];

        $roomsByType = RoomType::withCount('rooms')->get();

        return view('admin.room-stats', compact('stats', 'roomsByType'));
    }

    // ============================================================
    // USER MANAGEMENT
    // ============================================================

    /**
     * Display all users for admin management.
     */
    public function users(): View
    {
        $this->requireAdmin();

        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    /**
     * Display user statistics.
     */
    public function userStats(): View
    {
        $this->requireAdmin();

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'guests' => User::where('role', 'guest')->count(),
        ];

        $recentUsers = User::latest()->take(10)->get();

        return view('admin.user-stats', compact('stats', 'recentUsers'));
    }

    // ============================================================
    // SETTINGS
    // ============================================================

    /**
     * Display admin settings.
     */
    public function settings(): View
    {
        $this->requireAdmin();

        return view('admin.settings');
    }

    // ============================================================
    // HELPERS
    // ============================================================

    /**
     * Abort with 403 if the current user is not an admin.
     */
    private function requireAdmin(): void
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Only administrators can access this page.');
        }
    }

    /**
     * Rooms with active bookings that should not be treated as available.
     *
     * @return array<int>
     */
    private function activeBookingRoomIds(): array
    {
        return Booking::whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->pluck('room_id')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
