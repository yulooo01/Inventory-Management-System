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

<title>Add Supplier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
<div class="bg-animation"></div>
<?php include('sidebar.php'); ?>
<div class="main-content"></div>
<div class="container mt-4">

<h2>Add Supplier</h2>

<form action="save_supplier.php" method="POST">

<div class="mb-3">
<label>Supplier Name</label>
<input
type="text"
name="supplier_name"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Contact Person</label>
<input
type="text"
name="contact_person"
class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input
type="text"
name="phone"
class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input
type="email"
name="email"
class="form-control">
</div>

<div class="mb-3">
<label>Address</label>
<textarea
name="address"
class="form-control"></textarea>
</div>

<button
type="submit"
class="btn btn-primary">
Save Supplier
</button>

</form>

</div>

</body>
</html>