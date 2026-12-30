CREATE DATABASE IF NOT EXISTS hotel_booking;
USE hotel_booking;
CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  price_per_night DECIMAL(10,2) NOT NULL,
  capacity INT NOT NULL,
  amenities VARCHAR(255)
);
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  guest_name VARCHAR(120) NOT NULL,
  guest_email VARCHAR(160) NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status VARCHAR(20) DEFAULT 'confirmed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (room_id) REFERENCES rooms(id)
);
INSERT INTO rooms (name, price_per_night, capacity, amenities) VALUES
('Deluxe King Room', 8500, 2, 'Wi-Fi, Breakfast, City view'),
('Family Suite', 14000, 4, 'Wi-Fi, Breakfast, Living area'),
('Standard Twin Room', 5500, 2, 'Wi-Fi, Garden view');
