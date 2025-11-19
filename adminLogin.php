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
$user = $_POST["username"];
$pass = $_POST["password"];
$db = "retail_inventory_sales";

try {
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $con = new mysqli($host, $user, $pass, $db);
        if ($con -> connect_error) {
            echo '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="admin.css">
                <title>Admin Login Error</title>
            </head>
            <body>
                <div class="animated-bg"></div>
                <div class="main-content">
                    <div class="admin-output">
                        <p style="color:red;">❌ Invalid Password Or Username</p>
                        <a href="adminPageLogin.html">Try Again</a><br>
                        <a href="LoginPage.html">Back to Main Menu</a>
                    </div>
                </div>
            </body>
            </html>';
        } else {
            admin_login($user);
            echo '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="admin.css">
                <title>Admin Login Success</title>
                <meta http-equiv="refresh" content="3; url=adminDashView.php">
            </head>
            <body>
                <div class="animated-bg"></div>
                <div class="main-content">
                    <div class="admin-output">
                        <p style="color:green;">Login Successful</p>
                        <p>Redirecting to admin panel....</p>
                    </div>
                </div>
            </body>
            </html>';
            $con -> close();
            exit;
        }
    }
} catch (Exception $e) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="admin.css">
        <title>Admin Login Error</title>
    </head>
    <body>
        <div class="animated-bg"></div>
        <div class="main-content">
            <div class="admin-output">
                <p style="color:red;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
                <a href="adminPageLogin.html">Try Again</a>
            </div>
        </div>
    </body>
    </html>';
}
?>