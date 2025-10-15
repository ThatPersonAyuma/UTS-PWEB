<?php
require_once '../../db/db.php';

// Ambil ID order dari URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Halaman sebelumnya (default ke daftar order)
$back_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'userOrders.php';

// Valid status
$valid_statuses = [1,2,3];

// Update status jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (isset($_POST['action'])) {
        // Tentukan status berdasarkan tombol yang ditekan
        $new_status = ($_POST['action'] === 'approve') ? 2 : 3; // 2=Disetujui, 3=Ditolak

        // Update database
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_status, $order_id);
        $stmt->execute();

        // Redirect kembali ke halaman sebelumnya
        header("Location: $back_url");
        exit;
    } else {
        die("Aksi tidak diketahui!");
    }
}


// Ambil data order
$sql = "
SELECT o.*, s.name AS service_name, e.name AS expedition_name, st.name AS status_name
FROM orders o
LEFT JOIN servicetypes s ON o.service_type = s.id
LEFT JOIN expeditiontypes e ON o.expedition_type = e.id
LEFT JOIN status st ON o.status = st.id
WHERE o.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) die("Order tidak ditemukan!");

// Helper badge status
function statusBadge($status_name) {
    switch (strtolower($status_name)) {
        case 'menunggu': return '<span class="badge bg-warning text-dark">Menunggu</span>';
        case 'disetujui': return '<span class="badge bg-success">Disetujui</span>';
        case 'ditolak': return '<span class="badge bg-danger">Ditolak</span>';
        default: return '<span class="badge bg-secondary">Unknown</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Order | SiCepat Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #e3f2fd, #bbdefb); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
.card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 800px; width: 100%; }
.card-header { background-color: #1976d2; color: white; font-size: 1.4rem; font-weight: 600; border-top-left-radius: 16px; border-top-right-radius: 16px; text-align: center; }
.info-label { color: #0d47a1; font-weight: 500; }
.btn-approve { background-color: #2e7d32; border: none; }
.btn-approve:hover { background-color: #1b5e20; }
.btn-reject { background-color: #c62828; border: none; }
.btn-reject:hover { background-color: #b71c1c; }
</style>
</head>
<body>

<div class="card">
    <div class="card-header">Detail Order Pengiriman</div>
    <div class="card-body p-4">

        <h5 class="text-primary mb-3">Informasi Order</h5>
        <p><span class="info-label">ID Order:</span> #ORD-<?= str_pad($order['id'],6,"0",STR_PAD_LEFT) ?></p>
        <p><span class="info-label">Status Saat Ini:</span> <?= statusBadge($order['status_name']) ?></p>

        <hr>

        <h5 class="text-primary mb-3">Data Pengirim</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <p><span class="info-label">Nama:</span> <?= htmlspecialchars($order['sender_name']) ?></p>
                <p><span class="info-label">Telepon:</span> <?= htmlspecialchars($order['sender_phone_num']) ?></p>
            </div>
            <div class="col-md-6">
                <p><span class="info-label">Alamat:</span><br><?= htmlspecialchars($order['sender_address']) ?></p>
            </div>
        </div>

        <hr>

        <h5 class="text-primary mb-3">Data Penerima</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <p><span class="info-label">Nama:</span> <?= htmlspecialchars($order['receiver_name']) ?></p>
                <p><span class="info-label">Telepon:</span> <?= htmlspecialchars($order['receiver_phone_num']) ?></p>
            </div>
            <div class="col-md-6">
                <p><span class="info-label">Alamat:</span><br><?= htmlspecialchars($order['receiver_address']) ?></p>
            </div>
        </div>

        <hr>

        <h5 class="text-primary mb-3">Detail Paket</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <p><span class="info-label">Jenis Barang:</span> <?= htmlspecialchars($order['object_type']) ?></p>
                <p><span class="info-label">Berat:</span> <?= htmlspecialchars($order['weight']) ?> kg</p>
            </div>
            <div class="col-md-6">
                <p><span class="info-label">Layanan:</span> <?= htmlspecialchars($order['service_name']) ?></p>
                <p><span class="info-label">Expedisi:</span> <?= htmlspecialchars($order['expedition_name']) ?></p>
                <p><span class="info-label">Instruksi:</span> <?= htmlspecialchars($order['note']) ?></p>
            </div>
        </div>

        <hr>

        <form method="post" class="text-end mt-4">
            <input type="hidden" name="update_status" value="1">
            <button type="submit" name="action" value="reject" class="btn btn-approve px-4 me-2">✅ Setujui</button>
            <button type="submit" name="action" value="approve" class="btn btn-reject px-4">❌ Tolak</button>
        </form>


    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
