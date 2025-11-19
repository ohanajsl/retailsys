<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$duration = 1800;

function is_loggedIn () {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}
function get_user_type () {
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}
function admin_login($username) {
    $_SESSION['logged_in'] = true;
    $_SESSION['user_type'] = 'admin';
    $_SESSION['username'] = $username;
    $_SESSION['login_time'] = time();
}
function auth_login_staff($staff_id) {
    $_SESSION['logged_in'] = true;
    $_SESSION['user_type'] = 'staff';
    $_SESSION['staff_id'] = $staff_id;
    $_SESSION['login_time'] = time();
}

function logout () {
    $user_type = get_user_type();
    session_unset();
    session_destroy();
    if ($user_type === 'admin') {
        header("location: adminPageLogin.html?logout=1");
    } elseif ($user_type === 'staff') {
        header("location: staffPageLogin.html?logout=1");
    } else {
        header("location: loginPage.html");
    }
    exit();
}
function timeout () {
    global $duration;
    if(isset($_SESSION['login_time'])) {
        if ((time() - $_SESSION['login_time']) > $duration ) {
            $user_type = get_user_type();
            session_unset();
            session_destroy();
            if ($user_type === 'admin') {
                header("location: adminPageLogin?timeout=1");
            } else {
                header("location: staffPageLogin.html?logout=1");
            } exit();
        }
    } $_SESSION['login_time'] = time();
}
function require_adminLogin () {
    if (!is_loggedIn() || get_user_type() !== 'admin') {
        header("location: adminPageLogin.html");
        exit();
    } timeout();
}
function require_staffLogin () {
    if (!is_loggedIn() || get_user_type() !== 'staff') {
        header("location: staffPageLogin.html");
        exit();
    } timeout();
}

function protect () {
    $currentPage = basename($_SERVER['PHP_SELF']);
    if (strpos($currentPage, 'admin') !== false ) {
        require_adminLogin();
    } elseif (strpos($currentPage, 'staff') !== false) {
        require_staffLogin();
    } else {
        if (!is_loggedIn()) {
            header("location: loginPage.html");
            exit();
        }
        timeout();
    }
}
function prevent_logged_in_access() {
    if (is_loggedIn()) {
        if (get_user_type() === 'admin') {
            header("Location: adminDashView.php");
        } elseif (get_user_type() === 'staff') {
            header("Location: staffPageView.php");
        }
        exit();
    }
}

$current_file = basename($_SERVER['PHP_SELF']);
$login_pages = ['adminLogin.php', 'staffLogin.php', 'logout.php'];

if (!in_array($current_file, $login_pages)) {
    protect();
}

?>