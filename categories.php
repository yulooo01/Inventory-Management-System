<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$result = mysqli_query(
    $conn,
    "SELECT * FROM categories
     ORDER BY category_id DESC"
);
?>

<!DOCTYPE html>
<html>

<head>
<title>Categories</title>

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

<div class="main-content"></div>
<div class="container mt-4">

<h2>Category Management</h2>

<a href="add_category.php"
class="btn btn-success mb-3">
Add Category
</a>

<table class="table table-bordered table-striped">

<thead>

<tr>
<th>ID</th>
<th>Category Name</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['category_id']; ?></td>

<td><?= $row['category_name']; ?></td>

<td>

<a
href="edit_category.php?id=<?= $row['category_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete_category.php?id=<?= $row['category_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Category?')">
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