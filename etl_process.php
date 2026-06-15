<?php

require_once("../config/session.php");
require __DIR__ . "/../config/database.php";

mysqli_query($conn,"
INSERT IGNORE INTO dim_product
(
    product_id,
    product_name,
    category_name
)

SELECT
    p.product_id,
    p.product_name,
    c.category_name

FROM products p

LEFT JOIN categories c
ON p.category_id = c.category_id
");

mysqli_query($conn,"
INSERT IGNORE INTO dim_supplier
(
    supplier_id,
    supplier_name
)

SELECT
    supplier_id,
    supplier_name

FROM suppliers
");

mysqli_query($conn,"
INSERT IGNORE INTO dim_time
(
    full_date,
    day_number,
    month_number,
    month_name,
    quarter_number,
    year_number
)

SELECT DISTINCT
    DATE(order_date),
    DAY(order_date),
    MONTH(order_date),
    MONTHNAME(order_date),
    QUARTER(order_date),
    YEAR(order_date)

FROM purchase_orders
");

mysqli_query($conn,"
INSERT INTO fact_purchases
(
    product_key,
    supplier_key,
    time_key,
    purchase_qty,
    purchase_amount
)

SELECT

    dp.product_key,
    ds.supplier_key,
    dt.time_key,

    poi.quantity,

    (poi.quantity * poi.cost_price)

FROM purchase_order_items poi

INNER JOIN purchase_orders po
ON poi.po_id = po.po_id

INNER JOIN dim_product dp
ON poi.product_id = dp.product_id

INNER JOIN dim_supplier ds
ON po.supplier_id = ds.supplier_id

INNER JOIN dim_time dt
ON DATE(po.order_date) = dt.full_date
");


echo "
<script>
alert('ETL Process Completed Successfully!');
window.location='dashboard.php';
</script>
";

?>