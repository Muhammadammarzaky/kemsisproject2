<?php
$host = "db";
$user = "root";
$pass = "root";
$db   = "app_db";

$max_retries = 5;
$retry = 0;

while ($retry < $max_retries) {
    $conn = new mysqli($host, $user, $pass, $db);

    if (!$conn->connect_error) {
        break;
    }

    $retry++;
    sleep(2);
}

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>