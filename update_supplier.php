<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

$id = $_POST['supplier_id'];

$old = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM suppliers
WHERE supplier_id='$id'"
)
);

$supplier_name = $_POST['supplier_name'];
$contact_person = $_POST['contact_person'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$stmt = $conn->prepare(
"UPDATE suppliers
SET
supplier_name=?,
contact_person=?,
phone=?,
email=?,
address=?

WHERE supplier_id=?"
);

$stmt->bind_param(
"sssssi",
$supplier_name,
$contact_person,
$phone,
$email,
$address,
$id
);

$stmt->execute();

$user_id = $_SESSION['user_id'];

$activity =
"Updated Supplier: ".
$old['supplier_name'].
" → ".
$supplier_name;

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