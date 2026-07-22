<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Carbon;
use App\Notifications\BookingCreatedNotification;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    private function requireAdmin(): void
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Only administrators can perform this action.');
        }
    }

    private function canAccessBooking(Booking $booking): bool
    {
        return auth()->user()->isAdmin() || $booking->user_id === auth()->id();
    }

    // ============================================================
    // CRUD (ADMIN)
    // ============================================================

    public function index(): View|RedirectResponse
    {
        $this->requireAdmin();
        $query = Booking::with('room.roomType');

        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($paymentStatus = request('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        $bookings = $query->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create(): View|RedirectResponse
    {
        $this->requireAdmin();
        $rooms = Room::with('roomType')->where('status', 'available')->get();
        return view('bookings.create', compact('rooms'));
    }

    public function store(BookingStoreRequest $request): RedirectResponse
    {
        $this->requireAdmin();
        $validated = $request->validated();
        $room = Room::with('roomType')->findOrFail($validated['room_id']);

        if (! $this->validateOccupancy($validated['guest_count'], $room)) {
            return back()->withErrors(['guest_count' => "Max {$room->roomType->max_occupancy} guest(s) for this room type."])->withInput();
        }

        $validated = $this->prepareBookingData($validated, $room);
        $validated['user_id'] = auth()->id();
        $validated['type'] = $validated['type'] ?? 'reserve';

        if ($this->hasDateOverlap($validated['room_id'], $validated['check_in_date'], $validated['check_out_date'])) {
            return back()->withErrors(['room_id' => 'This room is already booked for the selected dates.'])->withInput();
        }

        $booking = Booking::create($validated);
        $room->update(['status' => 'occupied']);

        $booking->user->notify(new BookingCreatedNotification($booking));

        return redirect()->route('bookings.receipt', $booking)->with('success', 'Booking created.');
    }

    public function show(Booking $booking): View
    {
        if (! $this->canAccessBooking($booking)) {
            abort(403, 'You can only view your own bookings.');
        }

        $booking->load('room.roomType');
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking): View
    {
        $this->requireAdmin();
        $rooms = Room::with('roomType')->where('status', 'available')->orWhere('id', $booking->room_id)->get();
        return view('bookings.edit', compact('booking', 'rooms'));
    }

    public function update(BookingUpdateRequest $request, Booking $booking): RedirectResponse
    {
        $this->requireAdmin();
        $validated = $request->validated();
        $room = Room::with('roomType')->findOrFail($validated['room_id']);

        if (! $this->validateOccupancy($validated['guest_count'], $room)) {
            return back()->withErrors(['guest_count' => "Max {$room->roomType->max_occupancy} guest(s) for this room type."])->withInput();
        }

        // Sync denormalized fields
        $validated['total_price'] = $this->calculatePrice($room, $validated['check_in_date'], $validated['check_out_date']);
        $validated['room_number'] = $room->room_number;
        $validated['room_type'] = $room->roomType->name ?? 'Unknown';

        $oldRoomId = $booking->room_id;
        $booking->update($validated);

        // Update room statuses if room changed
        if ($oldRoomId !== $room->id) {
            $oldRoom = Room::find($oldRoomId);
            if ($oldRoom && $oldRoom->status === 'occupied') {
                $this->tryReleaseRoom($oldRoom);
            }
            if (in_array($booking->status, ['confirmed', 'checked_in'])) {
                $room->update(['status' => 'occupied']);
            }
        }

        return redirect()->route('bookings.index')->with('success', 'Booking updated.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $this->requireAdmin();
        $room = $booking->room;
        $booking->delete();

        // Release room if no other active bookings exist
        if ($room) {
            $this->tryReleaseRoom($room);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking deleted.');
    }

    // ============================================================
    // BOOKING ACTIONS
    // ============================================================

    public function approve(Booking $booking): RedirectResponse
    {
        $this->requireAdmin();
        if (! in_array($booking->status, ['reserved', 'pending'])) {
            return back()->with('error', 'Only pending or reserved bookings can be approved.');
        }

        $booking->update(['status' => 'confirmed']);
        $booking->room()->update(['status' => 'occupied']);
        $booking->user->notify(new \App\Notifications\BookingApprovedNotification($booking));

        return back()->with('success', 'Booking approved.');
    }

    public function reject(Booking $booking): RedirectResponse
    {
        $this->requireAdmin();
        if (! in_array($booking->status, ['reserved', 'pending'])) {
            return back()->with('error', 'Only pending or reserved bookings can be rejected.');
        }

        $booking->update(['status' => 'cancelled']);
        $this->tryReleaseRoom($booking->room);
        $booking->user->notify(new \App\Notifications\BookingRejectedNotification($booking));

        return back()->with('success', 'Booking rejected.');
    }

    public function checkOut(Booking $booking): RedirectResponse
    {
        $this->requireAdmin();
        if (! in_array($booking->status, ['confirmed', 'checked_in'])) {
            return back()->with('error', 'Only active bookings can be checked out.');
        }
        $booking->update(['status' => 'checked_out']);
        $this->tryReleaseRoom($booking->room);
        return redirect()->route('bookings.index')->with('success', 'Check-out completed.');
    }

    public function checkIn(Booking $booking): RedirectResponse
    {
        $this->requireAdmin();
        if (! in_array($booking->status, ['confirmed'])) {
            return back()->with('error', 'Only confirmed bookings can be checked in.');
        }
        $booking->update(['status' => 'checked_in']);
        $booking->room()->update(['status' => 'occupied']);
        return back()->with('success', 'Guest checked in successfully.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'You can only cancel your own bookings.');
        }
        if (! in_array($booking->status, ['reserved', 'pending'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }
        $booking->update(['status' => 'cancelled']);
        $this->tryReleaseRoom($booking->room);
        return back()->with('success', 'Booking cancelled.');
    }

    public function myBookings(): View
    {
        $bookings = Booking::with('room.roomType')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return view('bookings.my-bookings', compact('bookings'));
    }

    public function receipt(Booking $booking): View
    {
        if (! $this->canAccessBooking($booking)) {
            abort(403, 'You can only view your own receipts.');
        }

        $booking->load('room.roomType');
        return view('bookings.receipt', compact('booking'));
    }

    public function receiptPdf(Booking $booking): Response
    {
        if (! $this->canAccessBooking($booking)) {
            abort(403, 'You can only download your own receipts.');
        }

        $booking->load('room.roomType');
        $pdf = Pdf::loadView('bookings.receipt_pdf', compact('booking'))
            ->setPaper('a4', 'portrait');
        return $pdf->download("receipt-booking-{$booking->id}.pdf");
    }

    // ============================================================
    // BOOKING WIZARD (GUEST FLOW)
    // ============================================================

    public function wizardWelcome(): View
    {
        session()->forget('booking_wizard');
        $guestCapacity = RoomType::max('max_occupancy') ?: 1;

        return view('bookings.wizard.step1_welcome', compact('guestCapacity'));
    }

    public function wizardWelcomeStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type'         => ['required', 'in:reserve,walk_in'],
            'check_in_date'=> ['required', 'date', 'after_or_equal:today'],
            'check_out_date'=> ['required', 'date', 'after:check_in_date'],
            'guest_count'  => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        session(['booking_wizard' => $validated]);

        return redirect()->route('booking.wizard.room');
    }

    public function wizardRoom(): View|RedirectResponse
    {
        $data = session('booking_wizard');
        if (! $data || ! isset($data['check_in_date'])) {
            return redirect()->route('booking.wizard.welcome');
        }

        $guestCount = (int) ($data['guest_count'] ?? 1);

        $rooms = Room::with('roomType')
            ->whereHas('roomType', function ($query) use ($data) {
                $query->where('max_occupancy', '>=', (int) ($data['guest_count'] ?? 1));
            })
            ->orderBy('room_number')
            ->get();

        $bookedDates = Booking::whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->select('check_in_date', 'check_out_date', 'room_number', 'room_type')
            ->get()
            ->map(fn($b) => [
                'title' => "Rm {$b->room_number} ({$b->room_type})",
                'start' => $b->check_in_date,
                'end'   => $b->check_out_date,
            ]);

        $bookedRoomNumbers = Booking::whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->pluck('room_number')
            ->unique()
            ->values();

        return view('bookings.wizard.step2_room', compact('rooms', 'data', 'guestCount', 'bookedDates', 'bookedRoomNumbers'));
    }

    public function wizardRoomStore(Request $request): RedirectResponse
    {
        $data = session('booking_wizard', []);

        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
        ]);

        $room = Room::with('roomType')->findOrFail($validated['room_id']);
        $guestCount = $data['guest_count'] ?? 1;

        if ($this->hasDateOverlap($room->id, $data['check_in_date'], $data['check_out_date'])) {
            return back()->withErrors(['room_id' => 'This room is already booked for the selected dates.'])->withInput();
        }

        if (! $this->validateOccupancy($guestCount, $room)) {
            return back()->withErrors(['room_id' => "Max {$room->roomType->max_occupancy} guest(s) for this room type."])->withInput();
        }

        $merged = array_merge($data, $validated);
        $merged = $this->prepareBookingData($merged, $room);
        session(['booking_wizard' => $merged]);

        return redirect()->route('booking.wizard.details');
    }

    public function wizardDetails(): View|RedirectResponse
    {
        $data = session('booking_wizard');
        if (! $data || ! isset($data['room_id'])) {
            return redirect()->route('booking.wizard.welcome');
        }

        $room = Room::with('roomType')->findOrFail($data['room_id']);
        return view('bookings.wizard.step3_details', compact('data', 'room'));
    }

    public function wizardDetailsStore(Request $request): RedirectResponse
    {
        $data = session('booking_wizard');
        if (! $data || ! isset($data['room_id'])) {
            return redirect()->route('booking.wizard.welcome');
        }

        $validated = $request->validate([
            'guest_name'      => ['required', 'string', 'max:255'],
            'guest_email'     => ['required', 'email', 'max:255'],
            'guest_phone'     => ['nullable', 'string', 'max:50'],
            'special_requests'=> ['nullable', 'string', 'max:1000'],
        ]);

        $uploadError = $this->validateFileUpload($request);
        if ($uploadError) {
            return redirect()->back()->withErrors(['id_image' => $uploadError])->withInput();
        }

        $request->validate([
            'id_image' => ['required', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
        ], [
            'id_image.max' => 'The uploaded ID image must be under 10 MB.',
            'id_image.mimes' => 'Only JPEG, PNG, or WebP files are allowed.',
        ]);

        $path = $request->file('id_image')->store('id_uploads', 'public');

        $merged = array_merge($data, $validated);
        $merged['id_image'] = $path;
        session(['booking_wizard' => $merged]);

        return redirect()->route('booking.wizard.confirm');
    }

    public function wizardConfirm(): View|RedirectResponse
    {
        $data = session('booking_wizard');
        if (! $data || ! isset($data['id_image'])) {
            return redirect()->route('booking.wizard.welcome');
        }

        $room = Room::with('roomType')->findOrFail($data['room_id']);
        return view('bookings.wizard.step4_confirm', compact('data', 'room'));
    }

    public function wizardConfirmStore(Request $request): RedirectResponse
    {
        $data = session('booking_wizard');
        if (! $data) {
            return redirect()->route('booking.wizard.welcome');
        }

        $request->validate([
            'payment_method'  => ['required', 'in:cash,credit_card,debit_card,gcash,bank_transfer,maya'],
            'transaction_id'  => [
                'nullable', 'string', 'max:100',
                function ($attribute, $value, $fail) use ($request) {
                    $digital = ['credit_card','debit_card','gcash','maya','bank_transfer'];
                    if (in_array($request->input('payment_method'), $digital) && empty(trim($value))) {
                        $fail('You must enter a reference ID before continuing.');
                    }
                },
            ],
            'payment_notes'   => ['nullable', 'string', 'max:500'],
        ], [
            'payment_method.required' => 'Please select a payment method.',
        ]);

        if ($this->hasDateOverlap($data['room_id'], $data['check_in_date'], $data['check_out_date'])) {
            session()->forget('booking_wizard');
            return redirect()->route('booking.wizard.room')
                ->withErrors(['room_id' => 'This room was just booked for those dates. Please choose another.']);
        }

        $room = Room::with('roomType')->findOrFail($data['room_id']);
        $paymentMethod = $request->input('payment_method');
        $totalPrice = (float) $data['total_price'];
        $bookingType = $data['type'] ?? 'reserve';

        $paymentStatus = 'unpaid';
        if ($paymentMethod === 'cash') {
            $paymentStatus = 'unpaid';
            $amountPaid = 0;
        } else {
            $amountPaid = $totalPrice;
            $paymentStatus = 'paid';
        }

        $booking = Booking::create([
            'user_id'          => auth()->id(),
            'guest_name'       => $data['guest_name'],
            'reservation_code' => $data['reservation_code'],
            'room_id'          => $data['room_id'],
            'room_number'      => $room->room_number,
            'room_type'        => $room->roomType->name ?? 'Unknown',
            'guest_count'      => $data['guest_count'],
            'check_in_date'    => $data['check_in_date'],
            'check_out_date'   => $data['check_out_date'],
            'total_price'      => $totalPrice,
            'status'           => $bookingType === 'walk_in' ? 'pending' : 'reserved',
            'type'             => $bookingType,
            'special_requests' => $data['special_requests'] ?? null,
            'id_image'         => $data['id_image'],
            'payment_method'   => $paymentMethod,
            'payment_status'   => $paymentStatus,
            'amount_paid'      => $amountPaid,
            'payment_date'     => $amountPaid > 0 ? now() : null,
            'transaction_id'   => $request->input('transaction_id'),
            'payment_notes'    => $request->input('payment_notes'),
        ]);

        $room->update(['status' => 'occupied']);

        $booking->user->notify(new BookingCreatedNotification($booking));

        \App\Models\User::where('role', 'admin')->each(function ($admin) use ($booking) {
            $admin->notify(new \App\Notifications\NewBookingNotification($booking));
        });

        session()->forget('booking_wizard');

        return redirect()->route('booking.success', $booking);
    }

    // ============================================================
    // HELPERS
    // ============================================================

    private function validateOccupancy(int $guestCount, Room $room): bool
    {
        $maxOccupancy = $room->roomType?->max_occupancy ?? 1;
        return $guestCount <= $maxOccupancy;
    }

    private function calculatePrice(Room $room, string $checkIn, string $checkOut): float
    {
        $basePrice = $room->roomType?->base_price ?? 0;
        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
        return $basePrice * max(1, $nights);
    }

    private function prepareBookingData(array $data, Room $room): array
    {
        $data['total_price'] = $this->calculatePrice($room, $data['check_in_date'], $data['check_out_date']);
        $bookingType = $data['type'] ?? session('booking_wizard.type', 'reserve');
        $data['reservation_code'] = $bookingType === 'walk_in' ? null : $this->generateReservationCode();
        $data['room_number'] = $room->room_number;
        $data['room_type'] = $room->roomType->name ?? 'Unknown';
        $data['status'] = $data['status'] ?? 'reserved';
        return $data;
    }

    private function generateReservationCode(): string
    {
        return 'INK-' . now()->format('Y') . '-' . str_pad(
            (Booking::whereYear('created_at', now()->year)->count() + 1),
            4,
            '0',
            STR_PAD_LEFT
        );
    }

    private function hasDateOverlap(int $roomId, string $checkIn, string $checkOut): bool
    {
        return Booking::where('room_id', $roomId)
            ->whereNotIn('status', ['cancelled', 'checked_out'])
            ->where('check_in_date', '<', $checkOut)
            ->where('check_out_date', '>', $checkIn)
            ->exists();
    }

    /**
     * Release a room to available only if no other active bookings exist for it.
     */
    private function tryReleaseRoom(Room $room): void
    {
        $hasActiveBooking = Booking::where('room_id', $room->id)
            ->whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->exists();

        if (! $hasActiveBooking) {
            $room->update(['status' => 'available']);
        }
    }

    private function validateFileUpload(Request $request): ?string
    {
        $uploadError = null;
        if ($request->hasFile('id_image')) {
            $file = $request->file('id_image');
            if (! $file->isValid()) {
                $uploadError = $file->getError();
            }
        }

        if ($uploadError === null) {
            $uploadError = $_FILES['id_image']['error'] ?? null;
        }

        if ($uploadError !== null && $uploadError !== UPLOAD_ERR_OK) {
            $errorMessage = match ($uploadError) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The uploaded ID image must be under 10 MB.',
                UPLOAD_ERR_PARTIAL => 'The uploaded ID image was only partially uploaded. Please try again.',
                UPLOAD_ERR_NO_FILE => 'Please select an ID image before continuing.',
                UPLOAD_ERR_NO_TMP_DIR => 'Server is missing a temporary upload folder. Please restart PHP or contact support.',
                UPLOAD_ERR_CANT_WRITE => 'The uploaded ID image could not be written to disk. Please check server file permissions.',
                UPLOAD_ERR_EXTENSION => 'The upload was stopped by the server. Please try a different image file.',
                default => 'No valid image was uploaded. Please select a JPEG, PNG, or WebP file under 10 MB.',
            };

            logger()->warning('Booking wizard image upload failed', [
                'error_code' => $uploadError,
                'has_file' => $request->hasFile('id_image'),
            ]);

            return $errorMessage;
        }

        return null;
    }
}
