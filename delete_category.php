<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$id = $_GET['id'];

$category = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM categories
WHERE category_id='$id'"
)
);

$stmt = $conn->prepare(
"DELETE FROM categories
WHERE category_id=?"
);

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

$user_id = $_SESSION['user_id'];

$activity =
"Deleted Category: ".
$category['category_name'];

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