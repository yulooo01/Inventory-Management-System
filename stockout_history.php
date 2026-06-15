<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$result = mysqli_query(
$conn,
"
SELECT

s.stockout_id,
p.product_name,
s.quantity,
s.reason,
s.date_removed

FROM stock_out s

INNER JOIN products p
ON s.product_id=p.product_id

ORDER BY s.stockout_id DESC
"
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

<title>Stock Out History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content"></div>
<div class="container mt-4">

<h2>Stock Out History</h2>

<a
href="stockout.php"
class="btn btn-primary mb-3">
New Stock Out
</a>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Product</th>
<th>Quantity</th>
<th>Reason</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['stockout_id']; ?></td>

<td><?= $row['product_name']; ?></td>

<td><?= $row['quantity']; ?></td>

<td><?= $row['reason']; ?></td>

<td><?= $row['date_removed']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>