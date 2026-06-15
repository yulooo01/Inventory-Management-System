<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$supplier_name = $_POST['supplier_name'];
$contact_person = $_POST['contact_person'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$stmt = $conn->prepare(
"INSERT INTO suppliers
(
supplier_name,
contact_person,
phone,
email,
address
)

VALUES
(?,?,?,?,?)"
);

$stmt->bind_param(
"sssss",
$supplier_name,
$contact_person,
$phone,
$email,
$address
);

$stmt->execute();

$user_id = $_SESSION['user_id'];

$activity =
"Created Supplier: ".$supplier_name.
" | Contact: ".$contact_person;

mysqli_query(
$conn,
"INSERT INTO activity_logs
(user_id,activity)
VALUES
($user_id,'$activity')"
);

header("Location: suppliers.php");
exit();
?>