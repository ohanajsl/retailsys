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

// Connect to database
$con = new mysqli($host, $user, $pass, $db);
if ($con->connect_error) {
    error_log("Database connection failed: " . $con->connect_error);
    die("A database error occurred. Please contact the administrator.");
}

// validating input
function validateInteger($value, $min = 1) {
    if (!isset($value) || !is_numeric($value) || $value < $min) {
        return false;
    }
    return true;
}
// for decimal input
function validateDecimal($value, $min = 0.01) {
    if (!isset($value) || !is_numeric($value) || $value < $min) {
        return false;
    }
    return true;
}
// Function to sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_sale_id'])) {
        $delete_sale_id = $_POST['delete_sale_id'];
        if (!validateInteger($delete_sale_id)) {
            $con->close();
            die("Invalid sale ID provided.");
        }
        $con->begin_transaction();
        try {
            // Delete from sale items first
            $stmt = $con->prepare("DELETE FROM sale_items WHERE sale_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed for sale_items deletion");
            }
            $stmt->bind_param("i", $delete_sale_id);
            if (!$stmt->execute()) {
                throw new Exception("Failed to delete from sale_items");
            }
            $stmt->close();
            // sales table
            $stmt = $con->prepare("DELETE FROM SALES WHERE sale_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed for SALES deletion");
            }
            $stmt->bind_param("i", $delete_sale_id);
            if (!$stmt->execute()) {
                throw new Exception("Failed to delete from SALES");
            }
            $affected_rows = $stmt->affected_rows;
            $stmt->close();
            $con->commit();
            $con->close();
            if ($affected_rows > 0) {
                header("Location: staffPageView.php?deleted=1");
            } else {
                header("Location: staffPageView.php?error=sale_not_found");
            }
            exit();
        } catch (Exception $e) {
            $con->rollback();
            $con->close();
            error_log("Delete sale error: " . $e->getMessage());
            die("An error occurred while deleting the sale. Please try again.");
        }
    }
    // Handle Record Sale Request
    // Validate all required fields
    $required_fields = ['sale_id', 'staff_no', 'customer_id', 'product_id', 'quantity', 'total_price'];
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            $con->close();
            die("Missing required field: " . $field);
        }
    }
    // Get and sanitize input
    $sale_id = intval($_POST['sale_id']);
    $staff_no = intval($_POST['staff_no']);
    $customer_id = intval($_POST['customer_id']);
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $total_price = floatval($_POST['total_price']);
    $sale_date = !empty($_POST['sale_date']) ? sanitizeInput($_POST['sale_date']) : date('Y-m-d');
    // Validate inputs
    if (!validateInteger($sale_id)) {
        $con->close();
        die("Invalid sale ID.");
    }
    if (!validateInteger($staff_no, 0)) {
        $con->close();
        die("Invalid staff number.");
    }
    if (!validateInteger($customer_id)) {
        $con->close();
        die("Invalid customer ID.");
    }
    if (!validateInteger($product_id)) {
        $con->close();
        die("Invalid product ID.");
    }
    if (!validateInteger($quantity)) {
        $con->close();
        die("Invalid quantity.");
    }
    if (!validateDecimal($total_price)) {
        $con->close();
        die("Invalid total price.");
    }
    $con->begin_transaction();
    try {
        // Verify staff exists
        $stmt = $con->prepare("SELECT staff_no FROM STAFF WHERE staff_no = ?");
        if (!$stmt) {
            throw new Exception("Prepare failed for staff verification");
        }
        $stmt->bind_param("i", $staff_no);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            throw new Exception("Staff number does not exist.");
        }
        $stmt->close();
        $stmt = $con->prepare("SELECT product_id FROM PRODUCT WHERE product_id = ?");
        if (!$stmt) {
            throw new Exception("Prepare failed for product verification");
        }
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            throw new Exception("Product ID does not exist.");
        }
        $stmt->close();
        $stmt = $con->prepare("SELECT customer_id FROM CUSTOMER WHERE customer_id = ?");
        if (!$stmt) {
            throw new Exception("Prepare failed for customer check");
        }
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            $stmt->close();
            $stmt = $con->prepare("INSERT INTO CUSTOMER (customer_id) VALUES (?)");
            if (!$stmt) {
                throw new Exception("Prepare failed for customer insert");
            }
            $stmt->bind_param("i", $customer_id);
            if (!$stmt->execute()) {
                throw new Exception("Failed to create customer");
            }
        }
        $stmt->close();
        $stmt = $con->prepare("INSERT INTO SALES (sale_id, sale_date, staff_no, customer_id, total_price) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed for sale insert");
        }
        $stmt->bind_param("isiid", $sale_id, $sale_date, $staff_no, $customer_id, $total_price);
        if (!$stmt->execute()) {
            throw new Exception("Failed to insert sale. Sale ID may already exist.");
        }
        $stmt->close();
        // Insert sale items
        $stmt = $con->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed for sale_items insert");
        }
        $stmt->bind_param("iiid", $sale_id, $product_id, $quantity, $price);
        if (!$stmt->execute()) {
            throw new Exception("Failed to insert sale items");
        }
        $stmt->close();
        $con->commit();
        $con->close();

        header("Location: staffPageView.php?success=1");
        exit();
    } catch (Exception $e) {
        // Rollback on error
        $con->rollback();
        $con->close();
        error_log("Record sale error: " . $e->getMessage());
        die("Error: " . $e->getMessage());
    }
} else {
    // for css
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Staff Page Error</title>
        <link rel="stylesheet" href="staff.css">
    </head>
    <body>
        <div class="animated-bg"></div>
        <div class="wave"></div>
        <div class="wave wave2"></wave>
        <div class="wave wave3"></div>
        <div class="main-content">
            <div class="staff-output">
                <h2>Request Error</h2>
                <p>The request method is not supported or no data was submitted.</p>
            </div>
        </div>
    </body>
    </html>';
}
?>