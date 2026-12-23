<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $redirect = $_POST['redirect'] ?? '';

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' LIMIT 1");
    $user = mysqli_fetch_assoc($q);

    if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['id_user']      = $user['id_user'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role']         = $user['role'];

        if ($user['role'] === 'penjual') {
            header("Location: ../admin/dashboard.php");
        } else {
            if (!empty($redirect)) {
                header("Location: ../" . $redirect);
            } else {
                header("Location: ../index.php");
            }
        }
        exit;
    } else {
        header("Location: ../login.php?error=" . urlencode("Email atau password salah!"));
        exit;
    }
}