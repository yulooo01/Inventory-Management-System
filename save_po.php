<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header("Location: purchase_orders.php");
    exit;
}

$supplier_id = $_POST['supplier_id'];
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

$product = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT cost_price FROM products WHERE product_id = $product_id"
    )
);

$cost_price = $product['cost_price'];

$total_amount = $quantity * $cost_price;

$conn->begin_transaction();

try {

    mysqli_query(
        $conn,
        "INSERT INTO purchase_orders
        (supplier_id, total_amount, order_date)
        VALUES
        ($supplier_id, $total_amount, NOW())"
    );

    $po_id = mysqli_insert_id($conn);

    mysqli_query(
        $conn,
        "INSERT INTO purchase_order_items
        (po_id, product_id, quantity, cost_price)
        VALUES
        ($po_id, $product_id, $quantity, $cost_price)"
    );

    $conn->commit();

    echo "
    <script>
        alert('Purchase Order Saved Successfully!');
        window.location='purchase_orders.php';
    </script>
    ";

} catch (Exception $e) {

    $conn->rollback();

    echo 'Error: ' . $e->getMessage();
}
?>