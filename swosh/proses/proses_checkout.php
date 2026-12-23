<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user      = $_SESSION['id_user'];
    $alamat_kirim = mysqli_real_escape_string($conn, trim($_POST['alamat_kirim']));

    // Simpan alamat terakhir ke profil user agar tidak perlu ketik ulang nanti
    mysqli_query($conn, "UPDATE users SET alamat = '$alamat_kirim' WHERE id_user = '$id_user'");

    // Ambil isi keranjang
    $q_cart = mysqli_query($conn, "SELECT k.id_varian, k.qty, p.harga 
                                   FROM keranjang k 
                                   JOIN produk_varian v ON k.id_varian = v.id_varian 
                                   JOIN produk p ON v.id_produk = p.id_produk 
                                   WHERE k.id_user = '$id_user'");

    $items = [];
    $total_bayar = 0;
    while ($c = mysqli_fetch_assoc($q_cart)) {
        $total_bayar += ($c['harga'] * $c['qty']);
        $items[] = $c;
    }

    if (count($items) === 0) {
        header("Location: ../pelanggan/keranjang.php");
        exit;
    }

    // Upload foto bukti transfer
    $ext       = strtolower(pathinfo($_FILES['bukti_transfer']['name'], PATHINFO_EXTENSION));
    $nama_file = 'tf_' . time() . '_' . rand(100, 999) . '.' . $ext;
    $tujuan    = '../uploads/bukti_transfer/' . $nama_file;

    if (move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], $tujuan)) {
        $kode_pesanan = 'SWOSH-' . date('Ymd') . '-' . rand(1000, 9999);

        mysqli_query($conn, "INSERT INTO pesanan (kode_pesanan, id_user, total_bayar, alamat_kirim, bukti_transfer, status) 
                             VALUES ('$kode_pesanan', '$id_user', '$total_bayar', '$alamat_kirim', '$nama_file', 'Menunggu Verifikasi')");
        $id_pesanan = mysqli_insert_id($conn);

        foreach ($items as $item) {
            $idv   = $item['id_varian'];
            $qty   = $item['qty'];
            $harga = $item['harga'];

            // Simpan detail item pesanan
            mysqli_query($conn, "INSERT INTO pesanan_detail (id_pesanan, id_varian, qty, harga_satuan) 
                                 VALUES ('$id_pesanan', '$idv', '$qty', '$harga')");

            // Kurangi stok varian produk
            mysqli_query($conn, "UPDATE produk_varian SET stok = GREATEST(0, stok - $qty) WHERE id_varian = '$idv'");
        }

        // Kosongkan keranjang pembeli
        mysqli_query($conn, "DELETE FROM keranjang WHERE id_user = '$id_user'");

        header("Location: ../pelanggan/pesanan_saya.php?sukses=1");
        exit;
    } else {
        echo "<script>alert('Gagal upload bukti transfer. Pastikan folder uploads/bukti_transfer/ ada.'); history.back();</script>";
        exit;
    }
}
?>