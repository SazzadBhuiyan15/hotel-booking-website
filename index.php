<?php require 'db.php'; $rooms = db()->query("SELECT * FROM rooms")->fetchAll(PDO::FETCH_ASSOC); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Hotel Booking</title>
<link rel="stylesheet" href="style.css"></head><body>
<header><h1>Hotel Booking</h1><p>Browse rooms and reserve your stay.</p></header>
<main>
<?php foreach ($rooms as $room): ?>
  <article class="card">
    <h2><?= htmlspecialchars($room['name']) ?></h2>
    <p>Capacity: <?= (int)$room['capacity'] ?> guests</p>
    <p><?= htmlspecialchars($room['amenities']) ?></p>
    <p class="price">BDT <?= number_format($room['price_per_night']) ?> / night</p>
    <a class="btn" href="book.php?room_id=<?= (int)$room['id'] ?>">Book now</a>
  </article>
<?php endforeach; ?>
</main></body></html>
