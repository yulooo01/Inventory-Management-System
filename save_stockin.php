<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$remarks = $_POST['remarks'];

$user_id = $_SESSION['user_id'];

mysqli_begin_transaction($conn);

try{

$stmt1 = $conn->prepare(
"INSERT INTO stock_in
(
product_id,
quantity,
remarks
)

VALUES
(
?,
?,
?
)"
);

$stmt1->bind_param(
"iis",
$product_id,
$quantity,
$remarks
);

$stmt1->execute();

$stmt2 = $conn->prepare(
"UPDATE products
SET stock = stock + ?
WHERE product_id = ?"
);

$stmt2->bind_param(
"ii",
$quantity,
$product_id
);

$stmt2->execute();

$activity = "Stock In Transaction";

$stmt3 = $conn->prepare(
"INSERT INTO activity_logs
(
user_id,
activity
)

VALUES
(
?,
?
)"
);

$stmt3->bind_param(
"is",
$user_id,
$activity
);

$stmt3->execute();

mysqli_commit($conn);

header(
"Location: stockin_history.php?success=1"
);

}
catch(Exception $e){

mysqli_rollback($conn);

echo "
<h3>Transaction Failed</h3>
";

echo $e->getMessage();

}
?>