<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$categories =
mysqli_query(
$conn,
"SELECT * FROM categories"
);

$suppliers =
mysqli_query(
$conn,
"SELECT * FROM suppliers"
);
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
    background:#0f172a;
    overflow-x:hidden;
}

.bg-animation{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;

    background:linear-gradient(
        -45deg,
        #0f172a,
        #1e293b,
        #334155,
        #1d4ed8
    );

    background-size:400% 400%;

    animation:bgMove 10s ease infinite;

    z-index:-1;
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

</style>

<title>Add Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content"></div>
<div class="container mt-4">

<h2>Add Product</h2>

<form action="save_product.php" method="POST">

<div class="mb-3">
<label>Product Code</label>
<input
type="text"
name="product_code"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Product Name</label>
<input
type="text"
name="product_name"
class="form-control"
required>
</div>

<div class="mb-3">

<label>Category</label>

<select
name="category_id"
class="form-control">

<?php while($c=mysqli_fetch_assoc($categories)){ ?>

<option
value="<?= $c['category_id']; ?>">
<?= $c['category_name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Supplier</label>

<select
name="supplier_id"
class="form-control">

<?php while($s=mysqli_fetch_assoc($suppliers)){ ?>

<option
value="<?= $s['supplier_id']; ?>">
<?= $s['supplier_name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">
<label>Cost Price</label>
<input
type="number"
step="0.01"
name="cost_price"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Selling Price</label>
<input
type="number"
step="0.01"
name="selling_price"
class="form-control"
required>
</div>

<button
type="submit"
class="btn btn-primary">
Save Product
</button>

</form>

</div>

</body>
</html>