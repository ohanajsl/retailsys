<?php
header('Content-Type: text/html; charset=utf-8');
$host = "localhost";
$user = "root";
$pass = "";
$db = "retail_inventory_sales";
$con = new mysqli($host, $user, $pass, $db);
if ($con->connect_error) {
    echo "<div class='admin-output'>Database connection failed.</div>";
    exit;
}

// Get totals
$staffCount = $con->query("SELECT COUNT(*) as total FROM STAFF")->fetch_assoc()['total'];
$productCount = $con->query("SELECT COUNT(*) as total FROM PRODUCT")->fetch_assoc()['total'];
$inventoryCount = $con->query("SELECT COUNT(*) as total FROM inventory")->fetch_assoc()['total'];
$supplierCount = $con->query("SELECT COUNT(*) as total FROM SUPPLIER")->fetch_assoc()['total'];

// Get details
$staffRows = $con->query("SELECT staff_no, staff_id, first_name, last_name, phone FROM STAFF");
$productRows = $con->query("SELECT product_id, product_name, price, cost_price, supplier_id, reorder_level FROM PRODUCT");
$inventoryRows = $con->query("SELECT product_id, quantity FROM inventory");
$supplierRows = $con->query("SELECT supplier_id, supplier_name, phone, email FROM SUPPLIER");

echo "<style>
    .admin-output table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        margin-bottom: 2rem;
        background: rgba(255,255,255,0.12);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .admin-output th, .admin-output td {
        padding: 0.7em 1em;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }
    .admin-output th {
        background: rgba(80,80,80,0.12);
        font-weight: 600;
        color: #222;
    }
    .admin-output tr:nth-child(even) {
        background: rgba(200,200,200,0.10);
    }
    .admin-output tr:last-child td {
        border-bottom: none;
    }
    .admin-output h2, .admin-output h3 {
        margin-top: 2.2rem;
        margin-bottom: 1rem;
    }
</style>";

echo "<div class='admin-output'>";
echo "<h2>Overview</h2>";
echo "<table><tr>
    <th>Total Staff</th>
    <th>Total Products</th>
    <th>Total Inventory Items</th>
    <th>Total Suppliers</th>
</tr><tr>
    <td>$staffCount</td>
    <td>$productCount</td>
    <td>$inventoryCount</td>
    <td>$supplierCount</td>
</tr></table>";

echo "<h3>Staff</h3><table><tr>
<th>No</th><th>ID</th><th>First Name</th><th>Last Name</th><th>Phone</th></tr>";
while($row = $staffRows->fetch_assoc()) {
    echo "<tr><td>{$row['staff_no']}</td><td>{$row['staff_id']}</td><td>{$row['first_name']}</td><td>{$row['last_name']}</td><td>{$row['phone']}</td></tr>";
}
echo "</table>";

echo "<h3>Products</h3><table><tr>
<th>ID</th><th>Name</th><th>Price</th><th>Cost</th><th>Supplier</th><th>Reorder Level</th></tr>";
while($row = $productRows->fetch_assoc()) {
    echo "<tr><td>{$row['product_id']}</td><td>{$row['product_name']}</td><td>{$row['price']}</td><td>{$row['cost_price']}</td><td>{$row['supplier_id']}</td><td>{$row['reorder_level']}</td></tr>";
}
echo "</table>";

echo "<h3>Inventory</h3><table><tr>
<th>Product ID</th><th>Quantity</th></tr>";
while($row = $inventoryRows->fetch_assoc()) {
    echo "<tr><td>{$row['product_id']}</td><td>{$row['quantity']}</td></tr>";
}
echo "</table>";

echo "<h3>Suppliers</h3><table><tr>
<th>ID</th><th>Name</th><th>Phone</th><th>Email</th></tr>";
while($row = $supplierRows->fetch_assoc()) {
    echo "<tr><td>{$row['supplier_id']}</td><td>{$row['supplier_name']}</td><td>{$row['phone']}</td><td>{$row['email']}</td></tr>";
}
echo "</table>";
echo "</div>";

$con->close();
?>