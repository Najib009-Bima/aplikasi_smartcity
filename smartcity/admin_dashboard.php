<?php
session_start();
require_once 'config.php';

//  cek login admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

//  HITUNG RATA-RATA
$avg = $conn->query("
    SELECT AVG(TIMESTAMPDIFF(DAY, tanggal, tanggal_selesai)) as rata
    FROM reports 
    WHERE status='selesai' AND tanggal_selesai IS NOT NULL
")->fetch_assoc();

$rata_hari = round($avg['rata'] ?? 0);

// ambil data laporan
$result = $conn->query("SELECT * FROM reports ORDER BY tanggal DESC");

// statistik
$total = $conn->query("SELECT COUNT(*) as t FROM reports")->fetch_assoc()['t'];
$menunggu = $conn->query("SELECT COUNT(*) as t FROM reports WHERE status='menunggu'")->fetch_assoc()['t'];
$diproses = $conn->query("SELECT COUNT(*) as t FROM reports WHERE status='diproses'")->fetch_assoc()['t'];
$selesai = $conn->query("SELECT COUNT(*) as t FROM reports WHERE status='selesai'")->fetch_assoc()['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
* {
  font-family: 'Inter', sans-serif;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background: linear-gradient(145deg, #e9f0f5, #dae5ed);
  padding: 25px;
}

/* HEADER */
.header {
  background: #0b2b3b;
  color: white;
  padding: 20px 25px;
  border-radius: 25px;
  margin-bottom: 25px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header h2 {
  font-size: 1.5rem;
}

.header p {
  font-size: 0.85rem;
  opacity: 0.8;
}

/* LOGOUT BUTTON */
.logout {
  background: linear-gradient(135deg, #e63946, #c1121f);
  color: white;
  padding: 10px 18px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.2s;
}

.logout:hover {
  transform: translateY(-2px);
}

/* STATS */
.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px,1fr));
  gap: 15px;
  margin-bottom: 25px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.card h3 {
  font-size: 0.9rem;
  color: #4a6a78;
}

.card h1 {
  margin-top: 10px;
  color: #0f4c5c;
}

/* TABLE */
.table-container {
  background: white;
  border-radius: 25px;
  padding: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th {
  background: #0f4c5c;
  color: white;
  padding: 12px;
}

td {
  padding: 12px;
  text-align: center;
  font-size: 0.9rem;
}

tr:nth-child(even) {
  background: #f4f8fb;
}

select {
  padding: 6px;
  border-radius: 10px;
  border: 1px solid #ccc;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
  <div>
    <h2><i class="fas fa-user-shield"></i> Admin Dashboard</h2>
    <p>Halo, <?= $_SESSION['admin_nama'] ?></p>
  </div>

  <!-- ✅ FIX LOGOUT ADMIN -->
  <a href="logout_admin.php" class="logout">
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>
</div>

<!-- STATS -->
<div class="stats">
  <div class="card">
    <h3>Total Laporan</h3>
    <h1><?= $total ?></h1>
  </div>
  <div class="card">
  <h3>⏱ Rata-rata Penyelesaian</h3>
  <h1><?= $rata_hari ?> hari</h1>
</div>
  <div class="card">
    <h3>Menunggu</h3>
    <h1><?= $menunggu ?></h1>
  </div>
  <div class="card">
    <h3>Diproses</h3>
    <h1><?= $diproses ?></h1>
  </div>
  <div class="card">
    <h3>Selesai</h3>
    <h1><?= $selesai ?></h1>
  </div>
</div>

<!-- TABLE -->
<div class="table-container">
  <h3 style="margin-bottom:15px;">Daftar Laporan</h3>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Jenis</th>
      <th>Lokasi</th>
      <th>Tanggal</th>
      <th>Selesai</th>
      <th>Status</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['nama_pelapor'] ?></td>
      <td><?= $row['jenis'] ?></td>
      <td><?= $row['lokasi'] ?></td>
      <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>

<td>
  <?= $row['tanggal_selesai'] 
      ? date('d/m/Y H:i', strtotime($row['tanggal_selesai'])) 
      : '-' ?>
</td>
      <td>
        <select onchange="updateStatus(<?= $row['id'] ?>, this.value)">
          <option value="menunggu" <?= $row['status']=='menunggu'?'selected':'' ?>>⏳ Menunggu</option>
          <option value="diproses" <?= $row['status']=='diproses'?'selected':'' ?>>🔄 Diproses</option>
          <option value="selesai" <?= $row['status']=='selesai'?'selected':'' ?>>✅ Selesai</option>
        </select>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<script>
function updateStatus(id, status) {
    const formData = new URLSearchParams();
    formData.append('action', 'updateStatus');
    formData.append('id', id);
    formData.append('status', status);

    fetch('api_reports.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: formData.toString()
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            location.reload();
        } else {
            alert('Gagal update');
        }
    });
}
</script>

</body>
</html>