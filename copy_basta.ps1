$source = "D:\Prelim_Hotel_Renz\basta_hotel"
$dest = "d:\cabugao\cabugao-prefinal-act"

# Create directories if they don't exist
New-Item -ItemType Directory -Force -Path "$dest\app\Http\Requests" | Out-Null
New-Item -ItemType Directory -Force -Path "$dest\resources\views\layouts" | Out-Null
New-Item -ItemType Directory -Force -Path "$dest\resources\views\partials" | Out-Null
New-Item -ItemType Directory -Force -Path "$dest\public\css" | Out-Null

# Migrations
Copy-Item "$source\database\migrations\2026_07_01_000001_create_room_types_table.php" -Destination "$dest\database\migrations\"
Copy-Item "$source\database\migrations\2026_07_01_000002_create_rooms_table.php" -Destination "$dest\database\migrations\"
Copy-Item "$source\database\migrations\2026_07_01_044302_add_image_to_rooms_table.php" -Destination "$dest\database\migrations\"
Copy-Item "$source\database\migrations\2026_07_01_151727_add_image_to_room_types_table.php" -Destination "$dest\database\migrations\"

# Models
Copy-Item "$source\app\Models\Room.php" -Destination "$dest\app\Models\"
Copy-Item "$source\app\Models\RoomType.php" -Destination "$dest\app\Models\"

# Controllers
Copy-Item "$source\app\Http\Controllers\BookingController.php" -Destination "$dest\app\Http\Controllers\"
Copy-Item "$source\app\Http\Controllers\RoomController.php" -Destination "$dest\app\Http\Controllers\"
Copy-Item "$source\app\Http\Controllers\RoomTypeController.php" -Destination "$dest\app\Http\Controllers\"
Copy-Item "$source\app\Http\Controllers\GuestController.php" -Destination "$dest\app\Http\Controllers\"
Copy-Item "$source\app\Http\Controllers\ProfileController.php" -Destination "$dest\app\Http\Controllers\"
Copy-Item "$source\app\Http\Controllers\AuthController.php" -Destination "$dest\app\Http\Controllers\"
Copy-Item "$source\app\Http\Controllers\Auth" -Destination "$dest\app\Http\Controllers\" -Recurse -Force

# Requests
Copy-Item "$source\app\Http\Requests\*" -Destination "$dest\app\Http\Requests\" -Recurse -Force

# Routes
Copy-Item "$source\routes\auth.php" -Destination "$dest\routes\"

# Views
Copy-Item "$source\resources\views\layouts\app.blade.php" -Destination "$dest\resources\views\layouts\" -Force
Copy-Item "$source\resources\views\partials\flash.blade.php" -Destination "$dest\resources\views\partials\" -Force
Copy-Item "$source\resources\views\dashboard.blade.php" -Destination "$dest\resources\views\" -Force
Copy-Item "$source\resources\views\guest.blade.php" -Destination "$dest\resources\views\" -Force
Copy-Item "$source\resources\views\bookings" -Destination "$dest\resources\views\" -Recurse -Force
Copy-Item "$source\resources\views\rooms" -Destination "$dest\resources\views\" -Recurse -Force
Copy-Item "$source\resources\views\room-types" -Destination "$dest\resources\views\" -Recurse -Force
Copy-Item "$source\resources\views\guests" -Destination "$dest\resources\views\" -Recurse -Force
Copy-Item "$source\resources\views\auth" -Destination "$dest\resources\views\" -Recurse -Force

# Assets
Copy-Item "$source\public\css\app.css" -Destination "$dest\public\css\" -Force

Write-Output "Copy completed successfully."
