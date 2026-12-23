<?php
session_start();
require_once '../config/koneksi.php';

// Kunci keamanan: Wajib login sebagai pembeli
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pembeli') {
    $id_produk = isset($_POST['id_produk']) ? (int)$_POST['id_produk'] : 0;
    $redir = $id_produk > 0 ? "?redirect=detail_produk.php?id=$id_produk" : "";
    header("Location: ../login.php" . $redir);
    exit;
}

$id_user = $_SESSION['id_user'];

// 1. Tambah ke Keranjang / Beli Langsung
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_varian = (int)$_POST['id_varian'];
    $qty       = max(1, (int)$_POST['qty']);
    $aksi      = $_POST['aksi'] ?? 'keranjang';

    $q_stok = mysqli_query($conn, "SELECT stok FROM produk_varian WHERE id_varian = '$id_varian'");
    $d_stok = mysqli_fetch_assoc($q_stok);

    if (!$d_stok || $d_stok['stok'] < $qty) {
        echo "<script>alert('Stok tidak mencukupi!'); history.back();</script>";
        exit;
    }

    $q_cek = mysqli_query($conn, "SELECT * FROM keranjang WHERE id_user = '$id_user' AND id_varian = '$id_varian'");
    if (mysqli_num_rows($q_cek) > 0) {
        mysqli_query($conn, "UPDATE keranjang SET qty = qty + $qty WHERE id_user = '$id_user' AND id_varian = '$id_varian'");
    } else {
        mysqli_query($conn, "INSERT INTO keranjang (id_user, id_varian, qty) VALUES ('$id_user', '$id_varian', '$qty')");
    }

    if ($aksi === 'beli_langsung') {
        header("Location: ../pelanggan/checkout.php");
    } else {
        header("Location: ../pelanggan/keranjang.php");
    }
    exit;
}

// 2. Hapus Item dari Keranjang
if (isset($_GET['hapus'])) {
    $id_keranjang = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM keranjang WHERE id_keranjang = '$id_keranjang' AND id_user = '$id_user'");
    header("Location: ../pelanggan/keranjang.php");
    exit;
}
?>