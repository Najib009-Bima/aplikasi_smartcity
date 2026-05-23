<?php
session_start();
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($admin = $result->fetch_assoc()) {

        if (password_verify($password, $admin['password'])) {

            // ✅ SET SESSION DI SINI (SETELAH LOGIN BERHASIL)
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_nama'] = $admin['username'];

            header("Location: admin_dashboard.php");
            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Admin tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(145deg, #e9f0f5, #dae5ed);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

/* CARD */
.card {
  background: white;
  padding: 40px;
  border-radius: 30px;
  width: 340px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  text-align: center;
}

h2 {
  margin-bottom: 20px;
  color: #0b2b3b;
}

.badge {
  background: #2c7a6e;
  color: white;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 0.8rem;
  margin-bottom: 15px;
  display: inline-block;
}

input {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 15px;
  border: 1px solid #ccc;
}

button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 25px;
  background: #0f4c5c;
  color: white;
  font-weight: bold;
  cursor: pointer;
  transition: 0.2s;
}

button:hover {
  background: #1a6b7e;
}

.error {
  color: red;
  margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="card">
  <div class="badge">ADMIN PANEL</div>
  <h2>Login Admin</h2>

  <?php if ($error) echo "<div class='error'>$error</div>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk</button>
  </form>
</div>

</body>
</html>