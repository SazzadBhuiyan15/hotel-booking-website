<?php
require 'db.php';
$roomId = (int)($_GET['room_id'] ?? $_POST['room_id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$roomId]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$room) { http_response_code(404); exit('Room not found.'); }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = $_POST['check_in']; $out = $_POST['check_out'];
    $nights = (strtotime($out) - strtotime($in)) / 86400;
    if ($nights < 1) { $message = 'Check-out must be after check-in.'; }
    elseif (!isAvailable($roomId, $in, $out)) { $message = 'Sorry, this room is not available for those dates.'; }
    else {
        $total = $nights * $room['price_per_night'];
        $ins = db()->prepare("INSERT INTO bookings (room_id, guest_name, guest_email, check_in, check_out, total_price) VALUES (?,?,?,?,?,?)");
        $ins->execute([$roomId, $_POST['guest_name'], $_POST['guest_email'], $in, $out, $total]);
        $message = 'Booking confirmed. Total: BDT ' . number_format($total);
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Book <?= htmlspecialchars($room['name']) ?></title>
<link rel="stylesheet" href="style.css"></head><body><main>
<h1><?= htmlspecialchars($room['name']) ?></h1>
<?php if ($message): ?><p class="notice"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="post">
  <input type="hidden" name="room_id" value="<?= $roomId ?>">
  <label>Full name <input name="guest_name" required></label>
  <label>Email <input type="email" name="guest_email" required></label>
  <label>Check-in <input type="date" name="check_in" required></label>
  <label>Check-out <input type="date" name="check_out" required></label>
  <button class="btn" type="submit">Confirm booking</button>
</form>
<p><a href="index.php">Back to rooms</a></p>
</main></body></html>
