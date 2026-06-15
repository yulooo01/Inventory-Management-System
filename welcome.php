
<?php
require_once("../config/session.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Welcome</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#0d6efd,#6610f2);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.welcome-card{
    background:white;
    padding:40px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

</style>

</head>
<style>

body{

    background:
    linear-gradient(
    rgba(0,0,0,.5),
    rgba(0,0,0,.5)
    ),
    url('../warehouse.jpg');

    background-size:cover;
    background-position:center;

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    color:white;
}

.welcome-card{

    background:rgba(255,255,255,.15);

    backdrop-filter:blur(10px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 30px rgba(0,0,0,.3);

}

</style>
<body>

<div class="welcome-card">

    <h1>Welcome!</h1>

    <h3><?= $_SESSION['fullname']; ?></h3>

    <p>Inventory Management System</p>

    <a href="dashboard.php" class="btn btn-primary">
        ENTER THE SYSTEM
    </a>

</div>

</body>
</html>