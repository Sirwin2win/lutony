<?php
require '../config/db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT id,name FROM categories");
$categories = [];

while($row = $result->fetch_assoc()){
  $categories[] = $row;
}

echo json_encode($categories);
exit;
