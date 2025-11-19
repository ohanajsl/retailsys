<?php
header('Content-Type: text/html; charset=utf-8');
$host = "localhost";
$user = "root";
$pass = "";
$db = "retail_inventory_sales";
$con = new mysqli($host, $user, $pass, $db);
if ($con->connect_error) {
    echo "<div class='staff-output'>Database connection failed.</div>";
    exit;
}

$sql = "SELECT p.product_name, SUM(si.quantity) as total_sold, SUM(si.quantity * si.price) as revenue
        FROM PRODUCT p
        JOIN SALE_ITEMS si ON p.product_id = si.product_id
        GROUP BY p.product_id, p.product_name
        ORDER BY total_sold DESC";
$result = $con->query($sql);

echo "<style>
.staff-output table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    margin-bottom: 2rem;
    background: rgba(255,255,255,0.12);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    text-align: center;
}
.staff-output th, .staff-output td {
    padding: 0.7em 1em;
    border-bottom: 1px solid #e0e0e0;
    vertical-align: middle;
    text-align: center;
}
.staff-output th {
    background: rgba(80,80,80,0.12);
    font-weight: 600;
    color: #222;
}
.staff-output tr:nth-child(even) {
    background: rgba(200,200,200,0.10);
}
.staff-output tr:last-child td {
    border-bottom: none;
}
</style>";

echo "<div class='staff-output'>";
echo "<h3>Best Selling Products</h3>";
echo "<table><tr>
<th>Product Name</th>
<th>Total Sold</th>
<th>Revenue</th>
</tr>";
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['product_name']}</td>
            <td>{$row['total_sold']}</td>
            <td>$" . number_format($row['revenue'], 2) . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No sales data available.</td></tr>";
}
echo "</table></div>";
$con->close();
?>