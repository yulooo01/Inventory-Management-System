<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$search = isset($_GET['search'])
? $_GET['search']
: '';

$searchTerm = "%".$search."%";

$stmt = $conn->prepare(
"SELECT *
FROM suppliers
WHERE supplier_name LIKE ?
ORDER BY supplier_id DESC"
);

$stmt->bind_param("s",$searchTerm);
$stmt->execute();

$result = $stmt->get_result();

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

<title>Supplier Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content"></div>
<div class="container mt-4">

<h2>Supplier Management</h2>

<a href="add_supplier.php"
class="btn btn-success mb-3">
Add Supplier
</a>

<form method="GET">

<input
type="text"
name="search"
class="form-control mb-3"
placeholder="Search Supplier">

</form>

<table class="table table-bordered table-striped">

<thead>

<tr>
<th>ID</th>
<th>Supplier</th>
<th>Contact Person</th>
<th>Phone</th>
<th>Email</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?= $row['supplier_id']; ?></td>

<td><?= $row['supplier_name']; ?></td>

<td><?= $row['contact_person']; ?></td>

<td><?= $row['phone']; ?></td>

<td><?= $row['email']; ?></td>

<td>

<a
href="edit_supplier.php?id=<?= $row['supplier_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete_supplier.php?id=<?= $row['supplier_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Supplier?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>