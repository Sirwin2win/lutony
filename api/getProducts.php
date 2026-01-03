<?php
require '../config/db.php';
// header('Content-Type: application/json');

$sql = "
SELECT p.id, p.name, p.price, p.image, p.description,
       c.name AS category
FROM products p
JOIN categories c ON p.category_id = c.id
ORDER BY p.id DESC
";

$result = $conn->query($sql);
$products = [];

while($row = $result->fetch_assoc()){
  $products[] = $row;
}

echo json_encode($products);
// echo $products;
exit;
