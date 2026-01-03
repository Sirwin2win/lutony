<?php
require '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["status"=>"error","message"=>"Invalid request"]);
  exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
  echo json_encode(["status"=>"error","message"=>"Invalid category"]);
  exit;
}

/* check if products exist */
$stmt = $conn->prepare("SELECT COUNT(*) total FROM products WHERE category_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$count = $stmt->get_result()->fetch_assoc()['total'];

if ($count > 0) {
  echo json_encode([
    "status"=>"error",
    "message"=>"Cannot delete category with products"
  ]);
  exit;
}

/* delete category */
$stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  echo json_encode(["status"=>"success","message"=>"Category deleted"]);
} else {
  echo json_encode(["status"=>"error","message"=>"Delete failed"]);
}
exit;
