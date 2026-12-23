<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil data user untuk pre-fill alamat jika ada
$u_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'"));

// Ambil isi keranjang
$query = "SELECT k.id_keranjang, k.qty, v.id_varian, v.ukuran, v.warna,
                 p.nama_produk, p.harga, p.foto
          FROM keranjang k
          JOIN produk_varian v ON k.id_varian = v.id_varian
          JOIN produk p ON v.id_produk = p.id_produk
          WHERE k.id_user = '$id_user'";
$result = mysqli_query($conn, $query);

$items = [];
$total_bayar = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $subtotal = $row['harga'] * $row['qty'];
    $total_bayar += $subtotal;
    $row['subtotal'] = $subtotal;
    $items[] = $row;
}

if (count($items) === 0) {
    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — SWOSH</title>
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
            <a href="keranjang.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">← Kembali ke Keranjang</a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8 flex-1 w-full">
        <h1 class="text-2xl font-extrabold text-gray-900 mb-6">Checkout & Pembayaran</h1>

        <form action="../proses/proses_checkout.php" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Kolom Kiri: Alamat & Upload Bukti Transfer -->
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white p-6 rounded-3xl border border-purple-100">
                    <h2 class="font-extrabold text-gray-900 mb-3">1. Alamat Pengiriman</h2>
                    <p class="text-xs text-gray-500 mb-3">
                        Penerima: <strong><?= htmlspecialchars($u_data['nama_lengkap']) ?></strong> (WA: <?= htmlspecialchars($u_data['no_hp']) ?>)
                    </p>
                    <textarea name="alamat_kirim" rows="3" required placeholder="Tulis alamat lengkap pengiriman (Jalan, RT/RW, Kecamatan, Kota, Kode Pos)..."
                              class="w-full px-4 py-3 text-sm rounded-2xl border border-purple-200 focus:outline-none focus:border-purple-600"><?= htmlspecialchars($u_data['alamat'] ?? '') ?></textarea>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-purple-100">
                    <h2 class="font-extrabold text-gray-900 mb-2">2. Pembayaran Transfer </h2>
                    <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200 mb-4 text-sm">
                        <p class="font-bold text-purple-900">Rekening Tujuan Toko SWOSH:</p>
                        <p class="text-purple-800 mt-1">Bank Mandiri: <strong>1480025080881</strong> a.n. <strong>SWOSH OFFICIAL</strong></p>
                        <p class="text-purple-800">DANA : <strong>0882-0198-62913</strong></p>
                    </div>

                    <label class="block text-xs font-bold text-gray-600 mb-2">Upload Foto / Screenshot Bukti Transfer</label>
                    <input type="file" name="bukti_transfer" accept="image/*" required
                           class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-purple-600 file:text-white hover:file:bg-purple-700">
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan -->
            <div class="bg-white p-6 rounded-3xl border border-purple-100 h-fit">
                <h2 class="font-extrabold text-gray-900 mb-4">Ringkasan Outfit</h2>
                <div class="space-y-3 border-b border-purple-50 pb-4 mb-4">
                    <?php foreach ($items as $item): ?>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-700">
                                <?= htmlspecialchars($item['nama_produk']) ?> (<?= $item['ukuran'] ?>) <strong>x<?= $item['qty'] ?></strong>
                            </span>
                            <span class="font-bold text-gray-900">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <span class="font-bold text-gray-800">Total Transfer</span>
                    <span class="text-xl font-extrabold text-purple-600">Rp <?= number_format($total_bayar, 0, ',', '.') ?></span>
                </div>

                <button type="submit" class="w-full py-3.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                    Buat Pesanan Sekarang
                </button>
            </div>

        </form>
    </main>

</body>
</html>