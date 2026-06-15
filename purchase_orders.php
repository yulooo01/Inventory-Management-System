<?php
require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$suppliers = mysqli_query($conn,"SELECT * FROM suppliers");
$products = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>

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

<title>Purchase Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content"></div>
<div class="container mt-4">

<h2>Create Purchase Order</h2>


<form action="save_po.php" method="POST">

<div class="mb-3">
<label>Supplier</label>
<select name="supplier_id" class="form-control">
<?php while($s=mysqli_fetch_assoc($suppliers)){ ?>
<option value="<?= $s['supplier_id']; ?>">
<?= $s['supplier_name']; ?>
</option>
<?php } ?>
</select>
<br>
</div>

<div class="mb-3">
<label>Product</label>
<select name="product_id" class="form-control">
<?php while($p=mysqli_fetch_assoc($products)){ ?>
<option value="<?= $p['product_id']; ?>">
<?= $p['product_name']; ?>
</option>
<?php } ?>
</select>

<br>

</div>

<div class="mb-3">
<label>Quantity</label>

<input type="number"
name="quantity"
class="form-control"
required>

<br> 

</div>

<button type="submit"
class="btn btn-success">

Save Purchase Order

</button>

</form>

</div>

</body>
</html>