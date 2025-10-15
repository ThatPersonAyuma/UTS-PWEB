<?php

require_once '../db.php';


if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


$nama   = $_POST['name'] ?? '';
$email  = $_POST['email'] ?? '';
$alamat = $_POST['address'] ?? '';
$password = $_POST['pw'] ?? '';


if (empty($nama) || empty($email) || empty($password)) {
    die("Semua field wajib diisi!");
}


$hashed = password_hash($password, PASSWORD_DEFAULT);


$stmt = $conn->prepare("INSERT INTO users (name, email, address, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama, $email, $alamat, $hashed);

if ($stmt->execute()) {
    echo "<script>
        alert('Registrasi berhasil! Silakan login.');
        window.location.href = '../../pages/user/userHomepage.html';
    </script>";
} else {
    if ($conn->errno == 1062) {
        echo "<script>alert('Email sudah digunakan!'); history.back();</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$stmt->close();
$conn->close();
?>
