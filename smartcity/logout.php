<?php
session_start();

// hapus semua data session
$_SESSION = [];

// hancurkan session
session_destroy();

// hapus cookie session (lebih lengkap)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// redirect ke login user
header("Location: login_user.php");
exit;
?>