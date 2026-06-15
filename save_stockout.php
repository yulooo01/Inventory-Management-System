<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$reason = $_POST['reason'];

$user_id = $_SESSION['user_id'];

mysqli_begin_transaction($conn);

try{

$stmtCheck = $conn->prepare(
"SELECT stock
FROM products
WHERE product_id=?"
);

$stmtCheck->bind_param(
"i",
$product_id
);

$stmtCheck->execute();

$result = $stmtCheck->get_result();

$product = $result->fetch_assoc();

if($product['stock'] < $quantity){

throw new Exception(
"Insufficient Stock!"
);

}

$stmt1 = $conn->prepare(
"INSERT INTO stock_out
(
product_id,
quantity,
reason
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
$reason
);

$stmt1->execute();

$stmt2 = $conn->prepare(
"UPDATE products
SET stock = stock - ?
WHERE product_id=?"
);

$stmt2->bind_param(
"ii",
$quantity,
$product_id
);

$stmt2->execute();

$activity = "Stock Out Transaction";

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
"Location: stockout_history.php?success=1"
);

}
catch(Exception $e){

mysqli_rollback($conn);

echo "
<h3>Transaction Failed</h3>
<p>".$e->getMessage()."</p>
";

}
?>