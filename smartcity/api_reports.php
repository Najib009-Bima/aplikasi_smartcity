<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "smartcity_db");

if ($conn->connect_error) {
    echo json_encode(["success"=>false,"message"=>"DB error"]);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ================= GET ALL =================
if ($action === 'getAll') {

    $type = $_GET['type'] ?? '';
    $status = $_GET['status'] ?? '';

    $sql = "SELECT * FROM reports WHERE 1=1";

    // 🔥 PRIORITAS: USER
    if (isset($_SESSION['user_id'])) {
        $user_id = intval($_SESSION['user_id']);
        $sql .= " AND user_id = $user_id";
    }

    // 🔥 ADMIN (tidak difilter, lihat semua)
    else if (isset($_SESSION['admin_logged_in'])) {
        // biarin kosong → tampil semua
    }

    else {
        echo json_encode([
            "success" => false,
            "message" => "Belum login"
        ]);
        exit;
    }

    // FILTER TAMBAHAN
    if ($type && $type !== 'all') {
        $type = $conn->real_escape_string($type);
        $sql .= " AND jenis = '$type'";
    }

    if ($status && $status !== 'all') {
        $status = $conn->real_escape_string($status);
        $sql .= " AND status = '$status'";
    }

    $sql .= " ORDER BY tanggal DESC";

    $result = $conn->query($sql);
    $data = [];

    while($row = $result->fetch_assoc()) {
        $row['tanggal'] = date('d/m/Y H:i', strtotime($row['tanggal']));
        $data[] = $row;
    }

    echo json_encode(["success"=>true,"data"=>$data]);
    exit;
}

// ================= CREATE =================
if ($action === 'create') {

    $nama = $_POST['nama_pelapor'];
    $jenis = $_POST['jenis'];
    $lokasi = $_POST['lokasi'];
    $deskripsi = $_POST['deskripsi'];

    // 🔥 AMBIL USER ID
    $user_id = $_SESSION['user_id'] ?? 0;

    $stmt = $conn->prepare("
        INSERT INTO reports (nama_pelapor, jenis, lokasi, deskripsi, status, user_id) 
        VALUES (?, ?, ?, ?, 'menunggu', ?)
    ");

    $stmt->bind_param("ssssi", $nama, $jenis, $lokasi, $deskripsi, $user_id);

    if($stmt->execute()){
        echo json_encode(["success"=>true]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Gagal insert"]);
    }
    exit;
}

// ================= DELETE =================
if ($action === 'delete') {

    $id = intval($_POST['id']);

    // 🔥 Biar user gak bisa hapus laporan orang lain
    if (!isset($_SESSION['admin_logged_in'])) {
        $user_id = $_SESSION['user_id'] ?? 0;
        $conn->query("DELETE FROM reports WHERE id=$id AND user_id=$user_id");
    } else {
        $conn->query("DELETE FROM reports WHERE id=$id");
    }

    echo json_encode(["success"=>true]);
    exit;
}

// ================= UPDATE STATUS =================
if ($action === 'updateStatus') {

    $id = intval($_POST['id']);
    $status = $_POST['status'];

    if ($status === 'selesai') {
        $stmt = $conn->prepare("UPDATE reports SET status=?, tanggal_selesai=NOW() WHERE id=?");
    } else {
        $stmt = $conn->prepare("UPDATE reports SET status=? WHERE id=?");
    }

    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo json_encode(["success"=>true]);
    } else {
        echo json_encode(["success"=>false]);
    }

    exit;
}