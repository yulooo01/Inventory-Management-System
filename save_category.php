<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$category_name =
trim($_POST['category_name']);

$stmt = $conn->prepare(
"INSERT INTO categories
(category_name)
VALUES(?)"
);

$stmt->bind_param(
"s",
$category_name
);

$stmt->execute();
$user_id = $_SESSION['user_id'];

$activity =
"Created Category: ".$category_name;

mysqli_query(
$conn,
"INSERT INTO activity_logs
(user_id,activity)
VALUES
(
$user_id,
'$activity'
)"
);
header("Location: categories.php");
exit();
?>