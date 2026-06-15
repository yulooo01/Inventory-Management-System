<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

$productQuery = mysqli_query($conn,"
SELECT *
FROM products
WHERE product_id='$product_id'
");

$product = mysqli_fetch_assoc($productQuery);

if(!$product){
    die("Product not found.");
}

if($quantity > $product['stock']){
    die("Insufficient stock.");
}

$product_name = $product['product_name'];
$selling_price = $product['selling_price'];

$subtotal = $selling_price * $quantity;

$invoice_no = "INV".date("YmdHis");

/* SAVE TO SALES */

mysqli_query($conn,"
INSERT INTO sales
(
invoice_no,
total_amount
)
VALUES
(
'$invoice_no',
'$subtotal'
)
");

$sale_id = mysqli_insert_id($conn);

/* SAVE TO SALE ITEMS */

mysqli_query($conn,"
INSERT INTO sale_items
(
sale_id,
product_id,
quantity,
selling_price,
subtotal
)
VALUES
(
'$sale_id',
'$product_id',
'$quantity',
'$selling_price',
'$subtotal'
)
");

/* UPDATE STOCK */

mysqli_query($conn,"
UPDATE products
SET stock = stock - $quantity
WHERE product_id='$product_id'
");

/* ACTIVITY LOG */

$user_id = $_SESSION['user_id'];

$activity =
"Created Sale: ".$product_name.
" | Qty: ".$quantity.
" | Amount: ₱".number_format($subtotal,2);

mysqli_query($conn,"
INSERT INTO activity_logs
(
user_id,
activity
)
VALUES
(
'$user_id',
'$activity'
)
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Sale Saved</title>

<meta http-equiv="refresh" content="2;url=sales_report.php">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    overflow:hidden;
    background:#0f172a;
}

.bg-animation{
    position:fixed;
    width:100%;
    height:100%;
    top:0;
    left:0;
    z-index:-1;

    background:
    linear-gradient(
    -45deg,
    #0f172a,
    #1e293b,
    #334155,
    #1d4ed8
    );

    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
}

@keyframes bgMove{

0%{
    background-position:0% 50%;
}

50%{
    background-position:100% 50%;
}

100%{
    background-position:0% 50%;
}

}

.success-card{
    width:500px;
    background:white;
    border-radius:20px;
    padding:30px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.2);
}

.center-screen{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

</style>

</head>

<body>

<div class="bg-animation"></div>

<div class="center-screen">

<div class="success-card">

<h2 class="text-success">
✅ Sale Saved Successfully
</h2>

<hr>

<p><strong>Invoice:</strong> <?= $invoice_no; ?></p>

<p><strong>Product:</strong> <?= $product_name; ?></p>

<p><strong>Quantity:</strong> <?= $quantity; ?></p>

<p><strong>Total:</strong> ₱<?= number_format($subtotal,2); ?></p>

<p class="text-muted">
Redirecting to Sales Report...
</p>

</div>

</div>

</body>
</html>