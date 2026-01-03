<?php
require '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["status"=>"error","message"=>"Invalid request"]);
  exit;
}

$id = intval($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');

if (!$id || !$name) {
  echo json_encode(["status"=>"error","message"=>"Invalid data"]);
  exit;
}

$stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
$stmt->bind_param("si", $name, $id);

if ($stmt->execute()) {
  echo json_encode(["status"=>"success","message"=>"Category updated"]);
} else {
  echo json_encode(["status"=>"error","message"=>"Update failed"]);
}
exit;
