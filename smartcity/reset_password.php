<?php
require 'config.php';

$password = password_hash("admin123", PASSWORD_DEFAULT);

$conn->query("UPDATE admins SET password='$password' WHERE username='admin'");

echo "Password berhasil direset jadi: admin123";