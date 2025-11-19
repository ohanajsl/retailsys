<?php
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    file_put_contents(
        "debug.log",
        date("Y-m-d H:i:s") . " - POST Data: " . print_r($_POST, true) . "\n",
        FILE_APPEND
    );
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "retail_inventory_sales";

$con = new mysqli($host, $user, $pass, $db);
if ($con->connect_error) {
    die("error: " . $con->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['remove_staff_no']) && !isset($_POST['staff_id'])) {
        $remove_staff_no = $_POST['remove_staff_no'];

        $stmt = $con->prepare("DELETE FROM STAFF WHERE staff_no = ?");
        $stmt->bind_param("i", $remove_staff_no);
        $stmt->execute();
        $stmt->close();
        $con->close();

        header("Location: adminDashView.php?staff_removed=1");
        exit();
    }

    // Authorise Staff
    if (isset($_POST['staff_no'], $_POST['staff_id'], $_POST['first_name'], $_POST['last_name'], $_POST['phone'])) {
        $staff_no = $_POST['staff_no'];
        $staff_id = $_POST['staff_id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone = $_POST['phone'];

        $stmt = $con->prepare("INSERT INTO STAFF (staff_no, staff_id, first_name, last_name, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $staff_no, $staff_id, $first_name, $last_name, $phone);
        $stmt->execute();
        $stmt->close();
        $con->close();

        header("Location: adminDashView.php?staff_added=1");
        exit();
    }

    // Add Supplier
    if (isset($_POST['supplier_name'], $_POST['supplier_id'], $_POST['supplier_phone'], $_POST['supplier_email'])) {
        $supplier_name = $_POST['supplier_name'];
        $supplier_id = $_POST['supplier_id'];
        $supplier_phone = $_POST['supplier_phone'];
        $supplier_email = $_POST['supplier_email'];

        $stmt = $con->prepare("INSERT INTO SUPPLIER (supplier_id, supplier_name, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $supplier_id, $supplier_name, $supplier_phone, $supplier_email);
        $stmt->execute();
        $stmt->close();
        $con->close();

        header("Location: adminDashView.php?supplier_added=1");
        exit();
    }

    // Add Product
    if (isset($_POST['product_name'], $_POST['product_id'], $_POST['price'], $_POST['cost_price'], $_POST['supplier_id'], $_POST['reorder_level'], $_POST['quantity'])) {
        $product_name = $_POST['product_name'];
        $product_id = $_POST['product_id'];
        $price = $_POST['price'];
        $cost_price = $_POST['cost_price'];
        $supplier_id = $_POST['supplier_id'];
        $reorder_level = $_POST['reorder_level'];
        $quantity = $_POST['quantity'];

        // Insert into PRODUCT table
        $stmt = $con->prepare("INSERT INTO PRODUCT (product_id, product_name, price, cost_price, supplier_id, reorder_level) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isddii", $product_id, $product_name, $price, $cost_price, $supplier_id, $reorder_level);
        $stmt->execute();
        $stmt->close();

        // Insert into INVENTORY table
        $stmt2 = $con->prepare("INSERT INTO inventory (product_id, quantity) VALUES (?, ?)");
        $stmt2->bind_param("ii", $product_id, $quantity);
        $stmt2->execute();
        $stmt2->close();
        $con->close();

        header("Location: adminDashView.php?product_added=1");
        exit();
    }

    // Update Product
    if (isset($_POST['product_id']) && !isset($_POST['delete_product']) && !isset($_POST['quantity']) && (
        !empty($_POST['product_name']) || !empty($_POST['price']) || !empty($_POST['cost_price']) || !empty($_POST['supplier_id']) || !empty($_POST['reorder_level'])
    )) {
        $product_id = $_POST['product_id'];
        $fields = [];
        $params = [];
        $types = "";

        if (!empty($_POST['product_name'])) {
            $fields[] = "product_name = ?";
            $params[] = $_POST['product_name'];
            $types .= "s";
        }
        if (!empty($_POST['price'])) {
            $fields[] = "price = ?";
            $params[] = $_POST['price'];
            $types .= "d";
        }
        if (!empty($_POST['cost_price'])) {
            $fields[] = "cost_price = ?";
            $params[] = $_POST['cost_price'];
            $types .= "d";
        }
        if (!empty($_POST['supplier_id'])) {
            $fields[] = "supplier_id = ?";
            $params[] = $_POST['supplier_id'];
            $types .= "i";
        }
        if (!empty($_POST['reorder_level'])) {
            $fields[] = "reorder_level = ?";
            $params[] = $_POST['reorder_level'];
            $types .= "i";
        }

        if (count($fields) > 0) {
            $sql = "UPDATE PRODUCT SET " . implode(", ", $fields) . " WHERE product_id = ?";
            $params[] = $product_id;
            $types .= "i";
            $stmt = $con->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $stmt->close();
        }
        $con->close();

        header("Location: adminDashView.php?product_updated=1");
        exit();
    }

    // Delete Product
    if (isset($_POST['delete_product']) && isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];

        $stmt = $con->prepare("DELETE FROM sale_items WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $con->prepare("DELETE FROM inventory WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $con->prepare("DELETE FROM PRODUCT WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->close();
        $con->close();

        header("Location: adminDashView.php?product_deleted=1");
        exit();
    }
} else {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="admin.css">
        <title>Admin Dashboard Error</title>
    </head>
    <body>
        <div class="animated-bg"></div>
        <div class="main-content">
            <div class="admin-output">
                <h2>Request Error</h2>
                <p>The request method is not supported or no data was submitted.</p>
            </div>
        </div>
    </body>
    </html>';
}
?>