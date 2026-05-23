<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login_user.php");
    exit;
}

//  biar gak bisa akses pakai tombol back
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>SCRS - Smart City Report System</title>
  <!-- Google Fonts & Font Awesome -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: linear-gradient(145deg, #e9f0f5 0%, #dae5ed 100%);
      min-height: 100vh;
      padding: 30px 20px;
    }

    /* container utama */
    .app-container {
      max-width: 1300px;
      margin: 0 auto;
    }

    /* header */
    .header {
      background: #0b2b3b;
      border-radius: 32px;
      padding: 20px 30px;
      margin-bottom: 30px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      color: white;
    }
    .logo-area h1 {
      font-size: 1.9rem;
      font-weight: 700;
      letter-spacing: -0.5px;
    }
    .logo-area p {
      font-size: 0.85rem;
      opacity: 0.8;
      margin-top: 6px;
    }
    .badge {
      background: #2c7a6e;
      padding: 8px 18px;
      border-radius: 60px;
      font-size: 0.9rem;
      font-weight: 500;
    }
    .badge i {
      margin-right: 6px;
    }

    /* dua kolom: form + daftar laporan */
    .dashboard {
      display: grid;
      grid-template-columns: 1fr 1.6fr;
      gap: 28px;
    }

    /* kartu form */
    .card {
      background: rgba(255,255,255,0.96);
      backdrop-filter: blur(0px);
      border-radius: 32px;
      padding: 26px 28px;
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.15);
      transition: all 0.2s ease;
      border: 1px solid rgba(255,255,255,0.5);
    }
    .card h2 {
      font-size: 1.7rem;
      font-weight: 600;
      margin-bottom: 20px;
      color: #0a2f3f;
      border-left: 6px solid #2c7a6e;
      padding-left: 15px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
      color: #1e4a5f;
      font-size: 0.9rem;
    }
    input, select, textarea {
      width: 100%;
      padding: 12px 16px;
      border-radius: 20px;
      border: 1.5px solid #cfdfe8;
      background: #fefefe;
      font-size: 0.95rem;
      transition: 0.2s;
      outline: none;
    }
    input:focus, select:focus, textarea:focus {
      border-color: #2c7a6e;
      box-shadow: 0 0 0 3px rgba(44,122,110,0.2);
    }
    textarea {
      resize: vertical;
      min-height: 90px;
    }
    .btn-submit {
      background: #0f4c5c;
      color: white;
      border: none;
      padding: 14px 24px;
      width: 100%;
      border-radius: 40px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.2s;
      margin-top: 8px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }
    .btn-submit:hover {
      background: #1a6b7e;
      transform: translateY(-2px);
    }
    .info-text {
      font-size: 0.75rem;
      color: #4b6a7a;
      margin-top: 12px;
      text-align: center;
    }

    /* daftar laporan */
    .reports-area {
      background: rgba(255,255,255,0.96);
      border-radius: 32px;
      padding: 26px 28px;
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.15);
    }
    .reports-header {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      flex-wrap: wrap;
      margin-bottom: 20px;
      border-bottom: 2px dashed #cbdde6;
      padding-bottom: 12px;
    }
    .reports-header h2 {
      font-size: 1.7rem;
      font-weight: 600;
      color: #0a2f3f;
    }
    .report-count {
      background: #eef3f7;
      padding: 5px 12px;
      border-radius: 40px;
      font-weight: 600;
      color: #175d6b;
    }
    .filter-bar {
      margin-bottom: 20px;
      display: flex;
      gap: 10px;
    }
    .filter-bar select {
      width: auto;
      flex: 1;
    }
    .report-list {
      max-height: 550px;
      overflow-y: auto;
      padding-right: 5px;
    }
    .report-item {
      background: #f9fcfd;
      border-radius: 24px;
      padding: 18px;
      margin-bottom: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.03);
      border-left: 5px solid;
      transition: 0.1s;
    }
    .report-item:hover {
      background: #ffffff;
      box-shadow: 0 8px 18px rgba(0,0,0,0.05);
    }
    .report-type {
      display: inline-block;
      font-weight: 700;
      font-size: 0.75rem;
      padding: 4px 12px;
      border-radius: 30px;
      background: #e2eef2;
      margin-bottom: 10px;
    }
    .jalan-rusak { border-left-color: #e67e22; }
    .sampah { border-left-color: #27ae60; }
    .lainnya { border-left-color: #3498db; }

    .report-title {
      font-size: 1.25rem;
      font-weight: 700;
      color: #1e2f3a;
      margin-bottom: 6px;
    }
    .report-desc {
      color: #2c4b5a;
      margin-bottom: 12px;
      line-height: 1.4;
      font-size: 0.9rem;
    }
    .report-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      font-size: 0.75rem;
      color: #5c7f8c;
      margin-top: 8px;
      border-top: 1px solid #e2edf2;
      padding-top: 8px;
    }
    .status-badge {
      background: #ecf7f2;
      border-radius: 50px;
      padding: 3px 12px;
      font-weight: 600;
    }
    .status-selesai { background: #c8f0e1; color: #146b43; }
    .status-diproses { background: #fff0db; color: #c16f1a; }
    .status-menunggu { background: #e4ecf0; color: #2c7a6e; }
    .delete-btn {
      background: transparent;
      border: none;
      color: #b44c4c;
      font-size: 1rem;
      cursor: pointer;
      margin-left: auto;
      transition: 0.1s;
    }
    .delete-btn:hover { color: #e63946; transform: scale(1.05); }
    .empty-msg {
      text-align: center;
      color: #6a8c9c;
      padding: 40px 0;
    }
    @media (max-width: 850px) {
      .dashboard {
        grid-template-columns: 1fr;
      }
      .header {
        flex-direction: column;
        text-align: center;
        gap: 12px;
      }
    }
    footer {
      text-align: center;
      margin-top: 35px;
      color: #2f5f6e;
      font-size: 0.8rem;
    }
  </style>
</head>
<body>
<div class="app-container">
  <div class="header">
    <div class="logo-area">
      <h1><i class="fas fa-city"></i> Smart City Report System</h1>
      <p>SCRS · Laporkan masalah lingkungan, wujudkan kota cerdas & berkelanjutan</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
  
  <div class="badge">
    <i class="fas fa-leaf"></i> Partisipasi Warga
  </div>

  <a href="logout.php" style="
      background:#e74c3c;
      color:white;
      padding:8px 16px;
      border-radius:60px;
      text-decoration:none;
      font-size:0.85rem;
      font-weight:600;
      display:flex;
      align-items:center;
      gap:6px;
  ">
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>

</div>
  </div>

  <div class="dashboard">
    <!-- FORM LAPORAN -->
    <div class="card">
      <h2><i class="fas fa-pen-alt"></i> Laporkan masalah</h2>
      <form id="reportForm">
        <div class="form-group">
          <label><i class="fas fa-user"></i> Nama pelapor</label>
          <input type="text" id="reporterName" placeholder="Nama lengkap" required>
        </div>
        <div class="form-group">
          <label><i class="fas fa-tag"></i> Jenis masalah</label>
          <select id="reportType" required>
            <option value="jalan rusak">🚧 Jalan Rusak</option>
            <option value="sampah">🗑️ Sampah / Limbah</option>
            <option value="lainnya">🌆 Lainnya (banjir, lampu mati, dll)</option>
          </select>
        </div>
        <div class="form-group">
          <label><i class="fas fa-map-marker-alt"></i> Lokasi kejadian</label>
          <input type="text" id="location" placeholder="Contoh: Jalan Merdeka No 12, Jakarta" required>
        </div>
        <div class="form-group">
          <label><i class="fas fa-comment-dots"></i> Deskripsi lengkap</label>
          <textarea id="description" placeholder="Jelaskan kondisi detail ..." required></textarea>
        </div>
        <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Laporan</button>
        <div class="info-text"><i class="fas fa-database"></i> Laporan tersimpan secara real-time di database MySQL</div>
      </form>
    </div>

    <!-- DAFTAR LAPORAN -->
    <div class="reports-area">
      <div class="reports-header">
        <h2><i class="fas fa-list-ul"></i> Daftar laporan</h2>
        <div class="report-count" id="totalCount">0 laporan</div>
      </div>
      <div class="filter-bar">
        <select id="filterType">
          <option value="all">Semua jenis</option>
          <option value="jalan rusak">🚧 Jalan Rusak</option>
          <option value="sampah">🗑️ Sampah</option>
          <option value="lainnya">🌆 Lainnya</option>
        </select>
        <select id="filterStatus">
          <option value="all">Semua status</option>
          <option value="menunggu">⏳ Menunggu</option>
          <option value="diproses">🔄 Diproses</option>
          <option value="selesai">✅ Selesai</option>
        </select>
      </div>
      <div id="reportListContainer" class="report-list">
        <!-- laporan dimuat dari database -->
        <div class="empty-msg"><i class="fas fa-cloud-upload-alt"></i> Memuat laporan...</div>
      </div>
    </div>
  </div>
  <footer>
    <i class="fas fa-shield-alt"></i> Smart City Report System · Laporan Anda akan segera ditindaklanjuti oleh tim pelayanan kota
  </footer>
</div>

<script>
  // ======================= KONEKSI DATABASE MENGGUNAKAN PHP + AJAX ========================
  // Konfigurasi endpoint API internal
  const API_URL = 'api_reports.php';   // script php yang mengelola CRUD

  // Fungsi untuk mengambil semua laporan (dengan filter opsional)
  async function fetchReports(filters = {}) {
    try {
      let url = `${API_URL}?action=getAll`;
      if (filters.type && filters.type !== 'all') url += `&type=${encodeURIComponent(filters.type)}`;
      if (filters.status && filters.status !== 'all') url += `&status=${encodeURIComponent(filters.status)}`;
      
      const response = await fetch(url);
      const data = await response.json();
      if (data.success) {
        renderReports(data.data);
        document.getElementById('totalCount').innerText = data.data.length + ' laporan';
      } else {
        console.error('Gagal fetch:', data.message);
        document.getElementById('reportListContainer').innerHTML = `<div class="empty-msg"><i class="fas fa-exclamation-triangle"></i> Gagal memuat data: ${data.message}</div>`;
      }
    } catch (error) {
      console.error('Network error:', error);
      document.getElementById('reportListContainer').innerHTML = `<div class="empty-msg"><i class="fas fa-wifi-slash"></i> Kesalahan koneksi ke server</div>`;
    }
  }

  // Render laporan ke dalam DOM
  function renderReports(reports) {
    const container = document.getElementById('reportListContainer');
    if (!reports || reports.length === 0) {
      container.innerHTML = `<div class="empty-msg"><i class="fas fa-inbox"></i> Belum ada laporan. Jadilah yang pertama melapor!</div>`;
      return;
    }
    
    let html = '';
    reports.forEach(report => {
      // menentukan kelas border left berdasarkan jenis
      let typeClass = '';
      if (report.jenis === 'jalan rusak') typeClass = 'jalan-rusak';
      else if (report.jenis === 'sampah') typeClass = 'sampah';
      else typeClass = 'lainnya';
      
      // status badge style
      let statusText = '';
      let statusClass = '';
      if (report.status === 'menunggu') { statusText = '⏳ Menunggu'; statusClass = 'status-menunggu'; }
      else if (report.status === 'diproses') { statusText = '🔄 Diproses'; statusClass = 'status-diproses'; }
      else { statusText = '✅ Selesai'; statusClass = 'status-selesai'; }
      
      // icon jenis
      let iconType = (report.jenis === 'jalan rusak') ? '<i class="fas fa-road"></i>' : ((report.jenis === 'sampah') ? '<i class="fas fa-trash-alt"></i>' : '<i class="fas fa-city"></i>');
      
      html += `
        <div class="report-item ${typeClass}">
          <div class="report-type"><span>${iconType} ${report.jenis.toUpperCase()}</span></div>
          <div class="report-title"><i class="fas fa-map-pin"></i> ${escapeHtml(report.lokasi)}</div>
          <div class="report-desc"><i class="fas fa-align-left"></i> ${escapeHtml(report.deskripsi)}</div>
          <div class="report-meta">
            <span><i class="fas fa-user-circle"></i> ${escapeHtml(report.nama_pelapor)}</span>
            <span><i class="fas fa-calendar-alt"></i> ${report.tanggal}</span>
            <span class="status-badge ${statusClass}">${statusText}</span>
            <button class="delete-btn" data-id="${report.id}" title="Hapus laporan"><i class="fas fa-trash-alt"></i></button>
          </div>
        </div>
      `;
    });
    container.innerHTML = html;
    
    // tambahkan event listener untuk tombol hapus
    document.querySelectorAll('.delete-btn').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        const id = btn.getAttribute('data-id');
        if (confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
          await deleteReport(id);
        }
      });
    });
  }
  
  // fungsi hapus laporan
  async function deleteReport(id) {
    try {
      const formData = new URLSearchParams();
      formData.append('action', 'delete');
      formData.append('id', id);
      const response = await fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString()
      });
      const result = await response.json();
      if (result.success) {
        // refresh dengan filter saat ini
        applyFiltersAndReload();
      } else {
        alert('Gagal hapus: ' + result.message);
      }
    } catch (err) {
      alert('Kesalahan jaringan saat menghapus');
    }
  }
  
  // submit laporan baru
  document.getElementById('reportForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const nama_pelapor = document.getElementById('reporterName').value.trim();
    const jenis = document.getElementById('reportType').value;
    const lokasi = document.getElementById('location').value.trim();
    const deskripsi = document.getElementById('description').value.trim();
    
    if (!nama_pelapor || !lokasi || !deskripsi) {
      alert('Harap isi semua field!');
      return;
    }
    
    try {
      const formData = new URLSearchParams();
      formData.append('action', 'create');
      formData.append('nama_pelapor', nama_pelapor);
      formData.append('jenis', jenis);
      formData.append('lokasi', lokasi);
      formData.append('deskripsi', deskripsi);
      
      const response = await fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString()
      });
      const result = await response.json();
      if (result.success) {
        // reset form
        document.getElementById('reportForm').reset();
        // refresh data dengan filter yang sedang aktif
        applyFiltersAndReload();
        alert('Laporan berhasil dikirim! Terima kasih partisipasinya.');
      } else {
        alert('Gagal: ' + result.message);
      }
    } catch (err) {
      alert('Error koneksi: ' + err.message);
    }
  });
  
  // fungsi untuk mengambil filter saat ini & reload
  function applyFiltersAndReload() {
    const filterType = document.getElementById('filterType').value;
    const filterStatus = document.getElementById('filterStatus').value;
    fetchReports({ type: filterType, status: filterStatus });
  }
  
  // event listener filter
  document.getElementById('filterType').addEventListener('change', () => {
    applyFiltersAndReload();
  });
  document.getElementById('filterStatus').addEventListener('change', () => {
    applyFiltersAndReload();
  });
  
  // Helper escape html
  function escapeHtml(str) {
    if(!str) return '';
    return str.replace(/[&<>]/g, function(m) {
      if(m === '&') return '&amp;';
      if(m === '<') return '&lt;';
      if(m === '>') return '&gt;';
      return m;
    }).replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(c) {
      return c;
    });
  }
  
  // inisialisasi awal
  fetchReports({ type: 'all', status: 'all' });
</script>

</body>
</html>