<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "retail_inventory_sales";

$con = new mysqli($host, $user, $pass, $db);
if ($con->connect_error) {
    die(json_encode(["error" => $con->connect_error]));
}

$products = [];
$result = $con->query("SELECT product_id, product_name, price FROM PRODUCT ORDER BY product_name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($products);
?>