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

$sql = "SELECT s.sale_id, s.sale_date, s.staff_no, s.customer_id, s.total_price,
        st.first_name as staff_fname, st.last_name as staff_lname,
        GROUP_CONCAT(CONCAT(p.product_name, ' (', si.quantity, ')') SEPARATOR ', ') as products
        FROM SALES s
        LEFT JOIN STAFF st ON s.staff_no = st.staff_no
        LEFT JOIN sale_items si ON s.sale_id = si.sale_id
        LEFT JOIN PRODUCT p ON si.product_id = p.product_id
        GROUP BY s.sale_id, s.sale_date, s.staff_no, s.customer_id, s.total_price, st.first_name, st.last_name
        ORDER BY s.sale_date DESC, s.sale_id DESC";
$result = $con->query($sql);

$totalRevenue = $con->query("SELECT SUM(total_price) as total FROM SALES")->fetch_assoc()['total'] ?? 0;
$totalSales = $con->query("SELECT COUNT(*) as total FROM SALES")->fetch_assoc()['total'] ?? 0;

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
}
.staff-output th, .staff-output td {
    padding: 0.7em 1em;
    border-bottom: 1px solid #e0e0e0;
    vertical-align: middle;
}
.staff-output th {
    background: rgba(80,80,80,0.12);
    font-weight: 600;
    color: #222;
    text-align: left;
}
.staff-output tr:nth-child(even) {
    background: rgba(200,200,200,0.10);
}
.staff-output tr:last-child td {
    border-bottom: none;
}
.summary-box {
    background: rgba(255,255,255,0.15);
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 1rem;
}
.summary-item {
    text-align: center;
}
.summary-item h4 {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.8;
}
.summary-item p {
    margin: 0.5rem 0 0 0;
    font-size: 1.8rem;
    font-weight: 700;
}
</style>";

echo "<div class='staff-output'>";
echo "<h3>Sales Report</h3>";

echo "<div class='summary-box'>
    <div class='summary-item'>
        <h4>Total Sales</h4>
        <p>{$totalSales}</p>
    </div>
    <div class='summary-item'>
        <h4>Total Revenue</h4>
        <p>$" . number_format($totalRevenue, 2) . "</p>
    </div>
</div>";

echo "<table><tr>
<th>Sale ID</th>
<th>Date</th>
<th>Staff</th>
<th>Customer ID</th>
<th>Products</th>
<th>Total Price</th>
</tr>";

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $staff_name = $row['staff_fname'] . ' ' . $row['staff_lname'];
        echo "<tr>
            <td>{$row['sale_id']}</td>
            <td>{$row['sale_date']}</td>
            <td>{$staff_name}</td>
            <td>{$row['customer_id']}</td>
            <td>{$row['products']}</td>
            <td>$" . number_format($row['total_price'], 2) . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No sales data available.</td></tr>";
}
echo "</table></div>";
$con->close();
?>