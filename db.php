
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "occasio_db"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>