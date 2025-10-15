<?php
require_once "../db.php"; // pastikan path benar

// Pastikan request menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses tidak valid.");
}

// Ambil semua data dari form (gunakan null coalescing biar aman)
$sender_name      = $_POST['sender_name'] ?? '';
$sender_phone     = $_POST['sender_phone'] ?? '';
$sender_address   = $_POST['sender_address'] ?? '';
$receiver_name    = $_POST['receiver_name'] ?? '';
$receiver_phone   = $_POST['receiver_phone'] ?? '';
$receiver_address = $_POST['receiver_address'] ?? '';
$weight           = $_POST['weight'] ?? 1;
$item_type        = $_POST['item_type'] ?? '';
$expedition_type     = $_POST['expedition_type'] ?? 1;
$notes            = $_POST['notes'] ?? null;
$creater_id = 1; // nanti bisa diganti dari session user login
$status = 1; // default: Menunggu


// Default expedition_type (misal 0 = reguler)
$service_type = 1;

// Validasi dasar
if (
    empty($sender_name) || empty($sender_phone) || empty($sender_address) ||
    empty($receiver_name) || empty($receiver_phone) || empty($receiver_address) ||
    empty($item_type) || empty($expedition_type)
) {
    die("Data tidak lengkap. Pastikan semua field wajib diisi!");
}

// Query SQL insert
$sql = "INSERT INTO orders (
    sender_name, sender_phone_num, sender_address,
    receiver_name, receiver_phone_num, receiver_address,
    creater_id, weight, object_type, expedition_type, service_type, note, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Gagal menyiapkan statement: " . $conn->error);
}

// Binding parameter sesuai tipe data kolom
// Format tipe: s = string, i = integer, d = double (float)
$stmt->bind_param(
    "ssssssidsiisi",
    $sender_name,
    $sender_phone,
    $sender_address,
    $receiver_name,
    $receiver_phone,
    $receiver_address,
    $creater_id,
    $weight,
    $item_type,
    $expedition_type,
    $service_type,
    $notes,
    $status
);

// Eksekusi query
if ($stmt->execute()) {
    echo "<script>
        alert('Pesanan berhasil dikirim!');
        window.location.href = '../../pages/user/userHomepage.html';
    </script>";
} else {
    echo "Gagal menyimpan pesanan: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
