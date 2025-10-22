<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    // Sanitize input
    $nama = $conn->real_escape_string(trim($_POST['nama']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $telepon = $conn->real_escape_string(trim($_POST['telepon']));
    $pesan = $conn->real_escape_string(trim($_POST['pesan']));
    $jenis_layanan = $conn->real_escape_string(trim($_POST['jenis_layanan']));
    
    // Validasi input
    if (empty($nama) || empty($telepon) || empty($pesan) || empty($jenis_layanan)) {
        $response['message'] = 'Semua field harus diisi!';
        echo json_encode($response);
        exit;
    }
    
    if (!in_array($jenis_layanan, ['kost', 'elektronik', 'manufaktur', 'cctv'])) {
        $response['message'] = 'Jenis layanan tidak valid!';
        echo json_encode($response);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($email)) {
        $response['message'] = 'Format email tidak valid!';
        echo json_encode($response);
        exit;
    }
    
    // Simpan ke database
    $sql = "INSERT INTO kontak (nama, email, telepon, pesan, jenis_layanan) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("sssss", $nama, $email, $telepon, $pesan, $jenis_layanan);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Pesan berhasil dikirim! Kami akan menghubungi Anda segera.';
        } else {
            $response['message'] = 'Terjadi kesalahan saat menyimpan data: ' . $stmt->error;
        }
        
        $stmt->close();
    } else {
        $response['message'] = 'Terjadi kesalahan prepare statement: ' . $conn->error;
    }
} else {
    $response['message'] = 'Method tidak diizinkan!';
}

echo json_encode($response);
$conn->close();
?>