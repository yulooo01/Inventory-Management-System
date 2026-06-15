<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$id =
$_POST['product_id'];

$old = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM products
WHERE product_id='$id'"
)
);

$product_name =
$_POST['product_name'];

$stmt = $conn->prepare(
"UPDATE products
SET product_name=?
WHERE product_id=?"
);

$stmt->bind_param(
"si",
$product_name,
$id
);

$stmt->execute();
$user_id = $_SESSION['user_id'];

$activity =
"Updated Product: ".
$old['product_name'].
" → ".
$product_name;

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