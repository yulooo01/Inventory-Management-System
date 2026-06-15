<?php
require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$report_type = $_GET['report_type'] ?? 'rollup';
?>

<!DOCTYPE html>
<html>
<head>
<title>Analytics Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
</head>
<body>

<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>

<div class="container mt-4">

<div class="card mb-4">
<div class="card-body">

<h2>OLAP Analytics Dashboard</h2>

<form method="GET">

<select
name="report_type"
class="form-control mb-2">

<option value="rollup"
<?= $report_type=="rollup" ? "selected" : "" ?>>
Roll-Up
</option>

<option value="drilldown"
<?= $report_type=="drilldown" ? "selected" : "" ?>>
Drill-Down
</option>

<option value="slice"
<?= $report_type=="slice" ? "selected" : "" ?>>
Slice
</option>

<option value="dice"
<?= $report_type=="dice" ? "selected" : "" ?>>
Dice
</option>

</select>

<button
class="btn btn-primary">
Generate Report
</button>

</form>

</div>
</div>

<?php

if($report_type=="rollup"){

$monthly = mysqli_query($conn,"
SELECT
dt.month_name,
SUM(fp.purchase_amount) total
FROM fact_purchases fp
INNER JOIN dim_time dt
ON fp.time_key = dt.time_key
GROUP BY dt.month_name
");

$months=[];
$totals=[];

while($row=mysqli_fetch_assoc($monthly)){
    $months[]=$row['month_name'];
    $totals[]=$row['total'];
}
?>

<div class="card">
<div class="card-body">

<h4>Roll-Up Report</h4>

<canvas id="monthlyChart"></canvas>

</div>
</div>

<script>

new Chart(
document.getElementById('monthlyChart'),
{
type:'bar',
data:{
labels:<?= json_encode($months); ?>,
datasets:[{
label:'Purchase Amount',
data:<?= json_encode($totals); ?>,
backgroundColor:'#0d6efd'
}]
}
}
);

</script>

<?php } ?>

<?php

if($report_type=="drilldown"){

$sql="
SELECT
t.year_number,
t.month_name,
SUM(f.purchase_amount) total_purchase
FROM fact_purchases f
JOIN dim_time t
ON f.time_key=t.time_key
GROUP BY
t.year_number,
t.month_name
ORDER BY
t.year_number,
t.month_number
";

$result=mysqli_query($conn,$sql);
?>

<div class="card">
<div class="card-body">

<h4>Drill-Down Report</h4>

<table class="table table-bordered">

<tr>
<th>Year</th>
<th>Month</th>
<th>Total Purchase</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?= $row['year_number']; ?></td>
<td><?= $row['month_name']; ?></td>
<td>₱<?= number_format($row['total_purchase'],2); ?></td>
</tr>

<?php } ?>

</table>

</div>
</div>

<?php } ?>

<?php

if($report_type=="slice"){

$category=$_GET['category'] ?? '';
?>

<div class="card">
<div class="card-body">

<h4>Slice Report</h4>

<form method="GET">

<input
type="hidden"
name="report_type"
value="slice">

<select
name="category"
class="form-control">

<option value="">
Select Category
</option>

<?php

$cats=mysqli_query($conn,"
SELECT DISTINCT category_name
FROM dim_product
");

while($c=mysqli_fetch_assoc($cats)){
?>

<option
value="<?= $c['category_name']; ?>">
<?= $c['category_name']; ?>
</option>

<?php } ?>

</select>

<button
class="btn btn-primary mt-2">
Filter
</button>

</form>

<?php

if($category!=""){

$res=mysqli_query($conn,"
SELECT
product_name,
SUM(purchase_amount) total
FROM fact_purchases f
JOIN dim_product p
ON f.product_key=p.product_key
WHERE p.category_name='$category'
GROUP BY product_name
");
?>

<table class="table mt-3">

<tr>
<th>Product</th>
<th>Total</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<tr>
<td><?= $row['product_name']; ?></td>
<td>₱<?= number_format($row['total'],2); ?></td>
</tr>

<?php } ?>

</table>

<?php } ?>

</div>
</div>

<?php } ?>

<?php

if($report_type=="dice"){

$category2=$_GET['category2'] ?? '';
$supplier=$_GET['supplier'] ?? '';
?>

<div class="card">
<div class="card-body">

<h4>Dice Report</h4>

<form method="GET">

<input
type="hidden"
name="report_type"
value="dice">

<select
name="category2"
class="form-control mb-2">

<option value="">Select Category</option>

<?php

$cats=mysqli_query($conn,"
SELECT DISTINCT category_name
FROM dim_product
WHERE category_name IS NOT NULL
");

while($c=mysqli_fetch_assoc($cats)){
?>

<option value="<?= $c['category_name']; ?>">
<?= $c['category_name']; ?>
</option>

<?php } ?>

</select>

<select
name="supplier"
class="form-control mb-2">

<option value="">Select Supplier</option>

<?php

$sups=mysqli_query($conn,"
SELECT DISTINCT supplier_name
FROM dim_supplier
");

while($s=mysqli_fetch_assoc($sups)){
?>

<option value="<?= $s['supplier_name']; ?>">
<?= $s['supplier_name']; ?>
</option>

<?php } ?>

</select>

<button
class="btn btn-success">
Search
</button>

</form>

<?php

if($category2!="" && $supplier!=""){

$res=mysqli_query($conn,"
SELECT
p.product_name,
p.category_name,
s.supplier_name,
SUM(f.purchase_amount) total

FROM fact_purchases f

JOIN dim_product p
ON f.product_key=p.product_key

JOIN dim_supplier s
ON f.supplier_key=s.supplier_key

WHERE p.category_name='$category2'
AND s.supplier_name='$supplier'

GROUP BY
p.product_name,
p.category_name,
s.supplier_name
");
?>

<table class="table mt-3">

<tr>
<th>Product</th>
<th>Category</th>
<th>Supplier</th>
<th>Total</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<tr>
<td><?= $row['product_name']; ?></td>
<td><?= $row['category_name']; ?></td>
<td><?= $row['supplier_name']; ?></td>
<td>₱<?= number_format($row['total'],2); ?></td>
</tr>

<?php } ?>

</table>

<?php } ?>

</div>
</div>

<?php } ?>

</div>

</body>
</html>