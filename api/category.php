<?php
require '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["status"=>"error","message"=>"Invalid request"]);
  exit;
}

$name = trim($_POST['name'] ?? '');
// $price = $_POST['price'] ?? '';
// $category_id = $_POST['category_id'] ?? '';
// $description = trim($_POST['description'] ?? '');

if (!$name ) {
  echo json_encode(["status"=>"error","message"=>"All fields required"]);
  exit;
}
/* insert product */
$stmt = $conn->prepare(
  "INSERT INTO categories (name)
   VALUES (?)"
);
$stmt->bind_param("s", $name);

if ($stmt->execute()) {
  echo json_encode(["status"=>"success","message"=>"Category created"]);
} else {
  echo json_encode(["status"=>"error","message"=>"DB error"]);
}
exit;
