<?php
session_start();
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        if (password_verify($password, $user['password'])) {

            // ✅ TAMBAHAN PENTING
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['username'];

            header("Location: index.php");
            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "User tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login SCRS</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(145deg, #e9f0f5, #dae5ed);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.card {
  background: white;
  padding: 35px;
  border-radius: 25px;
  width: 320px;
  box-shadow: 0 15px 30px rgba(0,0,0,0.1);
  text-align: center;
}

h2 {
  margin-bottom: 20px;
  color: #0b2b3b;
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
  border-radius: 20px;
  background: #0f4c5c;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

button:hover {
  background: #1a6b7e;
}

.link {
  margin-top: 15px;
  font-size: 14px;
}

.link a {
  color: #0f4c5c;
  text-decoration: none;
  font-weight: 600;
}

.link a:hover {
  text-decoration: underline;
}

.error {
  color: red;
  margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="card">
  <h2> Login </h2>

  <?php if ($error) echo "<div class='error'>$error</div>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk</button>
  </form>

  <div class="link">
    Belum punya akun? <a href="register.php">Daftar di sini</a>
  </div>
</div>

</body>
</html>