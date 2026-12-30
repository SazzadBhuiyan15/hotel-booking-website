<?php
$configFile = __DIR__ . '/config.php';
if (file_exists($configFile)) { require $configFile; }
if (!defined('DB_DRIVER')) { define('DB_DRIVER', 'sqlite'); }

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    if (DB_DRIVER === 'mysql') {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    } else {
        $pdo = new PDO('sqlite:' . __DIR__ . '/hotel.sqlite');
        $pdo->exec("CREATE TABLE IF NOT EXISTS rooms (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, price_per_night REAL, capacity INTEGER, amenities TEXT)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (id INTEGER PRIMARY KEY AUTOINCREMENT, room_id INTEGER, guest_name TEXT, guest_email TEXT, check_in TEXT, check_out TEXT, total_price REAL, status TEXT DEFAULT 'confirmed')");
        if ((int)$pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn() === 0) {
            $pdo->exec("INSERT INTO rooms (name, price_per_night, capacity, amenities) VALUES ('Deluxe King Room',8500,2,'Wi-Fi, Breakfast, City view'),('Family Suite',14000,4,'Wi-Fi, Breakfast, Living area'),('Standard Twin Room',5500,2,'Wi-Fi, Garden view')");
        }
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}

function isAvailable(int $roomId, string $in, string $out): bool {
    $stmt = db()->prepare("SELECT COUNT(*) FROM bookings WHERE room_id = ? AND status = 'confirmed' AND check_in < ? AND check_out > ?");
    $stmt->execute([$roomId, $out, $in]);
    return (int)$stmt->fetchColumn() === 0;
}
