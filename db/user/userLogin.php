<?php

require_once '../db.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';



if (empty($email) || empty($password)) {
    die("<script>alert('Email dan password wajib diisi!'); history.back();</script>");
}

if ($email=="a@dmin" && $password=="admin123"){
    echo "<script>
        alert('Login berhasil! Selamat datang, Admin');
        window.location.href = '../../pages/admin/adminDashboard.php';
    </script>";
}else{
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            echo "<script>
                alert('Login berhasil! Selamat datang, {$user['name']}');
                window.location.href = '../../pages/user/userHomepage.html';
            </script>";
        } else {
            echo "<script>alert('Password salah!'); history.back();</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!'); history.back();</script>";
    }
}

$stmt->close();
$conn->close();
?>