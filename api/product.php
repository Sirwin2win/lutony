<?php
require '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["status"=>"error","message"=>"Invalid request"]);
  exit;
}

$name = trim($_POST['name'] ?? '');
$price = $_POST['price'] ?? '';
$category_id = $_POST['category_id'] ?? '';
$description = trim($_POST['description'] ?? '');

if (!$name || !$price || !$category_id || !isset($_FILES['image'])) {
  echo json_encode(["status"=>"error","message"=>"All fields required"]);
  exit;
}

/* image handling */
$allowed = ['jpg','jpeg','png','webp','avif'];
$ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
  echo json_encode(["status"=>"error","message"=>"Invalid image type"]);
  exit;
}

$imgName = uniqid().".".$ext;
$uploadPath = "../uploads/".$imgName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
  echo json_encode(["status"=>"error","message"=>"Upload failed"]);
  exit;
}

/* insert product */
$stmt = $conn->prepare(
  "INSERT INTO products (category_id,name,price,image,description)
   VALUES (?,?,?,?,?)"
);
$stmt->bind_param("sssss", $category_id, $name, $price, $imgName, $description);

if ($stmt->execute()) {
  echo json_encode(["status"=>"success","message"=>"Product created"]);
} else {
  echo json_encode(["status"=>"error","message"=>"DB error"]);
}
exit;
