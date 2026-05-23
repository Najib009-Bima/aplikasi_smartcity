<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "smartcity_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database tidak ditemukan, cek phpMyAdmin!");
}
?>