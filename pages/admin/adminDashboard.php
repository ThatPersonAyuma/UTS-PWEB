<?php
// Koneksi database
require_once '../../db/db.php';

// Ambil 10 pesanan terbaru, join servicetypes, expeditiontypes, status, users
$sql = "
SELECT 
    o.id, o.sender_name, o.sender_phone_num, o.sender_address,
    o.receiver_name, o.receiver_phone_num, o.receiver_address,
    o.object_type, o.weight,
    s.name AS service_name,
    e.name AS expedition_name,
    st.name AS status_name,
    o.creater_id
FROM orders o
LEFT JOIN servicetypes s ON o.service_type = s.id
LEFT JOIN expeditiontypes e ON o.expedition_type = e.id
LEFT JOIN status st ON o.status = st.id
ORDER BY o.id DESC
LIMIT 10
";

$result = $conn->query($sql);

// Fungsi helper untuk badge status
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
    <title>Dashboard Admin | SiCepat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7fb; }
        .sidebar { background-color: #1976d2; color: white; height: 100vh; position: fixed; width: 240px; padding-top: 1rem; }
        .sidebar h4 { text-align: center; font-weight: bold; margin-bottom: 2rem; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 20px; border-radius: 8px; margin: 4px 12px; }
        .sidebar a:hover, .sidebar a.active { background-color: #1565c0; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .card h5 { color: #1976d2; font-weight: 600; }
        .stats-card { background-color: white; text-align: center; padding: 25px 10px; border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .stats-card h3 { color: #0d47a1; font-weight: bold; }
        .badge { font-size: 0.9rem; }
        .btn-primary { background-color: #1976d2; border: none; }
        .btn-primary:hover { background-color: #1565c0; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>🚚 SiCepat</h4>
    <a href="#" class="active">🏠 Dashboard</a>
    <a href="#">📋 Kelola Pesanan</a>
    <a href="#">📊 Laporan</a>
    <a href="#">⚙️ Pengaturan</a>
    <hr style="border-color: rgba(255,255,255,0.3);">
    <a href="#" class="text-danger">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid">
        <h2 class="fw-bold text-primary mb-4">Dashboard Admin</h2>

        <!-- Statistik (contoh statik dulu) -->
        <div class="row g-4 mb-5">
            <div class="col-md-3"><div class="stats-card"><h5>Pesanan Hari Ini</h5><h3>8</h3></div></div>
            <div class="col-md-3"><div class="stats-card"><h5>Total Pesanan</h5><h3>124</h3></div></div>
            <div class="col-md-3"><div class="stats-card"><h5>Disetujui</h5><h3>98</h3></div></div>
            <div class="col-md-3"><div class="stats-card"><h5>Ditolak</h5><h3>7</h3></div></div>
        </div>

        <!-- Daftar Pesanan -->
        <div class="card p-4">
            <h5 class="mb-3">Daftar Pesanan Terbaru</h5>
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
                        <td>#ORD-<?= str_pad($row['id'], 6, "0", STR_PAD_LEFT) ?></td>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
