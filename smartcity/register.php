<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Berhasil daftar!'); window.location='login_user.php';</script>";
    } else {
        echo "Gagal daftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register SCRS</title>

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

.success {
  color: green;
  margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="card">
  <h2>Daftar Akun</h2>

  <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
  <?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Daftar</button>
  </form>

  <div class="link">
    Sudah punya akun? <a href="login_user.php">Login di sini</a>
  </div>
</div>

</body>
</html>