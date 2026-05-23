<?php
require_once 'db.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// Helper to format response
function sendResponse($status, $message, $data = null) {
    $res = ["status" => $status, "message" => $message];
    if ($data !== null) $res["data"] = $data;
    echo json_encode($res);
    exit;
}

if ($method === 'GET') {
    $user_id = $_GET['user_id'] ?? null;
    
    if ($user_id) {
        $stmt = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM reports ORDER BY id DESC");
        $stmt->execute();
    }
    
    $reports = $stmt->fetchAll();
    
    // Format output to match what frontend expects
    $formatted = [];
    foreach($reports as $r) {
        $formatted[] = [
            'id' => $r['id'],
            'user_id' => $r['user_id'],
            'reporter_name' => $r['nama_pelapor'],
            'type' => ucwords($r['jenis']), // Convert 'jalan rusak' to 'Jalan Rusak'
            'location' => $r['lokasi'],
            'description' => $r['deskripsi'],
            'status' => ucfirst($r['status']), // 'menunggu' -> 'Menunggu'
            'created_at' => $r['tanggal'],
            'updated_at' => $r['tanggal_selesai']
        ];
    }

    sendResponse("success", "Data berhasil diambil", $formatted);
} 
elseif ($method === 'POST') {
    // Tambah laporan
    $user_id = $_POST['user_id'] ?? '';
    $reporter_name = $_POST['reporter_name'] ?? '';
    $type = strtolower($_POST['type'] ?? '');
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if (!$user_id || !$reporter_name || !$type || !$location || !$description) {
        sendResponse("error", "Data tidak lengkap");
    }

    $stmt = $conn->prepare("INSERT INTO reports (user_id, nama_pelapor, jenis, lokasi, deskripsi, status) VALUES (?, ?, ?, ?, ?, 'menunggu')");
    if ($stmt->execute([$user_id, $reporter_name, $type, $location, $description])) {
        sendResponse("success", "Laporan berhasil ditambahkan");
    } else {
        sendResponse("error", "Gagal menyimpan laporan");
    }
}
elseif ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $put_vars);
    $id = $put_vars['id'] ?? '';
    $status = strtolower($put_vars['status'] ?? '');
    
    $json = json_decode(file_get_contents("php://input"), true);
    if($json) {
        $id = $json['id'] ?? $id;
        $status = strtolower($json['status'] ?? $status);
    }

    if (!$id || !$status) {
        sendResponse("error", "ID dan Status harus diisi");
    }

    if ($status === 'selesai') {
        $stmt = $conn->prepare("UPDATE reports SET status = ?, tanggal_selesai = NOW() WHERE id = ?");
    } else {
        $stmt = $conn->prepare("UPDATE reports SET status = ?, tanggal_selesai = NULL WHERE id = ?");
    }
    
    if ($stmt->execute([$status, $id])) {
        sendResponse("success", "Status berhasil diupdate");
    } else {
        sendResponse("error", "Gagal update status");
    }
}
elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? '';
    
    if (!$id) {
        sendResponse("error", "ID laporan harus disertakan");
    }

    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    if ($stmt->execute([$id])) {
        sendResponse("success", "Laporan berhasil dihapus");
    } else {
        sendResponse("error", "Gagal menghapus laporan");
    }
} else {
    sendResponse("error", "Method not allowed");
}
?>
