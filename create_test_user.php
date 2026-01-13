<?php
require __DIR__ . '/bootstrap/app.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SectionRoom;
use App\Models\User;

// Create a section room if it doesn't exist
$room = SectionRoom::firstOrCreate(['naziv' => 'Default']);

// Create a test user
$user = User::create([
    'first_name' => 'Test',
    'last_name' => 'User',
    'name' => 'testuser',
    'email' => 'test@example.com',
    'password' => bcrypt('password123'),
    'role_id' => 1,
    'section_room_id' => $room->id,
]);

echo "User created successfully!\n";
echo "Username: testuser\n";
echo "Password: password123\n";
echo "Role: Admin (role_id: 1)\n";
