<?php
session_start();
require __DIR__ . "/../config/database.php";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../admin/welcome.php");
            exit();

        } else {
            echo "<script>
                alert('Invalid Password');
                window.location='login.php';
            </script>";
        }

    } else {
        echo "<script>
            alert('User Not Found');
            window.location='login.php';
        </script>";
    }
}
?>