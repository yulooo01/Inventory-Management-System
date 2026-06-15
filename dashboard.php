<?php

require_once("../config/session.php");
require_once("../config/database.php");

if (!isset($conn) || !$conn) {
	die('Database connection not found. Please check config/database.php');
}

$productCount =
mysqli_fetch_assoc (mysqli_query($conn,"SELECT COUNT(*) total FROM products"));

$supplierCount =
mysqli_fetch_assoc (mysqli_query($conn, "SELECT COUNT(*) total FROM suppliers"));

$categoryCount = 
mysqli_fetch_assoc (mysqli_query($conn,"SELECT COUNT(*) total FROM categories"));

$totalInventory =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"
SELECT
SUM(stock * cost_price)
AS total_inventory

FROM products
"
)
);

$totalStockIn =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(quantity) AS total
FROM stock_in"
)
);

$totalStockOut =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(quantity) AS total
FROM stock_out"
)
);
?>

<!DOCTYPE html>
<html>

<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

body{
    background:#f4f6f9;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:1px;
    height:100vh;
    background:#212529;
    overflow:hidden;
    transition:.4s;
    z-index:1000;
}

.sidebar:hover{
    width:250px;
}

.logo{
    color:white;
    text-align:center;
    padding:20px 0;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 20px;
    transition:.3s;
    white-space:nowrap;
}

.sidebar a:hover{
    background:#0d6efd;
    padding-left:30px;
}

.logout:hover{
    background:#dc3545 !important;
}

.main-content{
    margin-left:40px;
    padding:20px;
    transition:.4s;
}

.sidebar:hover ~ .main-content{
    margin-left:270px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

</style>

<style>

body{
    margin:0;
    overflow-x:hidden;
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

.card{
    background:white;
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

</style>
</head>

<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content">

<h2 class="text-white mb-4">
Dashboard
</h2>

<div class="row"></div>
<?php 
?>

<div class="col-md-4">

<div class="card h-100 shadow-sm border-0">

<div class="card-body">

<h5>Total Products</h5>

<h1>
<?php
echo $productCount['total'];
?>
</h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card h-100 shadow-sm border-0">

<div class="card-body">

<h5>Total Suppliers</h5>

<h1>
<?php
echo $supplierCount['total'];
?>
</h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card h-100 shadow-sm border-0">

<div class="card-body">

<h5>Total Categories</h5>


<h1>
<?php
echo $categoryCount['total'];
?>
</h1>

</div>

</div>

</div>

</div>
</div>

<div class="row mt-3">

<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h5>Total Inventory Value</h5>

<h2>

₱<?= number_format(
$totalInventory['total_inventory'] ?? 0,
2
); ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h5>Total Stock In</h5>

<h2>

<?= $totalStockIn['total'] ?? 0; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h5>Total Stock Out</h5>

<h2>

<?= $totalStockOut['total'] ?? 0; ?>

</h2>

</div>

</div>

</div>

</div>

</div>

</body>
</html>