# Hotel Booking Website

A full-stack hotel booking system built with PHP and MySQL. Guests can browse rooms, check availability for chosen dates, and make a booking. An admin view lists all reservations.

## Features
- Room listing with price per night, capacity and amenities
- Date based availability check that prevents double booking
- Booking form with guest details and total price calculation
- Admin page listing reservations with status
- Prepared statements throughout to prevent SQL injection

## Tech stack
PHP 8, MySQL (schema included), HTML, CSS. A SQLite fallback is included so the demo runs without a MySQL server.

## Setup
1. Clone the repository.
2. Quick demo with SQLite: `php -S localhost:8000` then open http://localhost:8000 . The demo database is created and seeded automatically.
3. MySQL mode: import `schema.sql`, copy `config.example.php` to `config.php`, fill in your credentials, and set `DB_DRIVER` to `mysql`.

## Screenshots
Screenshots will be added after deployment. Placeholder images can be placed in `docs/screenshots/`.

## Author
Md Sazzad Hossain Bhuiyan. Portfolio: https://sazzadbhuiyan.github.io/
