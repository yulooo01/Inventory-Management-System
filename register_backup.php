<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../config/database.php";

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $check = $conn->prepare("SELECT user_id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){

        echo "<script>
            alert('Username already exists!');
            window.location='register.php';
        </script>";

    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insert = $conn->prepare("
            INSERT INTO users (fullname, username, password, role)
            VALUES (?, ?, ?, 'cashier')
        ");

        $insert->bind_param("sss", $fullname, $username, $hashedPassword);
        $insert->execute();

        echo "<script>
            alert('Registration Successful');
            window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
}

.login-card{
    margin-top:100px;
    border:none;
    box-shadow:0px 5px 15px rgba(0,0,0,.1);
}

</style>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    overflow:hidden;
    font-family:Arial,sans-serif;
}

#bgVideo{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-2;
}

.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.55);
    z-index:-1;
}

.center-screen{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.register-card{
    width:500px;
    padding:30px;
    border-radius:20px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(12px);
    color:white;
    box-shadow:0 0 30px rgba(0,0,0,.4);
}

</style>

</head>

<body>
<video autoplay muted loop id="bgVideo">
    <source src="../bgVideo.mp4" type="video/mp4">
</video>

<div class="overlay"></div>
<div class="container">
<div class="center-screen">
<div class="col-md-4">
<div class="register-card">
<div class="card-header text-center">
<h3>Create Account</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="register" class="btn btn-success w-100">
Register
</button>

</form>

<div class="text-center mt-3">
      Already have an account?

      <a href="login.php" class="text-warning">
        Login Here
    </a>
</div>
</div>
</div>
</div>
</div>
</div>
</body>
</html>