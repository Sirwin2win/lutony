<?php
require '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["status"=>"error","message"=>"Invalid request"]);
  exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
  echo json_encode(["status"=>"error","message"=>"Invalid product"]);
  exit;
}

/* get image name */
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
  echo json_encode(["status"=>"error","message"=>"Product not found"]);
  exit;
}

/* delete product */
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

  /* delete image file */
  $imgPath = "../uploads/".$product['image'];
  if (file_exists($imgPath)) {
    unlink($imgPath);
  }

  echo json_encode(["status"=>"success","message"=>"Product deleted"]);
} else {
  echo json_encode(["status"=>"error","message"=>"Delete failed"]);
}
exit;
