<?php
// === EDIT THESE with the values from your InfinityFree MySQL Databases page ===
$DB_HOST = 'sqlXXX.infinityfree.com';
$DB_USER = 'if0_XXXXXXXX';
$DB_PASS = 'your_password';
$DB_NAME = 'if0_XXXXXXXX_bakery';

session_start();
mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($db->connect_errno) { die('Database connection failed. Check config.php.'); }
$db->set_charset('utf8mb4');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function peso($n) { return '₱' . number_format((float)$n, 2); }
function cart_count() { return array_sum($_SESSION['cart'] ?? []); }
function is_staff() { return isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin','staff']); }
