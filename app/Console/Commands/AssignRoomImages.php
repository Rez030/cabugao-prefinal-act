<?php

namespace App\Console\Commands;

use App\Models\Room;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class AssignRoomImages extends Command
{
    protected $signature = 'rooms:assign-images';
    protected $description = 'Assign unique Unsplash images to each room within its type (no data loss)';

    private array $imagesByType = [
        'Standard Single' => [
            'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80',
            'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
            'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=800&q=80',
        ],
        'Standard Double' => [
            'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80',
            'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
            'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&q=80',
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
            'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
        ],
        'Twin Room' => [
            'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
            'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80',
            'https://images.unsplash.com/photo-1560185007-5f0bb1866cab?w=800&q=80',
            'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=800&q=80',
            'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
        ],
        'Superior Room' => [
            'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80',
            'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
            'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&q=80',
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
        ],
        'Deluxe Room' => [
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80',
            'https://images.unsplash.com/photo-1560185007-5f0bb1866cab?w=800&q=80',
            'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=800&q=80',
            'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=800&q=80',
            'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
        ],
        'Garden View Room' => [
            'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
            'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
            'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
        ],
        'Junior Suite' => [
            'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
        ],
        'Family Room' => [
            'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80',
            'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80',
            'https://images.unsplash.com/photo-1560185007-5f0bb1866cab?w=800&q=80',
        ],
        'Executive Suite' => [
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
        ],
        'Presidential Suite' => [
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
        ],
    ];

    public function handle(): int
    {
        $rooms = Room::with('roomType')->get();
        $updated = 0;
        $skipped = 0;

        foreach ($rooms as $room) {
            $typeName = $room->roomType->name ?? null;
            if (! $typeName || ! isset($this->imagesByType[$typeName])) {
                $this->warn("  ⚠ Room {$room->room_number} — unknown type: {$typeName}");
                $skipped++;
                continue;
            }

            $images = $this->imagesByType[$typeName];
            $index  = $room->id % count($images);
            $url    = $images[$index];

            $filename = "room-{$room->room_number}.jpg";
            $path     = 'rooms/' . $filename;

            try {
                $contents = @file_get_contents($url);
                if ($contents !== false) {
                    Storage::disk('public')->put($path, $contents);
                    $room->update(['image' => $path]);
                    $this->info("  ✓ Room {$room->room_number} ({$typeName}) → {$filename}");
                    $updated++;
                } else {
                    $this->warn("  ⚠ Could not download: {$url}");
                    $skipped++;
                }
            } catch (\Throwable) {
                $this->warn("  ⚠ Error downloading for Room {$room->room_number}");
                $skipped++;
            }
        }

        $this->newLine();
        $this->info("Done! Updated: {$updated}, Skipped: {$skipped}");
        return Command::SUCCESS;
    }
}
