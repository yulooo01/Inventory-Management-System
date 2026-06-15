<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$id = $_GET['id'];

$product = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM products
WHERE product_id='$id'"
)
);

$stmt = $conn->prepare(
"DELETE FROM products
WHERE product_id=?"
);

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

$user_id = $_SESSION['user_id'];

$activity =
"Deleted Product: ".
$product['product_name'];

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