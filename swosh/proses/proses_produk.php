<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_produk') {
    $nama      = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga     = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $ukuran    = mysqli_real_escape_string($conn, trim($_POST['ukuran']));
    $warna     = mysqli_real_escape_string($conn, trim($_POST['warna']));
    $stok      = (int)$_POST['stok'];

    $ext       = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $nama_file = 'outfit_' . time() . '_' . rand(100, 999) . '.' . $ext;
    $tujuan    = '../uploads/produk/' . $nama_file;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
        mysqli_query($conn, "INSERT INTO produk (nama_produk, kategori, harga, deskripsi, foto) 
                             VALUES ('$nama', '$kategori', '$harga', '$deskripsi', '$nama_file')");
        $id_produk_baru = mysqli_insert_id($conn);

        mysqli_query($conn, "INSERT INTO produk_varian (id_produk, ukuran, warna, stok) 
                             VALUES ('$id_produk_baru', '$ukuran', '$warna', '$stok')");

        header("Location: ../admin/produk.php?pesan=" . urlencode("Produk berhasil ditambahkan!"));
    } else {
        header("Location: ../admin/produk.php?pesan=" . urlencode("Gagal upload foto. Pastikan folder uploads/produk/ ada."));
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_varian') {
    $id_produk = (int)$_POST['id_produk'];
    $ukuran    = mysqli_real_escape_string($conn, trim($_POST['ukuran']));
    $warna     = mysqli_real_escape_string($conn, trim($_POST['warna']));
    $stok      = (int)$_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk_varian (id_produk, ukuran, warna, stok) 
                         VALUES ('$id_produk', '$ukuran', '$warna', '$stok')");
    header("Location: ../admin/produk.php?pesan=" . urlencode("Varian ukuran berhasil ditambahkan!"));
    exit;
}

// 2b. Edit Produk & Update Varian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'edit_produk') {
    $id_produk = (int)$_POST['id_produk'];
    $nama      = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga     = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));

    // Cek jika penjual mengganti foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['size'] > 40 * 1024 * 1024) {
            header("Location: ../admin/produk.php?pesan=" . urlencode("Ukuran foto maksimal 40 MB!"));
            exit;
        }
        $ext       = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $nama_file = 'outfit_' . time() . '_' . rand(100, 999) . '.' . $ext;
        $tujuan    = '../uploads/produk/' . $nama_file;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
            $q_lama = mysqli_query($conn, "SELECT foto FROM produk WHERE id_produk = '$id_produk'");
            if ($d_lama = mysqli_fetch_assoc($q_lama)) {
                @unlink('../uploads/produk/' . $d_lama['foto']);
            }
            mysqli_query($conn, "UPDATE produk SET foto = '$nama_file' WHERE id_produk = '$id_produk'");
        }
    }

    mysqli_query($conn, "UPDATE produk SET nama_produk = '$nama', kategori = '$kategori', harga = '$harga', deskripsi = '$deskripsi' WHERE id_produk = '$id_produk'");

    // Update semua varian yang diedit
    if (isset($_POST['id_varian']) && is_array($_POST['id_varian'])) {
        foreach ($_POST['id_varian'] as $i => $idv) {
            $idv_int = (int)$idv;
            $uk      = mysqli_real_escape_string($conn, trim($_POST['ukuran_varian'][$i]));
            $wr      = mysqli_real_escape_string($conn, trim($_POST['warna_varian'][$i]));
            $st      = (int)$_POST['stok_varian'][$i];
            mysqli_query($conn, "UPDATE produk_varian SET ukuran = '$uk', warna = '$wr', stok = '$st' WHERE id_varian = '$idv_int'");
        }
    }

    header("Location: ../admin/produk.php?pesan=" . urlencode("Perubahan produk berhasil disimpan!"));
    exit;
}

if (isset($_GET['hapus_produk'])) {
    $id = (int)$_GET['hapus_produk'];
    $q  = mysqli_query($conn, "SELECT foto FROM produk WHERE id_produk = '$id'");
    if ($d = mysqli_fetch_assoc($q)) {
        @unlink('../uploads/produk/' . $d['foto']);
    }
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk = '$id'");
    header("Location: ../admin/produk.php?pesan=" . urlencode("Produk berhasil dihapus."));
    exit;
}

if (isset($_GET['hapus_varian'])) {
    $idv = (int)$_GET['hapus_varian'];
    mysqli_query($conn, "DELETE FROM produk_varian WHERE id_varian = '$idv'");
    header("Location: ../admin/produk.php?pesan=" . urlencode("Varian ukuran dihapus."));
    exit;
}