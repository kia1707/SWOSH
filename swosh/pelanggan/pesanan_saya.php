<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$q_pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_user = '$id_user' ORDER BY id_pesanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya — SWOSH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF8FF; color: #1E1B4B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white border-b border-purple-100 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="../index.php" class="text-2xl font-extrabold text-purple-600">SWOSH<span class="text-purple-400">.</span></a>
            <div class="flex items-center gap-4">
                <a href="../index.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">Katalog</a>
                <a href="keranjang.php" class="text-sm font-semibold text-purple-700 hover:underline">Keranjang</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8 flex-1 w-full">
        <h1 class="text-2xl font-extrabold text-gray-900 mb-6">Riwayat Pesanan Saya</h1>

        <?php if (isset($_GET['sukses'])): ?>
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                Pesanan berhasil dibuat! Bukti transfer sedang dicek oleh Penjual.
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($q_pesanan) > 0): ?>
            <div class="space-y-5">
                <?php while ($order = mysqli_fetch_assoc($q_pesanan)): 
                    $idp = $order['id_pesanan'];
                    $q_detail = mysqli_query($conn, "SELECT d.*, v.ukuran, v.warna, p.nama_produk, p.foto 
                                                     FROM pesanan_detail d
                                                     JOIN produk_varian v ON d.id_varian = v.id_varian
                                                     JOIN produk p ON v.id_produk = p.id_produk
                                                     WHERE d.id_pesanan = '$idp'");

                    $badge = 'bg-amber-100 text-amber-800';
                    if ($order['status'] === 'Dikemas') $badge = 'bg-purple-100 text-purple-800';
                    if ($order['status'] === 'Dikirim') $badge = 'bg-indigo-100 text-indigo-800';
                    if ($order['status'] === 'Selesai') $badge = 'bg-emerald-100 text-emerald-800';
                    if ($order['status'] === 'Dibatalkan') $badge = 'bg-rose-100 text-rose-800';
                ?>
                    <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-purple-50">
                            <div>
                                <p class="text-xs text-gray-400"><?= date('d M Y, H:i', strtotime($order['tanggal_pesan'])) ?></p>
                                <p class="font-extrabold text-gray-900 text-sm mt-0.5"><?= htmlspecialchars($order['kode_pesanan']) ?></p>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold <?= $badge ?>">
                                <?= htmlspecialchars($order['status']) ?>
                            </span>
                        </div>

                        <div class="py-4 space-y-3">
                            <?php while ($d = mysqli_fetch_assoc($q_detail)): ?>
                                <div class="flex items-center gap-3">
                                    <img src="../uploads/produk/<?= htmlspecialchars($d['foto']) ?>" class="w-12 h-14 object-cover rounded-xl bg-purple-50">
                                    <div class="flex-1 text-xs">
                                        <p class="font-bold text-gray-900 text-sm"><?= htmlspecialchars($d['nama_produk']) ?></p>
                                        <p class="text-gray-500">Ukuran: <?= htmlspecialchars($d['ukuran']) ?> (<?= htmlspecialchars($d['warna']) ?>) &bull; <?= $d['qty'] ?> pcs</p>
                                    </div>
                                    <p class="text-xs font-bold text-gray-800">Rp <?= number_format($d['harga_satuan'] * $d['qty'], 0, ',', '.') ?></p>
                                </div>
                            <?php endwhile; ?>
                        </div>

                        <div class="pt-4 border-t border-purple-50 flex flex-wrap items-center justify-between gap-3 text-sm">
                            <p class="text-xs text-gray-500 max-w-md truncate">Alamat: <?= htmlspecialchars($order['alamat_kirim']) ?></p>
                            <p class="font-extrabold text-purple-600 text-base">Total: Rp <?= number_format($order['total_bayar'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="bg-white p-12 rounded-3xl border border-purple-100 text-center">
                <p class="font-bold text-gray-800">Belum ada riwayat pesanan</p>
                <a href="../index.php" class="inline-block mt-4 px-6 py-2.5 bg-purple-600 text-white text-xs font-bold rounded-full">Mulai Belanja</a>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>