<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$product_code = $_POST['product_code'];
$product_name = $_POST['product_name'];
$category_id = $_POST['category_id'];
$supplier_id = $_POST['supplier_id'];
$cost_price = $_POST['cost_price'];
$selling_price = $_POST['selling_price'];

$stmt = $conn->prepare(
"INSERT INTO products
(
product_code,
product_name,
category_id,
supplier_id,
cost_price,
selling_price
)

VALUES
(?,?,?,?,?,?)"
);

$stmt->bind_param(
"ssiidd",
$product_code,
$product_name,
$category_id,
$supplier_id,
$cost_price,
$selling_price
);

$stmt->execute();
$user_id = $_SESSION['user_id'];

$activity =
"Created Product: ".$product_name.
" | Code: ".$product_code.
" | Selling Price: ₱".$selling_price;

mysqli_query(
$conn,
"INSERT INTO activity_logs
(user_id,activity)
VALUES
($user_id,'$activity')"
);
header("Location: products.php");
exit();
?>