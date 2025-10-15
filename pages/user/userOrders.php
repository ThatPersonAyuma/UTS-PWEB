<?php
// Koneksi database
require_once '../../db/db.php';

// Simulasi session user login
$logged_user_id = 1; // ganti dengan $_SESSION['user_id'] kalau ada login system

// Ambil semua order user
$sql = "
SELECT o.id, o.sender_name, o.receiver_name, o.receiver_address,
       s.name AS service_name, e.name AS expedition_name, st.name AS status_name
FROM orders o
LEFT JOIN servicetypes s ON o.service_type = s.id
LEFT JOIN expeditiontypes e ON o.expedition_type = e.id
LEFT JOIN status st ON o.status = st.id
WHERE o.creater_id = ?
ORDER BY o.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $logged_user_id);
$stmt->execute();
$result = $stmt->get_result();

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
<title>Pesanan Saya | SiCepat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7fb; padding: 40px; }
.card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
.card h5 { color: #1976d2; font-weight: 600; }
.table th, .table td { vertical-align: middle; }
.btn-primary { background-color: #1976d2; border: none; }
.btn-primary:hover { background-color: #1565c0; }
</style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h5 class="mb-4">Pesanan Saya</h5>
        <table class="table table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID Pesanan</th>
                    <th>Pengirim</th>
                    <th>Tujuan</th>
                    <th>Layanan</th>
                    <th>Expedisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#ORD-<?= str_pad($row['id'],6,"0",STR_PAD_LEFT) ?></td>
                        <td><?= htmlspecialchars($row['sender_name']) ?></td>
                        <td><?= htmlspecialchars($row['receiver_address']) ?></td>
                        <td><?= htmlspecialchars($row['service_name']) ?></td>
                        <td><?= htmlspecialchars($row['expedition_name']) ?></td>
                        <td><?= statusBadge($row['status_name']) ?></td>
                        <td>
                            <a href="orderDetail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Lihat</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">Belum ada pesanan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
