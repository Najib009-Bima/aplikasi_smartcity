<?php
session_start();

// hapus semua session
session_unset();
session_destroy();

// hapus cookie session
setcookie("PHPSESSID", "", time() - 3600, "/");

// arahkan ke login admin ✅
header("Location: login.php");
exit;
?>