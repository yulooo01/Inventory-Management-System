<?php
require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$sales = mysqli_query($conn,"
SELECT
    s.sale_id,
    s.invoice_no,
    s.total_amount,
    s.sale_date
FROM sales s
ORDER BY s.sale_date DESC
");

$totalSales = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total_amount) AS total_sales
FROM sales
"));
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

    <title>Sales Report</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body{
        background:#f4f6f9;
        padding:20px;
    }

    .card{
        border:none;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,.1);
    }
    </style>
</head>
<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content"></div>
<h2 class="mb-4">Sales Report</h2>

<div class="card mb-4">
    <div class="card-body">
        <h4>Total Sales</h4>
        <h2 class="text-success">
            ₱<?= number_format($totalSales['total_sales'] ?? 0,2); ?>
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Sale ID</th>
                    <th>Invoice No</th>
                    <th>Total Amount</th>
                    <th>Sale Date</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row=mysqli_fetch_assoc($sales)){ ?>

                <tr>
                    <td><?= $row['sale_id']; ?></td>
                    <td><?= $row['invoice_no']; ?></td>
                    <td>₱<?= number_format($row['total_amount'],2); ?></td>
                    <td><?= $row['sale_date']; ?></td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

    </div>
</div>

</body>
</html>