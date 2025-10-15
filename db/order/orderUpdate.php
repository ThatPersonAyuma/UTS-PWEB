<?php
require_once "../db.php";

// Simulasi session user login
$logged_user_id = 1; // ganti dengan $_SESSION['user_id']

// Ambil ID order dari URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data order user
$stmt = $conn->prepare("
    SELECT o.*, s.name AS service_name, e.name AS expedition_name, st.name AS status_name
    FROM orders o
    LEFT JOIN servicetypes s ON o.service_type = s.id
    LEFT JOIN expeditiontypes e ON o.expedition_type = e.id
    LEFT JOIN status st ON o.status = st.id
    WHERE o.id = ? AND o.creater_id = ?
");
$stmt->bind_param("ii", $order_id, $logged_user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) die("Order tidak ditemukan atau Anda tidak memiliki akses!");

// Tangani POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1️⃣ Update status
    if (isset($_POST['update_status']) && isset($_POST['action'])) {
        $new_status = ($_POST['action'] === 'approve') ? 2 : 3;
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ? AND creater_id = ?");
        $stmt->bind_param("iii", $new_status, $order_id, $logged_user_id);
        $stmt->execute();
    }

    // 2️⃣ Update detail order
    $receiver_address = $_POST['receiver_address'] ?? $order['receiver_address'];
    $object_type      = $_POST['object_type'] ?? $order['object_type'];
    $weight           = (float)($_POST['weight'] ?? $order['weight']);
    $note             = $_POST['note'] ?? $order['note'];
    $service_type     = (int)($_POST['service_type'] ?? $order['service_type']);

    $update = $conn->prepare("
        UPDATE orders 
        SET receiver_address = ?, object_type = ?, weight = ?, note = ?, service_type = ? 
        WHERE id = ? AND creater_id = ?
    ");
    $update->bind_param("ssdsiii", $receiver_address, $object_type, $weight, $note, $service_type, $order_id, $logged_user_id);
    $update->execute();

    // Redirect biar halaman reload dan data terupdate
    header("Location: orderDetail.php?id=$order_id");
    exit;
}
?>
