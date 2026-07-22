<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Download an image from URL and store it, returning the storage path.
     * Falls back to null gracefully if the download fails.
     */
    private function downloadImage(string $url, string $filename): ?string
    {
        try {
            $contents = file_get_contents($url);
            if ($contents === false) return null;
            $path = 'rooms/' . $filename;
            Storage::disk('public')->put($path, $contents);
            return $path;
        } catch (\Throwable $e) {
            $this->command?->warn("Could not download image: {$url}");
            return null;
        }
    }

    public function run(): void
    {
        // ── Users ─────────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'InnKeep Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $guestUser = User::firstOrCreate(
            ['email' => 'guest@example.com'],
            ['name' => 'Test Guest', 'password' => Hash::make('password'), 'role' => 'guest']
        );

        // ── Unique room images (one per room number) ──────────────
        $roomImages = [
            '101' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
            '102' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80',
            '103' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            '104' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            '105' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
            '106' => 'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=800&q=80',
            '107' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80',
            '108' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
            '109' => 'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&q=80',
            '110' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            '201' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            '202' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            '203' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
            '204' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            '205' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
            '206' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
            '207' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80',
            '208' => 'https://images.unsplash.com/photo-1560185007-5f0bb1866cab?w=800&q=80',
            '209' => 'https://images.unsplash.com/photo-1560185008-b033106af5c8?w=800&q=80',
            '210' => 'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=800&q=80',
            '301' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80',
            '302' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
            '303' => 'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&q=80',
            '304' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            '305' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            '306' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            '307' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
            '308' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            '309' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
            '310' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
            '209' => 'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=800&q=80',
            '401' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80',
            '402' => 'https://images.unsplash.com/photo-1560185007-5f0bb1866cab?w=800&q=80',
            '403' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80',
            '404' => 'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=800&q=80',
            '405' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            '406' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            '501' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            '502' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            '503' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            '504' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            '505' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
            '601' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            '602' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
            '603' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
            '604' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80',
            '605' => 'https://images.unsplash.com/photo-1560185007-5f0bb1866cab?w=800&q=80',
            '701' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            '702' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            '703' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            '801' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
        ];

        // ── Room Types with Unsplash images ───────────────────────
        $types = [
            [
                'name'          => 'Standard Single',
                'description'   => 'A compact and efficient room designed for solo travelers. Features a single bed, work desk, and ensuite bathroom.',
                'base_price'    => 1200.00,
                'max_occupancy' => 1,
                'image_url'     => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
                'rooms'         => [
                    ['number' => '101', 'floor' => 1],
                    ['number' => '102', 'floor' => 1],
                    ['number' => '103', 'floor' => 1],
                    ['number' => '104', 'floor' => 1],
                    ['number' => '105', 'floor' => 1],
                    ['number' => '106', 'floor' => 1],
                ],
            ],
            [
                'name'          => 'Standard Double',
                'description'   => 'Comfortable double room with a queen-size bed, modern amenities, and a cozy atmosphere for couples or solo guests.',
                'base_price'    => 1800.00,
                'max_occupancy' => 2,
                'image_url'     => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
                'rooms'         => [
                    ['number' => '107', 'floor' => 1],
                    ['number' => '108', 'floor' => 1],
                    ['number' => '109', 'floor' => 1],
                    ['number' => '110', 'floor' => 1],
                    ['number' => '201', 'floor' => 2],
                    ['number' => '202', 'floor' => 2],
                    ['number' => '203', 'floor' => 2],
                    ['number' => '204', 'floor' => 2],
                ],
            ],
            [
                'name'          => 'Twin Room',
                'description'   => 'Two single beds in a bright, clean layout perfect for friends or colleagues traveling together. Includes a shared work desk.',
                'base_price'    => 2000.00,
                'max_occupancy' => 2,
                'image_url'     => 'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=800&q=80',
                'rooms'         => [
                    ['number' => '205', 'floor' => 2],
                    ['number' => '206', 'floor' => 2],
                    ['number' => '207', 'floor' => 2],
                    ['number' => '208', 'floor' => 2],
                    ['number' => '209', 'floor' => 2],
                    ['number' => '210', 'floor' => 2],
                ],
            ],
            [
                'name'          => 'Superior Room',
                'description'   => 'A step above standard, the Superior Room offers upgraded furnishings, a larger work desk, and a partial city or garden view.',
                'base_price'    => 2800.00,
                'max_occupancy' => 2,
                'image_url'     => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80',
                'rooms'         => [
                    ['number' => '301', 'floor' => 3],
                    ['number' => '302', 'floor' => 3],
                    ['number' => '303', 'floor' => 3],
                    ['number' => '304', 'floor' => 3],
                    ['number' => '305', 'floor' => 3],
                    ['number' => '306', 'floor' => 3],
                ],
            ],
            [
                'name'          => 'Deluxe Room',
                'description'   => 'Spacious deluxe room with a king-size bed, floor-to-ceiling windows, city views, premium minibar, and luxurious bath amenities.',
                'base_price'    => 3800.00,
                'max_occupancy' => 2,
                'image_url'     => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80',
                'rooms'         => [
                    ['number' => '401', 'floor' => 4],
                    ['number' => '402', 'floor' => 4],
                    ['number' => '403', 'floor' => 4],
                    ['number' => '404', 'floor' => 4],
                    ['number' => '405', 'floor' => 4],
                    ['number' => '406', 'floor' => 4],
                ],
            ],
            [
                'name'          => 'Garden View Room',
                'description'   => "A peaceful retreat overlooking the hotel's lush private garden. Features natural wood accents, a reading nook, and rainfall shower.",
                'base_price'    => 3200.00,
                'max_occupancy' => 2,
                'image_url'     => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
                'rooms'         => [
                    ['number' => '307', 'floor' => 3],
                    ['number' => '308', 'floor' => 3],
                    ['number' => '309', 'floor' => 3],
                    ['number' => '310', 'floor' => 3],
                ],
            ],
            [
                'name'          => 'Junior Suite',
                'description'   => 'An elegant suite with a separate seating area, walk-in closet, espresso machine, and stunning panoramic views of the city skyline.',
                'base_price'    => 5500.00,
                'max_occupancy' => 3,
                'image_url'     => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
                'rooms'         => [
                    ['number' => '501', 'floor' => 5],
                    ['number' => '502', 'floor' => 5],
                    ['number' => '503', 'floor' => 5],
                    ['number' => '504', 'floor' => 5],
                    ['number' => '505', 'floor' => 5],
                ],
            ],
            [
                'name'          => 'Family Room',
                'description'   => 'Designed for families, this spacious room features two queen beds, a sofa bed, child-safe fixtures, and a dedicated play corner.',
                'base_price'    => 4800.00,
                'max_occupancy' => 4,
                'image_url'     => 'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&q=80',
                'rooms'         => [
                    ['number' => '601', 'floor' => 6],
                    ['number' => '602', 'floor' => 6],
                    ['number' => '603', 'floor' => 6],
                    ['number' => '604', 'floor' => 6],
                    ['number' => '605', 'floor' => 6],
                ],
            ],
            [
                'name'          => 'Executive Suite',
                'description'   => 'A luxurious suite with a dedicated living room, dining area, butler service on call, and access to the exclusive executive lounge.',
                'base_price'    => 8500.00,
                'max_occupancy' => 3,
                'image_url'     => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
                'rooms'         => [
                    ['number' => '701', 'floor' => 7],
                    ['number' => '702', 'floor' => 7],
                    ['number' => '703', 'floor' => 7],
                ],
            ],
            [
                'name'          => 'Presidential Suite',
                'description'   => 'The pinnacle of luxury. A full-floor suite with private elevator, grand piano, wine cellar, chef\'s kitchen, and 360° panoramic views.',
                'base_price'    => 18000.00,
                'max_occupancy' => 4,
                'image_url'     => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
                'rooms'         => [
                    ['number' => '801', 'floor' => 8],
                ],
            ],
        ];

        $this->command?->info('Seeding room types and downloading images...');

        foreach ($types as $typeData) {
            $imageUrl = $typeData['image_url'];
            $rooms    = $typeData['rooms'];
            unset($typeData['image_url'], $typeData['rooms']);

            // Download the room type cover image
            $slug      = strtolower(str_replace(' ', '-', $typeData['name']));
            $imagePath = $this->downloadImage($imageUrl, "type-{$slug}.jpg");
            $typeData['image'] = $imagePath;

            $roomType = RoomType::create($typeData);
            $this->command?->line("  ✓ {$roomType->name}");

            // Create each named room for this type
            foreach ($rooms as $roomDef) {
                // Use unique image for this room number
                $roomImgUrl = $roomImages[$roomDef['number']] ?? $imageUrl;
                $roomImg = $this->downloadImage($roomImgUrl, "room-{$roomDef['number']}.jpg");

                Room::create([
                    'room_type_id' => $roomType->id,
                    'room_number'  => $roomDef['number'],
                    'floor'        => $roomDef['floor'],
                    'status'       => 'available',
                    'image'        => $roomImg,
                ]);
            }
        }

        // ── Guests ────────────────────────────────────────────────
        Guest::factory()->count(15)->create();

        // ── Bookings — only 3 occupied rooms, rest available ──────
        $guests   = Guest::all();
        $counter  = 1;

        // Pick 3 specific rooms to be occupied with active bookings
        $occupiedRooms = [
            Room::where('room_number', '301')->first(),
            Room::where('room_number', '502')->first(),
            Room::where('room_number', '701')->first(),
        ];

        $bookingData = [
            ['check_in' => now()->subDays(2), 'check_out' => now()->addDays(3)],
            ['check_in' => now()->addDays(1), 'check_out' => now()->addDays(5)],
            ['check_in' => now()->addDays(4), 'check_out' => now()->addDays(8)],
        ];

        foreach ($occupiedRooms as $i => $room) {
            if (! $room) continue;
            $guest   = $guests->random();
            $checkIn = $bookingData[$i]['check_in'];
            $checkOut = $bookingData[$i]['check_out'];
            $nights   = max(1, $checkOut->diffInDays($checkIn));

            Booking::create([
                'user_id'          => $guestUser->id,
                'guest_name'       => $guest->full_name,
                'reservation_code' => 'INK-' . now()->format('Y') . '-' . str_pad($counter++, 4, '0', STR_PAD_LEFT),
                'room_id'          => $room->id,
                'guest_count'      => rand(1, $room->roomType->max_occupancy ?? 1),
                'check_in_date'    => $checkIn->format('Y-m-d'),
                'check_out_date'   => $checkOut->format('Y-m-d'),
                'room_type'        => $room->roomType->name,
                'room_number'      => $room->room_number,
                'total_price'      => $room->roomType->base_price * $nights,
                'status'           => 'reserved',
                'special_requests' => null,
                'id_image'         => null,
            ]);

            $room->update(['status' => 'occupied']);
        }

        $this->command?->info('Seeding complete!');
    }
}
