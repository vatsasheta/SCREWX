<?php
// -----------------------------------------------
// ScrewX — Database Connection
// Edit these values to match your XAMPP setup
// -----------------------------------------------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default is empty
define('DB_NAME', 'screwx');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(
        "<div style='font-family:sans-serif;padding:40px;background:#1a1a1a;color:#f87171;'>" .
        "<strong>Database Error:</strong> " . $conn->connect_error .
        "<br><br>Make sure MySQL is running in XAMPP and you have run <code>setup.sql</code> in phpMyAdmin." .
        "</div>"
    );
}

$conn->set_charset("utf8mb4");
?>
