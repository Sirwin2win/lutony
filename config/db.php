<?php
$conn = new mysqli("localhost", "root", "", "lutony");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected Successfully"
?>