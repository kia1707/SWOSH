<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_SESSION['id_user'];
    $role    = $_SESSION['role'];
    $asal    = ($role === 'penjual') ? '../admin/profil.php' : '../pelanggan/profil.php';

    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email  = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp  = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat'] ?? ''));

    // Cek email duplikat dengan akun lain
    $cek_email = mysqli_query($conn, "SELECT id_user FROM users WHERE email = '$email' AND id_user != '$id_user'");
    if (mysqli_num_rows($cek_email) > 0) {
        header("Location: $asal?error=" . urlencode("Email sudah digunakan akun lain!"));
        exit;
    }

    // Cek & Upload Foto Profil (Maksimal 40 MB sesuai limit bawaan XAMPP)
    $max_size = 40 * 1024 * 1024;
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto_profil']['size'] > $max_size) {
            header("Location: $asal?error=" . urlencode("Ukuran foto profil melebihi batas maksimal 40 MB!"));
            exit;
        }

        $ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed)) {
            header("Location: $asal?error=" . urlencode("Format foto harus JPG, PNG, atau WEBP!"));
            exit;
        }

        $nama_foto_baru = 'profil_' . $id_user . '_' . time() . '.' . $ext;
        $tujuan = '../uploads/profil/' . $nama_foto_baru;

        if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $tujuan)) {
            // Hapus foto profil lama jika ada
            $q_lama = mysqli_query($conn, "SELECT foto_profil FROM users WHERE id_user = '$id_user'");
            $d_lama = mysqli_fetch_assoc($q_lama);
            if (!empty($d_lama['foto_profil'])) {
                @unlink('../uploads/profil/' . $d_lama['foto_profil']);
            }
            mysqli_query($conn, "UPDATE users SET foto_profil = '$nama_foto_baru' WHERE id_user = '$id_user'");
        } else {
            header("Location: $asal?error=" . urlencode("Gagal upload foto. Pastikan folder uploads/profil/ sudah dibuat!"));
            exit;
        }
    }

    // Update data profil dasar
    mysqli_query($conn, "UPDATE users SET nama_lengkap = '$nama', email = '$email', no_hp = '$no_hp', alamat = '$alamat' WHERE id_user = '$id_user'");
    $_SESSION['nama_lengkap'] = $nama;

    // Update password jika kolom password baru diisi
    $pass_baru = $_POST['password_baru'] ?? '';
    $konfirm   = $_POST['konfirmasi_password'] ?? '';

    if (!empty($pass_baru)) {
        if (strlen($pass_baru) < 6) {
            header("Location: $asal?error=" . urlencode("Password baru minimal 6 karakter!"));
            exit;
        }
        if ($pass_baru !== $konfirm) {
            header("Location: $asal?error=" . urlencode("Konfirmasi password baru tidak cocok!"));
            exit;
        }
        $hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE id_user = '$id_user'");
    }

    header("Location: $asal?sukses=" . urlencode("Profil berhasil diperbarui!"));
    exit;
}
?>