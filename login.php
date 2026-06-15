<!DOCTYPE html>
<html>
<head>

<title>Inventory System Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-card{
    width:400px;
    padding:30px;
    border-radius:20px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    color:white;
    box-shadow:0 0 30px rgba(0,0,0,.4);
}

</style>

</head>

<body>
<video autoplay muted loop id="bgVideo">

    <source
    src="../bgVideo.mp4"
    type="video/mp4">

</video>

<div class="overlay"></div>
<div class="container">

<div class="center-screen">

<div class="col-md-4">

<div class="login-card">

<div class="card-header text-center">
<h3>Inventory Login</h3>
</div>

<div class="card-body">

<form action="login_process.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input
type="text"
name="username"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input
type="password"
name="password"
class="form-control"
required>
</div>

<button
type="submit"
name="login"
class="btn btn-primary w-100">
Login
</button>

</form>

<form action="login_process.php" method="POST"></form>
</div>

</div>  

</div>

</div>

</div>

</body>
</html>