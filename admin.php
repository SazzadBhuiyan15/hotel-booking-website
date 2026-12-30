<?php require 'db.php';
$rows = db()->query("SELECT b.*, r.name AS room FROM bookings b JOIN rooms r ON r.id = b.room_id ORDER BY b.id DESC")->fetchAll(PDO::FETCH_ASSOC); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Reservations</title>
<link rel="stylesheet" href="style.css"></head><body><main>
<h1>Reservations</h1>
<table><tr><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?><tr>
<td><?= htmlspecialchars($r['guest_name']) ?></td><td><?= htmlspecialchars($r['room']) ?></td>
<td><?= $r['check_in'] ?></td><td><?= $r['check_out'] ?></td>
<td>BDT <?= number_format($r['total_price']) ?></td><td><?= htmlspecialchars($r['status']) ?></td>
</tr><?php endforeach; ?></table>
</main></body></html>
