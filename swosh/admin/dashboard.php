<?php
require_once '../config/koneksi.php';
require_once 'layout/header.php';
require_once 'layout/sidebar.php';

$jml_produk  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'];
$total_stok  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(stok), 0) AS total FROM produk_varian"))['total'];
$jml_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan"))['total'];
$omzet       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_bayar), 0) AS total FROM pesanan WHERE status != 'Dibatalkan'"))['total'];
?>

<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-gray-900">Ringkasan Toko</h1>
    <p class="text-sm text-gray-500">Pantau stok outfit dan pesanan pembeli hari ini.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Produk</p>
        <p class="text-3xl font-extrabold text-purple-600 mt-2"><?= $jml_produk ?> <span class="text-sm font-semibold text-gray-500">Item</span></p>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Stok Varian</p>
        <p class="text-3xl font-extrabold text-indigo-600 mt-2"><?= $total_stok ?> <span class="text-sm font-semibold text-gray-500">Pcs</span></p>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Pesanan</p>
        <p class="text-3xl font-extrabold text-fuchsia-600 mt-2"><?= $jml_pesanan ?> <span class="text-sm font-semibold text-gray-500">Order</span></p>
    </div>

    <div class="bg-gradient-to-r from-purple-600 to-fuchsia-500 p-6 rounded-3xl text-white shadow-md shadow-purple-200">
        <p class="text-xs font-bold uppercase tracking-wider text-purple-100">Estimasi Omzet</p>
        <p class="text-2xl font-extrabold mt-2">Rp <?= number_format($omzet, 0, ',', '.') ?></p>
    </div>
</div>

<div class="bg-white p-6 rounded-3xl border border-purple-100 flex flex-col sm:flex-row items-center justify-between gap-4">
    <div>
        <h2 class="font-bold text-gray-900">Siap menambah koleksi outfit baru?</h2>
        <p class="text-xs text-gray-500 mt-0.5">Upload topi, kaos, hoodie, celana cargo, hingga sneakers lengkap dengan stok per ukuran.</p>
    </div>
    <a href="produk.php" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold rounded-full transition shrink-0">
        + Kelola Katalog Produk
    </a>
</div>

<?php require_once 'layout/footer.php'; ?>