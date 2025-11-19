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
if ($con -> connect_error) {
    die("connection failed " . $con -> connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["staff_id"])) {
    $staff_id = $_POST["staff_id"];
    $sql = "SELECT * FROM STAFF WHERE STAFF_ID = ?";
    $stmt = $con -> prepare($sql);
    $stmt->bind_param("s", $staff_id);
    $stmt -> execute();
    $result = $stmt -> get_result();

    if ($result -> num_rows == 1) {
        auth_login_staff($staff_id);
        $_SESSION["staff_id"] = $staff_id;
        header("location: staffPageView.php");
        exit;
    } else {
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Staff Login Error</title>
            <link rel="stylesheet" href="staff.css">
        </head>
        <body>
            <div class="animated-bg"></div>
            <div class="wave"></div>
            <div class="wave wave2"></div>
            <div class="wave wave3"></div>
            <div class="main-content">
                <div class="staff-output">
                    <p style="color:red;">❌ Invalid Staff Number</p>
                    <a href="staffPageLogin.html">Go back</a>
                </div>
            </div>
        </body>
        </html>';
    }
} else {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Staff Login Error</title>
        <link rel="stylesheet" href="staff.css">
    </head>
    <body>
        <div class="animated-bg"></div>
        <div class="wave"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
        <div class="main-content">
            <div class="staff-output">
                <p style="color:red;">No staff number provided.</p>
                <a href="staffPageLogin.html">Go back</a>
            </div>
        </div>
    </body>
    </html>';
}

$con -> close();
//EMJXM
?>
