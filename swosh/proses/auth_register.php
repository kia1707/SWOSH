<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp    = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $pass     = $_POST['password'];
    $konfirm  = $_POST['konfirmasi_password'];
    $redirect = $_POST['redirect'] ?? '';

    if ($pass !== $konfirm) {
        header("Location: ../login.php?mode=register&error=" . urlencode("Konfirmasi password tidak cocok!"));
        exit;
    }

    $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../login.php?mode=register&error=" . urlencode("Email sudah terdaftar, silakan langsung Masuk."));
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $sql  = "INSERT INTO users (nama_lengkap, email, no_hp, password, role) 
             VALUES ('$nama', '$email', '$no_hp', '$hash', 'pembeli')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['id_user']      = mysqli_insert_id($conn);
        $_SESSION['nama_lengkap'] = $nama;
        $_SESSION['role']         = 'pembeli';

        if (!empty($redirect)) {
            header("Location: ../" . $redirect);
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        header("Location: ../login.php?mode=register&error=" . urlencode("Gagal mendaftar, coba lagi."));
        exit;
    }
}