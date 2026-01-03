<?php
require '../config/db.php';
session_start();

header('Content-Type: application/json');

$email = trim($_POST['email']);
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode(["status" => "error", "message" => "Invalid credentials"]);
    exit;
}

// login success
$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];

echo json_encode([
    "status" => "success",
    "message" => "Login successful"
]);
