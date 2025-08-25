<?php
// === Konfigurasi Database ===
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'admin';
$DB_PASS = getenv('DB_PASS') ?: 'admin123';
$DB_NAME = getenv('DB_NAME') ?: 'produk_db';

$db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($db->connect_error) { die('DB error: ' . $db->connect_error); }

// === Konfigurasi OkeConnect (placeholder) ===
define('OKE_API_KEY', getenv('OKE_API_KEY') ?: 'your_api_key_here');
define('OKE_API_SECRET', getenv('OKE_API_SECRET') ?: 'your_api_secret_here');

// === Admin default ===
define('ADMIN_USER', getenv('ADMIN_USER') ?: 'admin');
// Hash default: password 'admin12345' (ubah di produksi)
define('ADMIN_PASS_HASH', getenv('ADMIN_PASS_HASH') ?: '$2y$10$8gqXQn8gYcVYc1m7fA3pZuz0r2C4U9b8K0b8mCq6wKqXoXg6j0pN2');
