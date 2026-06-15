<?php
require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$products = mysqli_query($conn,"
SELECT *
FROM products
WHERE stock > 0
ORDER BY product_name
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Sales</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    overflow-x:hidden;
    background:#0f172a;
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

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-body">

<h2 class="mb-4 text-center">
Sales Transaction
</h2>

<form method="POST" action="save_sale.php">

<div class="mb-3">

<label class="form-label">
Product
</label>

<select
name="product_id"
class="form-control"
required>

<option value="">
Select Product
</option>

<?php while($row=mysqli_fetch_assoc($products)){ ?>

<option value="<?= $row['product_id']; ?>">

<?= $row['product_name']; ?>

(Stock: <?= $row['stock']; ?>)

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Quantity
</label>

<input
type="number"
name="quantity"
class="form-control"
min="1"
required>

</div>

<button
type="submit"
class="btn btn-success w-100">

Save Sale

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>