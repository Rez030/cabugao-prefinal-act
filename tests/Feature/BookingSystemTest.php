<?php

use App\Models\User;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user can register via API', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '09171234567',
        'password' => 'securepassword123',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'message',
            'access_token',
            'token_type'
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'john@example.com',
    ]);
});

test('user can login via API', function () {
    $user = User::factory()->create([
        'email' => 'jane@example.com',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'jane@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'access_token',
            'token_type'
        ]);
});

test('authenticated user can create booking and list their bookings', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;
    $roomType = RoomType::factory()->create(['name' => 'Deluxe Suite']);
    $room = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '101',
        'status' => 'available',
    ]);

    // Create booking
    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/bookings', [
        'room_number' => $room->room_number,
        'room_type' => $roomType->name,
        'check_in_date' => '2026-08-01',
        'check_out_date' => '2026-08-05',
        'total_price' => 5000.00,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('success', true);

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'room_number' => '101',
    ]);

    // List bookings
    $listResponse = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/bookings');

    $listResponse->assertStatus(200)
        ->assertJsonCount(1);
});

test('booked room does not appear in wizard room selection for overlapping dates', function () {
    $user = User::factory()->create(['role' => 'admin']);
    $roomType = RoomType::factory()->create(['name' => 'Deluxe Suite']);
    $bookedRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '201',
        'status' => 'available',
    ]);
    $otherRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '202',
        'status' => 'available',
    ]);

    Booking::create([
        'user_id' => $user->id,
        'room_id' => $bookedRoom->id,
        'guest_name' => 'Booked Guest',
        'guest_count' => 2,
        'status' => 'reserved',
        'type' => 'reserve',
        'room_type' => $roomType->name,
        'room_number' => $bookedRoom->room_number,
        'check_in_date' => '2026-08-10',
        'check_out_date' => '2026-08-12',
        'total_price' => 1000,
    ]);

    $response = $this->actingAs($user)
        ->withSession(['booking_wizard' => [
            'type' => 'reserve',
            'check_in_date' => '2026-08-11',
            'check_out_date' => '2026-08-13',
            'guest_count' => 2,
        ]])
        ->get(route('booking.wizard.room'));

    $response->assertOk();
    $response->assertSee('Room 202');
    $response->assertSee('Room 201');
    $response->assertSee('Booked');
});

test('api availability excludes overlapping booked rooms', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;
    $roomType = RoomType::factory()->create(['name' => 'Standard Double']);
    $bookedRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '201',
        'status' => 'available',
    ]);

    Booking::create([
        'user_id' => $user->id,
        'room_id' => $bookedRoom->id,
        'guest_name' => 'Booked Guest',
        'guest_count' => 2,
        'status' => 'confirmed',
        'type' => 'reserve',
        'room_type' => $roomType->name,
        'room_number' => $bookedRoom->room_number,
        'check_in_date' => '2026-08-10',
        'check_out_date' => '2026-08-12',
        'total_price' => 1000,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/availability?check_in_date=2026-08-11&check_out_date=2026-08-13');

    $response->assertOk();
    expect($response->json('available_rooms'))->not->toContain('201');
});

test('homepage excludes booked rooms from available rooms list', function () {
    $user = User::factory()->create();
    $roomType = RoomType::factory()->create(['name' => 'Deluxe Suite']);
    $bookedRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '201',
        'status' => 'available',
    ]);

    Booking::create([
        'user_id' => $user->id,
        'room_id' => $bookedRoom->id,
        'guest_name' => 'Booked Guest',
        'guest_count' => 2,
        'status' => 'reserved',
        'type' => 'reserve',
        'room_type' => $roomType->name,
        'room_number' => $bookedRoom->room_number,
        'check_in_date' => '2026-08-10',
        'check_out_date' => '2026-08-12',
        'total_price' => 1000,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertDontSee('Room 201');
});

test('admin dashboard counts active bookings as occupied rooms', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $roomType = RoomType::factory()->create(['name' => 'Deluxe Suite']);
    $room = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '201',
        'status' => 'available',
    ]);

    Booking::create([
        'user_id' => $admin->id,
        'room_id' => $room->id,
        'guest_name' => 'Admin Guest',
        'guest_count' => 2,
        'status' => 'reserved',
        'type' => 'reserve',
        'room_type' => $roomType->name,
        'room_number' => $room->room_number,
        'check_in_date' => '2026-08-10',
        'check_out_date' => '2026-08-12',
        'total_price' => 1000,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertViewHas('stats', function (array $stats) {
        return $stats['available_rooms'] === 0 && $stats['occupied_rooms'] === 1;
    });
});

test('admin room statistics count booked rooms as occupied', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $roomType = RoomType::factory()->create(['name' => 'Deluxe Suite']);
    $room = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_number' => '201',
        'status' => 'available',
    ]);

    Booking::create([
        'user_id' => $admin->id,
        'room_id' => $room->id,
        'guest_name' => 'Admin Guest',
        'guest_count' => 2,
        'status' => 'confirmed',
        'type' => 'reserve',
        'room_type' => $roomType->name,
        'room_number' => $room->room_number,
        'check_in_date' => '2026-08-10',
        'check_out_date' => '2026-08-12',
        'total_price' => 1000,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.rooms.stats'));

    $response->assertOk();
    $response->assertViewHas('stats', function (array $stats) {
        return $stats['available'] === 0 && $stats['occupied'] === 1;
    });
});
