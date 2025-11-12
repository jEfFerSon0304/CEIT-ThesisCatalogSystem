<?php

date_default_timezone_set('Asia/Manila');

$servername = "localhost";
$username = "rhinlogu_admin_thesisCatalog";
$password = "D1X7Vp7h?2.8";
$dbname = "rhinlogu_user_thesisCatalog";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Endpoint