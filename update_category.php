<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$id =
$_POST['category_id'];

$old = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM categories
WHERE category_id='$id'"
)
);

$category_name =
$_POST['category_name'];

$stmt = $conn->prepare(
"UPDATE categories
SET category_name=?
WHERE category_id=?"
);

$stmt->bind_param(
"si",
$category_name,
$id
);

$stmt->execute();
$user_id = $_SESSION['user_id'];

$activity =
"Updated Category: ".
$old['category_name'].
" → ".
$category_name;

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